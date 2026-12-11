@extends('layouts.app')

@php
    $title = 'Create Department | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Department</h1>
                <p class="section-subtitle">Add a new academic department.</p>
            </div>
            <a href="{{ route('departments.index') }}" class="btn-secondary">
                <span>←</span> Back to Departments
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-xl mx-auto">
        <form method="POST" action="{{ route('departments.store') }}">
            @csrf

            <div class="card-section max-w-lg">
                <div class="card-section-title">
                    <div class="card-icon bg-brand-50 text-brand-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-7m-7 0h-3m17 0h-2m-17 8l-5-5m5 5L7 8m12 0H7m5 10l5-5" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Department Details</h2>
                        <p class="text-xs text-slate-500">Add basic information for this department.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="form-label">Department Name</label>
                        <input type="text" name="name" id="name" required
                            value="{{ old('name') }}"
                            class="form-input {{ $errors->has('name') ? 'border-red-400' : '' }}"
                            placeholder="e.g. Computer Science">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="code" class="form-label">Department Code</label>
                        <input type="text" name="code" id="code" required
                            value="{{ old('code') }}"
                            class="form-input {{ $errors->has('code') ? 'border-red-400' : '' }}"
                            placeholder="e.g. CSC">
                        <p class="mt-1 text-xs text-slate-400">Short uppercase code (e.g. CSC, MTH, PHY).</p>
                        @error('code')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="4"
                            class="form-input {{ $errors->has('description') ? 'border-red-400' : '' }}">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                            class="w-4 h-4 rounded text-brand-600 border-slate-300 focus:ring-brand-600">
                        <label for="is_active" class="form-label mb-0">Active</label>
                        <p class="mt-1 text-xs text-slate-400 ml-6">Departments marked inactive will not appear in selection lists.</p>
                    </div>
                </div>
            </div>

            <div class="section-actions">
                <a href="{{ route('departments.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Create Department
                </button>
            </div>
        </form>
    </div>
@endsection
