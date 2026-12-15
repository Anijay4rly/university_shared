@php
    $appName = config('app.name', 'Laravel');
    $user = auth()->user();

    // Sidebar navigation — edit route names to match your routes/web.php.
    // Items whose route doesn't exist are skipped automatically.
    // An item with 'children' renders as an expandable submenu.
    $icons = [
        'dashboard'    => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-3a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z',
        'applications' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'students'     => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z',
        'workers'      => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'results'      => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'users'        => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        'roles'        => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'permissions'  => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z',
        'config'       => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'integrations' => 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z',
    ];

    $link = fn ($label, $route, $icon = null) => [
        'label' => $label,
        'route' => $route,
        'match' => str_contains($route, '.') ? \Illuminate\Support\Str::beforeLast($route, '.') . '.*' : $route,
        'icon'  => $icon ? $icons[$icon] : null,
    ];

    $navGroups = [
        'Overview' => [
            $link('Dashboard', 'dashboard', 'dashboard'),
            $link('Applications', 'applications.index', 'applications'),
        ],
        'Academic records' => [
            $link('Results', 'results.index', 'results'),
        ],
        'Configuration' => [
            [
                'label' => 'Configuration',
                'key'   => 'configuration',
                'icon'  => $icons['config'],
                // Lookup tables — in the order they depend on each other
                'children' => [
                    $link('Academic Years', 'academic-years.index'),
                    $link('Semesters', 'semesters.index'),
                    $link('Departments', 'departments.index'),
                    $link('Programmes', 'programmes.index'),
                    $link('Courses', 'courses.index'),
                    $link('Education Levels', 'education-levels.index'),
                    $link('Grades', 'grades.index'),
                    $link('Integrations', 'integrations.index'),
                    $link('Fee Structure', 'fee-structures.index'),
                    $link('Packages', 'packages.index'),
                    $link('Subscriptions', 'subscriptions.index'),
                    $link('Users', 'users.index', 'users'),
                    $link('Roles', 'roles.index', 'roles'),
                    $link('Permissions', 'permissions.index', 'permissions'),
                ],
            ],
        ],
    ];

    // Drop links whose route doesn't exist, then empty submenus and groups
    $navGroups = collect($navGroups)
        ->map(fn ($items) => collect($items)->map(function ($item) {
            if (isset($item['children'])) {
                $item['children'] = array_values(array_filter($item['children'], fn ($c) => Route::has($c['route'])));
                $item['active'] = collect($item['children'])->contains(fn ($c) => request()->routeIs($c['match']));
                return count($item['children']) ? $item : null;
            }
            return Route::has($item['route']) ? $item : null;
        })->filter()->values()->all())
        ->filter(fn ($items) => count($items))
        ->all();
    $initials = $user
        ? collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('')
        : '?';

    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' | ' . $appName : $appName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        // Restore collapsed sidebar before paint (desktop only)
        try { if (localStorage.getItem('sidebar-collapsed') === '1') document.documentElement.dataset.collapsed = '1'; } catch (e) {}
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Instrument Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' },
                        ink: '#0f172a',
                    },
                }
            }
        }
    </script>
    <style>
        /* ---------- Scrollbars ---------- */
        .scrollbar-thin::-webkit-scrollbar { width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        .scrollbar-dark::-webkit-scrollbar { width: 6px; }
        .scrollbar-dark::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 9999px; }

        /* ---------- Collapsed sidebar (desktop) ---------- */
        @media (min-width: 1024px) {
            #sidebar { transition: width .25s ease; }
            html[data-collapsed] #sidebar { width: 5rem; }
            html[data-collapsed] .sidebar-label,
            html[data-collapsed] .sidebar-group-label,
            html[data-collapsed] .sidebar-user-info { display: none; }
            html[data-collapsed] .sidebar-link,
            html[data-collapsed] .sidebar-brand,
            html[data-collapsed] .sidebar-user { justify-content: center; }
            html[data-collapsed] .sidebar-group { padding-top: .5rem; border-top: 1px solid rgba(255,255,255,.06); }
            html[data-collapsed] .sidebar-group:first-child { border-top: 0; }
            html[data-collapsed] #collapse-icon { transform: rotate(180deg); }
            /* Collapsed sidebar: submenus become a hover flyout */
            html[data-collapsed] .submenu { position: relative; }
            html[data-collapsed] .submenu-panel {
                display: none; position: absolute; left: calc(100% + .75rem); top: 0; z-index: 60;
                min-width: 13rem; padding: .5rem; border-radius: .75rem;
                background: #0f172a; border: 1px solid rgba(255,255,255,.08); box-shadow: 0 20px 40px -12px rgba(0,0,0,.5);
            }
            html[data-collapsed] .submenu:hover .submenu-panel { display: block; }
            html[data-collapsed] .submenu-panel li { margin-left: 0; padding-left: 0; border-left: 0; }
            html[data-collapsed] .submenu-panel a > span { display: none; }
        }

        /* ---------- Expandable submenus ---------- */
        .submenu-panel { grid-template-rows: 0fr; }
        .submenu[data-open="1"] .submenu-panel { grid-template-rows: 1fr; }
        .submenu[data-open="1"] .submenu-chevron { transform: rotate(90deg); }

        /* ---------- Shared page helpers ---------- */
        .stat-card {
            background: #fff; border-radius: 1rem; border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px rgba(15,23,42,.04);
        }
        .section-header { margin-bottom: 2rem; }
        .section-title { font-size: 1.5rem; font-weight: 800; color: #0f172a; letter-spacing: -0.025em; line-height: 1.2; }
        .section-subtitle { color: #64748b; margin-top: .25rem; font-size: .875rem; }

        .form-input {
            width: 100%; padding: .7rem 1rem; background: #fff;
            border: 1px solid #e2e8f0; border-radius: .75rem; color: #0f172a;
            font-size: .875rem; outline: none; transition: border-color .15s, box-shadow .15s;
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-input:focus { border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37,99,235,.1); }
        .form-label { display: block; font-size: .875rem; font-weight: 600; color: #0f172a; margin-bottom: .4rem; }
        .form-error { margin-top: .35rem; font-size: .75rem; color: #dc2626; }

        .btn-primary, .btn-secondary, .btn-danger {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            padding: .65rem 1.15rem; font-size: .875rem; font-weight: 600; border-radius: .75rem;
            transition: all .15s; white-space: nowrap;
        }
        .btn-primary { background: #2563eb; color: #fff; box-shadow: 0 6px 16px -6px rgba(37,99,235,.55); }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-secondary { background: #fff; border: 1px solid #e2e8f0; color: #334155; }
        .btn-secondary:hover { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
        .btn-danger { background: #fff; border: 1px solid #fecaca; color: #dc2626; }
        .btn-danger:hover { background: #fef2f2; color: #b91c1c; }
        .btn-primary:focus-visible, .btn-secondary:focus-visible, .btn-danger:focus-visible {
            outline: none; box-shadow: 0 0 0 4px rgba(37,99,235,.2);
        }

        .badge {
            display: inline-flex; align-items: center; gap: .3rem;
            padding: .15rem .6rem; font-size: .75rem; font-weight: 600;
            border-radius: 9999px; border: 1px solid transparent;
        }
        .badge-brand   { background: #eff6ff; border-color: #dbeafe; color: #1d4ed8; }
        .badge-amber   { background: #fffbeb; border-color: #fde68a; color: #b45309; }
        .badge-emerald { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
        .badge-red     { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
        .badge-slate   { background: #f1f5f9; border-color: #e2e8f0; color: #475569; }

        .card-section {
            background: #fff; padding: 1.5rem; border-radius: 1rem;
            border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(15,23,42,.04);
        }
        .card-section-title { display: flex; align-items: center; gap: .75rem; margin-bottom: 1.25rem; }
        .card-icon {
            display: flex; align-items: center; justify-content: center;
            width: 2.5rem; height: 2.5rem; border-radius: .75rem;
            font-size: 1rem; font-weight: 700; flex-shrink: 0;
        }
        .section-actions { margin-top: 2rem; display: flex; align-items: center; gap: .75rem; }
        @media (min-width: 1024px) { .section-actions { justify-content: flex-end; } }
    </style>

    @stack('styles')
</head>
<body class="h-full font-sans antialiased bg-slate-100/70 text-ink">

<div class="flex h-full">

    <!-- ============ SIDEBAR ============ -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-ink/50 backdrop-blur-sm hidden lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full lg:translate-x-0 lg:static lg:z-auto flex flex-col bg-ink text-slate-400 transition-transform duration-300">
        <!-- Brand -->
        <div class="sidebar-brand h-16 shrink-0 flex items-center justify-between gap-2 px-5">
            <a href="{{ route(Route::has('dashboard') ? 'dashboard' : 'login') }}" class="flex items-center gap-3 min-w-0">
                <span class="grid place-items-center w-9 h-9 shrink-0 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white text-sm font-bold shadow-lg shadow-brand-600/40">{{ strtoupper(substr($appName, 0, 1)) }}</span>
                <span class="sidebar-label font-bold text-white text-lg truncate">{{ $appName }}</span>
            </a>
            <button id="sidebar-close" class="lg:hidden p-2 -mr-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto scrollbar-dark px-3 py-4 space-y-6">
            @foreach ($navGroups as $group => $items)
                <div class="sidebar-group">
                    <p class="sidebar-group-label px-3 mb-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-500">{{ $group }}</p>
                    <ul class="space-y-0.5">
                        @foreach ($items as $item)
                            @if (isset($item['children']))
                                {{-- Expandable submenu (e.g. Configuration) --}}
                                @php $open = $item['active']; @endphp
                                <li class="submenu" data-key="{{ $item['key'] }}" data-open="{{ $open ? '1' : '0' }}">
                                    <button type="button" title="{{ $item['label'] }}" aria-expanded="{{ $open ? 'true' : 'false' }}"
                                        class="submenu-toggle sidebar-link group relative w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                                               {{ $open ? 'text-white' : 'hover:bg-white/5 hover:text-white' }}">
                                        @if ($open)
                                            <span class="absolute left-0 top-1/2 -translate-y-1/2 -ml-3 w-1 h-6 rounded-r-full bg-brand-500"></span>
                                        @endif
                                        <svg class="w-5 h-5 shrink-0 {{ $open ? 'text-brand-400' : 'text-slate-500 group-hover:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                                        </svg>
                                        <span class="sidebar-label truncate flex-1 text-left">{{ $item['label'] }}</span>
                                        <span class="sidebar-label badge-count text-[10px] font-semibold px-1.5 py-0.5 rounded-md bg-white/5 text-slate-400">{{ count($item['children']) }}</span>
                                        <svg class="sidebar-label submenu-chevron w-4 h-4 shrink-0 text-slate-500 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </button>

                                    <div class="submenu-panel grid transition-[grid-template-rows] duration-200">
                                        <ul class="overflow-hidden">
                                            <li class="relative ml-[1.4rem] mt-1 mb-1 pl-4 border-l border-white/10 space-y-0.5">
                                                @foreach ($item['children'] as $child)
                                                    @php $childActive = request()->routeIs($child['match']); @endphp
                                                    <a href="{{ route($child['route']) }}"
                                                       class="relative flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] transition
                                                              {{ $childActive ? 'bg-white/10 text-white font-semibold' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                                        <span class="absolute -left-[1.03rem] top-1/2 -translate-y-1/2 w-2 h-2 rounded-full border-2 {{ $childActive ? 'bg-brand-500 border-brand-500' : 'bg-ink border-slate-600' }}"></span>
                                                        {{ $child['label'] }}
                                                    </a>
                                                @endforeach
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            @else
                                @php $active = request()->routeIs($item['match']); @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                                       class="sidebar-link group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                                              {{ $active ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                                        @if ($active)
                                            <span class="absolute left-0 top-1/2 -translate-y-1/2 -ml-3 w-1 h-6 rounded-r-full bg-brand-500"></span>
                                        @endif
                                        <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-brand-400' : 'text-slate-500 group-hover:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                                        </svg>
                                        <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <!-- User -->
        @if ($user)
            <div class="shrink-0 p-3 border-t border-white/5">
                <div class="sidebar-user flex items-center gap-3 p-2.5 rounded-xl bg-white/5">
                    <span class="grid place-items-center w-9 h-9 shrink-0 rounded-full bg-gradient-to-br from-brand-400 to-violet-500 text-white text-xs font-bold" title="{{ $user->name }}">{{ $initials }}</span>
                    <div class="sidebar-user-info min-w-0 flex-1">
                        <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                    </div>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="sidebar-user-info">
                            @csrf
                            <button type="submit" class="p-2 rounded-lg text-slate-500 hover:text-red-400 hover:bg-white/5 transition" title="Sign out" aria-label="Sign out">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </aside>

    <!-- ============ MAIN COLUMN ============ -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Topbar -->
        <header class="sticky top-0 z-30 h-16 shrink-0 flex items-center gap-3 px-4 lg:px-8 bg-white/80 backdrop-blur-xl border-b border-slate-200/70">
            <button id="sidebar-open" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Open menu">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <button id="sidebar-collapse" class="hidden lg:grid place-items-center w-9 h-9 -ml-2 rounded-lg text-slate-500 hover:text-ink hover:bg-slate-100 transition" aria-label="Collapse sidebar" title="Collapse sidebar">
                <svg id="collapse-icon" class="w-5 h-5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
            </button>

            <div class="min-w-0">
                <h1 class="text-base sm:text-lg font-bold leading-tight truncate">{{ $title ?? 'Dashboard' }}</h1>
                @if ($user)
                    <p class="hidden sm:block text-xs text-slate-500 truncate">{{ $greeting }}, {{ \Illuminate\Support\Str::before($user->name, ' ') ?: $user->name }} · {{ now()->format('l, j F Y') }}</p>
                @endif
            </div>

            <div class="hidden md:block flex-1 max-w-sm ml-auto">
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" placeholder="Search…" class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-100 border border-transparent text-sm placeholder-slate-400 focus:bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition">
                </div>
            </div>

            <div class="flex items-center gap-1 ml-auto md:ml-2">
                <button class="relative p-2.5 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-ink transition" aria-label="Notifications">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                </button>

                @if ($user)
                    <div class="relative">
                        <button id="user-menu-btn" class="flex items-center gap-2 p-1 rounded-xl hover:bg-slate-100 transition" aria-expanded="false" aria-haspopup="true">
                            <span class="grid place-items-center w-8 h-8 rounded-full bg-gradient-to-br from-brand-500 to-violet-500 text-white text-xs font-bold">{{ $initials }}</span>
                            <svg class="hidden sm:block w-4 h-4 text-slate-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="user-menu" class="hidden absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-slate-200 shadow-xl shadow-slate-900/10 p-1.5">
                            <div class="flex items-center gap-3 px-3 py-3 mb-1 border-b border-slate-100">
                                <span class="grid place-items-center w-9 h-9 rounded-full bg-gradient-to-br from-brand-500 to-violet-500 text-white text-xs font-bold">{{ $initials }}</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold truncate">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                                </div>
                            </div>
                            @if (Route::has('profile.edit'))
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-50 hover:text-ink">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Profile
                                </a>
                            @endif
                            <a href="{{ url('/') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-50 hover:text-ink">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                Public site
                            </a>
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Sign out
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 overflow-y-auto scrollbar-thin flex flex-col">
            <div class="flex-1 w-full max-w-[1600px] mx-auto p-4 sm:p-6 lg:p-8">
                @php
                    $flashes = [
                        'success' => ['bg-emerald-50 border-emerald-200 text-emerald-800', 'text-emerald-500', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                        'error'   => ['bg-red-50 border-red-200 text-red-800', 'text-red-500', 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        'status'  => ['bg-brand-50 border-brand-200 text-brand-800', 'text-brand-500', 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];
                @endphp
                @foreach ($flashes as $key => [$box, $iconColor, $iconPath])
                    @if (session($key))
                        <div class="flash mb-6 flex items-start gap-3 px-4 py-3.5 rounded-2xl border text-sm font-medium {{ $box }}">
                            <svg class="w-5 h-5 shrink-0 {{ $iconColor }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"/></svg>
                            <p class="flex-1 pt-px">{{ session($key) }}</p>
                            <button type="button" onclick="this.closest('.flash').remove()" class="p-0.5 rounded-md opacity-60 hover:opacity-100" aria-label="Dismiss">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
                            </button>
                        </div>
                    @endif
                @endforeach

                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="shrink-0 border-t border-slate-200 bg-white/60">
                <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <p>&copy; {{ now()->year }} {{ $appName }}. All rights reserved.</p>
                    @if ($user)
                        <p>Signed in as <span class="font-medium text-slate-700">{{ $user->name }}</span></p>
                    @endif
                </div>
            </footer>
        </main>
    </div>
</div>

<script>
    // Mobile sidebar
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const setSidebar = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
    };
    document.getElementById('sidebar-open').addEventListener('click', () => setSidebar(true));
    document.getElementById('sidebar-close').addEventListener('click', () => setSidebar(false));
    overlay.addEventListener('click', () => setSidebar(false));

    // Desktop collapse (remembered per browser)
    document.getElementById('sidebar-collapse').addEventListener('click', () => {
        const root = document.documentElement;
        const collapsed = !root.dataset.collapsed;
        if (collapsed) root.dataset.collapsed = '1'; else delete root.dataset.collapsed;
        try { localStorage.setItem('sidebar-collapsed', collapsed ? '1' : '0'); } catch (e) {}
    });

    // Expandable sidebar submenus (open state remembered per browser)
    document.querySelectorAll('.submenu').forEach((menu) => {
        const key = 'submenu-' + menu.dataset.key;
        const btn = menu.querySelector('.submenu-toggle');
        try {
            // A submenu containing the current page always starts open
            if (menu.dataset.open !== '1' && localStorage.getItem(key) === '1') menu.dataset.open = '1';
        } catch (e) {}
        btn.setAttribute('aria-expanded', menu.dataset.open === '1');

        btn.addEventListener('click', () => {
            if (document.documentElement.dataset.collapsed && window.innerWidth >= 1024) return; // flyout on hover instead
            const open = menu.dataset.open !== '1';
            menu.dataset.open = open ? '1' : '0';
            btn.setAttribute('aria-expanded', open);
            try { localStorage.setItem(key, open ? '1' : '0'); } catch (e) {}
        });
    });

    // User dropdown
    const userBtn = document.getElementById('user-menu-btn');
    const userMenu = document.getElementById('user-menu');
    if (userBtn) {
        userBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = userMenu.classList.toggle('hidden') === false;
            userBtn.setAttribute('aria-expanded', open);
        });
        document.addEventListener('click', (e) => {
            if (!userMenu.contains(e.target)) userMenu.classList.add('hidden');
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { setSidebar(false); userMenu?.classList.add('hidden'); }
    });
</script>

@stack('scripts')
</body>
</html>