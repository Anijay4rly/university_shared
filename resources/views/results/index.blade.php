@extends('layouts.app')

@php
    $title = 'Results | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Results</h1>
                <p class="section-subtitle">Manage student academic results and grades.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('results.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-[#6b7280]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by course code, title, or student..."
                        class="block w-full pl-10 pr-3 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                </form>
                <a href="{{ route('results.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors shadow-sm shadow-[#2563eb]/20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Add Result
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-[#f0fdf4] border border-[#86efac] rounded-xl text-[#166534] text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="stat-card mb-6 overflow-hidden shadow-sm border border-[#e5e7eb]">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e5e7eb]">
                <thead class="bg-[#f9fafb]">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">#</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Student</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Course Code</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Course Title</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Semester</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Session</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Score</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Grade</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-[#e5e7eb]">
                    @forelse ($results as $result)
                        <tr class="hover:bg-[#f9fafb] transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->student->student_id ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#111827]">{{ $result->course_code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->course_title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->semester }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->session }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#111827]">{{ $result->score }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#10b981]/10 text-[#10b981] border border-[#10b981]/20">
                                    {{ $result->grade }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('results.show', $result) }}" class="px-3 py-1.5 text-[#2563eb] bg-[#eff6ff] rounded-lg text-xs font-medium hover:bg-[#dbeafe] hover:text-[#1d4ed8] transition-colors whitespace-nowrap">
                                        View
                                    </a>
                                    <a href="{{ route('results.edit', $result) }}" class="px-3 py-1.5 text-[#d97706] bg-[#fef3c7] rounded-lg text-xs font-medium hover:bg-[#fcd34d] hover:text-[#b45309] transition-colors whitespace-nowrap">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('results.destroy', $result) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this result?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-[#f53003] bg-[#fef2f2] rounded-lg text-xs font-medium hover:bg-[#fecaca] hover:text-[#991b1b] transition-colors whitespace-nowrap">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-[#6b7280]">
                                <svg class="mx-auto h-12 w-12 text-[#cbd5e1] mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-sm font-medium">No results found.</p>
                                @if ($search)
                                    <p class="text-xs text-[#6b7280] mt-1">No results match "{{ $search }}".</p>
                                    <a href="{{ route('results.index') }}" class="text-xs text-[#2563eb] hover:text-[#1d4ed8] mt-1 inline-block">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-[#e5e7eb] bg-[#f9fafb]">
            <div class="text-sm text-[#6b7280]">
                Showing <span class="font-medium text-[#111827]">{{ $results->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-[#111827]">{{ $results->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-[#111827]">{{ $results->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $results->links() }}
            </div>
        </div>
    </div>
@endsection
