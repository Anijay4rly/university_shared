@php
    $appName = config('app.name', 'Laravel');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in | {{ $appName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/forms.css') }}">
    <style>:root { --form-focus: #bd9949; --form-focus-ring: rgba(189, 153, 73, .35); }</style>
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
        .grid-bg {
            background-image:
                linear-gradient(to right, rgba(255,255,255,.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,.08) 1px, transparent 1px);
            background-size: 48px 48px;
        }
    </style>
</head>
<body class="font-sans antialiased bg-white text-ink">

<div class="min-h-screen grid lg:grid-cols-2">

    <!-- Left: brand panel -->
    <aside class="relative hidden lg:flex flex-col justify-between p-12 bg-gradient-to-br from-brand-600 via-brand-700 to-brand-900 text-white overflow-hidden">
        <div class="absolute inset-0 grid-bg"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-violet-400/20 blur-3xl"></div>

        <a href="{{ url('/') }}" class="relative flex items-center gap-2.5 font-bold text-lg">
            <span class="grid place-items-center w-9 h-9 rounded-xl bg-white text-brand-700 text-sm">{{ strtoupper(substr($appName, 0, 1)) }}</span>
            {{ $appName }}
        </a>

        <div class="relative max-w-md">
            <h2 class="text-4xl font-extrabold tracking-tight leading-tight mb-5">Your institution, in one secure dashboard.</h2>
            <p class="text-brand-100 leading-relaxed mb-10">Manage students, workers, roles and academic results with role-based access built for universities.</p>

            <ul class="space-y-4 text-sm">
                @foreach (['Role-based permissions for every user', 'Student and worker records in one place', 'Results tracked across courses and semesters'] as $point)
                    <li class="flex items-center gap-3">
                        <span class="grid place-items-center w-7 h-7 rounded-lg bg-white/15">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="relative text-xs text-brand-200">&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
    </aside>

    <!-- Right: form -->
    <main class="flex flex-col px-6 py-8 sm:px-12">
        <div class="flex items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-brand-600 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Home
            </a>
            @if (Route::has('apply'))
                <p class="text-sm text-slate-500">New here? <a href="{{ route('apply') }}" class="font-semibold text-brand-600 hover:underline">Apply now</a></p>
            @endif
        </div>

        <div class="flex-1 flex items-center justify-center py-12">
            <div class="w-full max-w-md">
                <!-- Mobile brand -->
                <a href="{{ url('/') }}" class="lg:hidden flex items-center gap-2.5 font-bold text-lg mb-10">
                    <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-900 text-white text-sm">{{ strtoupper(substr($appName, 0, 1)) }}</span>
                    {{ $appName }}
                </a>

                <h1 class="text-3xl font-extrabold tracking-tight mb-2">Welcome back</h1>
                <p class="text-slate-500 mb-8">Sign in to your account to continue.</p>

                @if (session('status'))
                    <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium mb-2">Email address</label>
                        <div class="relative">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="you@university.ac.tz"
                                class="w-full pl-12 pr-4 py-3.5 rounded-xl border @error('email') border-red-400 @else border-slate-200 @enderror bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-medium">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium text-brand-600 hover:underline">Forgot password?</a>
                            @endif
                        </div>
                        <div class="relative">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full pl-12 pr-12 py-3.5 rounded-xl border @error('password') border-red-400 @else border-slate-200 @enderror bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition">
                            <button type="button" id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-400 hover:text-slate-700" aria-label="Show password">
                                <svg id="eye" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.46 12C3.73 7.94 7.52 5 12 5c4.48 0 8.27 2.94 9.54 7-1.27 4.06-5.06 7-9.54 7-4.48 0-8.27-2.94-9.54-7z"/></svg>
                                <svg id="eye-off" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.88 18.83A10.05 10.05 0 0112 19c-4.48 0-8.27-2.94-9.54-7a9.97 9.97 0 011.56-3.03m5.86.91a3 3 0 114.24 4.24M9.88 9.88L3 3m6.88 6.88l4.24 4.24M14.12 14.12L21 21m-2.12-5.17A9.96 9.96 0 0021.54 12C20.27 7.94 16.48 5 12 5c-1.04 0-2.04.16-2.98.45"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="remember" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
                        <span class="text-sm text-slate-600">Remember me</span>
                    </label>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-brand-600 text-white font-semibold shadow-lg shadow-brand-600/25 hover:bg-brand-700 hover:-translate-y-0.5 transition-all">
                        Sign in
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5-5 5M6 12h12"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
    const pwd = document.getElementById('password');
    const toggle = document.getElementById('toggle-password');
    toggle.addEventListener('click', () => {
        const show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        document.getElementById('eye').classList.toggle('hidden', show);
        document.getElementById('eye-off').classList.toggle('hidden', !show);
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
</script>
</body>
</html>