@extends('layouts.app')

@php
    $title = 'Edit Education Level | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Education Level</h1>
                <p class="section-subtitle">Update {{ $educationLevel->name }} details.</p>
            </div>
            <a href="{{ route('education-levels.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Levels
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <form method="POST" action="{{ route('education-levels.update', $educationLevel) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $educationLevel->name) }}" required
                        class="form-input w-full" placeholder="e.g. NTA 4">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $educationLevel->code) }}" required
                        class="form-input w-full uppercase" placeholder="e.g. NTA4">
                    @error('code')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Level <span class="text-red-500">*</span></label>
                    <input type="number" name="level" value="{{ old('level', $educationLevel->level) }}" required min="1" max="99"
                        class="form-input w-full" placeholder="e.g. 4">
                    @error('level')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-ink mb-1">Description</label>
                    <textarea name="description" rows="3"
                        class="form-input w-full" placeholder="e.g. National Technical Award Level 4">{{ old('description', $educationLevel->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="btn-primary px-8">Update Level</button>
            </div>
        </form>
    </div>
@endsection
