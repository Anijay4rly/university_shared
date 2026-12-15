@extends('layouts.app')

@php
    $title = 'Subscription | ' . config('app.name', 'Laravel');
    $statusBadge = match ($subscription->status) {
        'active'   => 'badge-emerald',
        'trialing' => 'badge-amber',
        'past_due' => 'badge-red',
        default    => 'badge-slate',
    };
    $paymentBadge = fn ($status) => match ($status) {
        'completed' => 'badge-emerald',
        'pending'   => 'badge-amber',
        'failed'    => 'badge-red',
        default     => 'badge-slate',
    };
    $days = $subscription->daysRemaining();
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">{{ $subscription->institution_name ?: $subscription->user?->name }}</h1>
                <p class="section-subtitle">{{ $subscription->package?->name }} package · subscription details &amp; payments.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('subscriptions.index') }}" class="btn-secondary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Back to Subscriptions
                </a>
                <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" /></svg>
                    Edit Subscription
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

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Package hero -->
        <div class="lg:col-span-1 space-y-6">
            <div class="stat-card p-8 text-center lg:sticky lg:top-24">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                </div>
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $subscription->package?->name }} Package</div>
                <div class="text-3xl font-extrabold text-ink tracking-tight mt-1">{{ $subscription->package?->priceLabel() }}</div>

                <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
                    <span class="badge {{ $statusBadge }}">{{ $subscription->statusLabel() }}</span>
                    @if ($days !== null)
                        <span class="badge badge-slate">{{ $days >= 0 ? $days . ' days left' : abs($days) . ' days overdue' }}</span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 mt-6 pt-6 border-t border-slate-100 text-left">
                    <div>
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Paid</div>
                        <div class="text-sm font-bold text-emerald-700 mt-0.5">{{ $subscription->package?->currency ?? 'TZS' }} {{ number_format($totalPaid, 2) }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Payments</div>
                        <div class="text-sm font-bold text-ink mt-0.5">{{ $subscription->payments->count() }}</div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('subscriptions.destroy', $subscription) }}" onsubmit="return confirm('Delete this subscription and all its payments?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger w-full">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 011.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    Delete Subscription
                </button>
            </form>
        </div>

        <!-- Details + payments -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Subscription Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Subscriber</div>
                        <div class="text-sm font-medium text-ink">{{ $subscription->user?->name }}</div>
                        <div class="text-xs text-slate-500">{{ $subscription->user?->email }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Institution</div>
                        <div class="text-sm font-medium {{ $subscription->institution_name ? 'text-ink' : 'text-slate-400 italic' }}">{{ $subscription->institution_name ?: '—' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Started</div>
                        <div class="text-sm font-medium text-ink">{{ $subscription->started_at?->format('M d, Y h:i A') ?? '—' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Trial Ends</div>
                        <div class="text-sm font-medium text-ink">{{ $subscription->trial_ends_at?->format('M d, Y h:i A') ?? '—' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Ends At</div>
                        <div class="text-sm font-medium text-ink">{{ $subscription->ends_at?->format('M d, Y h:i A') ?? '—' }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Status</div>
                        <span class="badge {{ $statusBadge }}">{{ $subscription->statusLabel() }}</span>
                    </div>
                </div>

                @if ($subscription->notes)
                    <p class="text-sm text-slate-500 leading-relaxed mt-5">{{ $subscription->notes }}</p>
                @endif

                <dl class="divide-y divide-slate-100 text-sm mt-4">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Created by</dt>
                        <dd class="font-medium text-ink">{{ $subscription->createdBy?->name ?? '—' }} · {{ $subscription->created_at?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Last updated by</dt>
                        <dd class="font-medium text-ink">{{ $subscription->updatedBy?->name ?? '—' }} · {{ $subscription->updated_at?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Payments -->
            <div class="card-section">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
                    <h3 class="text-lg font-bold text-ink">Payments</h3>
                    <div class="text-sm text-slate-500">Total paid: <span class="font-bold text-emerald-700">{{ $subscription->package?->currency ?? 'TZS' }} {{ number_format($totalPaid, 2) }}</span></div>
                </div>

                <div class="overflow-x-auto -mx-6 px-6">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Reference</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Method</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Amount</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @forelse ($subscription->payments as $payment)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $payment->paid_at?->format('M d, Y') ?? $payment->created_at?->format('M d, Y') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-ink">
                                        {{ $payment->reference ?: '—' }}
                                        <div class="text-xs font-normal text-slate-400">by {{ $payment->recordedBy?->name ?? '—' }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $payment->methodLabel() }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-ink">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="badge {{ $paymentBadge($payment->status) }}">{{ $payment->statusLabel() }}</span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if ($payment->status !== 'completed')
                                                <form method="POST" action="{{ route('subscriptions.payments.complete', [$subscription, $payment]) }}" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 text-emerald-700 bg-emerald-50 rounded-lg text-xs font-medium hover:bg-emerald-100 transition-colors whitespace-nowrap">Mark Paid</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('subscriptions.payments.destroy', [$subscription, $payment]) }}" style="display:inline;" onsubmit="return confirm('Delete this payment?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 rounded-lg text-xs font-medium hover:bg-red-100 transition-colors whitespace-nowrap">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-slate-400">
                                        <p class="text-sm font-medium text-ink">No payments recorded yet.</p>
                                        <p class="text-xs mt-1">Record the first payment below.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Record payment -->
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Record Payment</h3>
                <form method="POST" action="{{ route('subscriptions.payments.store', $subscription) }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="amount" class="form-label">Amount <span class="text-red-500">*</span></label>
                            <input type="number" id="amount" name="amount" value="{{ old('amount', $subscription->package?->price) }}" required min="0.01" step="0.01" class="form-input w-full">
                            @error('amount')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="currency" class="form-label">Currency</label>
                            <input type="text" id="currency" name="currency" value="{{ old('currency', $subscription->package?->currency ?? 'TZS') }}" maxlength="10" class="form-input w-full uppercase">
                            @error('currency')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="method" class="form-label">Method</label>
                            <select id="method" name="method" class="form-input w-full">
                                @foreach (\App\Models\SubscriptionPayment::METHODS as $value => $label)
                                    <option value="{{ $value }}" {{ old('method', 'bank_transfer') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('method')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-input w-full">
                                @foreach (\App\Models\SubscriptionPayment::STATUSES as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', 'completed') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="reference" class="form-label">Reference</label>
                            <input type="text" id="reference" name="reference" value="{{ old('reference') }}" maxlength="255" class="form-input w-full" placeholder="Transaction / receipt no.">
                            @error('reference')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="paid_at" class="form-label">Paid At</label>
                            <input type="datetime-local" id="paid_at" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" class="form-input w-full">
                            @error('paid_at')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea id="notes" name="notes" rows="2" class="form-input w-full" placeholder="Optional notes">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6 pt-5 border-t border-slate-100">
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                            Record Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
