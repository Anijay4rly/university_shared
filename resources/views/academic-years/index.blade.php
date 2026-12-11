@extends('layouts.app')

@php
    $title = 'Academic Years | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Academic Years</h1>
                <p class="text-slate-500 mt-1">Manage academic sessions and calendars.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('academic-years.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by year..."
                        class="form-input pl-10">
                </form>
                <a href="{{ route('academic-years.create') }}" class="flex-1 lg:flex-none inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Create Academic Year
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
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Year</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Start Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">End Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($years as $year)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink uppercase">{{ $year->year }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $year->start_date->format('M j, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $year->end_date->format('M j, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $year->is_active ? 'bg-brand-50 text-brand-700 border border-brand-100' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                    {{ $year->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('academic-years.show', $year) }}" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">
                                        View
                                    </a>
                                    <a href="{{ route('academic-years.edit', $year) }}" class="px-3 py-1.5 text-amber-600 bg-amber-50 rounded-lg text-xs font-medium hover:bg-amber-100 hover:text-amber-700 transition-colors whitespace-nowrap">
                                        Edit
                                    </a>
                                    @if ($year->is_active)
                                        <form method="POST" action="{{ route('academic-years.activate', $year) }}" style="display:inline;" onsubmit="return confirm('Deactivate this academic year?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 text-slate-600 bg-slate-100 rounded-lg text-xs font-medium hover:bg-slate-200 transition-colors whitespace-nowrap">
                                                Deactivate
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('academic-years.activate', $year) }}" style="display:inline;" onsubmit="return confirm('Activate this academic year?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">
                                                Activate
                                            </button>
                                        </form>
                                    @endif
                                    @if (!$year->is_active)
                                        <form method="POST" action="{{ route('academic-years.destroy', $year) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this academic year?')">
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
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-sm font-medium text-ink">No academic years found.</p>
                                @if ($search)
                                    <p class="text-xs text-slate-500 mt-1">No academic years match "{{ $search }}".</p>
                                    <a href="{{ route('academic-years.index') }}" class="text-xs text-brand-600 hover:text-brand-700 mt-1 inline-block">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $years->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $years->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $years->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $years->links() }}
            </div>
        </div>
    </div>
@endsection
