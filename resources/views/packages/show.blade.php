@extends('layouts.app')

@php
    $title = $package->name . ' Package | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">{{ $package->name }}</h1>
                <p class="section-subtitle">SaaS package · {{ $package->slug }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('packages.index') }}" class="btn-secondary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Back to Packages
                </a>
                <a href="{{ route('packages.edit', $package) }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" /></svg>
                    Edit Package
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
        <!-- Price hero -->
        <div class="lg:col-span-1">
            <div class="stat-card p-8 text-center lg:sticky lg:top-24">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </div>
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Price</div>
                <div class="text-3xl font-extrabold text-ink tracking-tight mt-1">{{ $package->priceLabel() }}</div>

                <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
                    <span class="badge badge-brand">{{ $package->cycleLabel() }}</span>
                    @if ($package->is_active)
                        <span class="badge badge-emerald">Active</span>
                    @else
                        <span class="badge badge-slate">Inactive</span>
                    @endif
                    <span class="badge badge-slate">{{ $package->trial_days }} day free trial</span>
                </div>

                @if ($package->description)
                    <p class="text-sm text-slate-500 leading-relaxed mt-6 pt-6 border-t border-slate-100">{{ $package->description }}</p>
                @endif
            </div>
        </div>

        <!-- Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Features</h3>
                @if (!empty($package->features))
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach ($package->features as $feature)
                            <li class="flex items-start gap-2.5 p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-sm text-ink">
                                <svg class="w-4 h-4 shrink-0 text-emerald-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-400 italic">No features listed for this package.</p>
                @endif
            </div>

            <div class="card-section">
                <h3 class="text-lg font-bold text-ink mb-5">Details</h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Slug</dt>
                        <dd class="font-medium text-ink">{{ $package->slug }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Billing cycle</dt>
                        <dd class="font-medium text-ink">{{ $package->cycleLabel() }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Trial period</dt>
                        <dd class="font-medium text-ink">{{ $package->trial_days }} days</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Subscriptions</dt>
                        <dd class="font-medium text-ink">{{ $package->subscriptions_count }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Sort order</dt>
                        <dd class="font-medium text-ink">{{ $package->sort_order }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Created</dt>
                        <dd class="font-medium text-ink">{{ $package->created_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-slate-500">Last updated</dt>
                        <dd class="font-medium text-ink">{{ $package->updated_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="flex items-center justify-between gap-3">
                <form method="POST" action="{{ route('packages.destroy', $package) }}" onsubmit="return confirm('Delete this package?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 011.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Package
                    </button>
                </form>
                <a href="{{ route('subscriptions.create') }}?package_id={{ $package->id }}" class="btn-secondary">New Subscription</a>
            </div>
        </div>
    </div>
@endsection
