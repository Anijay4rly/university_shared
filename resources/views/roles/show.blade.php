@extends('layouts.app')

@php
    $title = 'Role Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Role Details</h1>
                <p class="text-slate-500 mt-1">Permissions assigned to {{ $role->name }}.</p>
            </div>
            <a href="{{ route('roles.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-200 text-ink text-sm font-medium rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                <span>←</span> Back to Roles
            </a>
        </div>
    </div>

    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white flex items-center justify-center font-bold text-xl shadow-lg shadow-brand-600/30">
                    {{ strtoupper(substr($role->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-ink">{{ $role->name }}</h2>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Slug: <span class="text-ink">{{ $role->slug }}</span></p>
                    @if ($role->description)
                        <p class="text-sm text-slate-500">{{ $role->description }}</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-4 rounded-xl bg-brand-50 border border-brand-100">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">Users</p>
                    <p class="text-2xl font-bold text-ink">{{ $role->users->count() }}</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider mb-1">Permissions</p>
                    <p class="text-2xl font-bold text-ink">{{ $role->permissions->count() }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Created</p>
                    <p class="text-sm text-slate-600">{{ $role->created_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-ink">Assigned Permissions</h3>
                <a href="{{ route('roles.edit', $role) }}" class="text-sm text-brand-600 font-medium hover:text-brand-700 transition-colors">
                    Edit Permissions
                </a>
            </div>

            @if ($role->permissions->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($role->permissions as $permission)
                        <div class="p-4 rounded-xl bg-brand-50 border border-brand-100 flex items-center gap-3 group hover:border-brand-300 transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-brand-100 flex items-center justify-center text-brand-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $permission->name }}</p>
                                <p class="text-xs text-brand-600 font-medium">{{ $permission->slug }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-10 text-center rounded-xl bg-slate-50 border border-slate-200">
                    <svg class="mx-auto h-8 w-8 text-slate-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    <p class="text-sm text-slate-500">No permissions assigned.</p>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-lg font-bold text-ink mb-5">Role Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('roles.edit', $role) }}" class="flex items-center justify-center gap-2 px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    Edit Role
                </a>
                <form method="POST" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('Are you sure you want to delete this role? This cannot be undone.')" class="flex flex-col items-center justify-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-3 border border-red-200 text-red-600 font-medium rounded-xl text-sm hover:bg-red-50 hover:text-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Role
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
