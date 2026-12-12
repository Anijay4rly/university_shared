@extends('layouts.app')

@php
    $permSlug = $permission->name ?? 'Permission';
    $permLabel = $permission->title ?? ucwords(str_replace(['_', '-'], ' ', $permSlug));
    $title = 'Edit ' . $permLabel . ' | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <style>
        .perm-edit-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            margin-bottom: 18px;
        }
        .perm-edit-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .perm-edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .perm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        @media (max-width: 820px) {
            .perm-edit-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title flex items-center gap-2">
                    <i class="fas fa-key text-brand-600"></i>
                    <span>Edit Permission: {{ $permLabel }}</span>
                </h1>
                <p class="section-subtitle flex flex-wrap items-center gap-3 mt-1">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fas fa-tag text-slate-400"></i>
                        <span>{{ $permSlug }}</span>
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('permissions.show'))
                    <a href="{{ route('permissions.show', $permission) }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-eye"></i>
                        <span>View Permission</span>
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('permissions.index'))
                    <a href="{{ route('permissions.index') }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-arrow-left"></i>
                        <span>All Permissions</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('permissions.update', $permission) }}">
        @csrf
        @method('PUT')

        <div class="perm-edit-card">
            <div class="perm-edit-head">
                <h2 class="text-base font-bold text-ink flex items-center gap-2 m-0">
                    <i class="fas fa-sliders-h text-brand-600"></i>
                    <span>Permission Details</span>
                </h2>
            </div>

            <div class="perm-edit-grid">
                <div class="perm-field">
                    <label for="name" class="form-label flex items-center gap-1.5">
                        <i class="fas fa-code text-slate-500"></i>
                        <span>Permission Name / Key</span>
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name', $permission->name) }}"
                           class="form-input" required>
                    @error('name')
                        <div class="text-xs text-red-600 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                @if (\Illuminate\Support\Facades\Schema::hasColumn('permissions', 'title'))
                    <div class="perm-field">
                        <label for="title" class="form-label flex items-center gap-1.5">
                            <i class="fas fa-font text-slate-500"></i>
                            <span>Display Title</span>
                        </label>
                        <input id="title" type="text" name="title" value="{{ old('title', $permission->title) }}"
                               class="form-input">
                        @error('title')
                            <div class="text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 mt-6 pt-4 border-t border-slate-200">
                @if (\Illuminate\Support\Facades\Route::has('permissions.show'))
                    <a href="{{ route('permissions.show', $permission) }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-times"></i>
                        <span>Cancel</span>
                    </a>
                @endif
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>
    </form>
@endsection