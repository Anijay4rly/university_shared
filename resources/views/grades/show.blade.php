@extends('layouts.app')

@php
    $title = 'Grade {{ $grade->grade }} | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Grade {{ $grade->grade }}</h1>
                <p class="section-subtitle">View grade details and point range.</p>
            </div>
            <a href="{{ route('grades.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Grades
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Grade</h3>
                <p class="text-2xl font-bold text-ink uppercase">{{ $grade->grade }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Minimum Points</h3>
                <p class="text-2xl font-bold text-ink">{{ $grade->minimum_points }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Maximum Points</h3>
                <p class="text-2xl font-bold text-ink">{{ $grade->maximum_points }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Point Range</h3>
                <p class="text-2xl font-bold text-ink">{{ $grade->minimum_points }} - {{ $grade->maximum_points }}</p>
            </div>

            <div class="col-span-full flex items-center justify-between p-4 border-t border-slate-200 bg-white">
                <div>
                    <p class="text-sm text-slate-500">Created</p>
                    <p class="text-sm font-medium text-ink">{{ $grade->created_at->format('M j, Y g:i A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Last Updated</p>
                    <p class="text-sm font-medium text-ink">{{ $grade->updated_at->format('M j, Y g:i A') }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-slate-200 bg-slate-50 flex justify-end gap-2">
            <a href="{{ route('grades.edit', $grade) }}" class="btn-secondary px-6">Edit</a>
            <a href="{{ route('grades.index') }}" class="btn-primary px-8">Back to List</a>
        </div>
    </div>
@endsection
