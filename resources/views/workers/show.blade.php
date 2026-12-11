@extends('layouts.app')

@php
    $title = 'Worker Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Worker Details</h1>
                <p class="section-subtitle">View {{ $worker->employee_id }}'s employment record.</p>
            </div>
            <a href="{{ route('workers.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Workers
            </a>
        </div>
    </div>

    <div class="stat-card max-w-xl mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start gap-6">
            <div class="w-20 h-20 rounded-2xl bg-[#f59e0b]/10 text-[#f59e0b] flex items-center justify-center font-extrabold text-2xl lg:w-24 lg:h-24 lg:text-3xl flex-shrink-0">
                {{ strtoupper(substr($worker->employee_id, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-[#111827]">{{ $worker->user->name ?? 'N/A' }}</h2>
                <p class="text-[#6b7280] text-sm mt-1">{{ $worker->user->email ?? 'N/A' }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Employee ID: <span class="text-[#111827] font-medium">{{ $worker->employee_id }}</span></p>
                <p class="text-[#6b7280] text-sm mt-2">Department: {{ $worker->department }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Position: {{ $worker->position }}</p>
                @if ($worker->salary)
                    <p class="text-[#6b7280] text-sm mt-2">Salary: {{ $worker->salary }}</p>
                @endif
                @if ($worker->hire_date)
                    <p class="text-[#6b7280] text-sm mt-2">Hire Date: {{ $worker->hire_date->format('M d, Y') }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="stat-card">
        <h3 class="text-lg font-bold text-[#111827] mb-4">Worker Actions</h3>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('workers.edit', $worker) }}" class="flex-1 px-5 py-3 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-xl text-center hover:bg-[#f9fafb] transition-colors">
                Edit Worker
            </a>
            <form method="POST" action="{{ route('workers.destroy', $worker) }}" onsubmit="return confirm('Are you sure you want to delete this worker? This cannot be undone.')" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-5 py-3 border border-[#fecaca] text-[#f53003] text-sm font-medium rounded-xl hover:bg-[#fef2f2] transition-colors text-center">
                    Delete Worker
                </button>
            </form>
        </div>
    </div>
@endsection
