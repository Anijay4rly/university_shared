@extends('layouts.app')

@php
    $title = 'Create Grade | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Grade</h1>
                <p class="section-subtitle">Add a new grading scale entry.</p>
            </div>
            <a href="{{ route('grades.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Grades
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <form method="POST" action="{{ route('grades.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Education Level <span class="text-red-500">*</span></label>
                    <select name="education_level_id" required class="form-input w-full">
                        <option value="">Select level</option>
                        @php $levels = \App\Models\EducationLevel::orderBy('level')->get(); @endphp
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }} ({{ $level->code }})</option>
                        @endforeach
                    </select>
                    @error('education_level_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Grade <span class="text-red-500">*</span></label>
                    <input type="text" name="grade" value="{{ old('grade') }}" required
                        class="form-input w-full" placeholder="e.g. A, B+, C-">
                    @error('grade')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Minimum Points <span class="text-red-500">*</span></label>
                    <input type="number" name="minimum_points" value="{{ old('minimum_points') }}" required step="0.01"
                        class="form-input w-full" placeholder="e.g. 70">
                    @error('minimum_points')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Maximum Points <span class="text-red-500">*</span></label>
                    <input type="number" name="maximum_points" value="{{ old('maximum_points') }}" required step="0.01"
                        class="form-input w-full" placeholder="e.g. 100">
                    @error('maximum_points')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="btn-primary px-8">Create Grade</button>
            </div>
        </form>
    </div>
@endsection
