@extends('layouts.app')

@section('title', 'Executive Overview')
@section('page-title', 'Executive Overview')

@section('content')

@php
    $maxMonthly = max(1, collect($monthlyApplications)->max('total') ?? 0);
    $applicationColors = [
        'pending' => '#d97706',
        'under_review' => '#2563eb',
        'accepted' => '#059669',
        'rejected' => '#dc2626',
    ];
    $applicationLabels = [
        'pending' => 'Pending',
        'under_review' => 'Under Review',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
    ];
@endphp

<style>
.executive-wrap { color:#1e293b; }
.executive-heading { display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:25px;flex-wrap:wrap; }
.executive-heading h2 { font-size:1.45rem;font-weight:800;margin:0 0 6px; }
.executive-heading p { color:#64748b;margin:0;font-size:.9rem; }
.executive-period { background:#eff6ff;border:1px solid #dbeafe;padding:10px 15px;border-radius:10px;font-size:.82rem;color:#1e40af; }
.executive-grid { display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:22px; }
.executive-card { background:#fff;border:1px solid #e8edf3;border-radius:13px;padding:19px;box-shadow:0 3px 12px rgba(15,23,42,.035);min-width:0; }
.executive-card-top { display:flex;justify-content:space-between;align-items:center;gap:8px;color:#64748b;font-size:.83rem;font-weight:600; }
.executive-icon { width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem; }
.executive-number { font-size:1.8rem;font-weight:800;letter-spacing:-.6px;margin-top:12px;color:#0f172a; }
.executive-note { color:#94a3b8;font-size:.75rem;margin-top:4px; }
.executive-panels { display:grid;grid-template-columns:1.15fr .85fr;gap:18px;margin-bottom:20px; }
.executive-panel { background:#fff;border:1px solid #e8edf3;border-radius:13px;padding:21px;box-shadow:0 3px 12px rgba(15,23,42,.035);min-width:0; }
.executive-panel h3 { font-size:1rem;font-weight:750;margin:0 0 5px;color:#0f172a; }
.executive-panel-sub { color:#94a3b8;font-size:.78rem;margin-bottom:20px; }
.executive-status-row { display:flex;align-items:center;gap:10px;margin:15px 0; }
.executive-dot { width:9px;height:9px;border-radius:50%;flex-shrink:0; }
.executive-status-name { flex:1;font-size:.83rem;color:#475569; }
.executive-status-value { font-size:.85rem;font-weight:750;color:#0f172a; }
.executive-track { height:7px;background:#f1f5f9;border-radius:20px;overflow:hidden;margin-top:6px; }
.executive-fill { height:100%;border-radius:20px; }
.executive-months { display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px;align-items:end;height:150px;margin-top:18px; }
.executive-month { display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:8px; }
.executive-month-bar { width:100%;max-width:34px;background:#2563eb;border-radius:6px 6px 2px 2px;min-height:4px; }
.executive-month-label { font-size:.72rem;color:#64748b; }
.executive-month-value { font-size:.75rem;font-weight:700;color:#334155; }
.executive-finance { display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid #f1f5f9;font-size:.84rem; }
.executive-finance:last-child { border-bottom:0; }
.executive-finance strong { color:#0f172a; }
.executive-empty { padding:15px;background:#f8fafc;border-radius:9px;color:#64748b;font-size:.83rem; }
@media(max-width:1050px){.executive-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:700px){.executive-panels{grid-template-columns:1fr;}.executive-heading h2{font-size:1.2rem;}}
@media(max-width:430px){.executive-grid{grid-template-columns:1fr;}}
</style>

<div class="executive-wrap">

    <div class="executive-heading">
        <div>
            <h2>Executive Overview</h2>
            <p>Institutional performance and management summary</p>
        </div>
        <div class="executive-period">
            <div><strong>Academic Year:</strong> {{ $activeAcademicYear ?: 'Not set' }}</div>
            <div style="margin-top:4px;"><strong>Semester:</strong> {{ $activeSemester ?: 'Not set' }}</div>
        </div>
    </div>

    <div class="executive-grid">
        <div class="executive-card">
            <div class="executive-card-top">
                Total Students
                <span class="executive-icon" style="background:#eff6ff;color:#2563eb;"><i class="fas fa-user-graduate"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['students']) }}</div>
            <div class="executive-note">Registered student records</div>
        </div>

        <div class="executive-card">
            <div class="executive-card-top">
                Staff Members
                <span class="executive-icon" style="background:#ecfeff;color:#0891b2;"><i class="fas fa-users"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['workers']) }}</div>
            <div class="executive-note">Registered worker records</div>
        </div>

        <div class="executive-card">
            <div class="executive-card-top">
                Applications
                <span class="executive-icon" style="background:#f5f3ff;color:#7c3aed;"><i class="fas fa-file-signature"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['applications']) }}</div>
            <div class="executive-note">All admission applications</div>
        </div>

        <div class="executive-card">
            <div class="executive-card-top">
                Active Departments
                <span class="executive-icon" style="background:#f0fdfa;color:#0d9488;"><i class="fas fa-building"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['active_departments']) }}</div>
            <div class="executive-note">{{ number_format($stats['departments']) }} total departments</div>
        </div>

        <div class="executive-card">
            <div class="executive-card-top">
                Programmes
                <span class="executive-icon" style="background:#eef2ff;color:#4f46e5;"><i class="fas fa-layer-group"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['programmes']) }}</div>
            <div class="executive-note">Registered academic programmes</div>
        </div>

        <div class="executive-card">
            <div class="executive-card-top">
                Courses
                <span class="executive-icon" style="background:#ecfdf5;color:#059669;"><i class="fas fa-book-open"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['courses']) }}</div>
            <div class="executive-note">Registered courses</div>
        </div>

        <div class="executive-card">
            <div class="executive-card-top">
                Academic Results
                <span class="executive-icon" style="background:#fdf2f8;color:#db2777;"><i class="fas fa-chart-line"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['results']) }}</div>
            <div class="executive-note">{{ number_format($stats['pass_rate'], 1) }}% recorded pass rate</div>
        </div>

        <div class="executive-card">
            <div class="executive-card-top">
                Completed Payments
                <span class="executive-icon" style="background:#f0fdfa;color:#0f766e;"><i class="fas fa-wallet"></i></span>
            </div>
            <div class="executive-number">{{ number_format($stats['completed_payments']) }}</div>
            <div class="executive-note">Of {{ number_format($stats['payments']) }} payment records</div>
        </div>
    </div>

    <div class="executive-panels">

        <div class="executive-panel">
            <h3>Admissions Overview</h3>
            <div class="executive-panel-sub">Application status distribution</div>

            @foreach($applicationLabels as $key => $label)
                @php
                    $total = (int) ($applicationStatuses[$key] ?? 0);
                    $percentage = $stats['applications'] > 0
                        ? ($total / $stats['applications']) * 100
                        : 0;
                @endphp
                <div class="executive-status-row">
                    <span class="executive-dot" style="background:{{ $applicationColors[$key] }};"></span>
                    <span class="executive-status-name">{{ $label }}</span>
                    <span class="executive-status-value">{{ $total }}</span>
                </div>
                <div class="executive-track">
                    <div class="executive-fill" style="width:{{ $percentage }}%;background:{{ $applicationColors[$key] }};"></div>
                </div>
            @endforeach

            <div style="display:flex;justify-content:space-between;margin-top:20px;padding-top:14px;border-top:1px solid #f1f5f9;">
                <span style="font-size:.82rem;color:#64748b;">Total applications</span>
                <strong>{{ number_format($stats['applications']) }}</strong>
            </div>
        </div>

        <div class="executive-panel">
            <h3>Academic Performance</h3>
            <div class="executive-panel-sub">Summary of recorded examination results</div>

            <div style="display:flex;align-items:center;gap:18px;margin:20px 0;">
                <div style="width:88px;height:88px;border-radius:50%;background:conic-gradient(#059669 {{ $stats['pass_rate'] }}%,#e2e8f0 0);display:flex;align-items:center;justify-content:center;">
                    <div style="width:68px;height:68px;background:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1rem;">
                        {{ number_format($stats['pass_rate'], 1) }}%
                    </div>
                </div>
                <div>
                    <div style="font-size:.85rem;color:#64748b;">Recorded pass rate</div>
                    <div style="font-size:1.4rem;font-weight:800;color:#059669;">{{ number_format($stats['passed']) }} passed</div>
                    <div style="font-size:.78rem;color:#94a3b8;">Out of {{ number_format($stats['results']) }} results</div>
                </div>
            </div>

            @if($stats['results'] === 0)
                <div class="executive-empty">No examination results have been recorded yet.</div>
            @else
                @foreach($resultStatuses as $status => $total)
                    <div class="executive-finance">
                        <span>{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                        <strong>{{ number_format($total) }}</strong>
                    </div>
                @endforeach
            @endif
        </div>

    </div>

    <div class="executive-panels">

        <div class="executive-panel">
            <h3>Admissions Trend</h3>
            <div class="executive-panel-sub">Applications received over the last six months</div>

            <div class="executive-months">
                @foreach($monthlyApplications as $month)
                    <div class="executive-month">
                        <span class="executive-month-value">{{ $month['total'] }}</span>
                        <div class="executive-month-bar"
                             style="height:{{ max(4, ($month['total'] / $maxMonthly) * 100) }}%;"
                             title="{{ $month['total'] }} applications"></div>
                        <span class="executive-month-label">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="executive-panel">
            <h3>Finance Overview</h3>
            <div class="executive-panel-sub">Summary of recorded institutional payments</div>

            <div class="executive-finance">
                <span>Total payment records</span>
                <strong>{{ number_format($stats['payments']) }}</strong>
            </div>
            <div class="executive-finance">
                <span>Completed payments</span>
                <strong>{{ number_format($stats['completed_payments']) }}</strong>
            </div>
            <div class="executive-finance">
                <span>Pending payments</span>
                <strong>{{ number_format($stats['pending_payments']) }}</strong>
            </div>
            <div style="margin-top:18px;padding:15px;background:#f0fdfa;border-radius:9px;">
                <div style="font-size:.78rem;color:#64748b;">Recorded completed payment amount</div>
                <div style="font-size:1.4rem;font-weight:800;color:#0f766e;margin-top:5px;">
                    {{ number_format($stats['paid_amount'], 2) }}
                </div>
                <div style="font-size:.72rem;color:#94a3b8;">Amount uses the currency recorded in payment entries.</div>
            </div>
            @if($stats['payments'] === 0)
                <div class="executive-empty" style="margin-top:12px;">No payment transactions have been recorded yet.</div>
            @endif
        </div>

    </div>

</div>
@endsection