@extends('layouts.app')

@php
    $title = 'Dashboard | ' . config('app.name', 'Laravel');
    $roleName = $roleName ?? null;
    $isAdmin = in_array($roleName, ['Super Admin', 'Department Head']);
    $isAdmission = in_array($roleName, ['Administrative Staff']);
    $isApplicant = in_array($roleName, ['Student', 'Applicant']);
@endphp

@section('content')
    <div class="mb-8 lg:mb-12">
        <h1 class="text-3xl font-extrabold tracking-tight text-[#111827] mb-2">Dashboard</h1>
        <p class="text-[#6b7280] text-lg">Welcome back, {{ auth()->user()->name ?? '' }}</p>
        <p class="text-sm text-[#6b7280] mt-1">Role: <span class="font-medium text-ink capitalize">{{ $roleName }}</span></p>
    </div>

    @if ($isApplicant)
        @include('dashboard.applicant')
    @elseif ($isAdmission)
        @include('dashboard.admission')
    @else
        @include('dashboard.admin')
    @endif
@endsection
