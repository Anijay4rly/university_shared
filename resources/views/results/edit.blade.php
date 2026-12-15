@extends('layouts.app')

@php
    $title = 'Edit Result | ' . config('app.name', 'Laravel');
    $preselectCode = old('course_code', $result->course_code);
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

    <div class="max-w-3xl">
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
                    <label for="student_id" class="form-label">Student <span class="req">*</span></label>
                    <select name="student_id" id="student_id" required
                        class="form-input {{ $errors->has('student_id') ? 'is-invalid' : '' }}">
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" {{ (int) old('student_id', $result->student_id) === $student->id ? 'selected' : '' }}>
                                {{ $student->student_id }} - {{ $student->user?->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="space-y-2 sm:col-span-2 lg:col-span-2">
                    <label for="course_code" class="form-label">Course <span class="req">*</span></label>
                    <select name="course_code" id="course_code" required
                        class="form-input {{ $errors->has('course_code') ? 'is-invalid' : '' }}">
                        <option value="">Select a course</option>
                        @if ($preselectCode && !$courses->contains('code', $preselectCode))
                            <option value="{{ $preselectCode }}" selected>{{ $preselectCode }} — {{ old('course_title', $result->course_title) }}</option>
                        @endif
                        @if ($studentCourses->isNotEmpty())
                            <optgroup label="Courses for {{ $selectedStudent?->course }}">
                                @foreach ($studentCourses as $course)
                                    <option value="{{ $course->code }}" data-title="{{ $course->name }}" {{ $preselectCode === $course->code ? 'selected' : '' }}>{{ $course->code }} — {{ $course->name }} ({{ $course->credit }} credits)</option>
                                @endforeach
                            </optgroup>
                        @endif
                        <optgroup label="All Courses">
                            @foreach ($courses as $course)
                                <option value="{{ $course->code }}" data-title="{{ $course->name }}" {{ $preselectCode === $course->code ? 'selected' : '' }}>{{ $course->code }} — {{ $course->name }} ({{ $course->credit }} credits)</option>
                            @endforeach
                        </optgroup>
                    </select>
                    @error('course_code')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="course_title" class="form-label">Course Title</label>
                    <input type="text" name="course_title" id="course_title" readonly
                        value="{{ old('course_title', $result->course_title) }}"
                        class="form-input bg-slate-50" placeholder="From selected course">
                    @error('course_title')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="semester_id" class="form-label">Semester <span class="req">*</span></label>
                    <select name="semester_id" id="semester_id" required
                        class="form-input {{ $errors->has('semester_id') ? 'is-invalid' : '' }}">
                        <option value="">Select a semester</option>
                        @foreach ($semesters as $semester)
                            <option value="{{ $semester->id }}" {{ (int) old('semester_id', $result->semester_id) === $semester->id ? 'selected' : '' }}>
                                {{ $semester->academicYear?->year }} – {{ $semester->name }} ({{ ucfirst($semester->semester_type) }})
                            </option>
                        @endforeach
                    </select>
                    @error('semester_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="session" class="form-label">Session <span class="req">*</span></label>
                    <input type="text" name="session" id="session" required
                        value="{{ old('session', $result->session) }}"
                        class="form-input {{ $errors->has('session') ? 'is-invalid' : '' }}"
                        placeholder="e.g. 2024/2025">
                    @error('session')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="score" class="form-label">Score (0-100) <span class="req">*</span></label>
                    <input type="number" name="score" id="score" required min="0" max="100"
                        value="{{ old('score', $result->score) }}"
                        class="form-input {{ $errors->has('score') ? 'is-invalid' : '' }}">
                    <p class="form-hint">Grade and pass/fail are set automatically from the score.</p>
                    @error('score')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="grade" class="form-label">Grade</label>
                    <select name="grade" id="grade"
                        class="form-input {{ $errors->has('grade') ? 'is-invalid' : '' }}">
                        <option value="">Auto from score</option>
                        @if (!in_array(old('grade', $result->grade), ['A', 'B', 'C', 'D', 'F'], true) && old('grade', $result->grade))
                            <option value="{{ old('grade', $result->grade) }}" selected>{{ old('grade', $result->grade) }}</option>
                        @endif
                        @foreach (['A', 'B', 'C', 'D', 'F'] as $g)
                            <option value="{{ $g }}" {{ old('grade', $result->grade) === $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                    @error('grade')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="status" class="form-label">Status (Pass / Fail)</label>
                    <select name="status" id="status"
                        class="form-input {{ $errors->has('status') ? 'is-invalid' : '' }}">
                        <option value="">Auto from score</option>
                        @if (!in_array(old('status', $result->status), ['passed', 'failed', 'pending'], true) && old('status', $result->status))
                            <option value="{{ old('status', $result->status) }}" selected>{{ old('status', $result->status) }}</option>
                        @endif
                        <option value="passed" {{ old('status', $result->status) == 'passed' ? 'selected' : '' }}>Passed</option>
                        <option value="failed" {{ old('status', $result->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="pending" {{ old('status', $result->status) == 'pending' ? 'selected' : '' }}>Pending</option>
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

    <script>
        (function () {
            var score = document.getElementById('score');
            var grade = document.getElementById('grade');
            var status = document.getElementById('status');
            var course = document.getElementById('course_code');
            var title = document.getElementById('course_title');

            function gradeFor(s) { return s >= 70 ? 'A' : s >= 60 ? 'B' : s >= 50 ? 'C' : s >= 40 ? 'D' : 'F'; }

            function syncScore() {
                var s = parseFloat(score.value);
                if (isNaN(s)) return;
                grade.value = gradeFor(s);
                status.value = s >= 40 ? 'passed' : 'failed';
            }

            function syncCourse() {
                var o = course.options[course.selectedIndex];
                if (o && o.getAttribute('data-title')) {
                    title.value = o.getAttribute('data-title');
                }
            }

            if (score) { score.addEventListener('input', syncScore); }
            if (course) { course.addEventListener('change', syncCourse); syncCourse(); }
        })();
    </script>
@endsection
