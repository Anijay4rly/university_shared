@extends('layouts.app')

@php
    $title = 'Edit Result | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Result</h1>
                <p class="section-subtitle">Update result for {{ $result->course_code }}.</p>
            </div>
            <a href="{{ route('results.index') }}" class="btn-secondary">
                <span>←</span> Back to Results
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-xl">
        <form method="POST" action="{{ route('results.update', $result) }}">
            @csrf
            @method('PUT')

            <div class="card-section mb-6">
                <div class="card-section-title">
                    <div class="card-icon bg-brand-50 text-brand-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Student</h2>
                        <p class="text-xs text-slate-500">Select the student this result belongs to.</p>
                    </div>
                </div>

                <div>
                    <label for="student_id" class="form-label">Student</label>
                    <select name="student_id" id="student_id" required
                        class="form-input {{ $errors->has('student_id') ? 'border-red-400' : '' }}">
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" {{ $result->student_id == $student->id ? 'selected' : '' }}>
                                {{ $student->student_id }} - {{ $student->user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label for="course_code" class="form-label">Course Code</label>
                    <input type="text" name="course_code" id="course_code" required
                        value="{{ old('course_code', $result->course_code) }}"
                        class="form-input {{ $errors->has('course_code') ? 'border-red-400' : '' }}">
                    @error('course_code')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="course_title" class="form-label">Course Title</label>
                    <input type="text" name="course_title" id="course_title" required
                        value="{{ old('course_title', $result->course_title) }}"
                        class="form-input {{ $errors->has('course_title') ? 'border-red-400' : '' }}">
                    @error('course_title')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="semester_id" class="form-label">Semester <span class="text-red-500">*</span></label>
                    <select name="semester_id" id="semester_id" required
                        class="form-input {{ $errors->has('semester_id') ? 'border-red-400' : '' }}">
                        <option value="">Select a semester</option>
                        @foreach ($semesters as $semester)
                            <option value="{{ $semester->id }}" {{ $result->semester_id == $semester->id ? 'selected' : '' }}>
                                {{ $semester->name }} ({{ $semester->academicYear->year }})
                            </option>
                        @endforeach
                    </select>
                    @error('semester_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="session" class="form-label">Session</label>
                    <input type="text" name="session" id="session" required
                        value="{{ old('session', $result->session) }}"
                        class="form-input {{ $errors->has('session') ? 'border-red-400' : '' }}">
                    @error('session')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="score" class="form-label">Score (0-100)</label>
                    <input type="number" name="score" id="score" required min="0" max="100"
                        value="{{ old('score', $result->score) }}"
                        class="form-input {{ $errors->has('score') ? 'border-red-400' : '' }}">
                    @error('score')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="grade" class="form-label">Grade</label>
                    <input type="text" name="grade" id="grade" required
                        value="{{ old('grade', $result->grade) }}"
                        class="form-input {{ $errors->has('grade') ? 'border-red-400' : '' }}">
                    @error('grade')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" required
                        class="form-input {{ $errors->has('status') ? 'border-red-400' : '' }}">
                        <option value="passed" {{ (old('status', $result->status)) == 'passed' ? 'selected' : '' }}>Passed</option>
                        <option value="failed" {{ (old('status', $result->status)) == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                    @error('status')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="section-actions">
                <a href="{{ route('results.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Update Result
                </button>
            </div>
        </form>
    </div>
@endsection
