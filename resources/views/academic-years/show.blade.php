@extends('layouts.app')

@php
    $title = 'Academic Year ' . $year->year . ' | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">{{ $year->year }}</h1>
                <p class="section-subtitle">View academic year details and status.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('academic-years.edit', $year) }}" class="btn-secondary">
                    <i class="fas fa-edit"></i>
                    <span>Edit</span>
                </a>
                @if ($year->is_active)
                    <form method="POST" action="{{ route('academic-years.activate', $year) }}" style="display:inline;" onsubmit="return confirm('Deactivate this academic year?')">
                        @csrf
                        <button type="submit" class="btn-secondary">
                            <i class="fas fa-ban"></i>
                            <span>Deactivate</span>
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('academic-years.activate', $year) }}" style="display:inline;" onsubmit="return confirm('Activate this academic year?')">
                        @csrf
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-check"></i>
                            <span>Activate</span>
                        </button>
                    </form>
                @endif
                <a href="{{ route('academic-years.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to list</span>
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 rounded-xl flex items-center gap-2 text-sm">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 rounded-xl flex items-center gap-2 text-sm text-red-700" style="border:1px solid #fecaca;">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="stat-card form-card">
        <div class="form-grid">
            <div class="form-group">
                <span class="form-label">Academic Year</span>
                <div class="text-sm font-medium text-ink uppercase">{{ $year->year }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Status</span>
                <div class="text-sm">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $year->is_active ? 'badge-emerald' : 'badge-red' }}">
                        <i class="fas {{ $year->is_active ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                        <span>{{ $year->is_active ? 'Active' : 'Inactive' }}</span>
                    </span>
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Start Date</span>
                <div class="text-sm text-slate-700">{{ optional($year->start_date)->format('M j, Y') ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">End Date</span>
                <div class="text-sm text-slate-700">{{ optional($year->end_date)->format('M j, Y') ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Created At</span>
                <div class="text-sm text-slate-700">{{ optional($year->created_at)->format('M j, Y') ?? 'N/A' }}</div>
            </div>

            <div class="form-group">
                <span class="form-label">Last Updated</span>
                <div class="text-sm text-slate-700">{{ optional($year->updated_at)->format('M j, Y') ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('academic-years.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                <span>Back to list</span>
            </a>
            @if (!$year->is_active)
                <form method="POST" action="{{ route('academic-years.destroy', $year) }}" onsubmit="return confirm('Are you sure you want to delete this academic year?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-red-600 rounded-lg text-xs font-medium action-delete">
                        <i class="fas fa-trash-alt"></i>
                        <span>Delete Academic Year</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection