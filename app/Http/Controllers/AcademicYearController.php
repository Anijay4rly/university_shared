<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $years = AcademicYear::when($search, fn ($q) => $q->where('year', 'like', "%{$search}%"))
            ->orderBy('year', 'desc')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('academic-years.index', compact('years', 'search'));
    }

    public function create()
    {
        return view('academic-years.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'year'       => 'required|string|max:20|unique:academic_years,year',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'is_active'  => 'nullable|boolean',
        ]);

        if ($request->boolean('is_active')) {
            AcademicYear::where('is_active', true)->update(['is_active' => false]);
        }

        AcademicYear::create([
            'year'       => strtoupper(trim($request->year)),
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()->route('academic-years.index')->with('success', 'Academic year created successfully.');
    }

    public function show(AcademicYear $year)
    {
        return view('academic-years.show', compact('year'));
    }

    public function edit(AcademicYear $year)
    {
        return view('academic-years.edit', compact('year'));
    }

    public function update(Request $request, AcademicYear $year)
    {
        $request->validate([
            'year'       => 'required|string|max:20|unique:academic_years,year,' . $year->id,
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'is_active'  => 'nullable|boolean',
        ]);

        if ($request->boolean('is_active') && $year->is_active !== true) {
            AcademicYear::where('is_active', true)->update(['is_active' => false]);
        }

        $year->update([
            'year'       => strtoupper(trim($request->year)),
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()->route('academic-years.index')->with('success', 'Academic year updated successfully.');
    }

    public function destroy(AcademicYear $year)
    {
        if ($year->is_active) {
            return back()->withErrors(['year' => 'Cannot delete the active academic year. Deactivate it first.']);
        }
        $year->delete();
        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year deleted successfully.');
    }

    /**
     * Activate or deactivate an academic year.
     */
    public function activate(AcademicYear $year)
    {
        if ($year->is_active) {
            $year->update(['is_active' => false]);
            return back()->with('success', 'Academic year deactivated.');
        }

        AcademicYear::where('is_active', true)->update(['is_active' => false]);
        $year->update(['is_active' => true]);

        return back()->with('success', 'Academic year activated.');
    }
}
