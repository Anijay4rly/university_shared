@extends('layouts.app')

@php
    $title = 'Reports | ' . config('app.name', 'Laravel');
    $gridCols = $tab === 'all' ? 'repeat(4, minmax(0, 1fr))' : 'repeat(2, minmax(0, 1fr))';
@endphp

@section('content')
    <style>
        .uc-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 20px;
            align-items: end;
        }
        .uc-summary-grid {
            display: grid;
            grid-template-columns: {{ $gridCols }};
            gap: 14px;
            margin-bottom: 18px;
        }
        .uc-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .uc-section-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }
        .uc-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            transition: all 0.15s ease;
        }
        .uc-tab-btn:hover {
            border-color: #2563eb;
            color: #2563eb;
            background: #eff6ff;
        }
        .uc-tab-btn.is-active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }
        .uc-table-wrap {
            overflow-x: auto;
        }
        .uc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }
        .uc-table th, .uc-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            white-space: nowrap;
        }
        .uc-table th {
            background: #f8fafc;
            font-weight: 700;
            color: #334155;
        }
        @media (max-width: 1024px) {
            .uc-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .uc-grid-2, .uc-summary-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">System Reports</h1>
                <p class="section-subtitle">
                    @if ($tab === 'academic')
                        Academic report view.
                    @elseif ($tab === 'finance')
                        Finance report view.
                    @else
                        All academic and finance reports.
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                @if ($tab !== 'finance')
                    <a href="{{ route('results.index') }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Academic Module</span>
                    </a>
                @endif
                @if ($tab !== 'academic')
                    <a href="{{ route('payments.index') }}" class="btn-secondary" style="text-decoration:none;">
                        <i class="fas fa-coins"></i>
                        <span>Finance Module</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="uc-section-tabs" role="navigation" aria-label="Report Sections">
        <a href="{{ route('reports.index', ['tab' => 'all', 'search' => $search, 'payment_status' => $paymentStatus]) }}"
           class="uc-tab-btn {{ $tab === 'all' ? 'is-active' : '' }}">
            <i class="fas fa-layer-group"></i>
            <span>All Reports</span>
        </a>
        <a href="{{ route('reports.index', ['tab' => 'academic', 'search' => $search]) }}"
           class="uc-tab-btn {{ $tab === 'academic' ? 'is-active' : '' }}">
            <i class="fas fa-graduation-cap"></i>
            <span>Academic Report</span>
        </a>
        <a href="{{ route('reports.index', ['tab' => 'finance', 'search' => $search, 'payment_status' => $paymentStatus]) }}"
           class="uc-tab-btn {{ $tab === 'finance' ? 'is-active' : '' }}">
            <i class="fas fa-coins"></i>
            <span>Finance Report</span>
        </a>
    </div>

    <div class="uc-summary-grid">
        @if ($tab === 'all' || $tab === 'academic')
            <div class="stat-card" style="margin-bottom:0;">
                <span class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fas fa-poll text-brand-600"></i>
                    <span>Academic Records</span>
                </span>
                <strong class="text-xl text-ink mt-1 block">{{ number_format($totalResults) }}</strong>
            </div>

            <div class="stat-card" style="margin-bottom:0;">
                <span class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fas fa-chart-line text-emerald-600"></i>
                    <span>Average / Pass Rate</span>
                </span>
                <strong class="text-xl text-ink mt-1 block">{{ $avgScore }}% ({{ $passRate }}%)</strong>
            </div>
        @endif

        @if ($tab === 'all' || $tab === 'finance')
            <div class="stat-card" style="margin-bottom:0;">
                <span class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fas fa-check-circle text-emerald-600"></i>
                    <span>Collected Revenue</span>
                </span>
                <strong class="text-xl text-ink mt-1 block">TZS {{ number_format($totalCollected, 2) }}</strong>
            </div>

            <div class="stat-card" style="margin-bottom:0;">
                <span class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fas fa-clock text-amber-600"></i>
                    <span>Pending Payments</span>
                </span>
                <strong class="text-xl text-ink mt-1 block">TZS {{ number_format($totalPending, 2) }} ({{ number_format($paymentCount) }})</strong>
            </div>
        @endif
    </div>

    <div class="stat-card mb-6">
        <form method="GET" action="{{ route('reports.index') }}" class="{{ $tab === 'finance' ? 'uc-grid-2' : 'grid grid-cols-1 gap-4' }}">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="uc-field">
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" value="{{ $search }}"
                       placeholder="{{ $tab === 'finance' ? 'Reference, user, purpose...' : 'Student, course, grade...' }}"
                       class="form-input">
            </div>

            @if ($tab === 'all' || $tab === 'finance')
                <div class="uc-field">
                    <label for="payment_status" class="form-label">Finance Status</label>
                    <select id="payment_status" name="payment_status" class="form-input">
                        <option value="all" {{ $paymentStatus === 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="completed" {{ $paymentStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ $paymentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ $paymentStatus === 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
            @endif

            <div class="flex items-center justify-end gap-2" style="grid-column: 1 / -1;">
                <a href="{{ route('reports.index', ['tab' => $tab]) }}" class="btn-secondary" style="text-decoration:none;">
                    <i class="fas fa-undo"></i>
                    <span>Reset</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-filter"></i>
                    <span>Apply Filter</span>
                </button>
            </div>
        </form>
    </div>

    @if ($tab === 'academic' || $tab === 'all')
        <div class="stat-card mb-6">
            <h2 class="font-bold text-ink text-base mb-3 flex items-center gap-2">
                <i class="fas fa-graduation-cap text-brand-600"></i>
                <span>Academic Report</span>
            </h2>
            <div class="uc-table-wrap">
                <table class="uc-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($academicRows as $row)
                            <tr>
                                <td>{{ $row->student->user->name ?? ($row->student->student_id ?? 'N/A') }}</td>
                                <td>{{ $row->course_code }} - {{ $row->course_title }}</td>
                                <td>{{ $row->semester }}</td>
                                <td>{{ $row->score }}%</td>
                                <td>{{ $row->grade }}</td>
                                <td>{{ $row->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-slate-500">No academic records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($tab === 'finance' || $tab === 'all')
        <div class="stat-card mb-6">
            <h2 class="font-bold text-ink text-base mb-3 flex items-center gap-2">
                <i class="fas fa-coins text-emerald-600"></i>
                <span>Finance Report</span>
            </h2>
            <div class="uc-table-wrap">
                <table class="uc-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>User</th>
                            <th>Purpose</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($financeRows as $pay)
                            <tr>
                                <td>{{ $pay->reference }}</td>
                                <td>{{ $pay->user->name ?? 'N/A' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $pay->purpose)) }}</td>
                                <td>{{ $pay->currency ?? 'TZS' }} {{ number_format((float) $pay->amount, 2) }}</td>
                                <td>{{ ucfirst($pay->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-slate-500">No finance records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection