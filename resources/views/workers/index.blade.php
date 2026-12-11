@extends('layouts.app')

@php
    $title = 'Workers | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Workers</h1>
                <p class="section-subtitle">Manage university staff and worker records.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('workers.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search" style="color:#94a3b8;"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by employee ID, name, or email..." class="form-input pl-10">
                </form>
                <a href="{{ route('workers.create') }}" class="btn-primary">
                    <i class="fas fa-user-plus"></i>
                    <span>Add Worker</span>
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
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($workers as $worker)
                        <tr>
                            <td class="text-slate-400 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="font-medium text-ink whitespace-nowrap">{{ $worker->employee_id }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ $worker->user->name ?? 'N/A' }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ $worker->user->email ?? 'N/A' }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ $worker->department }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ $worker->position }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    @if (!empty($worker->certificate))
                                        <a href="{{ route('workers.certificate.download', $worker) }}" class="px-3 py-1.5 text-emerald-700 rounded-lg text-xs font-medium">
                                            <i class="fas fa-download"></i>
                                            <span>Certificate</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('workers.show', $worker) }}" class="px-3 py-1.5 text-brand-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>
                                    <a href="{{ route('workers.edit', $worker) }}" class="px-3 py-1.5 text-amber-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-edit"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('workers.destroy', $worker) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this worker?')">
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
                            <td colspan="7" class="text-center text-slate-400" style="padding:36px 16px;">
                                <i class="fas fa-users" style="font-size:1.5rem !important;display:block;margin-bottom:8px;color:#94a3b8;"></i>
                                <div class="text-sm font-medium text-ink">No workers found.</div>
                                @if (!empty($search))
                                    <div class="text-xs text-slate-500" style="margin-top:4px;">No workers match "{{ $search }}".</div>
                                    <a href="{{ route('workers.index') }}" class="text-xs text-brand-600" style="margin-top:6px;display:inline-flex;">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-slate-50" style="border-top:1px solid #e2e8f0;">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $workers->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $workers->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $workers->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $workers->links() }}
            </div>
        </div>
    </div>
@endsection