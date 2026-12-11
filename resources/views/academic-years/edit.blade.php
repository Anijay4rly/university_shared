@extends('layouts.app')

@php
    $title = 'Edit Academic Year {{ $year->year }} | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Academic Year</h1>
                <p class="section-subtitle">Update academic session details.</p>
            </div>
            <a href="{{ route('academic-years.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Academic Years
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <form method="POST" action="{{ route('academic-years.update', $year) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Year <span class="text-red-500">*</span></label>
                    <input type="text" name="year" value="{{ old('year', $year->year) }}" required
                        class="form-input w-full" placeholder="e.g. 2024/2025">
                    @error('year')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Start Date <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date', $year->start_date->format('Y-m-d')) }}" required
                        class="form-input w-full">
                    @error('start_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-full">
                    <label class="block text-sm font-medium text-ink mb-1">End Date <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" value="{{ old('end_date', $year->end_date->format('Y-m-d')) }}" required
                        class="form-input w-full">
                    @error('end_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-full">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" {{ old('is_active', $year->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                        <label for="is_active" class="ml-2 text-sm font-medium text-ink">Set as active academic year</label>
                        <p class="text-xs text-slate-500 ml-2">Only one academic year can be active at a time.</p>
                    </div>
                    @error('is_active')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="btn-primary px-8">Update Academic Year</button>
            </div>
        </form>
    </div>
@endsection
