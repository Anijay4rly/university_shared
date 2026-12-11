@extends('layouts.app')

@php
    $title = 'Integrations | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Integrations</h1>
                <p class="text-slate-500 mt-1">Connect external services and payment gateways.</p>
            </div>
            <a href="{{ route('integrations.create') }}" class="flex-1 lg:flex-none inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Add Integration
            </a>
        </div>
    </div>

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">#</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Type</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Endpoint</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($integrations as $integration)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-ink">{{ $integration->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 uppercase font-medium">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $integration->type === 'csee' || $integration->type === 'ascee' ? 'bg-brand-50 text-brand-700 border border-brand-100' : '' }}
                                    {{ $integration->type === 'selcom' || $integration->type === 'banking' ? 'bg-amber-50 text-amber-700 border border-amber-100' : '' }}
                                    {{ $integration->type === 'sms' ? 'bg-violet-50 text-violet-700 border border-violet-100' : '' }}">
                                    {{ ucfirst($integration->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 truncate max-w-xs">
                                {{ $integration->endpoint_url ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $integration->is_active ? 'bg-brand-50 text-brand-700 border border-brand-100' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                    {{ $integration->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('integrations.show', $integration) }}" class="px-3 py-1.5 text-brand-600 bg-brand-50 rounded-lg text-xs font-medium hover:bg-brand-100 hover:text-brand-700 transition-colors whitespace-nowrap">
                                        View
                                    </a>
                                    <a href="{{ route('integrations.edit', $integration) }}" class="px-3 py-1.5 text-amber-600 bg-amber-50 rounded-lg text-xs font-medium hover:bg-amber-100 hover:text-amber-700 transition-colors whitespace-nowrap">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('integrations.destroy', $integration) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this integration?')">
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
                                <p class="text-sm font-medium text-ink">No integrations found.</p>
                                <p class="text-xs text-slate-500 mt-1">Connect CSEE, ASCEE, Selcom, SMS, or Banking gateways.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between px-6 py-4 border-t border-slate-200 bg-slate-50">
            <div class="text-sm text-slate-500">
                Showing <span class="font-medium text-ink">{{ $integrations->firstItem() ?? 0 }}</span> to
                <span class="font-medium text-ink">{{ $integrations->lastItem() ?? 0 }}</span> of
                <span class="font-medium text-ink">{{ $integrations->total() }}</span> results
            </div>
            <div class="flex gap-2">
                {{ $integrations->links() }}
            </div>
        </div>
    </div>
@endsection
