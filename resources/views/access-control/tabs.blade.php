@php
    $current = $currentTab ?? request()->segment(1);
@endphp

<div class="mb-6">
    <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-xl w-fit">
        <a href="{{ route('users.index') }}"
           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ $current === 'users' ? 'bg-white text-ink shadow-sm' : 'text-slate-500 hover:text-ink' }}">
            Users
        </a>
        <a href="{{ route('roles.index') }}"
           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ $current === 'roles' ? 'bg-white text-ink shadow-sm' : 'text-slate-500 hover:text-ink' }}">
            Roles
        </a>
        <a href="{{ route('permissions.index') }}"
           class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ $current === 'permissions' ? 'bg-white text-ink shadow-sm' : 'text-slate-500 hover:text-ink' }}">
            Permissions
        </a>
    </div>
</div>
