@extends('layouts.app')

@php
    $title = 'Fee Structure Details | ' . config('app.name', 'Laravel');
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
                <a href="{{ route('fee-structures.edit', $feeStructure) }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" /></svg>
                    Edit Fee Structure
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
        <!-- Amount hero -->
        <div class="lg:col-span-1">
            <div class="stat-card p-8 text-center lg:sticky lg:top-24">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Amount</div>
                <div class="text-4xl font-extrabold text-ink tracking-tight mt-1">{{ $feeStructure->currency }} {{ number_format($feeStructure->amount, 2) }}</div>

                <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
                    <span class="badge badge-brand">{{ \App\Models\FeeStructure::TYPES[$feeStructure->fee_type] ?? ucfirst($feeStructure->fee_type) }}</span>
                    @if ($feeStructure->is_active)
                        <span class="badge badge-emerald">Active</span>
                    @else
                        <span class="badge badge-slate">Inactive</span>
                    @endif
                    @if ($feeStructure->is_required)
                        <span class="badge badge-amber">Required</span>
                    @else
                        <span class="badge badge-slate">Optional</span>
                    @endif
                    <span class="badge badge-slate">{{ $feeStructure->is_recurring ? 'Per semester' : 'One-time' }}</span>
                </div>

                @if ($feeStructure->description)
                    <p class="text-sm text-slate-500 leading-relaxed mt-6 pt-6 border-t border-slate-100">{{ $feeStructure->description }}</p>
                @endif
            </div>
        </div>

        <!-- Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Applies To</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Programme</div>
                        <div class="text-sm font-medium {{ $feeStructure->programme ? 'text-ink' : 'text-slate-400 italic' }}">{{ $feeStructure->programme?->name ?? 'All programmes' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Education Level</div>
                        <div class="text-sm font-medium {{ $feeStructure->educationLevel ? 'text-ink' : 'text-slate-400 italic' }}">{{ $feeStructure->educationLevel?->name ?? 'All levels' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Academic Year</div>
                        <div class="text-sm font-medium {{ $feeStructure->academicYear ? 'text-ink' : 'text-slate-400 italic' }}">{{ $feeStructure->academicYear?->year ?? 'All academic years' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Semester</div>
                        <div class="text-sm font-medium {{ $feeStructure->semester ? 'text-ink' : 'text-slate-400 italic' }}">{{ $feeStructure->semester ? ($feeStructure->semester->academicYear?->year . ' – ' . $feeStructure->semester->name) : 'All semesters' }}</div>
                    </div>
                </div>
            </div>

            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Audit Trail</h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Created by</dt>
                        <dd class="font-medium text-ink">{{ $feeStructure->createdBy?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Created at</dt>
                        <dd class="font-medium text-ink">{{ $feeStructure->created_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Last updated by</dt>
                        <dd class="font-medium text-ink">{{ $feeStructure->updatedBy?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Last updated at</dt>
                        <dd class="font-medium text-ink">{{ $feeStructure->updated_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="flex items-center justify-between gap-3">
                <form method="POST" action="{{ route('fee-structures.destroy', $feeStructure) }}" onsubmit="return confirm('Delete this fee structure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 011.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Fee Structure
                    </button>
                </form>
                <a href="{{ route('fee-structures.edit', $feeStructure) }}" class="btn-primary">Edit Fee Structure</a>
            </div>
        </div>
    </div>
@endsection
