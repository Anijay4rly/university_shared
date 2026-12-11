@extends('layouts.app')

@php
    $title = 'Create Result | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Result</h1>
                <p class="section-subtitle">Record a student's academic result.</p>
            </div>
            <a href="{{ route('results.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Results
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-[#fef2f2] border border-[#fecaca] rounded-xl text-[#991b1b] text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stat-card max-w-xl">
        <form method="POST" action="{{ route('results.store') }}">
            @csrf

            <div class="mb-6">
                <label for="student_id" class="block text-sm font-medium text-[#111827] mb-2">Student</label>
                <select name="student_id" id="student_id" required
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    <option value="">Select a student</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->student_id }} - {{ $student->user->name }}</option>
                    @endforeach
                </select>
                @error('student_id')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="mb-6">
                    <label for="course_code" class="block text-sm font-medium text-[#111827] mb-2">Course Code</label>
                    <input type="text" name="course_code" id="course_code" required
                        value="{{ old('course_code') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. CSC101">
                    @error('course_code')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="course_title" class="block text-sm font-medium text-[#111827] mb-2">Course Title</label>
                    <input type="text" name="course_title" id="course_title" required
                        value="{{ old('course_title') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. Introduction to Programming">
                    @error('course_title')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="semester" class="block text-sm font-medium text-[#111827] mb-2">Semester</label>
                    <input type="text" name="semester" id="semester" required
                        value="{{ old('semester') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. First Semester">
                    @error('semester')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="session" class="block text-sm font-medium text-[#111827] mb-2">Session</label>
                    <input type="text" name="session" id="session" required
                        value="{{ old('session') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. 2024/2025">
                    @error('session')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="score" class="block text-sm font-medium text-[#111827] mb-2">Score (0-100)</label>
                    <input type="number" name="score" id="score" required min="0" max="100"
                        value="{{ old('score') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('score')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="grade" class="block text-sm font-medium text-[#111827] mb-2">Grade</label>
                    <input type="text" name="grade" id="grade" required
                        value="{{ old('grade') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. A, B, C">
                    @error('grade')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="status" class="block text-sm font-medium text-[#111827] mb-2">Status</label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                        <option value="passed" {{ old('status', 'passed') == 'passed' ? 'selected' : '' }}>Passed</option>
                        <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="flex-1 px-5 py-2.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors">
                    Record Result
                </button>
                <a href="{{ route('results.index') }}" class="px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
