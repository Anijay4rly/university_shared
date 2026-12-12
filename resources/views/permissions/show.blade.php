@extends('layouts.app')

@php
    $permSlug = $permission->name ?? 'Permission';
    $permLabel = $permission->title ?? ucwords(str_replace(['_', '-'], ' ', $permSlug));
    $title = $permLabel . ' | ' . config('app.name', 'Laravel');
    $assignedRoles = ($permission->roles ?? collect())->sortBy('name')->values();
    $slugLower = strtolower((string) $permSlug);
    $permIcon = match (true) {
        str_contains($slugLower, 'dashboard') => 'fa-tachometer-alt',
        str_contains($slugLower, 'payment') => 'fa-money-bill-wave',
        str_contains($slugLower, 'finance') => 'fa-coins',
        str_contains($slugLower, 'report') => 'fa-chart-line',
        str_contains($slugLower, 'procurement') => 'fa-boxes',
        str_contains($slugLower, 'result') => 'fa-graduation-cap',
        str_contains($slugLower, 'role') => 'fa-user-tag',
        str_contains($slugLower, 'permission') => 'fa-lock',
        str_contains($slugLower, 'setting') => 'fa-cog',
        default => 'fa-key',
    };
@endphp

@section('content')
    <style>
        .perm-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            margin-bottom: 18px;
        }
        .perm-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .perm-meta-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .perm-meta-box {
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
        }
        .perm-roles-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .perm-role-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
        }
        .perm-role-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .perm-icon-box {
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
        .perm-code-badge {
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
        @media (max-width: 900px) {
            .perm-meta-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 860px) {
            .perm-roles-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title flex items-center gap-2">
                    <i class="fas {{ $permIcon }} text-brand-600"></i>
                    <span>{{ $permLabel }}</span>
                </h1>
                <p class="section-subtitle flex flex-wrap items-center gap-3 mt-1">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fas fa-tag text-slate-400"></i>
                        <span>{{ $permSlug }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fas fa-user-shield text-slate-400"></i>
                        <span>{{ $assignedRoles->count() }} Assigned Roles</span>
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('permissions.index'))
                    <a href="{{ route('permissions.index') }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-arrow-left"></i>
                        <span>All Permissions</span>
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('permissions.edit'))
                    <a href="{{ route('permissions.edit', $permission) }}" class="btn-primary" style="text-decoration:none;">
                        <i class="fas fa-edit"></i>
                        <span>Edit Permission</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="perm-card">
        <div class="perm-head">
            <h2 class="text-base font-bold text-ink flex items-center gap-2 m-0">
                <i class="fas fa-info-circle text-brand-600"></i>
                <span>Permission Details</span>
            </h2>
        </div>

        <div class="perm-meta-grid">
            <div class="perm-meta-box">
                <div class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fas fa-font"></i>
                    <span>Display Name</span>
                </div>
                <div class="font-semibold text-ink text-sm mt-1">{{ $permLabel }}</div>
            </div>

            <div class="perm-meta-box">
                <div class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fas fa-code"></i>
                    <span>Permission Key</span>
                </div>
                <div class="mt-1">
                    <span class="perm-code-badge">
                        <i class="fas fa-key"></i>
                        <span>{{ $permSlug }}</span>
                    </span>
                </div>
            </div>

            <div class="perm-meta-box">
                <div class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Created Date</span>
                </div>
                <div class="font-semibold text-ink text-sm mt-1">
                    {{ $permission->created_at?->format('F d, Y') ?? '-' }}
                </div>
            </div>
        </div>
    </div>

    <div class="perm-card">
        <div class="perm-head">
            <h2 class="text-base font-bold text-ink flex items-center gap-2 m-0">
                <i class="fas fa-user-shield text-brand-600"></i>
                <span>Assigned Roles ({{ $assignedRoles->count() }})</span>
            </h2>
        </div>

        @if ($assignedRoles->count() > 0)
            <div class="perm-roles-grid">
                @foreach ($assignedRoles as $assignedRole)
                    <div class="perm-role-item">
                        <div class="perm-role-left">
                            <span class="perm-icon-box">
                                <i class="fas fa-user-tag"></i>
                            </span>
                            <div>
                                <div class="font-semibold text-ink text-sm">{{ $assignedRole->name }}</div>
                                <div class="text-xs text-emerald-700 flex items-center gap-1 mt-0.5">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Has Permission</span>
                                </div>
                            </div>
                        </div>

                        @if (\Illuminate\Support\Facades\Route::has('roles.show'))
                            <a href="{{ route('roles.show', $assignedRole) }}" class="btn-secondary" style="text-decoration:none;">
                                <i class="fas fa-eye"></i>
                                <span>View Role</span>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-6 text-slate-500 flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                <span>No roles are assigned to this permission yet.</span>
            </div>
        @endif
    </div>
@endsection