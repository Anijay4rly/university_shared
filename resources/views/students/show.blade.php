@extends('layouts.app')

@php
    $title = 'Student Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Student Details</h1>
                <p class="section-subtitle">View {{ $student->student_id }}'s academic record.</p>
            </div>
            <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Students
            </a>
        </div>
    </div>

    <div class="stat-card max-w-xl mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start gap-6">
            <div class="w-20 h-20 rounded-2xl bg-[#2563eb]/10 text-[#2563eb] flex items-center justify-center font-extrabold text-2xl lg:w-24 lg:h-24 lg:text-3xl flex-shrink-0">
                {{ strtoupper(substr($student->student_id, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-[#111827]">{{ $student->user->name ?? 'N/A' }}</h2>
                <p class="text-[#6b7280] text-sm mt-1">{{ $student->user->email ?? 'N/A' }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Student ID: <span class="text-[#111827] font-medium">{{ $student->student_id }}</span></p>
                <p class="text-[#6b7280] text-sm mt-2">Course: {{ $student->course }}</p>
                <p class="text-[#6b7280] text-sm mt-2">Level: {{ $student->level }}</p>
                @if ($student->department)
                    <p class="text-[#6b7280] text-sm mt-2">Department: {{ $student->department }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="stat-card mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-[#111827]">Academic Results</h3>
            <a href="{{ route('results.create') }}" class="text-sm text-[#2563eb] hover:text-[#1d4ed8] font-medium">Add Result</a>
        </div>

        @if ($student->results->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e5e7eb]">
                    <thead class="bg-[#f9fafb]">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Course Code</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Course Title</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Semester</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Session</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Score</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Grade</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-[#e5e7eb]">
                        @foreach ($student->results as $result)
                            <tr class="hover:bg-[#f9fafb] transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->course_code }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#111827]">{{ $result->course_title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->semester }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->session }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#111827]">{{ $result->score }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#10b981]/10 text-[#10b981] border border-[#10b981]/20">
                                        {{ $result->grade }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $result->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center bg-[#f9fafb] rounded-xl border border-[#e5e7eb]">
                <p class="text-[#6b7280] text-sm">No results recorded yet.</p>
            </div>
        @endif
    </div>

    <div class="stat-card">
        <h3 class="text-lg font-bold text-[#111827] mb-4">Student Actions</h3>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('students.edit', $student) }}" class="flex-1 px-5 py-3 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-xl text-center hover:bg-[#f9fafb] transition-colors">
                Edit Student
            </a>
            <a href="{{ route('results.create') . '?student=' . $student->id }}" class="flex-1 px-5 py-3 bg-[#2563eb] text-white text-sm font-medium rounded-xl text-center hover:bg-[#1d4ed8] transition-colors">
                Add Result
            </a>
            <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Are you sure you want to delete this student? This cannot be undone.')" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-5 py-3 border border-[#fecaca] text-[#f53003] text-sm font-medium rounded-xl hover:bg-[#fef2f2] transition-colors text-center">
                    Delete Student
                </button>
            </form>
        </div>
    </div>
@endsection
