@extends('layouts.app')

@php
    $title = 'Applications | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Applications</h1>
                <p class="section-subtitle">Review and manage student admission applications.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('applications.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-[#6b7280]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, email, or application number..."
                        class="block w-full pl-10 pr-3 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                </form>

                <select name="status" id="statusFilter" onchange="this.form.submit()"
                    class="px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="under_review" {{ $status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="accepted" {{ $status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <input type="hidden" name="search" value="{{ $search ?? '' }}">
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
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">App #</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Applicant</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Course</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Level</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-[#e5e7eb]">
                    @forelse ($applications as $application)
                        <tr class="hover:bg-[#f9fafb] transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#111827]">{{ $application->application_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#2563eb]/10 text-[#2563eb] flex items-center justify-center text-xs font-bold">
                                        {{ strtoupper(substr($application->first_name, 0, 1)) }}{{ strtoupper(substr($application->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-[#111827]">{{ $application->first_name }} {{ $application->last_name }}</div>
                                        <div class="text-xs text-[#6b7280]">{{ $application->phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $application->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $application->course_applied }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $application->level_applied }} Level</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $application->status_color }}">
                                    {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('applications.show', $application) }}" class="px-3 py-1.5 text-[#2563eb] bg-[#eff6ff] rounded-lg text-xs font-medium hover:bg-[#dbeafe] hover:text-[#1d4ed8] transition-colors whitespace-nowrap">
                                        View
                                    </a>
                                    <form method="POST" action="{{ route('applications.destroy', $application) }}" style="display:inline;" onsubmit="return confirm('Delete this application?')">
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
                            <td colspan="7" class="px-6 py-12 text-center text-[#6b7280]">
                                <svg class="mx-auto h-12 w-12 text-[#cbd5e1] mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-sm font-medium">No applications found.</p>
                                @if ($search || $status)
                                    <a href="{{ route('applications.index') }}" class="text-xs text-[#2563eb] hover:text-[#1d4ed8] mt-1 inline-block">Clear filters</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-[#e5e7eb] bg-[#f9fafb]">
            <div class="text-sm text-[#6b7280]">
                Showing <span class="font-medium text-[#111827]">{{ $applications->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-[#111827]">{{ $applications->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-[#111827]">{{ $applications->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $applications->links() }}
            </div>
        </div>
    </div>
@endsection
