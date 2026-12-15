@extends('layouts.app')

@php
    $title = 'Fee Structure Details | ' . config('app.name', 'Laravel');
    $rows = [
        'Name'               => $feeStructure->name,
        'Fee Type'           => \App\Models\FeeStructure::TYPES[$feeStructure->fee_type] ?? ucfirst($feeStructure->fee_type),
        'Programme'          => $feeStructure->programme?->name ?? 'All programmes',
        'Education Level'    => $feeStructure->educationLevel?->name ?? 'All levels',
        'Academic Year'      => $feeStructure->academicYear?->year ?? 'All academic years',
        'Semester'           => $feeStructure->semester ? ($feeStructure->semester->academicYear?->year . ' – ' . $feeStructure->semester->name) : 'All semesters',
        'Amount'             => $feeStructure->currency . ' ' . number_format($feeStructure->amount, 2),
        'Required'           => $feeStructure->is_required ? 'Yes' : 'No',
        'Recurring'          => $feeStructure->is_recurring ? 'Yes (per semester)' : 'No (one-time)',
        'Status'             => $feeStructure->is_active ? 'Active' : 'Inactive',
        'Description'        => $feeStructure->description ?: '—',
        'Created By'         => $feeStructure->createdBy?->name ?? '—',
        'Created At'         => $feeStructure->created_at?->format('M d, Y h:i A') ?? '—',
        'Last Updated'       => $feeStructure->updated_at?->format('M d, Y h:i A') ?? '—',
    ];
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">{{ $feeStructure->name }}</h1>
                <p class="section-subtitle">Fee structure details.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('fee-structures.index') }}" class="btn-secondary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Back to Fee Structures
                </a>
                <a href="{{ route('fee-structures.edit', $feeStructure) }}" class="btn-primary">Edit</a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2 rounded-xl">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="stat-card mx-auto max-w-3xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($rows as $label => $value)
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">{{ $label }}</div>
                    <div class="text-sm font-medium text-ink">{{ $value }}</div>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
            <form method="POST" action="{{ route('fee-structures.destroy', $feeStructure) }}" onsubmit="return confirm('Delete this fee structure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2.5 border border-red-200 text-red-600 text-sm font-medium rounded-xl hover:bg-red-50 transition-colors">Delete Fee Structure</button>
            </form>
            <a href="{{ route('fee-structures.edit', $feeStructure) }}" class="btn-primary">Edit Fee Structure</a>
        </div>
    </div>
@endsection
