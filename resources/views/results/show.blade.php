@extends('layouts.app')

@php
    $title = 'Result Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Result Details</h1>
                <p class="section-subtitle">View academic result for {{ $result->course_code }}.</p>
            </div>
            <a href="{{ route('results.index') }}" class="btn-secondary">
                <span>←</span> Back to Results
            </a>
        </div>
    </div>

    <div class="max-w-4xl">
        <div class="card-section mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-emerald-500/30">
                    {{ strtoupper(substr($result->course_code, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-ink">{{ $result->course_title }}</h2>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Course Code: <span class="text-ink font-medium">{{ $result->course_code }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Student: <span class="text-ink">{{ $result->student->student_id ?? 'N/A' }} - {{ $result->student->user->name ?? 'N/A' }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Semester: <span class="text-ink font-medium">{{ optional($result->semester)->name ?? $result->semester }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Session: <span class="text-ink">{{ $result->session }}</span></p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                    <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider mb-1">Score</p>
                    <p class="text-2xl font-bold text-ink">{{ $result->score }}</p>
                </div>
                <div class="p-4 rounded-xl bg-brand-50 border border-brand-100">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">Grade</p>
                    <p class="text-2xl font-bold text-ink">{{ $result->grade }}</p>
                </div>
                <div class="p-4 rounded-xl 
                    {{ $result->status === 'passed' ? 'bg-emerald-50 border-emerald-100' : 'bg-red-50 border-red-100' }}
                ">
                    <p class="text-xs font-semibold 
                        {{ $result->status === 'passed' ? 'text-emerald-600' : 'text-red-600' }} 
                        uppercase tracking-wider mb-1">Status</p>
                    <p class="text-sm 
                        {{ $result->status === 'passed' ? 'text-emerald-700' : 'text-red-700' }} 
                        font-medium">{{ ucfirst($result->status) }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Recorded</p>
                    <p class="text-sm text-slate-600">{{ $result->created_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>

        <div class="card-section">
            <h3 class="text-lg font-bold text-ink mb-5">Result Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('results.edit', $result) }}" class="flex items-center justify-center gap-2 px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    Edit Result
                </a>
                <form method="POST" action="{{ route('results.destroy', $result) }}" onsubmit="return confirm('Are you sure you want to delete this result? This cannot be undone.')" class="flex flex-col items-center justify-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-3 border border-red-200 text-red-600 font-medium rounded-xl text-sm hover:bg-red-50 hover:text-red-700 transition-colors text-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Result
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
