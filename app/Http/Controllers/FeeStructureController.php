<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\EducationLevel;
use App\Models\FeeStructure;
use App\Models\Programme;
use App\Models\Semester;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $feeType = $request->input('fee_type');

        $feeStructures = FeeStructure::with(['programme', 'educationLevel', 'academicYear', 'semester'])
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"))
            ->when($feeType, fn ($q) => $q->where('fee_type', $feeType))
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search, 'fee_type' => $feeType]);

        return view('fee-structures.index', compact('feeStructures', 'search', 'feeType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programmes = Programme::orderBy('name')->get();
        $educationLevels = EducationLevel::orderBy('level')->get();
        $academicYears = AcademicYear::orderByDesc('year')->get();
        $semesters = Semester::orderBy('start_date')->get();
        $types = FeeStructure::TYPES;

        return view('fee-structures.create', compact('programmes', 'educationLevels', 'academicYears', 'semesters', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateFeeStructure($request);
        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        $feeStructure = FeeStructure::create($validated);

        return redirect()->route('fee-structures.show', $feeStructure)
            ->with('success', 'Fee structure created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FeeStructure $feeStructure)
    {
        $feeStructure->load(['programme', 'educationLevel', 'academicYear', 'semester', 'createdBy', 'updatedBy']);

        return view('fee-structures.show', compact('feeStructure'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FeeStructure $feeStructure)
    {
        $programmes = Programme::orderBy('name')->get();
        $educationLevels = EducationLevel::orderBy('level')->get();
        $academicYears = AcademicYear::orderByDesc('year')->get();
        $semesters = Semester::orderBy('start_date')->get();
        $types = FeeStructure::TYPES;

        return view('fee-structures.edit', compact('feeStructure', 'programmes', 'educationLevels', 'academicYears', 'semesters', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FeeStructure $feeStructure)
    {
        $validated = $this->validateFeeStructure($request);
        $validated['updated_by'] = auth()->id();

        $feeStructure->update($validated);

        return redirect()->route('fee-structures.show', $feeStructure)
            ->with('success', 'Fee structure updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FeeStructure $feeStructure)
    {
        $feeStructure->delete();

        return redirect()->route('fee-structures.index')
            ->with('success', 'Fee structure deleted successfully.');
    }

    /**
     * Validate fee structure input.
     */
    private function validateFeeStructure(Request $request): array
    {
        return $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'fee_type'           => ['required', 'string', 'in:' . implode(',', array_keys(FeeStructure::TYPES))],
            'programme_id'       => ['nullable', 'exists:programmes,id'],
            'education_level_id' => ['nullable', 'exists:education_levels,id'],
            'academic_year_id'   => ['nullable', 'exists:academic_years,id'],
            'semester_id'        => ['nullable', 'exists:semesters,id'],
            'amount'             => ['required', 'numeric', 'min:0'],
            'currency'           => ['nullable', 'string', 'max:10'],
            'description'        => ['nullable', 'string', 'max:1000'],
            'is_required'        => ['nullable', 'boolean'],
            'is_recurring'       => ['nullable', 'boolean'],
            'is_active'          => ['nullable', 'boolean'],
        ]) + [
            'currency'     => $request->input('currency') ?: 'TZS',
            'is_required'  => $request->boolean('is_required'),
            'is_recurring' => $request->boolean('is_recurring'),
            'is_active'    => $request->boolean('is_active', true),
        ];
    }
}
