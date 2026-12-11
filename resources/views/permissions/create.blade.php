@extends('layouts.app')

@php
    $title = 'Create Permission | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Permission</h1>
                <p class="section-subtitle">Add a new permission to your system.</p>
            </div>
            <a href="{{ route('permissions.index') }}" class="btn-secondary" style="text-decoration:none;">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Permissions</span>
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 rounded-xl text-sm text-red-700" style="border:1px solid #fecaca;">
            <div class="flex items-center gap-2 font-semibold mb-1">
                <i class="fas fa-exclamation-circle"></i>
                <span>Please fix the following errors:</span>
            </div>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stat-card">
        <form method="POST" action="{{ route('permissions.store') }}">
            @csrf

            <div class="form-grid">
                <div>
                    <label for="name" class="form-label">Permission Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           placeholder="e.g., Manage Users" class="form-input">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                           placeholder="e.g., manage-users" class="form-input">
                    <p class="mt-1 text-xs text-slate-500">Leave blank to auto-generate if supported.</p>
                    @error('slug')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 pt-6 flex items-center justify-end gap-3" style="border-top:1px solid #e2e8f0;">
                <a href="{{ route('permissions.index') }}" class="btn-secondary" style="text-decoration:none;">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Save Permission</span>
                </button>
            </div>
        </form>
    </div>
@endsection