@extends('layouts.app')

@php
    $roleName = $role->name ?? 'Role';
    $title = $roleName . ' | ' . config('app.name', 'Laravel');
    $permissions = ($role->permissions ?? collect())->sortBy('name')->values();
@endphp

@section('content')
    <style>
        .role-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .role-top-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }
        .role-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            font-size: 0.8125rem;
            font-weight: 600;
        }
        .role-section-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .role-perm-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .role-perm-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
        }
        .role-perm-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .role-icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .role-code-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 7px;
            background: #e0e7ff;
            color: #1e3a8a;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            white-space: nowrap;
        }
        @media (max-width: 860px) {
            .role-perm-list {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title flex items-center gap-2">
                    <i class="fas fa-user-shield text-brand-600"></i>
                    <span>{{ $roleName }}</span>
                </h1>
                <p class="section-subtitle flex flex-wrap items-center gap-3 mt-1">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fas fa-calendar-check text-slate-400"></i>
                        <span>Created: {{ $role->created_at?->format('F d, Y') ?? 'December 12, 2026' }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fas fa-key text-slate-400"></i>
                        <span>{{ $permissions->count() }} Assigned Permissions</span>
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('roles.index'))
                    <a href="{{ route('roles.index') }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-arrow-left"></i>
                        <span>All Roles</span>
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('roles.edit'))
                    <a href="{{ route('roles.edit', $role) }}" class="btn-primary" style="text-decoration:none;">
                        <i class="fas fa-edit"></i>
                        <span>Edit Role</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="role-card">
        <div class="role-section-head">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-base font-bold text-ink flex items-center gap-2 m-0">
                    <i class="fas fa-shield-alt text-brand-600"></i>
                    <span>Assigned Permissions</span>
                </h2>
                <span class="role-meta-pill">
                    <i class="fas fa-check-double text-emerald-600"></i>
                    <span>Active Count: {{ $permissions->count() }}</span>
                </span>
            </div>

            @if (\Illuminate\Support\Facades\Route::has('roles.edit'))
                <a href="{{ route('roles.edit', $role) }}" class="btn-secondary" style="text-decoration:none;">
                    <i class="fas fa-sliders-h"></i>
                    <span>Edit Permissions</span>
                </a>
            @endif
        </div>

        @if ($permissions->count() > 0)
            <div class="role-perm-list">
                @foreach ($permissions as $permission)
                    @php
                        $slug = strtolower((string) ($permission->name ?? ''));
                        $label = $permission->title ?? ucwords(str_replace(['_', '-'], ' ', $slug));
                        $icon = match (true) {
                            str_contains($slug, 'dashboard') => 'fa-tachometer-alt',
                            str_contains($slug, 'payment') => 'fa-money-bill-wave',
                            str_contains($slug, 'finance') => 'fa-coins',
                            str_contains($slug, 'report') => 'fa-chart-line',
                            str_contains($slug, 'procurement') => 'fa-boxes',
                            str_contains($slug, 'result') => 'fa-graduation-cap',
                            str_contains($slug, 'user') => 'fa-users',
                            str_contains($slug, 'role') => 'fa-user-tag',
                            str_contains($slug, 'permission') => 'fa-lock',
                            str_contains($slug, 'setting') => 'fa-cog',
                            default => 'fa-check-circle',
                        };
                    @endphp
                    <div class="role-perm-row">
                        <div class="role-perm-left">
                            <span class="role-icon-badge">
                                <i class="fas {{ $icon }}"></i>
                            </span>
                            <div>
                                <div class="font-semibold text-ink text-sm">{{ $label }}</div>
                                <div class="text-xs text-emerald-700 flex items-center gap-1 mt-0.5">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Enabled</span>
                                </div>
                            </div>
                        </div>

                        <span class="role-code-tag">
                            <i class="fas fa-tag"></i>
                            <span>{{ $permission->name }}</span>
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-8 text-center text-slate-500 flex items-center justify-center gap-2">
                <i class="fas fa-info-circle"></i>
                <span>No permissions assigned yet.</span>
            </div>
        @endif
    </div>
@endsection