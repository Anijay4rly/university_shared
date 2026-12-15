@extends('layouts.app')

@php
    $title = 'Student Registration | ' . config('app.name', 'Laravel');
    $fullName = trim($application->first_name . ' ' . $application->last_name);
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Student Registration</h1>
                <p class="section-subtitle">Register applicant #{{ $application->application_number }} as a student.</p>
            </div>
            <a href="{{ route('applications.show', $application) }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Application
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stat-card mb-6 p-5 flex flex-col md:flex-row md:items-center gap-4 md:justify-between">
        <div>
            <div class="font-bold text-ink">{{ $fullName }}</div>
            <div class="text-sm text-slate-500">{{ $application->email }} · {{ $application->phone }}</div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="badge badge-emerald">{{ ucfirst($application->status) }}</span>
            <span class="badge badge-brand">{{ $application->programme?->name ?? $application->course_applied ?? 'No programme' }}</span>
            <span class="badge badge-slate">{{ $application->level_applied }} Level</span>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('applications.convert-to-student', $application) }}">
            @csrf

            <h3 class="form-section-title">Login Account</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $application->user?->name ?? $fullName) }}" maxlength="255" class="form-input">
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $application->email) }}" maxlength="255" class="form-input">
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-input" autocomplete="new-password">
                    <p class="form-hint">Leave blank to generate a random password for the new account.</p>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <h3 class="form-section-title mt-10">Student Record</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="student_id" class="form-label">Student ID</label>
                    <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $studentId) }}" maxlength="50" class="form-input font-mono">
                    @error('student_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="level" class="form-label">Level</label>
                    <select id="level" name="level" class="form-input">
                        @foreach ($levels as $level)
                            <option value="{{ $level }}" {{ (string) old('level', (string) $application->level_applied) === (string) $level ? 'selected' : '' }}>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('level')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="course" class="form-label">Course / Programme</label>
                    @if ($programmes->isNotEmpty())
                        <select id="course" name="course" class="form-input">
                            @foreach ($programmes as $programme)
                                <option value="{{ $programme->name }}" {{ old('course', $application->programme?->name) === $programme->name ? 'selected' : '' }}>{{ $programme->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" id="course" name="course" value="{{ old('course', $application->programme?->name ?? $application->course_applied) }}" maxlength="255" class="form-input">
                    @endif
                    @error('course')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="department" class="form-label">Department</label>
                    <select id="department" name="department" class="form-input">
                        <option value="">— None —</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->name }}" {{ old('department', $application->programme?->department?->name) === $department->name ? 'selected' : '' }}>{{ $department->name }}</option>
                        @endforeach
                    </select>
                    @error('department')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $application->date_of_birth?->format('Y-m-d')) }}" class="form-input">
                    @error('date_of_birth')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="form-label">Phone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $application->phone) }}" maxlength="50" class="form-input">
                    @error('phone')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="form-label">Address</label>
                    <textarea id="address" name="address" rows="2" maxlength="500" class="form-input">{{ old('address', $application->address) }}</textarea>
                    @error('address')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <h3 class="form-section-title mt-10">Next of Kin</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="next_of_kin" class="form-label">Next of Kin Name</label>
                    <input type="text" id="next_of_kin" name="next_of_kin" value="{{ old('next_of_kin') }}" maxlength="255" class="form-input">
                    @error('next_of_kin')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="next_of_kin_phone" class="form-label">Next of Kin Phone</label>
                    <input type="tel" id="next_of_kin_phone" name="next_of_kin_phone" value="{{ old('next_of_kin_phone') }}" maxlength="50" class="form-input">
                    @error('next_of_kin_phone')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
                <a href="{{ route('applications.show', $application) }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Register Student</button>
            </div>
        </form>
    </div>
@endsection
