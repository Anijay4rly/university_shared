@extends('layouts.app')

@php
    $title = 'Create Worker | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Worker</h1>
                <p class="section-subtitle">Add a new university staff member.</p>
            </div>
            <a href="{{ route('workers.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Workers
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
        <form method="POST" action="{{ route('workers.store') }}">
            @csrf

            <div class="mb-6">
                <label for="user_id" class="block text-sm font-medium text-[#111827] mb-2">User Account</label>
                <select name="user_id" id="user_id" required
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    <option value="">Select a user</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="mb-6">
                    <label for="employee_id" class="block text-sm font-medium text-[#111827] mb-2">Employee ID</label>
                    <input type="text" name="employee_id" id="employee_id" required
                        value="{{ old('employee_id') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. EMP2024001">
                    @error('employee_id')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="department" class="block text-sm font-medium text-[#111827] mb-2">Department</label>
                    <input type="text" name="department" id="department" required
                        value="{{ old('department') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. ICT, Finance, Registry">
                    @error('department')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="position" class="block text-sm font-medium text-[#111827] mb-2">Position</label>
                    <input type="text" name="position" id="position" required
                        value="{{ old('position') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. System Administrator">
                    @error('position')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="phone" class="block text-sm font-medium text-[#111827] mb-2">Phone</label>
                    <input type="text" name="phone" id="phone"
                        value="{{ old('phone') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('phone')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="hire_date" class="block text-sm font-medium text-[#111827] mb-2">Hire Date</label>
                    <input type="date" name="hire_date" id="hire_date"
                        value="{{ old('hire_date') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('hire_date')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="salary" class="block text-sm font-medium text-[#111827] mb-2">Salary</label>
                    <input type="text" name="salary" id="salary"
                        value="{{ old('salary') }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                        placeholder="e.g. 500000.00">
                    @error('salary')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="address" class="block text-sm font-medium text-[#111827] mb-2">Address</label>
                <textarea name="address" id="address" rows="3"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">{{ old('address') }}</textarea>
            </div>

            <div class="mb-6">
                <label for="date_of_birth" class="block text-sm font-medium text-[#111827] mb-2">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                @error('date_of_birth')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="flex-1 px-5 py-2.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors">
                    Create Worker
                </button>
                <a href="{{ route('workers.index') }}" class="px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
