@extends('layouts.app')

@php
    $title = 'Worker Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Worker Details</h1>
                <p class="section-subtitle">View {{ $worker->employee_id }}'s employment record.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('workers.passport.download', $worker) }}" class="btn-secondary">
                    <i class="fas fa-download"></i>
                    <span>Download Passport</span>
                </a>
                <a href="{{ route('workers.certificate.download', $worker) }}" class="btn-primary">
                    <i class="fas fa-download"></i>
                    <span>Download Certificate</span>
                </a>
                <a href="{{ route('workers.edit', $worker) }}" class="btn-secondary">
                    <i class="fas fa-edit"></i>
                    <span>Edit Worker</span>
                </a>
                <a href="{{ route('workers.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to list</span>
                </a>
            </div>
        </div>
    </div>

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 rounded-xl flex items-center gap-2 text-sm text-red-700" style="border:1px solid #fecaca;">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="stat-card form-card">
        <div class="form-grid">
            <div class="form-group">
                <span class="form-label">Employee ID</span>
                <div class="text-sm font-medium text-ink">{{ $worker->employee_id }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Full Name</span>
                <div class="text-sm text-slate-700">{{ $worker->user->name ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Email</span>
                <div class="text-sm text-slate-700">{{ $worker->user->email ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Department</span>
                <div class="text-sm text-slate-700">{{ $worker->department ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Position</span>
                <div class="text-sm text-slate-700">{{ $worker->position ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Contract Duration</span>
                <div class="text-sm text-slate-700">{{ $worker->contract_duration ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Passport</span>
                <div class="text-sm text-slate-700">
                    @if (!empty($worker->passport))
                        <div class="flex items-center gap-3 flex-wrap">
                            <a href="{{ route('workers.passport.download', $worker) }}" class="text-brand-600 font-medium inline-flex items-center gap-1.5">
                                <i class="fas fa-download"></i>
                                <span>Download Passport</span>
                            </a>
                            <a href="{{ asset('storage/' . $worker->passport) }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 font-medium inline-flex items-center gap-1.5">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Open File</span>
                            </a>
                        </div>
                    @else
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="text-slate-400">Not uploaded</span>
                            <a href="{{ route('workers.passport.download', $worker) }}" class="text-brand-600 font-medium inline-flex items-center gap-1.5">
                                <i class="fas fa-download"></i>
                                <span>Download Passport</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Certificate</span>
                <div class="text-sm text-slate-700">
                    @if (!empty($worker->certificate))
                        <div class="flex items-center gap-3 flex-wrap">
                            <a href="{{ route('workers.certificate.download', $worker) }}" class="text-brand-600 font-medium inline-flex items-center gap-1.5">
                                <i class="fas fa-download"></i>
                                <span>Download Certificate</span>
                            </a>
                            <a href="{{ asset('storage/' . $worker->certificate) }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 font-medium inline-flex items-center gap-1.5">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Open File</span>
                            </a>
                        </div>
                    @else
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="text-slate-400">Not uploaded</span>
                            <a href="{{ route('workers.certificate.download', $worker) }}" class="text-brand-600 font-medium inline-flex items-center gap-1.5">
                                <i class="fas fa-download"></i>
                                <span>Download Certificate</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Phone</span>
                <div class="text-sm text-slate-700">{{ $worker->phone ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Salary</span>
                <div class="text-sm text-slate-700">
                    {{ $worker->salary !== null ? number_format((float) $worker->salary, 2) : 'N/A' }}
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Date of Birth</span>
                <div class="text-sm text-slate-700">
                    {{ !empty($worker->date_of_birth) ? \Carbon\Carbon::parse($worker->date_of_birth)->format('M d, Y') : 'N/A' }}
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Hire Date</span>
                <div class="text-sm text-slate-700">
                    {{ !empty($worker->hire_date) ? \Carbon\Carbon::parse($worker->hire_date)->format('M d, Y') : 'N/A' }}
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Address</span>
                <div class="text-sm text-slate-700">{{ $worker->address ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('workers.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                <span>Back to list</span>
            </a>
            <form method="POST" action="{{ route('workers.destroy', $worker) }}" onsubmit="return confirm('Are you sure you want to delete this worker?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 text-red-600 rounded-lg text-xs font-medium action-delete">
                    <i class="fas fa-trash-alt"></i>
                    <span>Delete Worker</span>
                </button>
            </form>
        </div>
    </div>
@endsection