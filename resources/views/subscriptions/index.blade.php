@extends('layouts.app')

@php
    $title = 'Subscriptions | ' . config('app.name', 'Laravel');
    $statusBadge = fn ($status) => match ($status) {
        'active'   => 'badge-emerald',
        'trialing' => 'badge-amber',
        'past_due' => 'badge-red',
        default    => 'badge-slate',
    };
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Subscriptions</h1>
                <p class="section-subtitle">Manage SaaS subscriptions and their payments.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('subscriptions.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search institution, user, package..."
                        class="form-input pl-10">
                </form>

                <select name="status" id="statusFilter" onchange="this.form.submit()" form="subFilterForm"
                    class="form-input w-auto max-w-xs">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <form id="subFilterForm" method="GET" action="{{ route('subscriptions.index') }}" class="hidden">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                </form>

                <a href="{{ route('subscriptions.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Add Subscription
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
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Subscriber</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Package</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Started</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Ends</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($subscriptions as $subscription)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-ink">{{ $subscription->institution_name ?: $subscription->user?->name }}</div>
                                <div class="text-xs text-slate-500">{{ $subscription->user?->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-700">{{ $subscription->package?->name }}</div>
                                <div class="text-xs text-slate-500">{{ $subscription->package?->priceLabel() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="badge {{ $statusBadge($subscription->status) }}">{{ $subscription->statusLabel() }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $subscription->started_at?->format('M d, Y') ?? '—' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                @if ($subscription->status === 'trialing' && $subscription->trial_ends_at)
                                    Trial: {{ $subscription->trial_ends_at->format('M d, Y') }}
                                @else
                                    {{ $subscription->ends_at?->format('M d, Y') ?? '—' }}
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('subscriptions.show', $subscription) }}" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">View</a>
                                    <a href="{{ route('subscriptions.edit', $subscription) }}" class="px-3 py-1.5 text-slate-600 bg-slate-100 rounded-lg text-xs font-medium hover:bg-slate-200 hover:text-ink transition-colors whitespace-nowrap">Edit</a>
                                    <form method="POST" action="{{ route('subscriptions.destroy', $subscription) }}" style="display:inline;" onsubmit="return confirm('Delete this subscription?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 rounded-lg text-xs font-medium hover:bg-red-100 hover:text-red-700 transition-colors whitespace-nowrap">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                                <p class="text-sm font-medium text-ink">No subscriptions found.</p>
                                @if (request('search') || request('status'))
                                    <a href="{{ route('subscriptions.index') }}" class="text-xs text-brand-600 hover:text-brand-700 mt-1 inline-block">Clear filters</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $subscriptions->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $subscriptions->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $subscriptions->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $subscriptions->links() }}
            </div>
        </div>
    </div>
@endsection
