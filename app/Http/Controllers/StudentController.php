<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Programme;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $students = Student::with('user')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('student_id', 'like', "%{$search}%")
                      ->orWhere('course', 'like', "%{$search}%")
                      ->orWhere('department', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->latest()->paginate(10)->appends(['search' => $search]);
        return view('students.index', compact('students', 'search'));
    }

    public function create()
    {
        $users = User::whereDoesntHave('student')->get();
        $roles = Role::where('slug', 'student')->first();

        return view('students.create', [
            'users'       => $users,
            'roles'       => $roles,
            'programmes'  => Programme::with('department')->orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'levels'      => collect(config('application.configuration.levels', [100, 200, 300, 400, 500]))->map(fn ($l) => (string) $l),
            'studentId'   => 'STU-' . now()->year . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:students,user_id'],
            'student_id' => ['required', 'string', 'max:50', 'unique:students'],
            'course' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['nullable', 'date'],
            'next_of_kin' => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:50'],
        ]);

        $student = Student::create($request->all());

        // Assign student role to user if not already
        $user = User::find($request->user_id);
        $studentRole = Role::where('slug', 'student')->first();
        if ($studentRole && !$user->roles->contains($studentRole)) {
            $user->roles()->attach($studentRole);
        }

        return redirect()->route('students.show', $student)
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load('user', 'results');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('user');
        $users = User::whereDoesntHave('student')->orWhere('id', $student->user_id)->get();

        return view('students.edit', [
            'student'     => $student,
            'users'       => $users,
            'programmes'  => Programme::with('department')->orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'levels'      => collect(config('application.configuration.levels', [100, 200, 300, 400, 500]))->map(fn ($l) => (string) $l),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:students,user_id,' . $student->id],
            'student_id' => ['required', 'string', 'max:50', 'unique:students,student_id,' . $student->id],
            'course' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['nullable', 'date'],
            'next_of_kin' => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:50'],
        ]);

        $student->update($request->all());

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
