@extends('layouts.app')

@php
    $title = 'Application Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Application Details</h1>
                <p class="section-subtitle">Review application #{{ $application->application_number }}</p>
            </div>
            <a href="{{ route('applications.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Applications
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Left Column: Application Info -->
        <div class="lg:col-span-3 space-y-6">
            <div class="stat-card p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-extrabold text-[#111827]">{{ $application->first_name }} {{ $application->last_name }}</h2>
                        <p class="text-[#6b7280] text-sm">{{ $application->email }} · {{ $application->phone }}</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border {{ $application->status_color }}">
                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                        <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Application Number</div>
                        <div class="text-sm font-medium text-[#111827]">{{ $application->application_number }}</div>
                    </div>
                    <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                        <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Course Applied</div>
                        <div class="text-sm font-medium text-[#111827]">{{ $application->course_applied }}</div>
                    </div>
                    <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                        <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Level Applied</div>
                        <div class="text-sm font-medium text-[#111827]">{{ $application->level_applied }} Level</div>
                    </div>

                    <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                        <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Date of Birth</div>
                        <div class="text-sm font-medium text-[#111827]">{{ $application->date_of_birth->format('M d, Y') }}</div>
                    </div>
                    <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                        <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Gender</div>
                        <div class="text-sm font-medium text-[#111827]">{{ $application->gender }}</div>
                    </div>
                    <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                        <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Applied At</div>
                        <div class="text-sm font-medium text-[#111827]">{{ $application->created_at->format('M d, Y h:i A') }}</div>
                    </div>
                </div>

                <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                    <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Address</div>
                    <div class="text-sm text-[#6b7280]">{{ $application->address }}</div>
                </div>

                @if ($application->previous_school || $application->previous_grade)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if ($application->previous_school)
                            <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                                <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Previous School</div>
                                <div class="text-sm font-medium text-[#111827]">{{ $application->previous_school }}</div>
                            </div>
                        @endif
                        @if ($application->previous_grade)
                            <div class="p-4 bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                                <div class="text-xs font-semibold text-[#6b7280] uppercase tracking-wider mb-2">Previous Grade</div>
                                <div class="text-sm font-medium text-[#111827]">{{ $application->previous_grade }}</div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Admin Status Update Form -->
            <div class="stat-card p-6">
                <h3 class="text-lg font-bold text-[#111827] mb-4">Update Application Status</h3>
                <form method="POST" action="{{ route('applications.status', $application) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-[#111827] mb-2">New Status</label>
                        <select name="status" class="w-full px-4 py-3 border border-[#e5e7eb] rounded-xl text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                            <option value="pending" {{ old('status', $application->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="under_review" {{ old('status', $application->status) == 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="accepted" {{ old('status', $application->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ old('status', $application->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#111827] mb-2">Admin Notes</label>
                        <textarea name="admin_notes" rows="3"
                            class="w-full px-4 py-3 border border-[#e5e7eb] rounded-xl text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                        @error('admin_notes')
                            <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-5 py-3 bg-[#2563eb] text-white text-sm font-medium rounded-xl hover:bg-[#1d4ed8] transition-colors">
                        Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Quick Actions -->
        <div class="lg:col-span-1 space-y-6">
            <div class="stat-card p-6">
                <h3 class="text-lg font-bold text-[#111827] mb-4">Application Actions</h3>
                <div class="space-y-3">
                    <form method="POST" action="{{ route('applications.destroy', $application) }}" onsubmit="return confirm('Are you sure you want to delete this application?')" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 border border-[#fecaca] text-[#f53003] text-sm font-medium rounded-xl hover:bg-[#fef2f2] transition-colors text-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Delete Application
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-[#f9fafb] p-6 rounded-xl border border-[#e5e7eb]">
                <h3 class="text-lg font-bold text-[#111827] mb-4">Quick Stats</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#6b7280]">Application Fee</span>
                        <span class="text-sm font-medium text-[#111827]">$25.00</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#6b7280]">Processing Time</span>
                        <span class="text-sm font-medium text-[#111827]">7-10 business days</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#6b7280]">Decision By</span>
                        <span class="text-sm font-medium text-[#111827]">{{ \Carbon\Carbon::parse($application->created_at)->addDays(10)->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
