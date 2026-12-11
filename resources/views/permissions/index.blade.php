@extends('layouts.app')

@php
    $title = 'Permissions | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Permissions</h1>
                <p class="section-subtitle">Control resource access precisely across your institution.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('permissions.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name or slug..."
                        class="form-input pl-10">
                </form>
                <a href="{{ route('permissions.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Create Permission
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2 rounded-xl">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">#</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Permission Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Slug</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Created</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($permissions as $permission)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $permission->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $permission->slug }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">{{ $permission->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('permissions.edit', $permission) }}" class="px-3 py-1.5 text-amber-600 bg-amber-50 rounded-lg text-xs font-medium hover:bg-amber-100 hover:text-amber-700 transition-colors whitespace-nowrap">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('permissions.destroy', $permission) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this permission?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 rounded-lg text-xs font-medium hover:bg-red-100 hover:text-red-700 transition-colors whitespace-nowrap">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-sm font-medium text-ink">No permissions found.</p>
                                @if ($search)
                                    <p class="text-xs text-slate-500 mt-1">No permissions match "{{ $search }}".</p>
                                    <a href="{{ route('permissions.index') }}" class="text-xs text-brand-600 hover:text-brand-700 mt-1 inline-block">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $permissions->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $permissions->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $permissions->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $permissions->links() }}
            </div>
        </div>
    </div>
@endsection
