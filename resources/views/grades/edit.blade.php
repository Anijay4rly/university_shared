@extends('layouts.app')

@php
    $title = 'Edit Grade ' . $grade->grade . ' | ' . config('app.name', 'Laravel');
    $levels = \App\Models\EducationLevel::orderBy('level')->get();
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Grade</h1>
                <p class="section-subtitle">Update the grade point range for {{ $grade->grade }}.</p>
            </div>
            <a href="{{ route('grades.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Grades
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('grades.update', $grade) }}">
            @csrf
            @method('PUT')

            <h3 class="form-section-title">Grade Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="education_level_id" class="form-label">Education Level <span class="req">*</span></label>
                    <select id="education_level_id" name="education_level_id" required class="form-input {{ $errors->has('education_level_id') ? 'is-invalid' : '' }}">
                        <option value="">Select level</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" {{ (int) old('education_level_id', $grade->education_level_id) === $level->id ? 'selected' : '' }}>
                                {{ $level->name }} ({{ $level->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('education_level_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="grade" class="form-label">Grade <span class="req">*</span></label>
                    <input type="text" id="grade" name="grade" value="{{ old('grade', $grade->grade) }}" required maxlength="10"
                        class="form-input uppercase {{ $errors->has('grade') ? 'is-invalid' : '' }}" placeholder="e.g. A, B+, C-">
                    @error('grade')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="minimum_points" class="form-label">Minimum Points <span class="req">*</span></label>
                    <input type="number" id="minimum_points" name="minimum_points" value="{{ old('minimum_points', $grade->minimum_points) }}" required min="0" max="100" step="0.01"
                        class="form-input {{ $errors->has('minimum_points') ? 'is-invalid' : '' }}" placeholder="e.g. 70">
                    @error('minimum_points')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="maximum_points" class="form-label">Maximum Points <span class="req">*</span></label>
                    <input type="number" id="maximum_points" name="maximum_points" value="{{ old('maximum_points', $grade->maximum_points) }}" required min="0" max="100" step="0.01"
                        class="form-input {{ $errors->has('maximum_points') ? 'is-invalid' : '' }}" placeholder="e.g. 100">
                    <p class="form-hint">Inclusive range, e.g. 70–100 for grade A.</p>
                    @error('maximum_points')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
                <a href="{{ route('grades.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Update Grade</button>
            </div>
        </form>
    </div>
@endsection
