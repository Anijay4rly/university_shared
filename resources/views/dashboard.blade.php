@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <a href="{{ route('students.index') }}" class="stat-card">
        <div class="stat-top"><span>Students</span><i class="fas fa-user-graduate" style="color:#3b82f6;"></i></div>
        <div class="stat-val">{{ \App\Models\Student::count() }}</div>
    </a>
    <a href="{{ route('applications.index') }}" class="stat-card">
        <div class="stat-top"><span>Admissions</span><i class="fas fa-file-signature" style="color:#8b5cf6;"></i></div>
        <div class="stat-val">{{ \App\Models\Application::count() }}</div>
    </a>
    <a href="{{ route('programmes.index') }}" class="stat-card">
        <div class="stat-top"><span>Programmes</span><i class="fas fa-layer-group" style="color:#06b6d4;"></i></div>
        <div class="stat-val">{{ \App\Models\Programme::count() }}</div>
    </a>
    <a href="{{ route('courses.index') }}" class="stat-card">
        <div class="stat-top"><span>Courses</span><i class="fas fa-book-open" style="color:#10b981;"></i></div>
        <div class="stat-val">{{ \App\Models\Course::count() }}</div>
    </a>
    <a href="{{ route('results.index') }}" class="stat-card">
        <div class="stat-top"><span>Results</span><i class="fas fa-chart-bar" style="color:#ec4899;"></i></div>
        <div class="stat-val">{{ \App\Models\Result::count() }}</div>
    </a>
    <a href="{{ route('payments.index') }}" class="stat-card">
        <div class="stat-top"><span>Finance</span><i class="fas fa-wallet" style="color:#14b8a6;"></i></div>
        <div class="stat-val">{{ \App\Models\Payment::count() }}</div>
    </a>
    <a href="{{ route('workers.index') }}" class="stat-card">
        <div class="stat-top"><span>Staff</span><i class="fas fa-users-cog" style="color:#f59e0b;"></i></div>
        <div class="stat-val">{{ \App\Models\Worker::count() }}</div>
    </a>
    <a href="{{ route('users.index') }}" class="stat-card">
        <div class="stat-top"><span>Users</span><i class="fas fa-user-shield" style="color:#6366f1;"></i></div>
        <div class="stat-val">{{ \App\Models\User::count() }}</div>
    </a>
</div>

<div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
    <div>
        <div class="section-title"><i class="fas fa-clock" style="color:#3b82f6;"></i> Recent Students</div>
        <div class="section-subtitle">Latest 5 student records</div>
    </div>
    <a href="{{ route('students.index') }}" style="background:#3b82f6;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none;font-size:0.84rem;font-weight:600;">
        <i class="fas fa-arrow-right"></i> View All
    </a>
</div>

<table>
    <thead>
        <tr>
            <th><i class="fas fa-hashtag"></i> ID</th>
            <th><i class="fas fa-user"></i> Name</th>
            <th><i class="fas fa-id-badge"></i> Reg No</th>
            <th><i class="fas fa-eye"></i> Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse(\App\Models\Student::latest()->take(5)->get() as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->full_name ?? $student->name ?? 'N/A' }}</td>
                <td>{{ $student->registration_number ?? $student->reg_no ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('students.show', $student) }}" style="color:#3b82f6;text-decoration:none;font-weight:600;">
                        <i class="fas fa-folder-open"></i> Open
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center;color:#64748b;">No records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
