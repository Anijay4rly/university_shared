@extends('layouts.app')

@php
    $title = 'User Profile | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <h1 class="section-title">User Profile</h1>
        <p class="section-subtitle">View {{ $user->name }}'s account details and assigned roles.</p>
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
            <span>←</span> Back to Users
        </a>
    </div>

    <div class="stat-card max-w-xl mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start gap-6">
            <div class="w-20 h-20 rounded-2xl bg-[#2563eb]/10 text-[#2563eb] flex items-center justify-center font-extrabold text-2xl lg:w-24 lg:h-24 lg:text-3xl flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-[#111827]">{{ $user->name }}</h2>
                <p class="text-[#6b7280] text-sm mt-1">{{ $user->email }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Member since {{ $user->created_at->format('F d, Y') }}</p>
            </div>
        </div>
    </div>

    <div class="stat-card mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-[#111827]">Assigned Roles</h3>
            <a href="{{ route('users.edit', $user) }}" class="text-sm text-[#2563eb] hover:text-[#1d4ed8] font-medium">Edit Roles</a>
        </div>

        @if ($user->roles->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($user->roles as $role)
                    <div class="p-4 bg-[#f59e0b]/5 border border-[#f59e0b]/20 rounded-xl">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-8 h-8 rounded-lg bg-[#f59e0b]/10 text-[#f59e0b] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-[#f59e0b]">{{ $role->name }}</span>
                        </div>
                        <p class="text-xs text-[#6b7280]">Role assigned</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                <p class="text-[#6b7280] text-sm">No roles assigned.</p>
            </div>
        @endif
    </div>

    <div class="stat-card">
        <h3 class="text-lg font-bold text-[#111827] mb-4">Account Actions</h3>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('users.edit', $user) }}" class="flex-1 px-5 py-3 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-xl text-center hover:bg-[#f9fafb] transition-colors">
                Edit User
            </a>
            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user? This cannot be undone.')" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-5 py-3 border border-[#fecaca] text-[#f53003] text-sm font-medium rounded-xl hover:bg-[#fef2f2] transition-colors text-center">
                    Delete User
                </button>
            </form>
        </div>
    </div>
@endsection
