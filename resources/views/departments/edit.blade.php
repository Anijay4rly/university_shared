@extends('layouts.app')

@php
    $title = 'Edit Department | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Department</h1>
                <p class="section-subtitle">Update {{ $department->name }} details.</p>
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
        <form method="POST" action="{{ route('departments.update', $department) }}">
            @csrf
            @method('PUT')

            <div class="card-section max-w-lg">
                <div class="card-section-title">
                    <div class="card-icon bg-amber-50 text-amber-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Department Details</h2>
                        <p class="text-xs text-slate-500">Update department information.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="form-label">Department Name</label>
                        <input type="text" name="name" id="name" required
                            value="{{ old('name', $department->name) }}"
                            class="form-input {{ $errors->has('name') ? 'border-red-400' : '' }}"
                            placeholder="e.g. Computer Science">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="code" class="form-label">Department Code</label>
                        <input type="text" name="code" id="code" required
                            value="{{ old('code', $department->code) }}"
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
                            class="form-input {{ $errors->has('description') ? 'border-red-400' : '' }}">{{ old('description', $department->description) }}</textarea>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ $department->is_active || old('is_active') ? 'checked' : '' }}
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
                    Update Department
                </button>
            </div>
        </form>
    </div>
@endsection
