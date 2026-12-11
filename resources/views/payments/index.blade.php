@extends('layouts.app')

@php
    $title = 'Payments | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Payments</h1>
                <p class="section-subtitle">Manage tuition and fee payments.</p>
            </div>
            <a href="{{ route('payments.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                <span>Make Payment</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 rounded-xl flex items-center gap-2 text-sm">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Purpose</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="font-medium text-ink whitespace-nowrap">{{ $payment->reference }}</td>
                            <td class="text-slate-600 whitespace-nowrap" style="text-transform:capitalize;">{{ str_replace('_', ' ', $payment->purpose) }}</td>
                            <td class="font-medium text-ink whitespace-nowrap">{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                            <td class="whitespace-nowrap">
                                <span class="app-badge">{{ ucfirst($payment->status) }}</span>
                            </td>
                            <td class="text-slate-600 whitespace-nowrap">{{ $payment->created_at->format('M d, Y h:i A') }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('payments.show', $payment) }}" class="px-3 py-1.5 text-brand-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-slate-400" style="padding:36px 16px;">
                                <i class="fas fa-wallet" style="font-size:1.5rem !important;display:block;margin-bottom:8px;color:#94a3b8;"></i>
                                <div class="text-sm font-medium text-ink">No payments yet.</div>
                                <div class="text-xs text-slate-500" style="margin-top:4px;">Create your first payment to get started.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-slate-50" style="border-top:1px solid #e2e8f0;">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $payments->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $payments->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $payments->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
@endsection
