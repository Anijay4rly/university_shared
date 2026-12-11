@php
    $current = $currentTab ?? request()->segment(1);
@endphp

<div class="mb-6">
    <div class="flex items-center gap-2 flex-wrap">
        <a href="{{ route('users.index') }}"
           class="{{ $current === 'users' ? 'btn-primary' : 'btn-secondary' }}"
           style="text-decoration:none;">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        <a href="{{ route('roles.index') }}"
           class="{{ $current === 'roles' ? 'btn-primary' : 'btn-secondary' }}"
           style="text-decoration:none;">
            <i class="fas fa-user-shield"></i>
            <span>Roles</span>
        </a>
        <a href="{{ route('permissions.index') }}"
           class="{{ $current === 'permissions' ? 'btn-primary' : 'btn-secondary' }}"
           style="text-decoration:none;">
            <i class="fas fa-key"></i>
            <span>Permissions</span>
        </a>
    </div>
</div>