@extends('layouts.app')

@php
    $title = 'Programme {{ $programme->name }} | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">{{ $programme->name }}</h1>
                <p class="section-subtitle">View programme details and related departments/courses.</p>
            </div>
            <a href="{{ route('programmes.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Programmes
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white flex items-center justify-center font-bold text-xl shadow-lg shadow-brand-600/30">
                    {{ strtoupper(substr($programme->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-ink">{{ $programme->name }}</h2>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Code: <span class="text-ink">{{ $programme->code }}</span></p>
                    @if ($programme->description)
                        <p class="text-sm text-slate-500">{{ $programme->description }}</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-4 rounded-xl bg-brand-50 border border-brand-100">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">Departments</p>
                    <p class="text-2xl font-bold text-ink">{{ $programme->departments_count }}</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider mb-1">Courses</p>
                    <p class="text-2xl font-bold text-ink">{{ $programme->courses_count }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Created</p>
                    <p class="text-sm text-slate-600">{{ $programme->created_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>

        @if ($programme->departments->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
                <h3 class="text-lg font-bold text-ink mb-5">Departments</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($programme->departments as $department)
                        <div class="p-4 rounded-xl bg-brand-50 border border-brand-100 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-brand-100 flex items-center justify-center text-brand-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $department->name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($programme->courses->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
                <h3 class="text-lg font-bold text-ink mb-5">Courses</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Course Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Code</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Credit</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach ($programme->courses as $course)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-ink">{{ $course->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 uppercase font-medium">{{ $course->code }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $course->credit }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-lg font-bold text-ink mb-5">Programme Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('programmes.edit', $programme) }}" class="flex items-center justify-center gap-2 px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    Edit Programme
                </a>
                <form method="POST" action="{{ route('programmes.destroy', $programme) }}" onsubmit="return confirm('Are you sure you want to delete this programme? This cannot be undone.')" class="flex flex-col items-center justify-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-3 border border-red-200 text-red-600 font-medium rounded-xl text-sm hover:bg-red-50 hover:text-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Programme
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
