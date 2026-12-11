@extends('layouts.app')

@php
    $title = 'Create Grade | ' . config('app.name', 'Laravel');
    $levels = \App\Models\EducationLevel::orderBy('level')->get();
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Grade</h1>
                <p class="section-subtitle">Add a new grading scale entry bound to an education level.</p>
            </div>
            <a href="{{ route('grades.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Grades
            </a>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('grades.store') }}" class="space-y-6">
            @csrf

            <!-- Education Level + Grade -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="form-field">
                    <label class="field-label">Education Level <span class="text-red-500">*</span></label>
                    <select name="education_level_id" required class="form-input w-full">
                        <option value="">Select education level</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }} ({{ $level->code }})</option>
                        @endforeach
                    </select>
                    @error('education_level_id')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="field-label">Grade <span class="text-red-500">*</span></label>
                    <input type="text" name="grade" value="{{ old('grade') }}" required
                        class="form-input w-full uppercase" placeholder="e.g. A, B+, C-">
                    @error('grade')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Points range -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="form-field">
                    <label class="field-label">Minimum Points <span class="text-red-500">*</span></label>
                    <input type="number" name="minimum_points" value="{{ old('minimum_points') }}" required step="0.01"
                        class="form-input w-full" placeholder="e.g. 70">
                    @error('minimum_points')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="field-label">Maximum Points <span class="text-red-500">*</span></label>
                    <input type="number" name="maximum_points" value="{{ old('maximum_points') }}" required step="0.01"
                        class="form-input w-full" placeholder="e.g. 100">
                    @error('maximum_points')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="btn-primary px-8 py-3">Create Grade</button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
<style>
    .form-field { display: flex; flex-direction: column; gap: 0.5rem; }
    .field-label { font-size: 0.875rem; font-weight: 600; color: #374151; }
    .field-label span { color: #dc2626; font-weight: 600; }
    .form-input {
        width: 100%;
        padding: 0.625rem 0.875rem;
        border: 1px solid #d1d5db;
        border-radius: 0.625rem;
        font-size: 0.9375rem;
        color: #111827;
        background: #fff;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px color-mix(in srgb, #2563eb 15%, transparent);
    }
    .form-input::placeholder { color: #9ca3af; }
    .field-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.25rem; }
</style>
@endpush
