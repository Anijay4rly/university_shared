@extends('layouts.app')

@php
    $roleName = $role->name ?? 'Role';
    $title = 'Edit ' . $roleName . ' | ' . config('app.name', 'Laravel');
    $allPermissions = ($permissions ?? collect())->sortBy('name')->values();
    $assignedIds = old('permissions', ($role->permissions ?? collect())->pluck('id')->all());
    $assignedIds = array_map('intval', is_array($assignedIds) ? $assignedIds : []);
@endphp

@section('content')
    <style>
        .role-edit-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            margin-bottom: 18px;
        }
        .role-edit-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .role-edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .role-perm-check-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            cursor: pointer;
        }
        .role-perm-check-card:hover {
            border-color: #93c5fd;
            background: #f0f7ff;
        }
        .role-perm-check-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .role-perm-check-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #eff6ff;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .role-perm-code {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 7px;
            background: #e0e7ff;
            color: #1e3a8a;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            white-space: nowrap;
        }
        @media (max-width: 860px) {
            .role-edit-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title flex items-center gap-2">
                    <i class="fas fa-user-cog text-brand-600"></i>
                    <span>Edit Role: {{ $roleName }}</span>
                </h1>
                <p class="section-subtitle flex flex-wrap items-center gap-3 mt-1">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fas fa-key text-slate-400"></i>
                        <span><strong id="selectedPermCount">{{ count($assignedIds) }}</strong> of {{ $allPermissions->count() }} Permissions Selected</span>
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('roles.show'))
                    <a href="{{ route('roles.show', $role) }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-eye"></i>
                        <span>View Role</span>
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('roles.index'))
                    <a href="{{ route('roles.index') }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-arrow-left"></i>
                        <span>All Roles</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('roles.update', $role) }}">
        @csrf
        @method('PUT')

        <div class="role-edit-card">
            <div class="role-edit-head">
                <h2 class="text-base font-bold text-ink flex items-center gap-2 m-0">
                    <i class="fas fa-id-badge text-brand-600"></i>
                    <span>Role Details</span>
                </h2>
            </div>

            <div class="max-w-lg">
                <label for="name" class="form-label flex items-center gap-1.5">
                    <i class="fas fa-tag text-slate-500"></i>
                    <span>Role Name</span>
                </label>
                <input id="name" type="text" name="name" value="{{ old('name', $role->name) }}"
                       class="form-input mt-1" required>
                @error('name')
                    <div class="text-xs text-red-600 mt-1 flex items-center gap-1">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>
        </div>

        <div class="role-edit-card">
            <div class="role-edit-head">
                <h2 class="text-base font-bold text-ink flex items-center gap-2 m-0">
                    <i class="fas fa-shield-alt text-brand-600"></i>
                    <span>Assign Permissions</span>
                </h2>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="selectAllPerms" class="btn-secondary">
                        <i class="fas fa-check-square"></i>
                        <span>Select All</span>
                    </button>
                    <button type="button" id="clearAllPerms" class="btn-secondary">
                        <i class="fas fa-square"></i>
                        <span>Clear All</span>
                    </button>
                </div>
            </div>

            @if ($allPermissions->count() > 0)
                <div class="role-edit-grid">
                    @foreach ($allPermissions as $permission)
                        @php
                            $slug = strtolower((string) ($permission->name ?? ''));
                            $label = $permission->title ?? ucwords(str_replace(['_', '-'], ' ', $slug));
                            $isChecked = in_array((int) $permission->id, $assignedIds, true);
                            $icon = match (true) {
                                str_contains($slug, 'dashboard') => 'fa-tachometer-alt',
                                str_contains($slug, 'payment') => 'fa-money-bill-wave',
                                str_contains($slug, 'finance') => 'fa-coins',
                                str_contains($slug, 'report') => 'fa-chart-line',
                                str_contains($slug, 'procurement') => 'fa-boxes',
                                str_contains($slug, 'result') => 'fa-graduation-cap',
                                str_contains($slug, 'role') => 'fa-user-tag',
                                str_contains($slug, 'permission') => 'fa-lock',
                                str_contains($slug, 'setting') => 'fa-cog',
                                default => 'fa-check-circle',
                            };
                        @endphp
                        <label class="role-perm-check-card">
                            <span class="role-perm-check-left">
                                <input type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->id }}"
                                       class="perm-checkbox rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                                       {{ $isChecked ? 'checked' : '' }}>
                                <span class="role-perm-check-icon">
                                    <i class="fas {{ $icon }}"></i>
                                </span>
                                <span>
                                    <span class="block font-semibold text-ink text-sm">{{ $label }}</span>
                                    <span class="block text-xs text-slate-500">Permission</span>
                                </span>
                            </span>

                            <span class="role-perm-code">
                                <i class="fas fa-code"></i>
                                <span>{{ $permission->name }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @else
                <div class="py-6 text-slate-500 flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    <span>No permissions available.</span>
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-end gap-2 mt-6 pt-4 border-t border-slate-200">
                @if (\Illuminate\Support\Facades\Route::has('roles.show'))
                    <a href="{{ route('roles.show', $role) }}" class="btn-secondary" style="text-decoration:none;">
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

    <script>
        (function () {
            const boxes = Array.from(document.querySelectorAll('.perm-checkbox'));
            const counter = document.getElementById('selectedPermCount');
            const selectAllBtn = document.getElementById('selectAllPerms');
            const clearAllBtn = document.getElementById('clearAllPerms');

            function refreshCount() {
                if (counter) {
                    counter.textContent = boxes.filter(b => b.checked).length;
                }
            }

            boxes.forEach(b => b.addEventListener('change', refreshCount));
            if (selectAllBtn) {
                selectAllBtn.addEventListener('click', function () {
                    boxes.forEach(b => { b.checked = true; });
                    refreshCount();
                });
            }
            if (clearAllBtn) {
                clearAllBtn.addEventListener('click', function () {
                    boxes.forEach(b => { b.checked = false; });
                    refreshCount();
                });
            }
        })();
    </script>
@endsection