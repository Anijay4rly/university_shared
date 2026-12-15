@extends('layouts.app')

@php
    $title = 'Results | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Results</h1>
                <p class="section-subtitle">Manage student academic results and grades.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('results.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by course code, title, or student..."
                        class="form-input pl-10">
                </form>
                <a href="{{ route('results.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Add Result
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2 rounded-xl">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Fetch results from an integration endpoint -->
    <div class="card-section mb-6">
        <div class="flex items-center gap-3 mb-1">
            <div class="card-icon bg-brand-50 text-brand-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l3-3m0 0l-3-3m3 3H9" /></svg>
            </div>
            <h3 class="text-lg font-bold text-ink">Fetch Results from Endpoint</h3>
        </div>
        @if (($integrations ?? collect())->isEmpty())
            <p class="form-hint">No exam-results integration configured yet. <a href="{{ route('integrations.index') }}" class="text-brand-600 font-medium hover:text-brand-700">Configure one</a> with an endpoint URL, then fetch results here.</p>
        @else
            <p class="form-hint mb-4">Pulls JSON results from the selected integration endpoint and inserts/updates them by student, semester and course code.</p>
            <form method="POST" action="{{ route('results.fetch') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label for="integration_id" class="form-label">Integration Endpoint</label>
                        <select id="integration_id" name="integration_id" required class="form-input">
                            <option value="">Select endpoint</option>
                            @foreach ($integrations as $integration)
                                <option value="{{ $integration->id }}" {{ empty($integration->endpoint_url) ? 'disabled' : '' }}>
                                    {{ $integration->name }} — {{ \App\Models\Integration::TYPES[$integration->type] ?? $integration->type }}{{ empty($integration->endpoint_url) ? ' (no endpoint URL)' : '' }}{{ $integration->is_active ? '' : ' (inactive)' }}
                                </option>
                            @endforeach
                        </select>
                        @error('integration_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="semester_id" class="form-label">Semester</label>
                        <select id="semester_id" name="semester_id" required class="form-input">
                            <option value="">Select semester</option>
                            @foreach (($semesters ?? collect()) as $semester)
                                <option value="{{ $semester->id }}" {{ (int) old('semester_id') === $semester->id ? 'selected' : '' }}>{{ $semester->academicYear?->year }} – {{ $semester->name }} ({{ ucfirst($semester->semester_type) }})</option>
                            @endforeach
                        </select>
                        @error('semester_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="session" class="form-label">Session</label>
                        <input type="text" id="session" name="session" value="{{ old('session', now()->format('Y')) }}" maxlength="50" class="form-input" placeholder="e.g. 2025/2026">
                        @error('session')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary w-full md:w-auto">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l3-3m0 0l-3-3m3 3H9" /></svg>
                        Fetch Results
                    </button>
                </div>
            </form>
        @endif
    </div>

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">#</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Student</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Course Code</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Course Title</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Semester</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Session</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Score</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Grade</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($results as $result)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $result->student->student_id ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $result->course_code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $result->course_title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ optional($result->semester)->name ?? $result->semester }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $result->session }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $result->score }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 border border-emerald-200">
                                    {{ $result->grade }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('results.show', $result) }}" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">
                                        View
                                    </a>
                                    <a href="{{ route('results.edit', $result) }}" class="px-3 py-1.5 text-amber-600 bg-amber-50 rounded-lg text-xs font-medium hover:bg-amber-100 hover:text-amber-700 transition-colors whitespace-nowrap">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('results.destroy', $result) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this result?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 rounded-lg text-xs font-medium hover:bg-red-100 hover:text-red-700 transition-colors whitespace-nowrap">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-sm font-medium text-ink">No results found.</p>
                                @if ($search)
                                    <p class="text-xs text-slate-500 mt-1">No results match "{{ $search }}".</p>
                                    <a href="{{ route('results.index') }}" class="text-xs text-brand-600 hover:text-brand-700 mt-1 inline-block">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $results->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $results->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $results->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $results->links() }}
            </div>
        </div>
    </div>
@endsection
