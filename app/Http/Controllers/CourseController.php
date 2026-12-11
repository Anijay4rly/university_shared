<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Programme;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $courses = Course::when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
            ->orWhere('code', 'like', "%{$search}%"))
            ->with('programmes')
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('courses.index', compact('courses', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programmes = Programme::all();
        return view('courses.create', compact('programmes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:courses,name',
            'code'        => 'required|string|max:20|unique:courses,code',
            'credit'      => 'required|numeric|min:0',
            'programmes'  => 'nullable|array',
            'programmes.*'=> 'exists:programmes,id',
        ]);

        $course = Course::create([
            'name'   => $request->name,
            'code'   => strtoupper(trim($request->code)),
            'credit' => $request->credit,
        ]);

        if ($request->filled('programmes')) {
            $course->programmes()->attach($request->programmes);
        }

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        $course->load('programmes');

        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $programmes = Programme::all();
        $selectedProgrammeIds = $course->programmes->pluck('id')->toArray();
        return view('courses.edit', compact('course', 'programmes', 'selectedProgrammeIds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:courses,name,' . $course->id,
            'code'        => 'required|string|max:20|unique:courses,code,' . $course->id,
            'credit'      => 'required|numeric|min:0',
            'programmes'  => 'nullable|array',
            'programmes.*'=> 'exists:programmes,id',
        ]);

        $course->update([
            'name'   => $request->name,
            'code'   => strtoupper(trim($request->code)),
            'credit' => $request->credit,
        ]);

        $course->programmes()->sync($request->programmes ?? []);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->programmes()->detach();
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
