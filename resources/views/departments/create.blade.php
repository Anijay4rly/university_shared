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
                <i class="fas fa-arrow-left"></i>
                <span>Back to list</span>
            </a>
        </div>
    </div>

    <div class="stat-card form-card">
        @if ($errors->any())
            <div class="form-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('departments.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Department Name <span class="req">*</span></label>
                    <input id="name" type="text" name="name" required value="{{ old('name') }}"
                           placeholder="e.g. Computer Science"
                           class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="code" class="form-label">Department Code <span class="req">*</span></label>
                    <input id="code" type="text" name="code" required value="{{ old('code') }}"
                           placeholder="e.g. CS"
                           class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}">
                    @error('code') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="is_active" class="form-label">Status</label>
                    <select id="is_active" name="is_active" class="form-control {{ $errors->has('is_active') ? 'is-invalid' : '' }}">
                        <option value="1" {{ (string) old('is_active', '1') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (string) old('is_active', '1') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('is_active') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('departments.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Save Department</span>
                </button>
            </div>
        </form>
    </div>
@endsection