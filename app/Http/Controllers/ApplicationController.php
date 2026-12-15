<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Department;
use App\Models\Programme;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $applications = Application::with('user')
            ->when($search, fn ($q) => $q->where('application_number', 'like', "%{$search}%")
                ->orWhere('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()->paginate(10)->appends(['search' => $search, 'status' => $status]);

        return view('applications.index', compact('applications', 'search', 'status'));
    }

    /**
     * Show the currently authenticated user's own applications.
     */
    public function me(Request $request)
    {
        $applications = Application::where('user_id', auth()->id())
            ->latest()
            ->paginate(10)
            ->appends($request->only('search', 'status'));

        return view('applications.me', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('applications.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name'       => ['required', 'string', 'max:255'],
            'last_name'        => ['required', 'string', 'max:255'],
            'email'            => ['nullable', 'string', 'email', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:50'],
            'nida_number'      => ['nullable', 'string', 'max:20'],
            'date_of_birth'    => ['required', 'date'],
            'gender'           => ['required', 'string', 'max:20'],
            'programme_applied'=> ['required', 'exists:programmes,id'],
            'level_applied'    => ['required', 'string', 'max:50'],
            'address'          => ['required', 'string'],
            'certificate'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $level = $request->input('level_applied');
        $certRequired = collect(config('application.configuration.certificate_required_levels', []))->contains($level);

        if ($certRequired && !$request->hasFile('certificate')) {
            return back()->withErrors(['certificate' => 'A certificate upload is required for ' . $level . ' level applications.'])->withInput();
        }

        $documents = [];
        if ($request->hasFile('certificate')) {
            $path = $request->file('certificate')->store('applications/certificates', 'public');
            $documents[] = [
                'type' => 'certificate',
                'path' => $path,
                'name' => $request->file('certificate')->getClientOriginalName(),
            ];
        }

        $applicationNumber = 'APP-' . strtoupper(substr($request->first_name, 0, 2)) . '-' . rand(10000, 99999);

        $application = Application::create([
            'user_id'          => auth()->id(),
            'application_number'=> $applicationNumber,
            'first_name'       => $request->first_name,
            'last_name'        => $request->last_name,
            'email'            => $request->email,
            'phone'            => $request->phone,
            'nida_number'      => $request->nida_number,
            'date_of_birth'    => $request->date_of_birth,
            'gender'           => $request->gender,
            'programme_id'     => $request->programme_applied,
            'level_applied'    => $level,
            'address'          => $request->address,
            'documents'        => $documents,
            'status'           => 'pending',
        ]);

        return redirect()->route('applications.show', $application)
            ->with('success', 'Application submitted successfully.');
    }

    /**
     * Whether the current user is a staff member who manages applications.
     */
    private function isApplicationStaff(): bool
    {
        $user = auth()->user();

        return $user && $user->roles->contains(fn ($r) => in_array($r->name, ['Super Admin', 'Administrative Staff', 'Department Head']));
    }

    /**
     * An application page may be viewed only by its owner (the applicant)
     * or by staff who manage applications.
     */
    private function canViewApplication(Application $application): bool
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        if ($application->user_id && (int) $application->user_id === (int) $user->id) {
            return true;
        }

        return $this->isApplicationStaff();
    }

    public function show(Application $application)
    {
        abort_unless($this->canViewApplication($application), 403);

        $application->load(['user', 'programme']);
        return view('applications.show', [
            'application' => $application,
            'student'     => $this->registeredStudent($application),
            'isStaff'     => $this->isApplicationStaff(),
        ]);
    }

    /**
     * Download an uploaded document for the application owner or admin.
     */
    public function downloadDocument(Request $request, Application $application)
    {
        if (!$this->canViewApplication($application)) {
            abort(403);
        }

        $docName = $request->query('document');
        $documents = is_array($application->documents) ? $application->documents : [];
        $doc = collect($documents)->first(fn ($d) => ($d['name'] ?? null) === $docName);

        if (!$doc || !isset($doc['path'])) {
            abort(404);
        }

        $path = storage_path('app/public/' . $doc['path']);
        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path, $doc['name'] ?? 'document');
    }

    /**
     * Update the application status (admin only).
     */
    public function updateStatus(Request $request, Application $application)
    {
        abort_unless($this->isApplicationStaff(), 403);

        $request->validate([
            'status' => ['required', 'in:pending,under_review,accepted,rejected'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $application->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->route('applications.index')
            ->with('success', 'Application status updated.');
    }

    /**
     * Convert an accepted application into a registered student.
     * Creates (or reuses) the user account, assigns the Student role,
     * and creates the Student record from the application data.
     */
    /**
     * The student record created from this application, if the applicant
     * has already been registered as a student.
     */
    private function registeredStudent(Application $application): ?Student
    {
        if ($application->user_id) {
            $student = Student::where('user_id', $application->user_id)->first();
            if ($student) {
                return $student;
            }
        }

        $user = $application->user_id ? null : User::where('email', $application->email)->first();

        return $user ? Student::where('user_id', $user->id)->first() : null;
    }

    /**
     * Student registration form, pre-filled from the application.
     */
    public function studentRegistration(Application $application)
    {
        abort_unless($this->isApplicationStaff(), 403);

        if ($this->registeredStudent($application)) {
            return redirect()->route('applications.student-details', $application)
                ->with('success', 'Applicant is already registered as a student.');
        }

        if ($application->status !== 'accepted') {
            return redirect()->route('applications.show', $application)
                ->withErrors(['application' => 'Only accepted applications can be registered as students.']);
        }

        $application->load(['user', 'programme.department']);

        return view('applications.student-registration', [
            'application'   => $application,
            'programmes'    => Programme::with('department')->orderBy('name')->get(),
            'departments'   => Department::orderBy('name')->get(),
            'levels'        => collect(config('application.configuration.levels', [100, 200, 300, 400, 500]))->map(fn ($l) => (string) $l),
            'studentId'     => 'STU-' . now()->year . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    /**
     * Student details page for an applicant registered from this application.
     */
    public function studentDetails(Application $application)
    {
        abort_unless($this->canViewApplication($application), 403);

        $student = $this->registeredStudent($application);

        if (!$student) {
            if ($application->status === 'accepted' && $this->isApplicationStaff()) {
                return redirect()->route('applications.student-registration', $application);
            }

            return back()->withErrors(['application' => 'This applicant has not been registered as a student yet.']);
        }

        $application->load(['programme.department', 'user.roles']);
        $student->load(['user.roles']);
        $student->loadCount('results');

        return view('applications.student-details', [
            'application' => $application,
            'student'     => $student,
        ]);
    }

    public function convertToStudent(Request $request, Application $application)
    {
        abort_unless($this->isApplicationStaff(), 403);

        if ($application->status !== 'accepted') {
            return back()->withErrors(['application' => 'Only accepted applications can be converted to students.']);
        }

        $existingStudent = $this->registeredStudent($application);
        if ($existingStudent) {
            return redirect()->route('applications.student-details', $application)
                ->with('success', 'Applicant is already registered as student ' . $existingStudent->student_id . '.');
        }

        $data = $request->validate([
            'student_id'      => ['nullable', 'string', 'max:50', 'unique:students,student_id'],
            'course'          => ['nullable', 'string', 'max:255'],
            'level'           => ['nullable', 'string', 'max:50'],
            'department'      => ['nullable', 'string', 'max:255'],
            'date_of_birth'   => ['nullable', 'date'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'address'         => ['nullable', 'string', 'max:500'],
            'next_of_kin'     => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:50'],
            'name'            => ['nullable', 'string', 'max:255'],
            'email'           => ['nullable', 'email', 'max:255'],
            'password'        => ['nullable', 'string', 'min:8'],
        ]);

        $user = $application->user;
        if (!$user) {
            $user = User::where('email', $data['email'] ?? $application->email)->first();
        }
        if (!$user) {
            $user = User::create([
                'name'     => $data['name'] ?? trim($application->first_name . ' ' . $application->last_name),
                'email'    => $data['email'] ?? $application->email,
                'password' => !empty($data['password']) ? Hash::make($data['password']) : Hash::make(Str::random(16)),
            ]);
        }

        $studentRole = Role::where('slug', 'student')->first();
        if ($studentRole && !$user->roles->contains($studentRole->id)) {
            $user->roles()->attach($studentRole->id);
        }

        $programme = $application->programme;
        $studentId = 'STU-' . now()->year . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);

        $student = Student::create([
            'user_id'           => $user->id,
            'student_id'        => $data['student_id'] ?? $studentId,
            'course'            => $data['course'] ?? $programme?->name ?? $application->level_applied ?? 'General',
            'level'             => $data['level'] ?? $application->level_applied ?? '100',
            'department'        => $data['department'] ?? $programme?->department?->name,
            'date_of_birth'     => $data['date_of_birth'] ?? $application->date_of_birth,
            'phone'             => $data['phone'] ?? $application->phone,
            'address'           => $data['address'] ?? $application->address,
            'next_of_kin'       => $data['next_of_kin'] ?? null,
            'next_of_kin_phone' => $data['next_of_kin_phone'] ?? null,
        ]);

        $application->update(['user_id' => $user->id]);

        return redirect()->route('students.show', $student)
            ->with('success', 'Applicant registered as student ' . $studentId . '.');
    }

    /**
     * Remove the application.
     */
    public function destroy(Application $application)
    {
        abort_unless($this->isApplicationStaff(), 403);

        $application->delete();

        return redirect()->route('applications.index')
            ->with('success', 'Application deleted.');
    }
}
