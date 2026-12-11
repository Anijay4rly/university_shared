@extends('layouts.app')

@php
    $title = 'Semesters | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Semesters</h1>
                <p class="text-slate-500 mt-1">Manage academic terms within each academic year.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('semesters.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by semester..."
                        class="form-input pl-10">
                </form>
                <form method="GET" action="{{ route('semesters.index') }}" class="relative flex-1 lg:w-72 ml-3 lg:ml-0">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v2c0 5.523 3.96 10.195 9.29 11.554a1 1 0 001.42 0C13.04 15.195 17 10.523 17 5V3M3 3h12m-5 6a2 2 0 11-4 0 2 2 0 014 0zM7 9h10M7 9V3m10 6v6" /></svg>
                    </div>
                    <select name="academic_year_id" class="form-input pl-10">
                        <option value="">All Academic Years</option>
                        @foreach ($years as $year)
                            <option value="{{ $year->id }}" {{ ($academicYear ?? null) == $year->id ? 'selected' : '' }}>
                                {{ $year->year }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('semesters.create') }}" class="flex-1 lg:flex-none inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Create Semester
                </a>
            </div>
        </div>
    </div>

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">#</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Academic Year</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Semester</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Type</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Start Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">End Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @php
                        $grouped = $semesters->groupBy('academicYear.year');
                        $counter = 1;
                    @endphp
                    @foreach ($grouped as $yearName => $yearSemesters)
                        <tr class="bg-brand-50/40">
                            <td colspan="8" class="px-6 py-4">
                                <span class="text-xs font-semibold text-brand-700 uppercase tracking-wide">{{ $yearName }}</span>
                                @php $activeInYear = $yearSemesters->firstWhere('is_active'); @endphp
                                @if ($activeInYear)
                                    <span class="ml-3 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-brand-50 text-brand-700 border border-brand-100">
                                        Active: {{ $activeInYear->name }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @foreach ($yearSemesters as $semester)
                            <tr class="hover:bg-slate-50 transition-colors group {{ $semester->is_active ? 'ring-1 ring-brand-200 bg-brand-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">{{ $counter++ }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 uppercase">{{ $semester->academicYear->year }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $semester->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 uppercase font-medium">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        {{ $semester->semester_type === 'first' ? 'bg-brand-50 text-brand-700 border border-brand-100' : '' }}
                                        {{ $semester->semester_type === 'second' ? 'bg-amber-50 text-amber-700 border border-amber-100' : '' }}
                                        {{ $semester->semester_type === 'summer' ? 'bg-violet-50 text-violet-700 border border-violet-100' : '' }}">
                                        {{ ucfirst($semester->semester_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $semester->start_date->format('M j, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $semester->end_date->format('M j, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $semester->is_active ? 'bg-brand-50 text-brand-700 border border-brand-100' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                        {{ $semester->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('semesters.show', $semester) }}" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">
                                            View
                                        </a>
                                        <a href="{{ route('semesters.edit', $semester) }}" class="px-3 py-1.5 text-amber-600 bg-amber-50 rounded-lg text-xs font-medium hover:bg-amber-100 hover:text-amber-700 transition-colors whitespace-nowrap">
                                            Edit
                                        </a>
                                        @if (!$semester->is_active)
                                            <form method="POST" action="{{ route('semesters.destroy', $semester) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this semester?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 rounded-lg text-xs font-medium hover:bg-red-100 hover:text-red-700 transition-colors whitespace-nowrap">
                                                    Delete
                                                </button>
                                            </form>
                                        @else
                                            <button class="px-3 py-1.5 text-slate-400 bg-slate-100 rounded-lg text-xs font-medium cursor-not-allowed whitespace-nowrap" title="Deactivate before deleting">
                                                Delete
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-sm font-medium text-ink">No semesters found.</p>
                                @if ($search)
                                    <p class="text-xs text-slate-500 mt-1">No semesters match "{{ $search }}".</p>
                                    <a href="{{ route('semesters.index') }}" class="text-xs text-brand-600 hover:text-brand-700 mt-1 inline-block">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $semesters->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $semesters->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $semesters->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $semesters->links() }}
            </div>
        </div>
    </div>
@endsection
