@extends('layouts.app')

@php
    $title = 'Academic Years | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Academic Years</h1>
                <p class="section-subtitle">Manage academic sessions and calendars.</p>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <form method="GET" action="{{ route('academic-years.index') }}" class="relative flex-1 lg:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search" style="color:#94a3b8;"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by year..."
                           class="form-input pl-10">
                </form>
                <a href="{{ route('academic-years.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i>
                    <span>Create Academic Year</span>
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
                        <th>Year</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($years as $year)
                        <tr>
                            <td class="text-slate-400 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="font-medium text-ink uppercase whitespace-nowrap">{{ $year->year }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ optional($year->start_date)->format('M j, Y') ?? 'N/A' }}</td>
                            <td class="text-slate-600 whitespace-nowrap">{{ optional($year->end_date)->format('M j, Y') ?? 'N/A' }}</td>
                            <td class="whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $year->is_active ? 'badge-emerald' : 'badge-red' }}">
                                    <i class="fas {{ $year->is_active ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                    <span>{{ $year->is_active ? 'Active' : 'Inactive' }}</span>
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('academic-years.show', $year) }}" class="px-3 py-1.5 text-brand-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>
                                    <a href="{{ route('academic-years.edit', $year) }}" class="px-3 py-1.5 text-amber-600 rounded-lg text-xs font-medium">
                                        <i class="fas fa-edit"></i>
                                        <span>Edit</span>
                                    </a>
                                    @if ($year->is_active)
                                        <form method="POST" action="{{ route('academic-years.activate', $year) }}" style="display:inline;" onsubmit="return confirm('Deactivate this academic year?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 text-slate-600 rounded-lg text-xs font-medium" style="background:#f1f5f9;">
                                                <i class="fas fa-ban"></i>
                                                <span>Deactivate</span>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('academic-years.activate', $year) }}" style="display:inline;" onsubmit="return confirm('Activate this academic year?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 text-brand-600 rounded-lg text-xs font-medium" style="background:#eff6ff;">
                                                <i class="fas fa-check"></i>
                                                <span>Activate</span>
                                            </button>
                                        </form>
                                    @endif
                                    @if (!$year->is_active)
                                        <form method="POST" action="{{ route('academic-years.destroy', $year) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this academic year?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 text-red-600 rounded-lg text-xs font-medium action-delete">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled class="px-3 py-1.5 text-slate-400 rounded-lg text-xs font-medium" style="background:#f1f5f9;opacity:0.65;cursor:not-allowed;" title="Deactivate before deleting">
                                            <i class="fas fa-trash-alt"></i>
                                            <span>Delete</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-slate-400" style="padding:36px 16px;">
                                <i class="fas fa-calendar-alt" style="font-size:1.5rem !important;display:block;margin-bottom:8px;color:#94a3b8;"></i>
                                <div class="text-sm font-medium text-ink">No academic years found.</div>
                                @if (!empty($search))
                                    <div class="text-xs text-slate-500" style="margin-top:4px;">No academic years match "{{ $search }}".</div>
                                    <a href="{{ route('academic-years.index') }}" class="text-xs text-brand-600" style="margin-top:6px;display:inline-flex;">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-slate-50" style="border-top:1px solid #e2e8f0;">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $years->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $years->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $years->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $years->links() }}
            </div>
        </div>
    </div>
@endsection