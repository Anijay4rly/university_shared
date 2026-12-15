@extends('layouts.app')

@php
    $title = 'Fee Structures | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Fee Structures</h1>
                <p class="section-subtitle">Configure fees by programme, level, academic year and semester.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('fee-structures.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name or description..."
                        class="form-input pl-10">
                </form>

                <select name="fee_type" id="typeFilter" onchange="this.form.submit()" form="feeFilterForm"
                    class="form-input w-auto max-w-xs">
                    <option value="">All Types</option>
                    @foreach (\App\Models\FeeStructure::TYPES as $value => $label)
                        <option value="{{ $value }}" {{ ($feeType ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <form id="feeFilterForm" method="GET" action="{{ route('fee-structures.index') }}" class="hidden">
                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                </form>

                <a href="{{ route('fee-structures.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Add Fee Structure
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

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Type</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Programme</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Level</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Amount</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($feeStructures as $fee)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-ink">{{ $fee->name }}</div>
                                <div class="text-xs text-slate-500">{{ $fee->is_required ? 'Required' : 'Optional' }} · {{ $fee->is_recurring ? 'Per semester' : 'One-time' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ \App\Models\FeeStructure::TYPES[$fee->fee_type] ?? ucfirst($fee->fee_type) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $fee->programme?->name ?? 'All programmes' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $fee->educationLevel?->name ?? 'All levels' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-ink">{{ $fee->currency }} {{ number_format($fee->amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($fee->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-emerald-50 text-emerald-700 border-emerald-200">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-slate-100 text-slate-600 border-slate-200">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('fee-structures.show', $fee) }}" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">View</a>
                                    <a href="{{ route('fee-structures.edit', $fee) }}" class="px-3 py-1.5 text-slate-600 bg-slate-100 rounded-lg text-xs font-medium hover:bg-slate-200 hover:text-ink transition-colors whitespace-nowrap">Edit</a>
                                    <form method="POST" action="{{ route('fee-structures.destroy', $fee) }}" style="display:inline;" onsubmit="return confirm('Delete this fee structure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 rounded-lg text-xs font-medium hover:bg-red-100 hover:text-red-700 transition-colors whitespace-nowrap">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <p class="text-sm font-medium text-ink">No fee structures found.</p>
                                @if ($search || $feeType)
                                    <a href="{{ route('fee-structures.index') }}" class="text-xs text-brand-600 hover:text-brand-700 mt-1 inline-block">Clear filters</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $feeStructures->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $feeStructures->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $feeStructures->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $feeStructures->links() }}
            </div>
        </div>
    </div>
@endsection
