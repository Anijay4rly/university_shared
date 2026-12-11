@extends('layouts.app')

@php
    $title = 'Payment Details | ' . config('app.name', 'Laravel');

    $purposeLabels = [
        'tuition' => 'Tuition Fees',
        'application_fee' => 'Application Fee',
        'exam_fee' => 'Examination Fee',
        'registration' => 'Registration Fee',
        'other' => 'Other',
    ];
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink">Payment Details</h1>
                <p class="text-slate-500 mt-1">Reference: {{ $payment->reference }}</p>
            </div>
            <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-700 text-white font-medium rounded-xl text-sm hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to list
            </a>
        </div>
    </div>

    <div class="stat-card max-w-3xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left: Payment info -->
            <div class="space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-ink mb-4">Payment Summary</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Reference</div>
                            <div class="text-sm font-medium text-ink">{{ $payment->reference }}</div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Purpose</div>
                            <div class="text-sm font-medium text-ink">{{ $purposeLabels[$payment->purpose] ?? ucfirst(str_replace('_', ' ', $payment->purpose)) }}</div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Amount</div>
                            <div class="text-2xl font-bold text-ink">{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Status</div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $payment->status_color }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Created</div>
                            <div class="text-sm font-medium text-ink">{{ $payment->created_at->format('M d, Y h:i A') }}</div>
                        </div>
                        @if ($payment->paid_at)
                            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Paid At</div>
                                <div class="text-sm font-medium text-ink">{{ $payment->paid_at->format('M d, Y h:i A') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($payment->status === 'pending')
                    <div class="bg-brand-50 border border-brand-100 rounded-xl p-6">
                        <h3 class="text-lg font-bold text-brand-900 mb-3">Control Number</h3>
                        <div class="flex items-center gap-3 mb-4">
                            <span class="text-2xl font-mono font-bold text-ink">{{ $controlNumber ?? 'Generating…' }}</span>
                            @if ($controlNumber)
                                <button onclick="navigator.clipboard.writeText('{{ $controlNumber }}').then(() => { this.textContent = 'Copied!'; setTimeout(() => this.textContent = 'Copy', 1500); })" class="px-3 py-1.5 text-sm text-brand-600 bg-brand-100 rounded-lg hover:bg-brand-200 transition-colors">Copy</button>
                            @endif
                        </div>
                        <p class="text-sm text-brand-700 mb-4">Use this control number at the bank or via mobile money to complete your payment.</p>

                        <form method="POST" action="{{ route('payments.complete', $payment) }}" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-ink mb-2">Transaction ID <span class="text-red-500">*</span></label>
                                <input type="text" name="transaction_id" required value="{{ old('transaction_id') }}"
                                       class="{{ $inputClass ?? 'w-full px-4 py-3.5 rounded-xl border bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition' }} {{ $err('transaction_id') ?? 'border-slate-200' }}">
                                @error('transaction_id') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-brand-600 text-white font-semibold rounded-xl shadow-lg shadow-brand-600/25 hover:bg-brand-700 hover:-translate-y-0.5 transition-all">
                                Mark as Paid
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                            </button>
                        </form>

                        <p class="text-xs text-slate-500 mt-4">This simulates a payment gateway callback. In production, the banking integration (Selcom) would verify the control number automatically.</p>
                    </div>
                @elseif ($payment->status === 'completed')
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                            <h3 class="text-lg font-bold text-emerald-900">Payment Completed</h3>
                        </div>
                        <p class="text-emerald-700 mb-3">Your payment of {{ number_format($payment->amount, 2) }} {{ $payment->currency }} was received on {{ $payment->paid_at->format('M d, Y h:i A') }}.</p>
                        @if ($payment->transaction_id)
                            <p class="text-sm text-emerald-600">Transaction ID: <span class="font-mono">{{ $payment->transaction_id }}</span></p>
                        @endif
                    </div>
                @else
                    <div class="bg-red-50 border border-red-100 rounded-xl p-6">
                        <h3 class="text-lg font-bold text-red-900 mb-3">Payment Failed</h3>
                        <p class="text-red-700">The payment could not be processed. Please try again.</p>
                    </div>
                @endif
            </div>

            <!-- Right: Quick actions -->
            <div class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Control Number</h3>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-xl font-mono font-bold text-ink">{{ $controlNumber ?? '—' }}</span>
                        @if ($controlNumber)
                            <button onclick="navigator.clipboard.writeText('{{ $controlNumber }}').then(() => { this.textContent = 'Copied!'; setTimeout(() => this.textContent = 'Copy', 1500); })" class="px-3 py-1.5 text-sm text-brand-600 bg-brand-100 rounded-lg hover:bg-brand-200 transition-colors">Copy</button>
                        @endif
                    </div>
                    <p class="text-sm text-slate-600">Pay via bank or mobile money using this control number.</p>
                </div>

                <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Banking Integration</h3>
                    @if ($banking)
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-brand-50 text-brand-700 border border-brand-100">
                                {{ ucfirst($banking->type) }}
                            </span>
                            <span class="text-sm text-slate-500">{{ $banking->is_active ? 'Active' : 'Inactive' }}</span>
                        </div>
                        <p class="text-sm text-slate-600">Endpoint: <span class="font-mono text-xs text-ink">{{ $banking->endpoint_url ?? '—' }}</span></p>
                    @else
                        <p class="text-sm text-slate-500">No banking integration configured. Contact an administrator.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
