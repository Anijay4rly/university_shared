@extends('layouts.app')

@php
    $title = 'Edit Subscription | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Subscription</h1>
                <p class="section-subtitle">Update subscriber, package and subscription dates.</p>
            </div>
            <a href="{{ route('subscriptions.show', $subscription) }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Subscription
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('subscriptions.update', $subscription) }}">
            @csrf
            @method('PUT')
            @include('subscriptions._form')

            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
                <a href="{{ route('subscriptions.show', $subscription) }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Update Subscription</button>
            </div>
        </form>
    </div>
@endsection
