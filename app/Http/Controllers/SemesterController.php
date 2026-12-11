<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $academicYear = $request->input('academic_year_id');

        $semesters = Semester::with('academicYear')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"))
            ->when($academicYear, fn ($q) => $q->where('academic_year_id', $academicYear))
            ->orderBy('start_date', 'desc')
            ->paginate(10)
            ->appends(['search' => $search, 'academic_year_id' => $academicYear]);

        $years = AcademicYear::orderBy('year', 'desc')->get();

        return view('semesters.index', compact('semesters', 'years', 'search', 'academicYear'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $years = AcademicYear::orderBy('year', 'desc')->get();
        return view('semesters.create', compact('years'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'name'             => 'required|string|max:100',
            'code'             => 'nullable|string|max:20|unique:semesters,code',
            'semester_type'    => 'required|in:first,second,summer',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'is_active'        => 'boolean',
        ]);

        if ($request->boolean('is_active')) {
            Semester::where('is_active', true)->update(['is_active' => false]);
        }

        Semester::create([
            'academic_year_id' => $request->academic_year_id,
            'name'             => trim($request->name),
            'code'             => $request->code ? strtoupper(trim($request->code)) : null,
            'description'      => $request->description,
            'semester_type'    => $request->semester_type,
            'start_date'       => $request->start_date,
            'end_date'         => $request->end_date,
            'is_active'        => $request->boolean('is_active'),
        ]);

        return redirect()->route('semesters.index')
            ->with('success', 'Semester created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Semester $semester)
    {
        $semester->load('academicYear');
        return view('semesters.show', compact('semester'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Semester $semester)
    {
        $years = AcademicYear::orderBy('year', 'desc')->get();
        return view('semesters.edit', compact('semester', 'years'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Semester $semester)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'name'             => 'required|string|max:100',
            'code'             => 'nullable|string|max:20|unique:semesters,code,' . $semester->id,
            'semester_type'    => 'required|in:first,second,summer',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'is_active'        => 'boolean',
        ]);

        if ($request->boolean('is_active') && !$semester->is_active) {
            Semester::where('is_active', true)->update(['is_active' => false]);
        }

        $semester->update([
            'academic_year_id' => $request->academic_year_id,
            'name'             => trim($request->name),
            'code'             => $request->code ? strtoupper(trim($request->code)) : null,
            'description'      => $request->description,
            'semester_type'    => $request->semester_type,
            'start_date'       => $request->start_date,
            'end_date'         => $request->end_date,
            'is_active'        => $request->boolean('is_active'),
        ]);

        return redirect()->route('semesters.index')
            ->with('success', 'Semester updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Semester $semester)
    {
        if ($semester->is_active) {
            return back()->withErrors(['semester' => 'Cannot delete the active semester. Deactivate it first.']);
        }
        $semester->delete();
        return redirect()->route('semesters.index')
            ->with('success', 'Semester deleted successfully.');
    }
}
