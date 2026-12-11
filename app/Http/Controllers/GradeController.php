<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $grades = Grade::when($search, fn ($q) => $q->where('grade', 'like', "%{$search}%"))
            ->orderBy('minimum_points', 'desc')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('grades.index', compact('grades', 'search'));
    }

    public function create()
    {
        return view('grades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'education_level_id' => 'required|exists:education_levels,id',
            'grade'           => 'required|string|max:10|unique:grades,grade',
            'minimum_points'  => 'required|numeric|min:0',
            'maximum_points'  => 'required|numeric|min:0',
        ], [
            'minimum_points.less_than_or_equal' => 'Minimum points must be less than or equal to maximum points.',
        ]);

        if ($request->minimum_points > $request->maximum_points) {
            return back()->withErrors(['minimum_points' => 'Minimum points cannot exceed maximum points.'])->withInput();
        }

        Grade::create([
            'education_level_id' => $request->education_level_id,
            'grade'           => strtoupper(trim($request->grade)),
            'minimum_points'  => $request->minimum_points,
            'maximum_points'  => $request->maximum_points,
        ]);

        return redirect()->route('grades.index')->with('success', 'Grade created successfully.');
    }

    public function show(Grade $grade)
    {
        return view('grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        return view('grades.edit', compact('grade'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'education_level_id' => 'required|exists:education_levels,id',
            'grade'           => 'required|string|max:10|unique:grades,grade,' . $grade->id,
            'minimum_points'  => 'required|numeric|min:0',
            'maximum_points'  => 'required|numeric|min:0',
        ], [
            'minimum_points.less_than_or_equal' => 'Minimum points must be less than or equal to maximum points.',
        ]);

        if ($request->minimum_points > $request->maximum_points) {
            return back()->withErrors(['minimum_points' => 'Minimum points cannot exceed maximum points.'])->withInput();
        }

        $grade->update([
            'education_level_id' => $request->education_level_id,
            'grade'           => strtoupper(trim($request->grade)),
            'minimum_points'  => $request->minimum_points,
            'maximum_points'  => $request->maximum_points,
        ]);

        return redirect()->route('grades.index')->with('success', 'Grade updated successfully.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Grade deleted successfully.');
    }
}
