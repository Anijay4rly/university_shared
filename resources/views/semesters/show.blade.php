@extends('layouts.app')

@php
    $title = 'Semester {{ $semester->name }} | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">{{ $semester->name }}</h1>
                <p class="text-slate-500 mt-1">View semester details and status.</p>
            </div>
            <a href="{{ route('semesters.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-200 text-ink text-sm font-medium rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                <span>←</span> Back to Semesters
            </a>
        </div>
    </div>

    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white flex items-center justify-center font-bold text-xl shadow-lg shadow-brand-600/30">
                    {{ strtoupper(substr($semester->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-ink">{{ $semester->name }}</h2>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Academic Year: 
                        <span class="font-medium text-ink">{{ $semester->academicYear->year }}</span>
                    </p>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Status: 
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $semester->is_active ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $semester->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </p>
                    <p class="text-sm text-slate-500 mt-1">{{ $semester->start_date->format('F d, Y') }} — {{ $semester->end_date->format('F d, Y') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-4 rounded-xl bg-brand-50 border border-brand-100">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">Type</p>
                    <p class="text-2xl font-bold text-ink capitalize">{{ $semester->semester_type }}</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider mb-1">Code</p>
                    <p class="text-2xl font-bold text-ink">{{ $semester->code ?? '—' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Duration</p>
                    <p class="text-xl font-bold text-ink">
                        {{ $semester->start_date->diffInDays($semester->end_date) }} days
                    </p>
                </div>
                @if ($semester->description)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 md:col-span-2">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Description</p>
                        <p class="text-sm text-slate-600">{{ $semester->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-lg font-bold text-ink mb-5">Semester Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('semesters.edit', $semester) }}" class="flex items-center justify-center gap-2 px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    Edit Semester
                </a>
                @if (!$semester->is_active)
                    <form method="POST" action="{{ route('semesters.destroy', $semester) }}" onsubmit="return confirm('Are you sure you want to delete this semester? This cannot be undone.')" class="flex flex-col items-center justify-center gap-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-5 py-3 border border-red-200 text-red-600 font-medium rounded-xl text-sm hover:bg-red-50 hover:text-red-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            Delete Semester
                        </button>
                    </form>
                @else
                    <button class="w-full px-5 py-3 border border-slate-200 text-slate-400 font-medium rounded-xl text-sm hover:bg-slate-50 cursor-not-allowed transition-colors" title="Deactivate before deleting">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Semester
                    </button>
                @endif
            </div>
        </div>
    </div>
@endsection
