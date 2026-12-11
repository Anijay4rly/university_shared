@extends('layouts.app')

@php
    $title = 'User Profile | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">User Profile</h1>
                <p class="section-subtitle">View {{ $user->name }}'s account details and assigned roles.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('users.edit', $user) }}" class="btn-secondary">
                    <i class="fas fa-edit"></i>
                    <span>Edit User</span>
                </a>
                <a href="{{ route('users.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to list</span>
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 rounded-xl flex items-center gap-2 text-sm">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 rounded-xl flex items-center gap-2 text-sm text-red-700" style="border:1px solid #fecaca;">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="stat-card form-card">
        <div class="form-grid">
            <div class="form-group">
                <span class="form-label">Full Name</span>
                <div class="text-sm font-medium text-ink">{{ $user->name }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Email Address</span>
                <div class="text-sm text-slate-700">{{ $user->email }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Account Type</span>
                <div class="text-sm">
                    @if ($user->student)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-50 text-brand-700 border border-brand-100">
                            <i class="fas fa-user-graduate"></i>
                            <span>Student</span>
                        </span>
                    @elseif ($user->worker)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-violet-50 text-violet-700 border border-violet-100">
                            <i class="fas fa-user-tie"></i>
                            <span>Worker</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                            <i class="fas fa-user-shield"></i>
                            <span>Staff</span>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Assigned Roles</span>
                <div class="text-sm">
                    @if ($user->roles->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($user->roles as $role)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                    <i class="fas fa-tag"></i>
                                    <span>{{ $role->name }}</span>
                                </span>
                            @endforeach
                        </div>
                    @else
                        <span class="text-xs text-slate-400 italic">No roles assigned</span>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Created At</span>
                <div class="text-sm text-slate-700">{{ optional($user->created_at)->format('M d, Y') ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Last Updated</span>
                <div class="text-sm text-slate-700">{{ optional($user->updated_at)->format('M d, Y') ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                <span>Back to list</span>
            </a>
            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 text-red-600 rounded-lg text-xs font-medium action-delete">
                    <i class="fas fa-trash-alt"></i>
                    <span>Delete User</span>
                </button>
            </form>
        </div>
    </div>
@endsection