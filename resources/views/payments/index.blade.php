@extends('layouts.app')

@php
    $title = 'Payments | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink">Payments</h1>
                <p class="text-slate-500 mt-1">Manage tuition and fee payments.</p>
            </div>
            <a href="{{ route('payments.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Make Payment
            </a>
        </div>
    </div>

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Reference</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Purpose</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Amount</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $payment->reference }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 capitalize">{{ str_replace('_', ' ', $payment->purpose) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $payment->status_color }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $payment->created_at->format('M d, Y h:i A') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('payments.show', $payment) }}" class="text-brand-600 hover:text-brand-700 font-medium whitespace-nowrap">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-10 w-10 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.597 1V9c0 .55-.225 1.055-.598 1.436L13 11.436V14c0 .55-.234 1.055-.598 1.436L11 16.436V17c0 .789-.143 1.527-.391 2.207a9.9 9.9 0 01-.341 1.328C9.716 21.75 8.561 22 7.384 22S5.052 21.75 3.397 20.973a9.9 9.9 0 01-.341-1.328C2.143 18.527 2 17.789 2 17c0-.789.143-1.527.391-2.207A9.9 9.9 0 012.341 14.236C2.748 13.527 3 12.789 3 12c0-.789-.252-1.527-.653-2.073A9.95 9.95 0 012 10c0-.39.042-.775.112-1.151C2.43 8.327 3 7.526 3 6.691V5c0-.563.15-1.099.401-1.563C2.92 2.866 3.993 2 5.102 2h3.796C9.92 2 10.993 2.866 11.589 3.439C11.84 2.901 12 2.525 12 2c0-.835-.748-1.636-1.439-2-.878-.436-2.192-.736-3.589-.57A10 10 0 003 4c0 .789.143 1.527.391 2.207C3.649 6.457 4 7.195 4 7.975c0 .835.748 1.636 1.439 2 .878.436 2.192.736 3.589.57C12.052 8.573 13.207 8.25 14.459 8.25c1.077 0 2.023-.255 2.897-.757A10 10 0 0015.609 4c0-.789-.143-1.527-.391-2.207C14.351 1.543 14 0.805 14 0.025c0-.835-.748-1.636-1.439-2-.878-.436-2.192-.736-3.589-.57A10 10 0 003 4c0-.789-.143-1.527-.391-2.207C2.649 1.543 2.351 0.805 2.351 0z" /></svg>
                                <p class="text-sm font-medium text-ink mb-1">No payments yet.</p>
                                <p class="text-xs text-slate-500">Create your first payment to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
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
