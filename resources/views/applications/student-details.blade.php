@extends('layouts.app')

@php
    $title = 'Student Details | ' . config('app.name', 'Laravel');
    $fullName = $student->user?->name ?? trim($application->first_name . ' ' . $application->last_name);
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Student Details</h1>
                <p class="section-subtitle">Registered from application #{{ $application->application_number }}.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('applications.show', $application) }}" class="btn-secondary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Back to Application
                </a>
                <a href="{{ route('students.show', $student) }}" class="btn-primary">
                    View Student Profile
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Student hero -->
        <div class="lg:col-span-1">
            <div class="stat-card p-8 text-center lg:sticky lg:top-24">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                </div>
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Student ID</div>
                <div class="text-2xl font-extrabold text-ink tracking-tight mt-1 font-mono">{{ $student->student_id }}</div>
                <div class="text-sm font-medium text-slate-600 mt-1">{{ $fullName }}</div>

                <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
                    <span class="badge badge-emerald">Registered Student</span>
                    <span class="badge badge-brand">{{ $student->course ?? '—' }}</span>
                    <span class="badge badge-slate">Level {{ $student->level ?? '—' }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <!-- Personal details -->
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Personal Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Full Name</div>
                        <div class="text-sm font-medium text-ink">{{ $fullName }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Date of Birth</div>
                        <div class="text-sm font-medium text-ink">{{ $student->date_of_birth?->format('M d, Y') ?? '—' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Email</div>
                        <div class="text-sm font-medium text-ink">{{ $student->user?->email ?? $application->email }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Phone</div>
                        <div class="text-sm font-medium text-ink">{{ $student->phone ?? '—' }}</div>
                    </div>
                    @if ($application->gender)
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Gender</div>
                            <div class="text-sm font-medium text-ink">{{ $application->gender }}</div>
                        </div>
                    @endif
                    @if ($application->nida_number)
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">NIDA Number</div>
                            <div class="text-sm font-medium text-ink">{{ $application->nida_number }}</div>
                        </div>
                    @endif
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 md:col-span-2">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Address</div>
                        <div class="text-sm font-medium text-ink">{{ $student->address ?? '—' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Next of Kin</div>
                        <div class="text-sm font-medium text-ink">{{ $student->next_of_kin ?? '—' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Next of Kin Phone</div>
                        <div class="text-sm font-medium text-ink">{{ $student->next_of_kin_phone ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <!-- Academic details -->
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Academic Details</h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Course / Programme</dt>
                        <dd class="font-medium text-ink">{{ $student->course ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Level</dt>
                        <dd class="font-medium text-ink">{{ $student->level ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Department</dt>
                        <dd class="font-medium text-ink">{{ $student->department ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Results recorded</dt>
                        <dd class="font-medium text-ink">{{ $student->results_count ?? $student->results->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Registered</dt>
                        <dd class="font-medium text-ink">{{ $student->created_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Account + application -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="card-section">
                    <h3 class="text-lg font-bold text-ink mb-4">Login Account</h3>
                    <dl class="divide-y divide-slate-100 text-sm">
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-slate-500">Email</dt>
                            <dd class="font-medium text-ink">{{ $student->user?->email ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-slate-500">Roles</dt>
                            <dd class="flex flex-wrap gap-1.5 justify-end">
                                @forelse ($student->user?->roles ?? [] as $role)
                                    <span class="badge badge-brand">{{ $role->name }}</span>
                                @empty
                                    <span class="text-slate-400">—</span>
                                @endforelse
                            </dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-slate-500">Account created</dt>
                            <dd class="font-medium text-ink">{{ $student->user?->created_at?->format('M d, Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="card-section">
                    <h3 class="text-lg font-bold text-ink mb-4">Source Application</h3>
                    <dl class="divide-y divide-slate-100 text-sm">
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-slate-500">Application No.</dt>
                            <dd class="font-medium text-ink">{{ $application->application_number }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-slate-500">Status</dt>
                            <dd><span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border {{ $application->status_color }}">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span></dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-slate-500">Programme applied</dt>
                            <dd class="font-medium text-ink">{{ $application->programme?->name ?? $application->course_applied ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-slate-500">Applied at</dt>
                            <dd class="font-medium text-ink">{{ $application->created_at?->format('M d, Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
