@extends('layouts.app')

@php
    $title = 'Application Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Application Details</h1>
                <p class="section-subtitle">Review application #{{ $application->application_number }}</p>
            </div>
            <a href="{{ route('applications.index') }}" class="btn-secondary">
                <span>←</span> Back to Applications
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Left Column: Application Info -->
        <div class="lg:col-span-3 space-y-6">
            <div class="card-section">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-extrabold text-ink">{{ $application->first_name }} {{ $application->last_name }}</h2>
                        <p class="text-slate-600 text-sm">{{ $application->email }} · {{ $application->phone }}</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border {{ $application->status_color }}">
                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Application Number</div>
                        <div class="text-sm font-medium text-ink">{{ $application->application_number }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Course Applied</div>
                        <div class="text-sm font-medium text-ink">{{ $application->course_applied }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Level Applied</div>
                        <div class="text-sm font-medium text-ink">{{ $application->level_applied }} Level</div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Date of Birth</div>
                        <div class="text-sm font-medium text-ink">{{ $application->date_of_birth->format('M d, Y') }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Gender</div>
                        <div class="text-sm font-medium text-ink">{{ $application->gender }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Applied At</div>
                        <div class="text-sm font-medium text-ink">{{ $application->created_at->format('M d, Y h:i A') }}</div>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Address</div>
                    <div class="text-sm text-slate-600">{{ $application->address }}</div>
                </div>

                <!-- Uploaded Documents -->
                <div class="card-section">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-ink">Documents</h3>
                    </div>
                    @php
                        $documents = is_array($application->documents) ? $application->documents : [];
                    @endphp
                    @if (count($documents) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($documents as $doc)
                                <div class="flex items-center gap-3 p-3 bg-white border border-slate-200 rounded-xl">
                                    <div class="w-8 h-8 rounded-lg bg-brand-100 flex items-center justify-center text-brand-600 font-bold">
                                        {{ strtoupper(substr($doc['type'] ?? 'doc', 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-medium text-ink truncate">{{ $doc['name'] ?? $doc['type'] }}</div>
                                        <div class="text-xs text-slate-500">{{ $doc['type'] ?? 'Document' }}</div>
                                    </div>
                                    @php
                                        $downloadUrl = route('applications.download-document', ['application' => $application, 'document' => $doc['name'] ?? '']);
                                    @endphp
                                    <a href="{{ $downloadUrl }}" class="text-xs font-medium text-brand-600 hover:text-brand-700 underline hover:underline">
                                        Download
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-slate-400 text-sm">
                            No documents uploaded.
                        </div>
                    @endif
                </div>

                @if ($application->previous_school || $application->previous_grade)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if ($application->previous_school)
                            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Previous School</div>
                                <div class="text-sm font-medium text-ink">{{ $application->previous_school }}</div>
                            </div>
                        @endif
                        @if ($application->previous_grade)
                            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Previous Grade</div>
                                <div class="text-sm font-medium text-ink">{{ $application->previous_grade }}</div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            @if ($student)
                <!-- Student Details (registered) -->
                <div class="card-section">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-bold text-ink">Student Details</h3>
                        <span class="badge badge-emerald">Registered</span>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Student ID</div>
                            <div class="text-sm font-medium text-ink font-mono">{{ $student->student_id }}</div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Course</div>
                            <div class="text-sm font-medium text-ink">{{ $student->course ?? '—' }}</div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Level</div>
                            <div class="text-sm font-medium text-ink">{{ $student->level ?? '—' }}</div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Department</div>
                            <div class="text-sm font-medium text-ink">{{ $student->department ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('applications.student-details', $application) }}" class="btn-primary">View Student Details</a>
                        <a href="{{ route('students.show', $student) }}" class="btn-secondary">View Student Profile</a>
                    </div>
                </div>
            @endif

            <!-- Admin Status Update Form -->
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-4">Update Application Status</h3>
                <form method="POST" action="{{ route('applications.status', $application) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label">New Status</label>
                        <select name="status" class="form-input w-full max-w-md">
                            <option value="pending" {{ old('status', $application->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="under_review" {{ old('status', $application->status) == 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="accepted" {{ old('status', $application->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ old('status', $application->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('status')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Admin Notes</label>
                        <textarea name="admin_notes" rows="3"
                            class="form-input {{ $errors->has('admin_notes') ? 'border-red-400' : '' }}">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                        @error('admin_notes')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-auto">
                        Update Status
                    </button>
                </form>
            </div>
        </div>

            <!-- Right Column: Quick Actions -->
        <div class="lg:col-span-1 space-y-6">
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-4">Application Actions</h3>
                <div class="space-y-3">
                    @if ($student)
                        <a href="{{ route('applications.student-details', $application) }}" class="btn-primary w-full">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                            View Student Details
                        </a>
                        <a href="{{ route('students.show', $student) }}" class="btn-secondary w-full">View Student Profile</a>
                    @elseif ($application->status === 'accepted' && $isStaff)
                        <a href="{{ route('applications.student-registration', $application) }}" class="btn-primary w-full">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                            Register as Student
                        </a>
                    @elseif ($application->status === 'accepted')
                        <p class="text-xs text-slate-400 text-center py-2">An admissions officer will register this applicant as a student.</p>
                    @else
                        <p class="text-xs text-slate-400 text-center py-2">Accept the application to enable registration as a student.</p>
                    @endif
                    <form method="POST" action="{{ route('applications.destroy', $application) }}" onsubmit="return confirm('Are you sure you want to delete this application?')" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 border border-red-200 text-red-600 font-medium rounded-xl hover:bg-red-50 hover:text-red-700 transition-colors text-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            Delete Application
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                <h3 class="text-lg font-bold text-ink mb-4">Quick Stats</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Application Fee</span>
                        <span class="text-sm font-medium text-ink">$25.00</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Processing Time</span>
                        <span class="text-sm font-medium text-ink">7-10 business days</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Decision By</span>
                        <span class="text-sm font-medium text-ink">{{ \Carbon\Carbon::parse($application->created_at)->addDays(10)->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
