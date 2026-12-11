@extends('layouts.app')

@php
    $title = 'Edit Academic Year | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Academic Year</h1>
                <p class="section-subtitle">Update {{ $year->year }} session details.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('academic-years.show', $year) }}" class="btn-secondary">
                    <i class="fas fa-eye"></i>
                    <span>View Details</span>
                </a>
                <a href="{{ route('academic-years.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to list</span>
                </a>
            </div>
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

        <form method="POST" action="{{ route('academic-years.update', $year) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="year" class="form-label">Academic Year <span class="req">*</span></label>
                    <input id="year" type="text" name="year" required value="{{ old('year', $year->year) }}"
                           placeholder="e.g. 2026/2027"
                           class="form-control {{ $errors->has('year') ? 'is-invalid' : '' }}">
                    @error('year') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="is_active" class="form-label">Status</label>
                    <select id="is_active" name="is_active" class="form-control {{ $errors->has('is_active') ? 'is-invalid' : '' }}">
                        <option value="1" {{ (string) old('is_active', $year->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (string) old('is_active', $year->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('is_active') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="start_date" class="form-label">Start Date <span class="req">*</span></label>
                    <input id="start_date" type="date" name="start_date" required
                           value="{{ old('start_date', optional($year->start_date)->format('Y-m-d')) }}"
                           class="form-control {{ $errors->has('start_date') ? 'is-invalid' : '' }}">
                    @error('start_date') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="end_date" class="form-label">End Date <span class="req">*</span></label>
                    <input id="end_date" type="date" name="end_date" required
                           value="{{ old('end_date', optional($year->end_date)->format('Y-m-d')) }}"
                           class="form-control {{ $errors->has('end_date') ? 'is-invalid' : '' }}">
                    @error('end_date') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('academic-years.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Update Academic Year</span>
                </button>
            </div>
        </form>
    </div>
@endsection