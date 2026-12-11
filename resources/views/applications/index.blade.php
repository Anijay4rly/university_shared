@extends('layouts.app')

@php
    $title = 'Applications | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Applications</h1>
                <p class="section-subtitle">Review and manage student admission applications.</p>
            </div>

            <form method="GET" action="{{ route('applications.index') }}" class="flex items-center gap-3 w-full lg:w-auto">
                <div class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search" style="color:#94a3b8;"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, email, or application number..." class="form-input pl-10">
                </div>

                <select name="status" id="statusFilter" onchange="this.form.submit()" class="form-input" style="min-width:140px;">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="under_review" {{ ($status ?? '') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="accepted" {{ ($status ?? '') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ ($status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 rounded-xl flex items-center gap-2 text-sm">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>App #</th>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td class="font-medium text-ink whitespace-nowrap">{{ $application->application_number }}</td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="app-avatar">
                                        {{ strtoupper(substr($application->first_name, 0, 1)) }}{{ strtoupper(substr($application->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-ink">{{ $application->first_name }} {{ $application->last_name }}</div>
                                        <div class="text-xs text-slate-500">{{ $application->phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm text-slate-600 whitespace-nowrap">{{ $application->email }}</td>
                            <td class="text-sm text-slate-600 whitespace-nowrap">{{ $application->course_applied }}</td>
                            <td class="text-sm text-slate-600 whitespace-nowrap">{{ $application->level_applied }} Level</td>
                            <td class="whitespace-nowrap">
                                <span class="app-badge">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('applications.show', $application) }}" class="px-3 py-1.5 text-brand-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <form method="POST" action="{{ route('applications.destroy', $application) }}" style="display:inline;" onsubmit="return confirm('Delete this application?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-red-600 rounded-lg text-xs font-medium">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-slate-400" style="padding:36px 16px;">
                                <i class="fas fa-folder-open" style="font-size:1.5rem !important;display:block;margin-bottom:8px;color:#94a3b8;"></i>
                                <div class="text-sm font-medium text-ink">No applications found.</div>
                                @if (!empty($search) || !empty($status))
                                    <a href="{{ route('applications.index') }}" class="text-xs text-brand-600" style="margin-top:6px;display:inline-flex;">Clear filters</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-slate-50" style="border-top:1px solid #e2e8f0;">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $applications->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $applications->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $applications->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $applications->links() }}
            </div>
        </div>
    </div>
@endsection
