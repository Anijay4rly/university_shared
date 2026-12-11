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
            <a href="{{ route('permissions.index') }}" class="btn-secondary">
                <span>←</span> Back to Permissions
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
        <form method="POST" action="{{ route('permissions.store') }}">
            @csrf

            <div class="card-section max-w-lg">
                <div class="card-section-title">
                    <div class="card-icon bg-amber-50 text-amber-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Permission Details</h2>
                        <p class="text-xs text-slate-500">Define what this permission allows.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="form-label">Permission Name</label>
                        <input type="text" name="name" id="name" required
                            value="{{ old('name') }}"
                            class="form-input {{ $errors->has('name') ? 'border-red-400' : '' }}"
                            placeholder="e.g. edit_users, view_reports, manage_roles">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" name="slug" id="slug" required
                            value="{{ old('slug') }}"
                            class="form-input {{ $errors->has('slug') ? 'border-red-400' : '' }}"
                            placeholder="e.g. edit_users">
                        <p class="mt-1 text-xs text-slate-400">URL-friendly identifier, lowercase and hyphenated.</p>
                        @error('slug')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="section-actions">
                <a href="{{ route('permissions.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Create Permission
                </button>
            </div>
        </form>
    </div>
@endsection
