@php
    $appName = config('app.name', 'Laravel');
    $canLogin = Route::has('login');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName }}</title>
    <meta name="description" content="Complete university management system with role-based access control for students, workers, and academic results.">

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
                    keyframes: {
                        float: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                        fadeUp: { '0%': { opacity: 0, transform: 'translateY(16px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
                    },
                    animation: {
                        float: 'float 6s ease-in-out infinite',
                        'fade-up': 'fadeUp .7s ease-out both',
                    },
                }
            }
        }
    </script>
    <style>
        .grid-bg {
            background-image:
                linear-gradient(to right, rgba(15,23,42,.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15,23,42,.05) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse at center top, black 30%, transparent 75%);
            -webkit-mask-image: radial-gradient(ellipse at center top, black 30%, transparent 75%);
        }
    </style>
</head>
<body class="font-sans antialiased bg-white text-ink">

    <!-- ============ HEADER ============ -->
    <header id="site-header" class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-lg">
                    <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-900 text-white text-sm shadow-lg shadow-brand-600/30">
                        {{ strtoupper(substr($appName, 0, 1)) }}
                    </span>
                    {{ $appName }}
                </a>

                <nav class="hidden lg:flex items-center gap-1 text-sm font-medium text-slate-600">
                    <a href="#features" class="px-4 py-2 rounded-lg hover:text-ink hover:bg-slate-100 transition">Features</a>
                    <a href="#how-it-works" class="px-4 py-2 rounded-lg hover:text-ink hover:bg-slate-100 transition">How It Works</a>
                    <a href="#stats" class="px-4 py-2 rounded-lg hover:text-ink hover:bg-slate-100 transition">Stats</a>
                    <a href="#testimonials" class="px-4 py-2 rounded-lg hover:text-ink hover:bg-slate-100 transition">Testimonials</a>
                </nav>

                <div class="hidden lg:flex items-center gap-3">
                    <a href="{{ route('apply') }}" class="px-4 py-2 text-sm font-semibold text-brand-600 hover:text-brand-700 transition">Apply Now</a>
                    @if ($canLogin)
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl bg-ink text-white text-sm font-semibold hover:bg-slate-800 transition shadow-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-ink text-white text-sm font-semibold hover:bg-slate-800 transition shadow-sm">Get Started</a>
                        @endauth
                    @endif
                </div>

                <button id="menu-btn" class="lg:hidden p-2 -mr-2 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Toggle menu" aria-expanded="false">
                    <svg id="icon-open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="lg:hidden hidden border-t border-slate-200 bg-white/95 backdrop-blur-xl">
            <div class="px-4 py-4 space-y-1 text-sm font-medium">
                <a href="#features" class="block px-3 py-2.5 rounded-lg hover:bg-slate-100">Features</a>
                <a href="#how-it-works" class="block px-3 py-2.5 rounded-lg hover:bg-slate-100">How It Works</a>
                <a href="#stats" class="block px-3 py-2.5 rounded-lg hover:bg-slate-100">Stats</a>
                <a href="#testimonials" class="block px-3 py-2.5 rounded-lg hover:bg-slate-100">Testimonials</a>
                <div class="pt-3 grid grid-cols-2 gap-3">
                    <a href="{{ route('apply') }}" class="text-center px-4 py-2.5 rounded-xl border border-slate-200 font-semibold text-brand-600">Apply Now</a>
                    @if ($canLogin)
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-center px-4 py-2.5 rounded-xl bg-ink text-white font-semibold">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-center px-4 py-2.5 rounded-xl bg-ink text-white font-semibold">Get Started</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- ============ HERO ============ -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
        <div class="absolute inset-0 grid-bg"></div>
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[600px] rounded-full bg-gradient-to-br from-brand-200/60 via-violet-200/40 to-transparent blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center animate-fade-up">
                <div class="inline-flex items-center gap-2 pl-1.5 pr-4 py-1.5 mb-8 rounded-full bg-white border border-slate-200 shadow-sm text-sm">
                    <span class="px-2.5 py-0.5 rounded-full bg-brand-600 text-white text-xs font-semibold">New</span>
                    <span class="text-slate-600">Admissions now open online</span>
                    <a href="{{ route('apply') }}" class="text-brand-600 font-semibold hover:underline">Apply →</a>
                </div>

                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight leading-[1.05] mb-6">
                    Manage your
                    <span class="relative whitespace-nowrap">
                        <span class="bg-gradient-to-r from-brand-600 via-violet-600 to-brand-600 bg-clip-text text-transparent">institution</span>
                    </span>
                    <br class="hidden sm:block"> from one unified platform
                </h1>

                <p class="text-lg md:text-xl text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Role-based access for students, workers and academic results. Manage users, assign permissions, record grades and track performance from a single, secure dashboard.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('apply') }}" class="group inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-brand-600 text-white font-semibold shadow-xl shadow-brand-600/30 hover:bg-brand-700 hover:-translate-y-0.5 transition-all">
                        Apply Now
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5-5 5M6 12h12"/></svg>
                    </a>
                    @if ($canLogin)
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-white border border-slate-200 font-semibold text-ink hover:border-slate-300 hover:bg-slate-50 transition-all">
                            Sign in to dashboard
                        </a>
                    @endif
                </div>
            </div>

            <!-- Dashboard preview -->
            <div class="relative mt-16 lg:mt-20 max-w-5xl mx-auto">
                <div class="absolute -inset-4 bg-gradient-to-r from-brand-500/20 to-violet-500/20 rounded-[2rem] blur-2xl"></div>
                <div class="relative rounded-3xl border border-slate-200 bg-white/80 backdrop-blur shadow-2xl overflow-hidden">
                    <div class="flex items-center gap-2 px-5 py-3 border-b border-slate-200 bg-slate-50/80">
                        <span class="w-3 h-3 rounded-full bg-red-400"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                        <span class="ml-4 text-xs text-slate-400 font-medium">dashboard</span>
                    </div>
                    <div class="grid md:grid-cols-[200px_1fr]">
                        <aside class="hidden md:block border-r border-slate-200 p-4 space-y-1 text-sm">
                            <div class="px-3 py-2 rounded-lg bg-brand-50 text-brand-700 font-semibold">Overview</div>
                            <div class="px-3 py-2 rounded-lg text-slate-500">Students</div>
                            <div class="px-3 py-2 rounded-lg text-slate-500">Workers</div>
                            <div class="px-3 py-2 rounded-lg text-slate-500">Results</div>
                            <div class="px-3 py-2 rounded-lg text-slate-500">Roles &amp; Permissions</div>
                        </aside>
                        <div class="p-5 sm:p-6 space-y-5">
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <p class="text-xs text-slate-500">Students</p>
                                    <p class="text-2xl font-bold mt-1">2,481</p>
                                    <p class="text-xs text-emerald-600 font-medium mt-1">+12% this term</p>
                                </div>
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <p class="text-xs text-slate-500">Workers</p>
                                    <p class="text-2xl font-bold mt-1">318</p>
                                    <p class="text-xs text-emerald-600 font-medium mt-1">+4 new</p>
                                </div>
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <p class="text-xs text-slate-500">Results recorded</p>
                                    <p class="text-2xl font-bold mt-1">14,920</p>
                                    <p class="text-xs text-slate-400 font-medium mt-1">Semester 1</p>
                                </div>
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <p class="text-xs text-slate-500">Applications</p>
                                    <p class="text-2xl font-bold mt-1">96</p>
                                    <p class="text-xs text-amber-600 font-medium mt-1">23 pending</p>
                                </div>
                            </div>
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex items-center justify-between mb-4">
                                    <p class="text-sm font-semibold">Average GPA by department</p>
                                    <span class="text-xs text-slate-400">This year</span>
                                </div>
                                <div class="flex items-end gap-2 sm:gap-3 h-32">
                                    @foreach ([55, 72, 48, 85, 63, 90, 70, 58] as $h)
                                        <div class="flex-1 rounded-t-lg bg-gradient-to-t from-brand-600 to-brand-500/70" style="height: {{ $h }}%"></div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- floating chips -->
                <div class="hidden lg:flex absolute -left-10 top-1/3 items-center gap-3 px-4 py-3 rounded-2xl bg-white border border-slate-200 shadow-xl animate-float">
                    <span class="grid place-items-center w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <div>
                        <p class="text-xs text-slate-500">Results published</p>
                        <p class="text-sm font-bold">CS 301 · Semester 1</p>
                    </div>
                </div>
                <div class="hidden lg:flex absolute -right-8 bottom-16 items-center gap-3 px-4 py-3 rounded-2xl bg-white border border-slate-200 shadow-xl animate-float" style="animation-delay: -3s">
                    <span class="grid place-items-center w-9 h-9 rounded-xl bg-violet-100 text-violet-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs text-slate-500">Role assigned</p>
                        <p class="text-sm font-bold">Lecturer access granted</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ TRUST BAR ============ -->
    <section class="py-12 border-y border-slate-200 bg-slate-50/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs text-slate-500 uppercase tracking-[0.2em] font-semibold mb-8">Trusted by leading institutions</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 items-center">
                @foreach (['University of Lagos', 'Makerere University', 'University of Nairobi', 'University of Ghana', 'Covenant University', 'University of Cape Town'] as $inst)
                    <div class="text-center text-sm font-semibold text-slate-400 hover:text-slate-700 transition">{{ $inst }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ FEATURES ============ -->
    <section id="features" class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center mb-16">
                <p class="text-sm font-semibold text-brand-600 uppercase tracking-wider mb-3">Features</p>
                <h2 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">Powerful tools for every stakeholder</h2>
                <p class="text-lg text-slate-600">Everything your institution needs to operate efficiently and securely.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $features = [
                        ['title' => 'User Management', 'desc' => 'Create and manage users with role-based access control across departments.', 'color' => 'brand',
                         'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['title' => 'Role-Based Access', 'desc' => 'Assign granular permissions to roles and control resource access precisely.', 'color' => 'amber',
                         'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                        ['title' => 'Students & Workers', 'desc' => 'Maintain student and worker records with unique IDs, departments and positions.', 'color' => 'emerald',
                         'icon' => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2'],
                        ['title' => 'Academic Results', 'desc' => 'Record, track and manage student grades across courses and semesters.', 'color' => 'violet',
                         'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ];
                    $tones = [
                        'brand'   => 'bg-brand-50 text-brand-600 group-hover:bg-brand-600',
                        'amber'   => 'bg-amber-50 text-amber-600 group-hover:bg-amber-500',
                        'emerald' => 'bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600',
                        'violet'  => 'bg-violet-50 text-violet-600 group-hover:bg-violet-600',
                    ];
                @endphp

                @foreach ($features as $f)
                    <div class="group relative p-8 rounded-3xl bg-white border border-slate-200 hover:border-transparent hover:shadow-2xl hover:shadow-slate-200/80 hover:-translate-y-1 transition-all duration-300">
                        <div class="w-14 h-14 rounded-2xl grid place-items-center mb-6 group-hover:text-white transition-colors {{ $tones[$f['color']] }}">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $f['icon'] }}"/></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">{{ $f['title'] }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ HOW IT WORKS ============ -->
    <section id="how-it-works" class="py-24 lg:py-32 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center mb-16">
                <p class="text-sm font-semibold text-brand-600 uppercase tracking-wider mb-3">How it works</p>
                <h2 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">Up and running in three steps</h2>
                <p class="text-lg text-slate-600">A simple setup that scales with your institution.</p>
            </div>

            <div class="relative grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="hidden md:block absolute top-10 left-[16.66%] right-[16.66%] h-px bg-gradient-to-r from-brand-200 via-brand-500 to-brand-200"></div>

                @foreach ([
                    ['Set up roles', 'Create roles like Super Admin, Lecturer, Student and Worker with specific permissions.'],
                    ['Add users', 'Onboard students, workers and staff, and assign each user to the right role.'],
                    ['Manage & track', 'Record results, monitor performance and generate reports from your dashboard.'],
                ] as $i => [$title, $desc])
                    <div class="relative text-center px-6">
                        <div class="relative mx-auto mb-8 w-20 h-20 rounded-3xl bg-white border border-slate-200 shadow-lg grid place-items-center">
                            <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white grid place-items-center text-xl font-bold shadow-lg shadow-brand-600/30">{{ $i + 1 }}</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3">{{ $title }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed max-w-xs mx-auto">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ STATS ============ -->
    <section id="stats" class="relative py-24 lg:py-28 bg-ink text-white overflow-hidden">
        <div class="absolute inset-0 opacity-40" style="background: radial-gradient(600px circle at 20% 0%, rgba(37,99,235,.5), transparent 60%), radial-gradient(500px circle at 90% 100%, rgba(139,92,246,.4), transparent 60%);"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">Numbers that speak</h2>
                <p class="text-lg text-slate-400">Institutions improving their academic administration every day.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-white/10 rounded-3xl overflow-hidden border border-white/10">
                @foreach ([['50+', 'Institutions'], ['10k+', 'Students managed'], ['5k+', 'Workers onboarded'], ['100k+', 'Results recorded']] as [$num, $label])
                    <div class="bg-ink/80 backdrop-blur p-8 lg:p-10 text-center">
                        <div class="text-4xl lg:text-5xl font-extrabold bg-gradient-to-b from-white to-slate-400 bg-clip-text text-transparent mb-2">{{ $num }}</div>
                        <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ TESTIMONIALS ============ -->
    <section id="testimonials" class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center mb-16">
                <p class="text-sm font-semibold text-brand-600 uppercase tracking-wider mb-3">Testimonials</p>
                <h2 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">What institutions say</h2>
                <p class="text-lg text-slate-600">Hear from administrators using the platform.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ([
                    ['JN', 'Dr. James Nkosi', 'University Registrar', 'The role-based access control has transformed how we manage user permissions across departments. Highly recommended.', 'bg-brand-100 text-brand-700'],
                    ['SA', 'Sarah Adebayo', 'Head of ICT', 'Managing student records and worker data has never been this easy. The interface is clean and intuitive.', 'bg-amber-100 text-amber-700'],
                    ['MO', 'Michael Osei', 'Dean of Students', 'Recording academic results across semesters is seamless. Our staff love the dashboard.', 'bg-violet-100 text-violet-700'],
                ] as [$initials, $name, $role, $quote, $tone])
                    <figure class="relative p-8 rounded-3xl bg-white border border-slate-200 hover:shadow-xl hover:shadow-slate-200/80 transition-all">
                        <svg class="absolute top-6 right-6 w-10 h-10 text-slate-100" fill="currentColor" viewBox="0 0 32 32"><path d="M9.3 6C5.3 8.4 2.7 12.4 2.7 17.3c0 4.4 2.6 7.4 6 7.4 3 0 5.2-2.3 5.2-5 0-2.8-2-4.8-4.6-4.8-.5 0-1.2.1-1.3.1.4-2.9 3.2-6.3 6-8L9.3 6zm15.4 0c-4 2.4-6.6 6.4-6.6 11.3 0 4.4 2.6 7.4 6 7.4 3 0 5.2-2.3 5.2-5 0-2.8-2-4.8-4.6-4.8-.5 0-1.2.1-1.3.1.4-2.9 3.2-6.3 6-8L24.7 6z"/></svg>
                        <div class="flex gap-0.5 text-amber-400 mb-5">
                            @for ($s = 0; $s < 5; $s++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69L9.05 2.93z"/></svg>
                            @endfor
                        </div>
                        <blockquote class="text-slate-700 leading-relaxed mb-8">"{{ $quote }}"</blockquote>
                        <figcaption class="flex items-center gap-3 pt-6 border-t border-slate-100">
                            <span class="w-11 h-11 rounded-full grid place-items-center font-bold text-sm {{ $tone }}">{{ $initials }}</span>
                            <div>
                                <p class="text-sm font-bold">{{ $name }}</p>
                                <p class="text-xs text-slate-500">{{ $role }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ CTA ============ -->
    <section class="pb-24 lg:pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-[2rem] bg-gradient-to-br from-brand-600 via-brand-700 to-brand-900 px-8 py-16 md:px-16 md:py-20 text-white overflow-hidden">
                <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-20 w-80 h-80 rounded-full bg-violet-400/20 blur-3xl"></div>
                <div class="absolute inset-0 grid-bg opacity-20"></div>

                <div class="relative max-w-2xl mx-auto text-center">
                    <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-6">Ready to transform your institution?</h2>
                    <p class="text-brand-100 text-lg mb-10 leading-relaxed">Join universities streamlining their academic administration with role-based access control.</p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('apply') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-white text-brand-700 font-semibold hover:bg-brand-50 hover:-translate-y-0.5 transition-all shadow-xl">
                            Apply Now
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5-5 5M6 12h12"/></svg>
                        </a>
                        @if ($canLogin)
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-7 py-4 rounded-2xl border border-white/30 text-white font-semibold hover:bg-white/10 transition-all">
                                Sign in
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FOOTER ============ -->
    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10">
                <div class="col-span-2">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-lg mb-4">
                        <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-900 text-white text-sm">{{ strtoupper(substr($appName, 0, 1)) }}</span>
                        {{ $appName }}
                    </a>
                    <p class="text-sm text-slate-500 max-w-xs leading-relaxed">University management with role-based access control for students, workers and academic results.</p>
                </div>
                <div>
                    <p class="text-sm font-semibold mb-4">Platform</p>
                    <ul class="space-y-2.5 text-sm text-slate-500">
                        <li><a href="#features" class="hover:text-ink transition">Features</a></li>
                        <li><a href="#how-it-works" class="hover:text-ink transition">How It Works</a></li>
                        <li><a href="#testimonials" class="hover:text-ink transition">Testimonials</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold mb-4">Get started</p>
                    <ul class="space-y-2.5 text-sm text-slate-500">
                        <li><a href="{{ route('apply') }}" class="hover:text-ink transition">Apply Now</a></li>
                        @if ($canLogin)
                            <li><a href="{{ route('login') }}" class="hover:text-ink transition">Sign in</a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-slate-200 flex flex-col sm:flex-row justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
                <p>Built with Laravel</p>
            </div>
        </div>
    </footer>

    <script>
        // Header background on scroll
        const header = document.getElementById('site-header');
        const onScroll = () => {
            if (window.scrollY > 10) {
                header.classList.add('bg-white/80', 'backdrop-blur-xl', 'border-b', 'border-slate-200/70', 'shadow-sm');
            } else {
                header.classList.remove('bg-white/80', 'backdrop-blur-xl', 'border-b', 'border-slate-200/70', 'shadow-sm');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // Mobile menu toggle
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');
        const toggleMenu = (open) => {
            menu.classList.toggle('hidden', !open);
            iconOpen.classList.toggle('hidden', open);
            iconClose.classList.toggle('hidden', !open);
            btn.setAttribute('aria-expanded', open);
            if (open) header.classList.add('bg-white');
            else header.classList.remove('bg-white');
        };
        btn.addEventListener('click', () => toggleMenu(menu.classList.contains('hidden')));
        menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => toggleMenu(false)));
    </script>
</body>
</html>