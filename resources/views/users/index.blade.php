@extends('layouts.app')

@php
    $title = 'Users | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    @include('access-control.tabs', ['currentTab' => 'users'])

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Users</h1>
                <p class="section-subtitle">Manage user accounts and their role assignments.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('users.index') }}" class="relative flex-1 lg:w-72">
                    @if (!empty($type) && $type !== 'all')
                        <input type="hidden" name="type" value="{{ $type }}">
                    @endif
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search" style="color:#94a3b8;"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name or email..."
                           class="form-input pl-10">
                </form>
                <a href="{{ route('users.create') }}" class="btn-primary" style="text-decoration:none;">
                    <i class="fas fa-user-plus"></i>
                    <span>Add User</span>
                </a>
            </div>
        </div>

        <div class="mt-4 pt-4 flex items-center gap-3 flex-wrap" style="border-top:1px solid #e2e8f0;">
            <a href="{{ route('users.index', array_filter(['type' => 'all', 'search' => $search ?? null])) }}"
               class="{{ ($type ?? 'all') === 'all' ? 'btn-primary' : 'btn-secondary' }}"
               style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:10px;">
                <i class="fas fa-layer-group"></i>
                <span>All Users</span>
                <span style="padding:2px 8px;border-radius:9999px;font-size:12px;font-weight:700;background:#ffffff;color:#0f172a;">{{ $counts['all'] ?? 0 }}</span>
            </a>

            <a href="{{ route('users.index', array_filter(['type' => 'students', 'search' => $search ?? null])) }}"
               class="{{ ($type ?? 'all') === 'students' ? 'btn-primary' : 'btn-secondary' }}"
               style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:10px;">
                <i class="fas fa-user-graduate"></i>
                <span>Students</span>
                <span style="padding:2px 8px;border-radius:9999px;font-size:12px;font-weight:700;background:#ffffff;color:#0f172a;">{{ $counts['students'] ?? 0 }}</span>
            </a>

            <a href="{{ route('users.index', array_filter(['type' => 'workers', 'search' => $search ?? null])) }}"
               class="{{ ($type ?? 'all') === 'workers' ? 'btn-primary' : 'btn-secondary' }}"
               style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:10px;">
                <i class="fas fa-user-tie"></i>
                <span>Workers</span>
                <span style="padding:2px 8px;border-radius:9999px;font-size:12px;font-weight:700;background:#ffffff;color:#0f172a;">{{ $counts['workers'] ?? 0 }}</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 rounded-xl flex items-center gap-2 text-sm">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 rounded-xl flex items-center gap-2 text-sm text-red-700" style="border:1px solid #fecaca;">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Roles</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="text-slate-400 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="font-medium text-ink whitespace-nowrap">{{ $user->name }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ $user->email }}</td>
                            <td class="whitespace-nowrap">
                                @if ($user->student)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-50 text-brand-700 border border-brand-100">
                                        <i class="fas fa-user-graduate"></i>
                                        <span>Student</span>
                                    </span>
                                @elseif ($user->worker)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-violet-50 text-violet-700 border border-violet-100">
                                        <i class="fas fa-user-tie"></i>
                                        <span>Worker</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                        <i class="fas fa-user-shield"></i>
                                        <span>Staff</span>
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                @if ($user->roles->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($user->roles as $role)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                                <i class="fas fa-tag"></i>
                                                <span>{{ $role->name }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">No roles</span>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('users.show', $user) }}" class="px-3 py-1.5 text-brand-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>
                                    <a href="{{ route('users.edit', $user) }}" class="px-3 py-1.5 text-amber-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-edit"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-red-600 rounded-lg text-xs font-medium action-delete">
                                            <i class="fas fa-trash-alt"></i>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-slate-400" style="padding:36px 16px;">
                                <i class="fas fa-users" style="font-size:1.5rem !important;display:block;margin-bottom:8px;color:#94a3b8;"></i>
                                <div class="text-sm font-medium text-ink">No users found.</div>
                                @if (!empty($search))
                                    <div class="text-xs text-slate-500" style="margin-top:4px;">No users match "{{ $search }}".</div>
                                    <a href="{{ route('users.index', ['type' => $type ?? 'all']) }}" class="text-xs text-brand-600" style="margin-top:6px;display:inline-flex;">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-slate-50" style="border-top:1px solid #e2e8f0;">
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