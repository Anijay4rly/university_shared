<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Integration;
use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $results = Result::with('student.user', 'semester')
            ->when($search, fn ($q) => $q->where('course_code', 'like', "%{$search}%")
                ->orWhere('course_title', 'like', "%{$search}%")
                ->orWhereHas('student', fn ($s) => $s->where('student_id', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))))
            ->latest()->paginate(10)->appends(['search' => $search]);
        $integrations = Integration::whereIn('type', ['csee', 'ascee'])->orderBy('name')->get();
        $semesters = Semester::with('academicYear')->orderBy('start_date', 'desc')->get();

        return view('results.index', compact('results', 'search', 'integrations', 'semesters'));
    }

    public function create(Request $request)
    {
        return view('results.create', $this->resultFormData(null, $request->input('student')));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'  => ['required', 'exists:students,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'course_code' => ['required', 'string', 'max:50', 'exists:courses,code'],
            'course_title' => ['nullable', 'string', 'max:255'],
            'session'     => ['required', 'string', 'max:50'],
            'score'       => ['required', 'integer', 'min:0', 'max:100'],
            'grade'       => ['nullable', 'string', 'in:A,B,C,D,F'],
            'status'      => ['nullable', 'string', 'in:passed,failed,pending'],
        ]);

        $semester = Semester::find($request->semester_id);
        $course = Course::where('code', $request->course_code)->first();
        $courseTitle = $request->course_title ?: ($course?->name ?? $request->course_code);
        $grade = $request->grade ?: $this->gradeForScore((int) $request->score);
        $status = $request->status ?: $this->statusForScore((int) $request->score);

        Result::create([
            'student_id'  => $request->student_id,
            'semester_id' => $request->semester_id,
            'course_code' => $request->course_code,
            'course_title' => $courseTitle,
            'semester'    => $semester ? $semester->name : $request->semester,
            'session'     => $request->session,
            'score'       => $request->score,
            'grade'       => $grade,
            'status'      => $status,
        ]);

        return redirect()->route('results.index')
            ->with('success', 'Result created successfully.');
    }

    public function show(Result $result)
    {
        $result->load('student.user', 'semester');
        return view('results.show', compact('result'));
    }

    public function edit(Result $result)
    {
        $result->load('student');

        return view('results.edit', array_merge($this->resultFormData($result), ['result' => $result]));
    }

    public function update(Request $request, Result $result)
    {
        $request->validate([
            'student_id'  => ['required', 'exists:students,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'course_code' => ['required', 'string', 'max:50', 'exists:courses,code'],
            'course_title' => ['nullable', 'string', 'max:255'],
            'session'     => ['required', 'string', 'max:50'],
            'score'       => ['required', 'integer', 'min:0', 'max:100'],
            'grade'       => ['nullable', 'string', 'in:A,B,C,D,F'],
            'status'      => ['nullable', 'string', 'in:passed,failed,pending'],
        ]);

        $semester = Semester::find($request->semester_id);
        $course = Course::where('code', $request->course_code)->first();
        $courseTitle = $request->course_title ?: ($course?->name ?? $request->course_code);
        $grade = $request->grade ?: $this->gradeForScore((int) $request->score);
        $status = $request->status ?: $this->statusForScore((int) $request->score);

        $result->update([
            'student_id'  => $request->student_id,
            'semester_id' => $request->semester_id,
            'course_code' => $request->course_code,
            'course_title' => $courseTitle,
            'semester'    => $semester ? $semester->name : $request->semester,
            'session'     => $request->session,
            'score'       => $request->score,
            'grade'       => $grade,
            'status'      => $status,
        ]);

        return redirect()->route('results.index')
            ->with('success', 'Result updated successfully.');
    }

    /**
     * Fetch results from a configured exam-results integration endpoint
     * and insert/update them (matched by student, semester and course code).
     */
    private function gradeForScore(int $score): string
    {
        return match (true) {
            $score >= 70 => 'A',
            $score >= 60 => 'B',
            $score >= 50 => 'C',
            $score >= 40 => 'D',
            default => 'F',
        };
    }

    private function statusForScore(int $score): string
    {
        return $score >= 40 ? 'passed' : 'failed';
    }

    private function resultFormData(?Result $result = null, $selectedStudentId = null): array
    {
        $students = Student::with('user')->orderBy('student_id')->get();
        $semesters = Semester::with('academicYear')->orderBy('start_date', 'desc')->get();
        $courses = Course::with('programmes')->orderBy('code')->get();

        $selectedStudent = $result?->student
            ?? ($selectedStudentId ? Student::with('user')->find($selectedStudentId) : null);

        $studentCourses = collect();
        if ($selectedStudent && $selectedStudent->course) {
            $studentCourses = $courses->filter(
                fn ($c) => $c->programmes->contains(fn ($p) => strcasecmp($p->name, $selectedStudent->course) === 0)
            )->values();
        }

        $activeSemester = $semesters->firstWhere('is_active', true);

        return [
            'students'        => $students,
            'semesters'       => $semesters,
            'courses'         => $courses,
            'selectedStudent' => $selectedStudent,
            'studentCourses'  => $studentCourses,
            'activeSemesterId' => $activeSemester?->id,
            'defaultSession'  => $activeSemester?->academicYear?->year ?? now()->format('Y'),
        ];
    }

    public function fetchFromEndpoint(Request $request)
    {
        $data = $request->validate([
            'integration_id' => ['required', 'exists:integrations,id'],
            'semester_id'    => ['required', 'exists:semesters,id'],
            'session'        => ['nullable', 'string', 'max:50'],
        ]);

        $integration = Integration::findOrFail($data['integration_id']);
        $semester = Semester::findOrFail($data['semester_id']);

        if (!$integration->is_active) {
            return back()->withErrors(['integration_id' => "Integration '{$integration->name}' is inactive."]);
        }

        if (empty($integration->endpoint_url)) {
            return back()->withErrors(['integration_id' => "Integration '{$integration->name}' has no endpoint URL configured."]);
        }

        $session = $data['session'] ?? ($semester->academicYear?->year ?? now()->format('Y'));

        try {
            $http = Http::timeout(15)->acceptJson();
            if (!empty($integration->api_key)) {
                $http->withToken($integration->api_key);
            }

            $response = $http->get($integration->endpoint_url, [
                'semester_id' => $semester->id,
                'semester'    => $semester->name,
                'session'     => $session,
            ]);
        } catch (ConnectionException $e) {
            return back()->withErrors(['integration_id' => "Unable to reach the endpoint for '{$integration->name}'."]);
        }

        if (!$response->successful()) {
            return back()->withErrors(['integration_id' => "Endpoint for '{$integration->name}' returned HTTP {$response->status()}."]);
        }

        $payload = $response->json();
        $rows = $payload['data'] ?? $payload['results'] ?? $payload['items'] ?? $payload;

        if (!is_array($rows)) {
            return back()->withErrors(['integration_id' => 'Unexpected response from endpoint: expected a JSON list of results.']);
        }

        $created = $updated = $skipped = 0;

        foreach ($rows as $row) {
            if (!is_array($row)) {
                $skipped++;
                continue;
            }

            $studentKey = $row['student_id'] ?? $row['studentId'] ?? $row['student'] ?? null;
            $courseCode = trim((string) ($row['course_code'] ?? $row['code'] ?? ''));
            $score = $row['score'] ?? null;

            if ($studentKey === null || $courseCode === '' || !is_numeric($score)) {
                $skipped++;
                continue;
            }

            $student = is_numeric($studentKey)
                ? (Student::where('student_id', (string) $studentKey)->first() ?? Student::find((int) $studentKey))
                : Student::where('student_id', (string) $studentKey)->first();

            if (!$student) {
                $skipped++;
                continue;
            }

            $scoreInt = (int) round((float) $score);
            $grade = strtoupper(trim((string) ($row['grade'] ?? ''))) ?: match (true) {
                $scoreInt >= 70 => 'A',
                $scoreInt >= 60 => 'B',
                $scoreInt >= 50 => 'C',
                $scoreInt >= 40 => 'D',
                default => 'F',
            };
            $status = strtolower(trim((string) ($row['status'] ?? ''))) ?: ($scoreInt >= 40 ? 'passed' : 'failed');

            $result = Result::updateOrCreate(
                ['student_id' => $student->id, 'semester_id' => $semester->id, 'course_code' => $courseCode],
                [
                    'course_title' => trim((string) ($row['course_title'] ?? $row['title'] ?? $row['name'] ?? $courseCode)),
                    'semester'     => $semester->name,
                    'session'      => (string) ($row['session'] ?? $session),
                    'score'        => $scoreInt,
                    'grade'        => $grade,
                    'status'       => $status,
                ]
            );

            $result->wasRecentlyCreated ? $created++ : $updated++;
        }

        return redirect()->route('results.index')->with('success',
            "Fetched results from '{$integration->name}': {$created} created, {$updated} updated, {$skipped} skipped.");
    }

    public function destroy(Result $result)
    {
        $result->delete();
        return redirect()->route('results.index')
            ->with('success', 'Result deleted successfully.');
    }
}
