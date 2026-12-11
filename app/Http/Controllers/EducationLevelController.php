<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use Illuminate\Http\Request;

class EducationLevelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $levels = EducationLevel::when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
            ->orWhere('code', 'like', "%{$search}%"))
            ->orderBy('level', 'asc')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('education-levels.index', compact('levels', 'search'));
    }

    public function create()
    {
        return view('education-levels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:50|unique:education_levels,name',
            'code'        => 'required|string|max:20|unique:education_levels,code',
            'level'       => 'required|integer|min:1|max:99|unique:education_levels,level',
            'description' => 'nullable|string|max:255',
        ]);

        EducationLevel::create([
            'name'        => trim($request->name),
            'code'        => strtoupper(trim($request->code)),
            'level'       => $request->level,
            'description' => trim($request->description),
        ]);

        return redirect()->route('education-levels.index')
            ->with('success', 'Education level created successfully.');
    }

    public function show(EducationLevel $educationLevel)
    {
        $educationLevel->load('grades');
        return view('education-levels.show', compact('educationLevel'));
    }

    public function edit(EducationLevel $educationLevel)
    {
        return view('education-levels.edit', compact('educationLevel'));
    }

    public function update(Request $request, EducationLevel $educationLevel)
    {
        $request->validate([
            'name'        => 'required|string|max:50|unique:education_levels,name,' . $educationLevel->id,
            'code'        => 'required|string|max:20|unique:education_levels,code,' . $educationLevel->id,
            'level'       => 'required|integer|min:1|max:99|unique:education_levels,level,' . $educationLevel->id,
            'description' => 'nullable|string|max:255',
        ]);

        $educationLevel->update([
            'name'        => trim($request->name),
            'code'        => strtoupper(trim($request->code)),
            'level'       => $request->level,
            'description' => trim($request->description),
        ]);

        return redirect()->route('education-levels.index')
            ->with('success', 'Education level updated successfully.');
    }

    public function destroy(EducationLevel $educationLevel)
    {
        if ($educationLevel->grades()->exists()) {
            return back()->withErrors(['education_level' => 'Cannot delete: grades are bound to this education level.']);
        }
        $educationLevel->delete();
        return redirect()->route('education-levels.index')
            ->with('success', 'Education level deleted successfully.');
    }
}
