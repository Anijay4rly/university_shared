@extends('layouts.app')

@php
    $title = 'Permissions | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    @include('access-control.tabs', ['currentTab' => 'permissions'])

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Permissions</h1>
                <p class="section-subtitle">Control resource access precisely across your institution.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('permissions.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search" style="color:#94a3b8;"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name or slug..."
                           class="form-input pl-10">
                </form>
                <a href="{{ route('permissions.create') }}" class="btn-primary" style="text-decoration:none;">
                    <i class="fas fa-plus"></i>
                    <span>Create Permission</span>
                </a>
            </div>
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
                        <th>Permission Name</th>
                        <th>Slug</th>
                        <th>Created</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permissions as $permission)
                        <tr>
                            <td class="text-slate-400 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="font-medium text-ink whitespace-nowrap">{{ $permission->name }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ $permission->slug }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ optional($permission->created_at)->format('M d, Y') ?? 'N/A' }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('permissions.show', $permission) }}" class="px-3 py-1.5 text-brand-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>
                                    <a href="{{ route('permissions.edit', $permission) }}" class="px-3 py-1.5 text-amber-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-edit"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('permissions.destroy', $permission) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this permission?')">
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
                            <td colspan="5" class="text-center text-slate-400" style="padding:36px 16px;">
                                <i class="fas fa-key" style="font-size:1.5rem !important;display:block;margin-bottom:8px;color:#94a3b8;"></i>
                                <div class="text-sm font-medium text-ink">No permissions found.</div>
                                @if (!empty($search))
                                    <div class="text-xs text-slate-500" style="margin-top:4px;">No permissions match "{{ $search }}".</div>
                                    <a href="{{ route('permissions.index') }}" class="text-xs text-brand-600" style="margin-top:6px;display:inline-flex;">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-slate-50" style="border-top:1px solid #e2e8f0;">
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