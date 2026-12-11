@extends('layouts.app')

@php
    $title = 'Create Permission | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <h1 class="section-title">Create Permission</h1>
        <p class="section-subtitle">Add a new permission to your system.</p>
        <a href="{{ route('permissions.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
            <span>←</span> Back to Permissions
        </a>
    </div>

    <div class="stat-card max-w-xl">
        <form method="POST" action="{{ route('permissions.store') }}">
            @csrf

            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-[#111827] mb-2">Permission Name</label>
                <input type="text" name="name" id="name" required
                    value="{{ old('name') }}"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                    placeholder="e.g. edit_users, view_reports, manage_roles">
                @error('name')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="flex-1 px-5 py-2.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors">
                    Create Permission
                </button>
                <a href="{{ route('permissions.index') }}" class="px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
