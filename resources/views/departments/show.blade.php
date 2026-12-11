@extends('layouts.app')

@php
    $title = 'Department Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Department Details</h1>
                <p class="section-subtitle">View {{ $department->name }} information.</p>
            </div>
            <a href="{{ route('departments.index') }}" class="btn-secondary">
                <span>←</span> Back to Departments
            </a>
        </div>
    </div>

    <div class="max-w-4xl">
        <div class="card-section mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-brand-600/30">
                    {{ strtoupper(substr($department->code, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-ink">{{ $department->name }}</h2>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Code: <span class="text-ink font-medium">{{ $department->code }}</span></p>
                    @if ($department->description)
                        <p class="text-sm text-slate-500">{{ $department->description }}</p>
                    @endif
                    <div class="flex items-center gap-2 mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border
                            {{ $department->is_active ? 'badge-emerald' : 'badge-red' }}">
                            {{ $department->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <p class="text-xs text-slate-400">Created {{ $department->created_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-4 rounded-xl bg-brand-50 border border-brand-100">
                    <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider mb-1">Students</p>
                    <p class="text-2xl font-bold text-ink">{{ $department->students->count() }}</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider mb-1">Workers</p>
                    <p class="text-2xl font-bold text-ink">{{ $department->workers->count() }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Members</p>
                    <p class="text-2xl font-bold text-ink">{{ $department->students->count() + $department->workers->count() }}</p>
                </div>
            </div>
        </div>

        <div class="card-section mb-8">
            <h3 class="text-lg font-bold text-ink mb-5">Students</h3>
            @if ($department->students->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Student ID</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Course</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Level</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach ($department->students as $student)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $student->student_id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $student->user->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $student->user->email ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $student->course }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $student->level }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center rounded-xl bg-slate-50 border border-slate-200">
                    <svg class="mx-auto h-8 w-8 text-slate-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <p class="text-sm text-slate-500">No students in this department.</p>
                </div>
            @endif
        </div>

        <div class="card-section">
            <h3 class="text-lg font-bold text-ink mb-5">Workers</h3>
            @if ($department->workers->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Employee ID</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Position</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach ($department->workers as $worker)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $worker->employee_id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $worker->user->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $worker->user->email ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $worker->position }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center rounded-xl bg-slate-50 border border-slate-200">
                    <svg class="mx-auto h-8 w-8 text-slate-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <p class="text-sm text-slate-500">No workers in this department.</p>
                </div>
            @endif
        </div>

        <div class="card-section">
            <h3 class="text-lg font-bold text-ink mb-5">Department Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('departments.edit', $department) }}" class="flex items-center justify-center gap-2 px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2-5 2z" /></svg>
                    Edit Department
                </a>
                <form method="POST" action="{{ route('departments.destroy', $department) }}" onsubmit="return confirm('Are you sure you want to delete this department? This cannot be undone.')" class="flex flex-col items-center justify-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-3 border border-red-200 text-red-600 font-medium rounded-xl text-sm hover:bg-red-50 hover:text-red-700 transition-colors text-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Department
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
