@extends('layouts.app')

@php
    $title = 'Edit Student | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Student</h1>
                <p class="section-subtitle">Update {{ $student->student_id }}'s record.</p>
            </div>
            <a href="{{ route('students.index') }}" class="btn-secondary">
                <span>←</span> Back to Students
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
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div class="card-section mb-6">
                <div class="card-section-title">
                    <div class="card-icon bg-brand-50 text-brand-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a2 2 0 11-4 0 2 2 0 014 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">User Account</h2>
                        <p class="text-xs text-slate-500">Link this student to a system user.</p>
                    </div>
                </div>

                <div>
                    <label for="user_id" class="form-label">User Account</label>
                    <select name="user_id" id="user_id" required
                        class="form-input {{ $errors->has('user_id') ? 'border-red-400' : '' }}">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ $student->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} - {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label for="student_id" class="form-label">Student ID</label>
                    <input type="text" name="student_id" id="student_id" required
                        value="{{ old('student_id', $student->student_id) }}"
                        class="form-input {{ $errors->has('student_id') ? 'border-red-400' : '' }}">
                    @error('student_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="course" class="form-label">Course / Programme</label>
                    @if (($programmes ?? collect())->isNotEmpty())
                        <select name="course" id="course" required
                            class="form-input {{ $errors->has('course') ? 'is-invalid' : '' }}">
                            @if (!in_array(old('course', $student->course), $programmes->pluck('name')->all()))
                                <option value="{{ old('course', $student->course) }}" selected>{{ old('course', $student->course) }}</option>
                            @endif
                            @foreach ($programmes as $programme)
                                <option value="{{ $programme->name }}" {{ old('course', $student->course) === $programme->name ? 'selected' : '' }}>{{ $programme->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" name="course" id="course" required
                            value="{{ old('course', $student->course) }}"
                            class="form-input {{ $errors->has('course') ? 'is-invalid' : '' }}">
                    @endif
                    @error('course')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="level" class="form-label">Level</label>
                    <select name="level" id="level" required
                        class="form-input {{ $errors->has('level') ? 'is-invalid' : '' }}">
                        @if (!in_array((string) old('level', $student->level), (($levels ?? collect())->map(fn ($l) => (string) $l))->all()))
                            <option value="{{ old('level', $student->level) }}" selected>{{ old('level', $student->level) }}</option>
                        @endif
                        @foreach (($levels ?? collect(['100', '200', '300', '400', '500'])) as $level)
                            <option value="{{ $level }}" {{ (string) old('level', $student->level) === (string) $level ? 'selected' : '' }}>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('level')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="department" class="form-label">Department</label>
                    <select name="department" id="department"
                        class="form-input {{ $errors->has('department') ? 'is-invalid' : '' }}">
                        <option value="">— None —</option>
                        @if (old('department', $student->department) && !in_array(old('department', $student->department), ($departments ?? collect())->pluck('name')->all()))
                            <option value="{{ old('department', $student->department) }}" selected>{{ old('department', $student->department) }}</option>
                        @endif
                        @foreach (($departments ?? collect()) as $department)
                            <option value="{{ $department->name }}" {{ old('department', $student->department) === $department->name ? 'selected' : '' }}>{{ $department->name }}</option>
                        @endforeach
                    </select>
                    @error('department')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone"
                        value="{{ old('phone', $student->phone) }}"
                        class="form-input {{ $errors->has('phone') ? 'border-red-400' : '' }}">
                    @error('phone')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" id="date_of_birth"
                        value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                        class="form-input {{ $errors->has('date_of_birth') ? 'border-red-400' : '' }}">
                    @error('date_of_birth')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="card-section mt-6">
                <div class="card-section-title">
                    <div class="card-icon bg-amber-50 text-amber-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Contact Information</h2>
                        <p class="text-xs text-slate-500">Address and next of kin details.</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" rows="3"
                        class="form-input {{ $errors->has('address') ? 'border-red-400' : '' }}">{{ old('address', $student->address) }}</textarea>
                    @error('address')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="next_of_kin" class="form-label">Next of Kin</label>
                        <input type="text" name="next_of_kin" id="next_of_kin"
                            value="{{ old('next_of_kin', $student->next_of_kin) }}"
                            class="form-input {{ $errors->has('next_of_kin') ? 'border-red-400' : '' }}">
                        @error('next_of_kin')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="next_of_kin_phone" class="form-label">Next of Kin Phone</label>
                        <input type="text" name="next_of_kin_phone" id="next_of_kin_phone"
                            value="{{ old('next_of_kin_phone', $student->next_of_kin_phone) }}"
                            class="form-input {{ $errors->has('next_of_kin_phone') ? 'border-red-400' : '' }}">
                        @error('next_of_kin_phone')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="section-actions">
                <a href="{{ route('students.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Update Student
                </button>
            </div>
        </form>
    </div>
@endsection
