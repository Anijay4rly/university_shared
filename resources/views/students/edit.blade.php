@extends('layouts.app')

@php
    $title = 'Edit Student | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Student</h1>
                <p class="section-subtitle">Update {{ $student->student_id }}'s record.</p>
            </div>
            <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Students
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

    <div class="stat-card max-w-2xl">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="user_id" class="block text-sm font-medium text-[#111827] mb-2">User Account</label>
                <select name="user_id" id="user_id" required
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ $student->user_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} - {{ $user->email }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="mb-6">
                    <label for="student_id" class="block text-sm font-medium text-[#111827] mb-2">Student ID</label>
                    <input type="text" name="student_id" id="student_id" required
                        value="{{ old('student_id', $student->student_id) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('student_id')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="course" class="block text-sm font-medium text-[#111827] mb-2">Course</label>
                    <input type="text" name="course" id="course" required
                        value="{{ old('course', $student->course) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('course')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="level" class="block text-sm font-medium text-[#111827] mb-2">Level</label>
                    <input type="text" name="level" id="level" required
                        value="{{ old('level', $student->level) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('level')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="department" class="block text-sm font-medium text-[#111827] mb-2">Department</label>
                    <input type="text" name="department" id="department"
                        value="{{ old('department', $student->department) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('department')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="phone" class="block text-sm font-medium text-[#111827] mb-2">Phone</label>
                    <input type="text" name="phone" id="phone"
                        value="{{ old('phone', $student->phone) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('phone')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="date_of_birth" class="block text-sm font-medium text-[#111827] mb-2">Date of Birth</label>
                    <input type="date" name="date_of_birth" id="date_of_birth"
                        value="{{ old('date_of_birth', $student->date_of_birth) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('date_of_birth')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="address" class="block text-sm font-medium text-[#111827] mb-2">Address</label>
                <textarea name="address" id="address" rows="3"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">{{ old('address', $student->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6">
                <div class="mb-6">
                    <label for="next_of_kin" class="block text-sm font-medium text-[#111827] mb-2">Next of Kin</label>
                    <input type="text" name="next_of_kin" id="next_of_kin"
                        value="{{ old('next_of_kin', $student->next_of_kin) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('next_of_kin')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="next_of_kin_phone" class="block text-sm font-medium text-[#111827] mb-2">Next of Kin Phone</label>
                    <input type="text" name="next_of_kin_phone" id="next_of_kin_phone"
                        value="{{ old('next_of_kin_phone', $student->next_of_kin_phone) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('next_of_kin_phone')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="flex-1 px-5 py-2.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors">
                    Update Student
                </button>
                <a href="{{ route('students.index') }}" class="px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
