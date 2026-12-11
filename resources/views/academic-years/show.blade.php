@extends('layouts.app')

@php
    $title = 'Academic Year {{ $year->year }} | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">{{ $year->year }}</h1>
                <p class="section-subtitle">View academic year details and status.</p>
            </div>
            <a href="{{ route('academic-years.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Academic Years
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Year</h3>
                <p class="text-2xl font-bold text-ink uppercase">{{ $year->year }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Start Date</h3>
                <p class="text-xl font-bold text-ink">{{ $year->start_date->format('F j, Y') }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">End Date</h3>
                <p class="text-xl font-bold text-ink">{{ $year->end_date->format('F j, Y') }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Status</h3>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                    {{ $year->is_active ? 'bg-brand-50 text-brand-700 border border-brand-100' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                    {{ $year->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <div class="col-span-full flex items-center justify-between p-4 border-t border-slate-200 bg-white">
                <div>
                    <p class="text-sm text-slate-500">Created</p>
                    <p class="text-sm font-medium text-ink">{{ $year->created_at->format('M j, Y g:i A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Last Updated</p>
                    <p class="text-sm font-medium text-ink">{{ $year->updated_at->format('M j, Y g:i A') }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-slate-200 bg-slate-50 flex justify-end gap-2">
            <a href="{{ route('academic-years.edit', $year) }}" class="btn-secondary px-6">Edit</a>
            <a href="{{ route('academic-years.index') }}" class="btn-primary px-8">Back to List</a>
        </div>
    </div>
@endsection
