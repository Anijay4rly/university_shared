@extends('layouts.app')

@php
    $title = 'Student Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Student Details</h1>
                <p class="section-subtitle">View {{ $student->student_id }}'s academic record.</p>
            </div>
            <a href="{{ route('students.index') }}" class="btn-secondary">
                <span>←</span> Back to Students
            </a>
        </div>
    </div>

    <div class="max-w-4xl">
        <div class="card-section mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-brand-600/30">
                    {{ strtoupper(substr($student->student_id, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-ink">{{ $student->user->name ?? 'N/A' }}</h2>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Student ID: <span class="text-ink font-medium">{{ $student->student_id }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Email: <span class="text-ink">{{ $student->user->email ?? 'N/A' }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Course: <span class="text-ink">{{ $student->course }}</span></p>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Level: <span class="text-ink">{{ $student->level }}</span></p>
                    @if ($student->department)
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Department: <span class="text-ink">{{ $student->department }}</span></p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="p-4 rounded-xl bg-brand-50 border border-brand-100">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">Results</p>
                    <p class="text-2xl font-bold text-ink">{{ $student->results->count() }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Course</p>
                    <p class="text-sm text-slate-600">{{ $student->course }}</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider mb-1">Level</p>
                    <p class="text-sm text-amber-700 font-medium">{{ $student->level }}</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                    <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider mb-1">Department</p>
                    <p class="text-sm text-emerald-700 font-medium">{{ $student->department ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="card-section mb-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-ink">Academic Results</h3>
                <a href="{{ route('results.create') . '?student=' . $student->id }}" class="text-sm text-brand-600 font-medium hover:text-brand-700 transition-colors">
                    Add Result
                </a>
            </div>

            @if ($student->results->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Course Code</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Course Title</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Semester</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Session</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Score</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Grade</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach ($student->results as $result)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $result->course_code }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-ink">{{ $result->course_title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $result->semester }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $result->session }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $result->score }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 border border-emerald-200">
                                            {{ $result->grade }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $result->status === 'passed' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-red-100 text-red-700 border-red-200' }}
                                            border">
                                            {{ ucfirst($result->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center rounded-xl bg-slate-50 border border-slate-200">
                    <svg class="mx-auto h-8 w-8 text-slate-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <p class="text-sm text-slate-500">No results recorded yet.</p>
                </div>
            @endif
        </div>

        <div class="card-section">
            <h3 class="text-lg font-bold text-ink mb-5">Student Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('students.edit', $student) }}" class="flex items-center justify-center gap-2 px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    Edit Student
                </a>
                <a href="{{ route('results.create') . '?student=' . $student->id }}" class="flex items-center justify-center gap-2 px-5 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Add Result
                </a>
                <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Are you sure you want to delete this student? This cannot be undone.')" class="flex flex-col items-center justify-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-3 border border-red-200 text-red-600 font-medium rounded-xl text-sm hover:bg-red-50 hover:text-red-700 transition-colors text-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Student
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
