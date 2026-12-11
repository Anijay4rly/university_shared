<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Programme;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $programmes = Programme::when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
            ->orWhere('code', 'like', "%{$search}%"))
            ->with('department')
            ->withCount('courses')
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('programmes.index', compact('programmes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('programmes.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:programmes,name',
            'code'        => 'required|string|max:20|unique:programmes,code',
            'description' => 'nullable|string|max:1000',
            'department_id'=> 'required|exists:departments,id',
        ]);

        Programme::create([
            'name'        => $request->name,
            'code'        => strtoupper(trim($request->code)),
            'description' => $request->description,
            'department_id'=> $request->department_id,
        ]);

        return redirect()->route('programmes.index')
            ->with('success', 'Programme created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Programme $programme)
    {
        $programme->load(['department', 'courses']);

        return view('programmes.show', compact('programme'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Programme $programme)
    {
        $departments = Department::all();
        return view('programmes.edit', compact('programme', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Programme $programme)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:programmes,name,' . $programme->id,
            'code'        => 'required|string|max:20|unique:programmes,code,' . $programme->id,
            'description' => 'nullable|string|max:1000',
            'department_id'=> 'required|exists:departments,id',
        ]);

        $programme->update([
            'name'        => $request->name,
            'code'        => strtoupper(trim($request->code)),
            'description' => $request->description,
            'department_id'=> $request->department_id,
        ]);

        return redirect()->route('programmes.index')
            ->with('success', 'Programme updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Programme $programme)
    {
        $programme->delete();

        return redirect()->route('programmes.index')
            ->with('success', 'Programme deleted successfully.');
    }
}
