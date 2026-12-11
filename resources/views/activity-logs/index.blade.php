@extends('layouts.app')

@php
    $title = 'All Users Activity Logs | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <style>
        .uc-summary-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        .uc-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px 16px;
            align-items: end;
        }
        .uc-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .uc-table-wrap {
            overflow-x: auto;
        }
        .uc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }
        .uc-table th, .uc-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            white-space: nowrap;
        }
        .uc-table th {
            background: #f8fafc;
            font-weight: 700;
            color: #334155;
        }
        @media (max-width: 1024px) {
            .uc-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .uc-summary-2, .uc-grid-4 { grid-template-columns: 1fr; }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">All Users Activity Logs</h1>
                <p class="section-subtitle">Admin audit view showing every user's login, actions, and logout.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-secondary" style="text-decoration:none;">
                <i class="fas fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
        </div>
    </div>

    <div class="uc-summary-2">
        <div class="stat-card" style="margin-bottom:0;">
            <span class="text-xs text-slate-500 flex items-center gap-1.5">
                <i class="fas fa-users text-brand-600"></i>
                <span>Tracked Users</span>
            </span>
            <strong class="text-xl text-ink mt-1 block">{{ number_format($activeUsersCount) }}</strong>
        </div>

        <div class="stat-card" style="margin-bottom:0;">
            <span class="text-xs text-slate-500 flex items-center gap-1.5">
                <i class="fas fa-list-alt text-emerald-600"></i>
                <span>Total Recorded Activities</span>
            </span>
            <strong class="text-xl text-ink mt-1 block">{{ number_format($totalLogs) }}</strong>
        </div>
    </div>

    <div class="stat-card mb-6">
        <form method="GET" action="{{ route('activity-logs.index') }}" class="uc-grid-4">
            <div class="uc-field">
                <label for="user_id" class="form-label">User</label>
                <select id="user_id" name="user_id" class="form-input">
                    <option value="all" {{ (string) $selectedUserId === 'all' ? 'selected' : '' }}>All Users</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ (string) $selectedUserId === (string) $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="uc-field">
                <label for="module" class="form-label">Module</label>
                <select id="module" name="module" class="form-input">
                    <option value="all" {{ $module === 'all' ? 'selected' : '' }}>All Modules</option>
                    @foreach ($modules as $mod)
                        <option value="{{ $mod }}" {{ $module === $mod ? 'selected' : '' }}>{{ ucfirst($mod) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="uc-field">
                <label for="action" class="form-label">Action</label>
                <select id="action" name="action" class="form-input">
                    <option value="all" {{ $action === 'all' ? 'selected' : '' }}>All Actions</option>
                    @foreach ($actions as $act)
                        <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>{{ ucfirst($act) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="uc-field">
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" value="{{ $search }}"
                       placeholder="User name, activity..." class="form-input">
            </div>

            <div class="flex items-center justify-end gap-2" style="grid-column: 1 / -1;">
                <a href="{{ route('activity-logs.index') }}" class="btn-secondary" style="text-decoration:none;">
                    <i class="fas fa-undo"></i>
                    <span>Reset</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-filter"></i>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>

    <div class="stat-card mb-6">
        <div class="uc-table-wrap">
            <table class="uc-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>What Was Done</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $roleLabel = $log->user?->roles?->pluck('name')->filter()->implode(', ');
                        @endphp
                        <tr>
                            <td>{{ $log->user->name ?? 'System / Guest' }}</td>
                            <td>{{ $roleLabel !== '' ? $roleLabel : '-' }}</td>
                            <td>{{ ucfirst($log->action) }}</td>
                            <td>{{ ucfirst($log->module) }}</td>
                            <td style="white-space:normal;">{{ $log->description }}</td>
                            <td>{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-slate-500">No activity logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
@endsection