<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Result;
use App\Models\Student;
use App\Models\Semester;

use Illuminate\Http\Request;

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
        return view('results.index', compact('results', 'search'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        $semesters = Semester::with('academicYear')->orderBy('start_date', 'desc')->get();
        return view('results.create', compact('students', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'  => ['required', 'exists:students,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'course_code' => ['required', 'string', 'max:50'],
            'course_title' => ['required', 'string', 'max:255'],
            'session'     => ['required', 'string', 'max:50'],
            'score'       => ['required', 'integer', 'min:0', 'max:100'],
            'grade'       => ['required', 'string', 'max:10'],
            'status'      => ['required', 'string', 'max:50'],
        ]);

        $semester = Semester::find($request->semester_id);

        $result = Result::create([
            'student_id'  => $request->student_id,
            'semester_id' => $request->semester_id,
            'course_code' => $request->course_code,
            'course_title'=> $request->course_title,
            'semester'    => $semester ? $semester->name : $request->semester,
            'session'     => $request->session,
            'score'       => $request->score,
            'grade'       => $request->grade,
            'status'      => $request->status,
        ]);

        ActivityLog::record('created', 'Academic', 'Recorded result (' . $result->course_code . ' - ' . $result->score . '%)', $result);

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
        $students = Student::with('user')->get();
        $semesters = Semester::with('academicYear')->orderBy('start_date', 'desc')->get();
        return view('results.edit', compact('result', 'students', 'semesters'));
    }

    public function update(Request $request, Result $result)
    {
        $request->validate([
            'student_id'  => ['required', 'exists:students,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'course_code' => ['required', 'string', 'max:50'],
            'course_title' => ['required', 'string', 'max:255'],
            'session'     => ['required', 'string', 'max:50'],
            'score'       => ['required', 'integer', 'min:0', 'max:100'],
            'grade'       => ['required', 'string', 'max:10'],
            'status'      => ['required', 'string', 'max:50'],
        ]);

        $semester = Semester::find($request->semester_id);

        $result->update([
            'student_id'  => $request->student_id,
            'semester_id' => $request->semester_id,
            'course_code' => $request->course_code,
            'course_title'=> $request->course_title,
            'semester'    => $semester ? $semester->name : $request->semester,
            'session'     => $request->session,
            'score'       => $request->score,
            'grade'       => $request->grade,
            'status'      => $request->status,
        ]);

        ActivityLog::record('updated', 'Academic', 'Updated result (' . $result->course_code . ' - ' . $result->score . '%)', $result);

        return redirect()->route('results.index')
            ->with('success', 'Result updated successfully.');
    }

    public function destroy(Result $result)
    {
        $result->delete();
        ActivityLog::record('deleted', 'Academic', 'Deleted result (' . $result->course_code . ' - ' . $result->score . '%)', $result);

        return redirect()->route('results.index')
            ->with('success', 'Result deleted successfully.');
    }
}
