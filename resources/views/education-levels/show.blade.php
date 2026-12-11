@extends('layouts.app')

@php
    $title = '{{ $educationLevel->name }} | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">{{ $educationLevel->name }}</h1>
                <p class="section-subtitle">View education level details and bound grades.</p>
            </div>
            <a href="{{ route('education-levels.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Levels
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Name</h3>
                <p class="text-2xl font-bold text-ink uppercase">{{ $educationLevel->name }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Code</h3>
                <p class="text-2xl font-bold text-ink uppercase">{{ $educationLevel->code }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Level</h3>
                <p class="text-2xl font-bold text-ink">{{ $educationLevel->level }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Description</h3>
                <p class="text-sm text-slate-600">{{ $educationLevel->description ?? '—' }}</p>
            </div>

            <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Bound Grades</h3>
                <p class="text-2xl font-bold text-ink">{{ $educationLevel->grades->count() }}</p>
            </div>

            <div class="col-span-full flex items-center justify-between p-4 border-t border-slate-200 bg-white">
                <div>
                    <p class="text-sm text-slate-500">Created</p>
                    <p class="text-sm font-medium text-ink">{{ $educationLevel->created_at->format('M j, Y g:i A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Last Updated</p>
                    <p class="text-sm font-medium text-ink">{{ $educationLevel->updated_at->format('M j, Y g:i A') }}</p>
                </div>
            </div>
        </div>

        @if ($educationLevel->grades->isNotEmpty())
            <div class="mt-6 border-t border-slate-200">
                <div class="p-6 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Bound Grades</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Grade</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Min Points</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Max Points</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach ($educationLevel->grades as $grade)
                                <tr class="hover:bg-slate-50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink uppercase">{{ $grade->grade }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $grade->minimum_points }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $grade->maximum_points }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('grades.edit', $grade) }}" class="px-3 py-1.5 text-amber-600 bg-amber-50 rounded-lg text-xs font-medium hover:bg-amber-100 hover:text-amber-700 transition-colors whitespace-nowrap">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="mt-6 p-6 border-t border-slate-200 bg-slate-50 flex justify-end gap-2">
            <a href="{{ route('education-levels.edit', $educationLevel) }}" class="btn-secondary px-6">Edit</a>
            <a href="{{ route('education-levels.index') }}" class="btn-primary px-8">Back to List</a>
        </div>
    </div>
@endsection
