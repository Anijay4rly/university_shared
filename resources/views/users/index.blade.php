@extends('layouts.app')

@php
    $title = 'Users | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    @include('access-control.tabs', ['currentTab' => 'users'])

    <!-- Type filter tabs -->
    <div class="mb-6">
        <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-xl w-fit">
            <a href="{{ route('users.index', ['type' => 'all']) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ ($type ?? 'all') === 'all' ? 'bg-white text-ink shadow-sm' : 'text-slate-500 hover:text-ink' }}">
                All Users <span class="ml-1 text-xs px-1.5 py-0.5 rounded-full {{ ($type ?? 'all') === 'all' ? 'bg-brand-100 text-brand-700' : 'bg-slate-200 text-slate-600' }}">{{ $counts['all'] ?? 0 }}</span>
            </a>
            <a href="{{ route('users.index', ['type' => 'students']) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ ($type ?? 'all') === 'students' ? 'bg-white text-ink shadow-sm' : 'text-slate-500 hover:text-ink' }}">
                Students <span class="ml-1 text-xs px-1.5 py-0.5 rounded-full {{ ($type ?? 'all') === 'students' ? 'bg-brand-100 text-brand-700' : 'bg-slate-200 text-slate-600' }}">{{ $counts['students'] ?? 0 }}</span>
            </a>
            <a href="{{ route('users.index', ['type' => 'workers']) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ ($type ?? 'all') === 'workers' ? 'bg-white text-ink shadow-sm' : 'text-slate-500 hover:text-ink' }}">
                Workers <span class="ml-1 text-xs px-1.5 py-0.5 rounded-full {{ ($type ?? 'all') === 'workers' ? 'bg-brand-100 text-brand-700' : 'bg-slate-200 text-slate-600' }}">{{ $counts['workers'] ?? 0 }}</span>
            </a>
        </div>
    </div>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Users</h1>
                <p class="section-subtitle">Manage user accounts and their role assignments.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('users.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name or email..."
                        class="form-input pl-10">
                </form>
                <a href="{{ route('users.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Add User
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
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Type</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Roles</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($user->student)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-50 text-brand-700 border border-brand-100">Student</span>
                                @elseif ($user->worker)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-violet-50 text-violet-700 border border-violet-100">Worker</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Staff</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($user->roles->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($user->roles as $role)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                                {{ $role->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">No roles</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('users.show', $user) }}" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">
                                        View
                                    </a>
                                    <a href="{{ route('users.edit', $user) }}" class="px-3 py-1.5 text-amber-600 bg-amber-50 rounded-lg text-xs font-medium hover:bg-amber-100 hover:text-amber-700 transition-colors whitespace-nowrap">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?')">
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
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-sm font-medium text-ink">No users found.</p>
                                @if ($search)
                                    <p class="text-xs text-slate-500 mt-1">No users match "{{ $search }}".</p>
                                    <a href="{{ route('users.index') }}" class="text-xs text-brand-600 hover:text-brand-700 mt-1 inline-block">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $users->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $users->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $users->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
