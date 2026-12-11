@extends('layouts.app')

@php
    $title = 'Edit Role | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Edit Role</h1>
                <p class="text-slate-500 mt-1">Update {{ $role->name }} and its permissions.</p>
            </div>
            <a href="{{ route('roles.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-200 text-ink text-sm font-medium rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                <span>←</span> Back to Roles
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
        <form method="POST" action="{{ route('roles.update', $role) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 008 0z" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Role Information</h2>
                                <p class="text-xs text-slate-500">Basic details for this role.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-ink mb-1.5">Role Name</label>
                                <input type="text" name="name" id="name" required
                                    value="{{ old('name', $role->name) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all"
                                    placeholder="e.g. Administrator">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="slug" class="block text-sm font-medium text-ink mb-1.5">Slug</label>
                                <input type="text" name="slug" id="slug" required
                                    value="{{ old('slug', $role->slug) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all"
                                    placeholder="e.g. administrator">
                                <p class="mt-1 text-xs text-slate-400">URL-friendly identifier, lowercase and hyphenated.</p>
                                @error('slug')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-ink mb-1.5">Description</label>
                                <textarea name="description" id="description" rows="4"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">{{ old('description', $role->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Assign Permissions</h2>
                                <p class="text-xs text-slate-500">Select what this role can do.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($permissions as $permission)
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-brand-300 hover:bg-brand-50 transition-colors group">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" {{ in_array($permission->id, $selectedPermissionIds) ? 'checked' : '' }}
                                        class="w-4 h-4 rounded text-brand-600 border-slate-300 focus:ring-brand-600 checked:bg-brand-600 checked:border-brand-600">
                                    <span class="text-sm text-slate-600 group-hover:text-ink transition-colors">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-brand-50 rounded-2xl border border-brand-100 p-5">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-brand-100 flex items-center justify-center text-brand-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-ink mb-1">Tip</p>
                                <p class="text-xs text-brand-700">Changes apply immediately to all users with this role.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-3 lg:justify-end">
                <a href="{{ route('roles.index') }}" class="px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-ink transition-colors">
                    Cancel
                </a>
                <button type="submit" class="flex-1 lg:flex-none px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                    Update Role
                </button>
            </div>
        </form>
    </div>
@endsection
