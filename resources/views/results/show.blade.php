@extends('layouts.app')

@php
    $title = 'Result Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Result Details</h1>
                <p class="section-subtitle">View academic result for {{ $result->course_code }}.</p>
            </div>
            <a href="{{ route('results.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Results
            </a>
        </div>
    </div>

    <div class="stat-card max-w-xl mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start gap-6">
            <div class="w-20 h-20 rounded-2xl bg-[#10b981]/10 text-[#10b981] flex items-center justify-center font-extrabold text-2xl lg:w-24 lg:h-24 lg:text-3xl flex-shrink-0">
                {{ strtoupper(substr($result->course_code, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-[#111827]">{{ $result->course_title }}</h2>
                <p class="text-[#6b7280] text-sm mt-1">Course Code: <span class="text-[#111827] font-medium">{{ $result->course_code }}</span></p>
                <p class="text-[#6b7280] text-sm mt-2">Student: {{ $result->student->student_id ?? 'N/A' }} - {{ $result->student->user->name ?? 'N/A' }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Semester: {{ $result->semester }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Session: {{ $result->session }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Score: <span class="text-[#111827] font-extrabold text-xl">{{ $result->score }}</span></p>
                <p class="text-[#6b7280] text-sm mt-2">Grade: <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#10b981]/10 text-[#10b981] border border-[#10b981]/20">{{ $result->grade }}</span></p>
                <p class="text-[#6b7280] text-sm mt-2">Status: {{ $result->status }}</p>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <h3 class="text-lg font-bold text-[#111827] mb-4">Result Actions</h3>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('results.edit', $result) }}" class="flex-1 px-5 py-3 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-xl text-center hover:bg-[#f9fafb] transition-colors">
                Edit Result
            </a>
            <form method="POST" action="{{ route('results.destroy', $result) }}" onsubmit="return confirm('Are you sure you want to delete this result? This cannot be undone.')" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-5 py-3 border border-[#fecaca] text-[#f53003] text-sm font-medium rounded-xl hover:bg-[#fef2f2] transition-colors text-center">
                    Delete Result
                </button>
            </form>
        </div>
    </div>
@endsection
