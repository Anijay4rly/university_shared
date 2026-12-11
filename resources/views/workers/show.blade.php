@extends('layouts.app')

@php
    $title = 'Worker Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Worker Details</h1>
                <p class="section-subtitle">View {{ $worker->employee_id }}'s employment record.</p>
            </div>
            <a href="{{ route('workers.index') }}" class="btn-secondary">
                <span>←</span> Back to Workers
            </a>
        </div>
    </div>

    <div class="max-w-4xl">
        <div class="card-section mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-amber-500/30">
                    {{ strtoupper(substr($worker->employee_id, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-ink">{{ $worker->user->name ?? 'N/A' }}</h2>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Employee ID: <span class="text-ink font-medium">{{ $worker->employee_id }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Email: <span class="text-ink">{{ $worker->user->email ?? 'N/A' }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Department: <span class="text-ink">{{ $worker->department }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Position: <span class="text-ink">{{ $worker->position }}</span></p>
                    @if ($worker->salary)
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Salary: <span class="text-ink font-medium">{{ $worker->salary }}</span></p>
                    @endif
                    @if ($worker->hire_date)
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Hire Date: <span class="text-ink">{{ $worker->hire_date->format('F d, Y') }}</span></p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider mb-1">Department</p>
                    <p class="text-sm text-amber-700 font-medium">{{ $worker->department }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Position</p>
                    <p class="text-sm text-slate-600">{{ $worker->position }}</p>
                </div>
                <div class="p-4 rounded-xl bg-brand-50 border border-brand-100">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">Hire Date</p>
                    <p class="text-sm text-brand-700 font-medium">{{ $worker->hire_date ? $worker->hire_date->format('F d, Y') : 'N/A' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                    <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider mb-1">Salary</p>
                    <p class="text-sm text-emerald-700 font-medium">{{ $worker->salary ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="card-section">
            <h3 class="text-lg font-bold text-ink mb-5">Worker Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('workers.edit', $worker) }}" class="flex items-center justify-center gap-2 px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    Edit Worker
                </a>
                <form method="POST" action="{{ route('workers.destroy', $worker) }}" onsubmit="return confirm('Are you sure you want to delete this worker? This cannot be undone.')" class="flex flex-col items-center justify-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-3 border border-red-200 text-red-600 font-medium rounded-xl text-sm hover:bg-red-50 hover:text-red-700 transition-colors text-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Worker
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
