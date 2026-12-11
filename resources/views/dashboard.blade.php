@extends('layouts.app')

@php
    $title = 'Dashboard';
    $user = auth()->user();
    $roleName = $roleName ?? null;

    // Map each role to its dashboard partial. Unknown roles get a safe fallback, never admin.
    $view = match ($roleName) {
        'Super Admin', 'Department Head' => 'dashboard.admin',
        'Administrative Staff'          => 'dashboard.admission',
        'Student', 'Applicant'          => 'dashboard.applicant',
        default                         => null,
    };

    $firstName = \Illuminate\Support\Str::before($user->name, ' ') ?: $user->name;
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

@section('content')
    <!-- Welcome banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 via-brand-700 to-brand-900 px-6 py-8 sm:px-10 sm:py-10 mb-8 text-white">
        <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-violet-400/20 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[.07]" style="background-image:linear-gradient(to right,#fff 1px,transparent 1px),linear-gradient(to bottom,#fff 1px,transparent 1px);background-size:40px 40px"></div>

        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <p class="text-sm text-brand-200 mb-1">{{ now()->format('l, j F Y') }}</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $greeting }}, {{ $firstName }}</h1>
                <p class="text-brand-100 mt-1.5 max-w-xl">
                    @switch($view)
                        @case('dashboard.admin') Here's an overview of your institution today. @break
                        @case('dashboard.admission') Here's where admissions stand today. @break
                        @case('dashboard.applicant') Track your application and next steps here. @break
                        @default Welcome to {{ config('app.name') }}.
                    @endswitch
                </p>
            </div>
            @if ($roleName)
                <span class="self-start md:self-center inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 backdrop-blur text-sm font-semibold">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    {{ $roleName }}
                </span>
            @endif
        </div>
    </div>

    @if ($view)
        @include($view)
    @else
        <div class="card-section text-center py-14">
            <span class="mx-auto mb-4 grid place-items-center w-14 h-14 rounded-2xl bg-amber-50 text-amber-500">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </span>
            <h2 class="text-lg font-bold">No dashboard assigned yet</h2>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Your account doesn't have a role with dashboard access. Please contact an administrator to have a role assigned.</p>
        </div>
    @endif
@endsection