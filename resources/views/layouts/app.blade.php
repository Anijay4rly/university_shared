@php
    $appName = config('app.name', 'Laravel');
    $user = auth()->user();

    // Sidebar navigation — edit route names to match your routes/web.php.
    // Items whose route doesn't exist are skipped automatically.
    $navGroups = [
        'Main' => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'match' => 'dashboard',
             'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ['label' => 'Applications', 'route' => 'applications.index', 'match' => 'applications.*',
             'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ],
        'Academic' => [
            ['label' => 'Departments', 'route' => 'departments.index', 'match' => 'departments.*',
             'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['label' => 'Programmes', 'route' => 'programmes.index', 'match' => 'programmes.*',
             'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 01-2 2zm-2 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2'],
            ['label' => 'Courses', 'route' => 'courses.index', 'match' => 'courses.*',
             'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 10v2a2 2 0 002 2h2a2 2 0 002-2v2m0-6V4m6 6v10a2 2 0 002 2h2a2 2 0 002-2v6m-6-6h6'],
            ['label' => 'Grades', 'route' => 'grades.index', 'match' => 'grades.*',
             'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Academic Years', 'route' => 'academic-years.index', 'match' => 'academic-years.*',
             'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ],
        'Records' => [
            ['label' => 'Students', 'route' => 'students.index', 'match' => 'students.*',
             'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
            ['label' => 'Workers', 'route' => 'workers.index', 'match' => 'workers.*',
             'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            ['label' => 'Results', 'route' => 'results.index', 'match' => 'results.*',
             'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ],
        'Access control' => [
            ['label' => 'Users', 'route' => 'users.index', 'match' => 'users.*',
             'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['label' => 'Roles', 'route' => 'roles.index', 'match' => 'roles.*',
             'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
            ['label' => 'Permissions', 'route' => 'permissions.index', 'match' => 'permissions.*',
             'icon' => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'],
        ],
        'Integrations' => [
            ['label' => 'Integrations', 'route' => 'integrations.index', 'match' => 'integrations.*',
             'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ],
    ];

    $initials = $user
        ? collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('')
        : '?';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? $appName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Instrument Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a' },
                        ink: '#0f172a',
                    },
                }
            }
        }
    </script>
    <style>
        .scrollbar-thin::-webkit-scrollbar { width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 9999px; }

        .stat-card {
            background-color: #ffffff;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        .section-header {
            margin-bottom: 2rem;
        }
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.025em;
        }
        .section-subtitle {
            color: #64748b;
            margin-top: 0.25rem;
            font-size: 0.875rem;
        }
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.5);
        }
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #0f172a;
            margin-bottom: 0.375rem;
        }
        .form-error {
            margin-top: 0.25rem;
            font-size: 0.75rem;
            color: #dc2626;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.75rem;
            background-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 1px 2px 0 rgba(37, 99, 235, 0.2);
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            box-shadow: 0 1px 2px 0 rgba(29, 78, 216, 0.3);
        }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            color: #4b5563;
            transition: all 0.2s;
        }
        .btn-secondary:hover {
            background-color: #f9fafb;
            color: #0f172a;
        }
        .btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.75rem;
            border: 1px solid #fecaca;
            color: #dc2626;
            transition: all 0.2s;
        }
        .btn-danger:hover {
            background-color: #fef2f2;
            color: #b91c1c;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.125rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 9999px;
            border-width: 1px;
        }
        .badge-brand {
            background-color: #eff6ff;
            border-color: #dbeafe;
            color: #1d4ed8;
        }
        .badge-amber {
            background-color: #fef3c7;
            border-color: #fcd34d;
            color: #a16207;
        }
        .badge-emerald {
            background-color: #d1fae5;
            border-color: #86efac;
            color: #047857;
        }
        .badge-red {
            background-color: #fee2e2;
            border-color: #fecaca;
            color: #b91c1c;
        }
        .card-section {
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        .card-section-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .section-actions {
            margin-top: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        @media (min-width: 1024px) {
            .section-actions { justify-content: flex-end; }
        }
    </style>

    @stack('styles')
</head>
<body class="h-full font-sans antialiased bg-slate-50 text-ink">

<div class="flex h-full">

    <!-- ============ SIDEBAR ============ -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-ink/40 backdrop-blur-sm hidden lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full lg:translate-x-0 lg:static lg:z-auto flex flex-col bg-white border-r border-slate-200 transition-transform duration-300">
        <div class="h-16 shrink-0 flex items-center justify-between px-6 border-b border-slate-100">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-lg">
                <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-900 text-white text-sm shadow-lg shadow-brand-600/30">{{ strtoupper(substr($appName, 0, 1)) }}</span>
                {{ $appName }}
            </a>
            <button id="sidebar-close" class="lg:hidden p-2 -mr-2 rounded-lg text-slate-500 hover:bg-slate-100" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto scrollbar-thin px-4 py-6 space-y-7">
            @foreach ($navGroups as $group => $items)
                @php $items = array_filter($items, fn ($i) => Route::has($i['route'])); @endphp
                @if (count($items))
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $group }}</p>
                        <ul class="space-y-1">
                            @foreach ($items as $item)
                                @php $active = request()->routeIs($item['match']); @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                       class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                                              {{ $active ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-ink' }}">
                                        <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                                        </svg>
                                        {{ $item['label'] }}
                                        @if ($active)
                                            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-brand-600"></span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </nav>

        @if ($user)
            <div class="shrink-0 p-4 border-t border-slate-100">
                <div class="flex items-center gap-3 p-2 rounded-xl">
                    <span class="grid place-items-center w-10 h-10 rounded-full bg-gradient-to-br from-brand-100 to-violet-100 text-brand-700 text-sm font-bold">{{ $initials }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold truncate">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                    </div>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Sign out" aria-label="Sign out">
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
        <header class="sticky top-0 z-30 h-16 shrink-0 flex items-center gap-4 px-4 lg:px-8 bg-white/80 backdrop-blur-xl border-b border-slate-200/70">
            <button id="sidebar-open" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Open menu">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <div class="hidden sm:block">
                <h1 class="text-lg font-bold leading-tight">{{ $title ?? 'Dashboard' }}</h1>
            </div>

            <div class="flex-1 max-w-md ml-auto sm:ml-8">
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" placeholder="Search…" class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-100 border border-transparent text-sm placeholder-slate-400 focus:bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition">
                </div>
            </div>

            <div class="flex items-center gap-2 ml-auto">
                <button class="relative p-2.5 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-ink transition" aria-label="Notifications">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                </button>

                @if ($user)
                    <div class="relative">
                        <button id="user-menu-btn" class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-xl hover:bg-slate-100 transition" aria-expanded="false">
                            <span class="grid place-items-center w-8 h-8 rounded-full bg-gradient-to-br from-brand-600 to-brand-900 text-white text-xs font-bold">{{ $initials }}</span>
                            <svg class="hidden sm:block w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="user-menu" class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-slate-200 shadow-xl shadow-slate-200/60 py-2">
                            <div class="px-4 py-2 border-b border-slate-100 mb-1">
                                <p class="text-sm font-semibold truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                            </div>
                            @if (Route::has('profile.edit'))
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-ink">Profile</a>
                            @endif
                            <a href="{{ url('/') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-ink">Public site</a>
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Sign out</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <div class="flex-1 overflow-y-auto scrollbar-thin p-4 sm:p-6 lg:p-8">
                @foreach (['success' => 'emerald', 'error' => 'red', 'status' => 'brand'] as $key => $tone)
                    @if (session($key))
                        <div class="mb-6 px-5 py-3.5 rounded-2xl border text-sm font-medium
                            {{ $tone === 'emerald' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : '' }}
                            {{ $tone === 'red' ? 'bg-red-50 border-red-200 text-red-800' : '' }}
                            {{ $tone === 'brand' ? 'bg-brand-50 border-brand-200 text-brand-800' : '' }}">
                            {{ session($key) }}
                        </div>
                    @endif
                @endforeach

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="shrink-0 border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
                <div class="border-t border-slate-200 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm">
                    <p class="text-slate-500">
                        &copy; {{ now()->year }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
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