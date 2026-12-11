@php
    $appName = config('app.name', 'Laravel');

    $inputClass = 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition';
    $selectClass = 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition';
    $err = fn ($field) => $errors->has($field) ? 'border-red-400' : 'border-slate-200';
    $programmes = \App\Models\Programme::orderBy('name')->get();
    $levels = config('application.configuration.levels', []);
    $certRequiredLevels = config('application.configuration.certificate_required_levels', []);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Apply Now | {{ $appName }}</title>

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
        .grid-bg {
            background-image:
                linear-gradient(to right, rgba(15,23,42,.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15,23,42,.05) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse at center top, black 30%, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse at center top, black 30%, transparent 70%);
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50 text-ink">

    <!-- Header -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-slate-200/70">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-lg">
                <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-900 text-white text-sm shadow-lg shadow-brand-600/30">{{ strtoupper(substr($appName, 0, 1)) }}</span>
                <span class="hidden sm:inline">{{ $appName }}</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-ink hover:bg-slate-100 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Back to Home
                </a>
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-ink text-white text-sm font-semibold hover:bg-slate-800 transition">Sign in</a>
                @endif
            </div>
        </div>
    </header>

    <div class="relative">
        <div class="absolute inset-x-0 top-0 h-96 grid-bg pointer-events-none"></div>
        <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-[800px] h-[400px] rounded-full bg-gradient-to-br from-brand-200/50 via-violet-200/30 to-transparent blur-3xl pointer-events-none"></div>

        <main class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="text-center mb-12">
                <span class="inline-flex items-center px-4 py-1.5 mb-5 rounded-full bg-brand-50 border border-brand-100 text-xs font-bold text-brand-600 tracking-wider uppercase">Admissions open</span>
                <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">Submit your application</h1>
                <p class="text-lg text-slate-600 max-w-xl mx-auto">Join our academic community. It takes about five minutes to complete.</p>
            </div>

            @if (session('success'))
                <div class="mb-8 flex items-start gap-3 px-5 py-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800">
                    <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-8 flex items-start gap-3 px-5 py-4 rounded-2xl bg-red-50 border border-red-200 text-red-800">
                    <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <p class="text-sm font-medium">Please fix the highlighted fields below and submit again.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('apply.store') }}" enctype="multipart/form-data" class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                @csrf

                <!-- Section 1 -->
                <section class="grid lg:grid-cols-[260px_1fr] gap-6 lg:gap-10 p-8 md:p-10 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="grid place-items-center w-8 h-8 rounded-lg bg-brand-600 text-white text-sm font-bold">1</span>
                            <h2 class="text-lg font-bold">Personal details</h2>
                        </div>
                        <p class="text-sm text-slate-500 leading-relaxed">Tell us who you are and how we can reach you.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="first_name" class="block text-sm font-medium mb-2">First name</label>
                            <input id="first_name" type="text" name="first_name" required value="{{ old('first_name') }}" class="{{ $inputClass }} {{ $err('first_name') }}">
                            @error('first_name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium mb-2">Last name</label>
                            <input id="last_name" type="text" name="last_name" required value="{{ old('last_name') }}" class="{{ $inputClass }} {{ $err('last_name') }}">
                            @error('last_name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium mb-2">Email address <span class="text-slate-400 font-normal">(optional)</span></label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" class="{{ $inputClass }} {{ $err('email') }}">
                            @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium mb-2">Phone number <span class="text-slate-400 font-normal">(optional)</span></label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+255 7XX XXX XXX" class="{{ $inputClass }} {{ $err('phone') }}">
                            @error('phone') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="nida_number" class="block text-sm font-medium mb-2">NIDA Number <span class="text-slate-400 font-normal">(optional)</span></label>
                            <input id="nida_number" type="text" name="nida_number" value="{{ old('nida_number') }}" placeholder="1234567890123456" class="{{ $inputClass }} {{ $err('nida_number') }}">
                            @error('nida_number') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium mb-2">Date of birth</label>
                            <input id="date_of_birth" type="date" name="date_of_birth" required value="{{ old('date_of_birth') }}" class="{{ $inputClass }} {{ $err('date_of_birth') }}">
                            @error('date_of_birth') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-medium mb-2">Gender</label>
                            <select id="gender" name="gender" required class="{{ $inputClass }} {{ $err('gender') }}">
                                <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select gender</option>
                                @foreach (['Male', 'Female', 'Other'] as $g)
                                    <option value="{{ $g }}" {{ old('gender') == $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                            @error('gender') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium mb-2">Address</label>
                            <textarea id="address" name="address" rows="3" required class="{{ $inputClass }} {{ $err('address') }}">{{ old('address') }}</textarea>
                            @error('address') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <!-- Section 2 -->
                <section class="grid lg:grid-cols-[260px_1fr] gap-6 lg:gap-10 p-8 md:p-10 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="grid place-items-center w-8 h-8 rounded-lg bg-brand-600 text-white text-sm font-bold">2</span>
                            <h2 class="text-lg font-bold">Programme</h2>
                        </div>
                        <p class="text-sm text-slate-500 leading-relaxed">Choose what you'd like to study and at which level.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="programme_applied" class="block text-sm font-medium mb-2">Programme applied for <span class="text-red-500">*</span></label>
                            <select id="programme_applied" name="programme_applied" required class="{{ $selectClass }} {{ $err('programme_applied') }}" data-search>
                                <option value="" disabled {{ old('programme_applied') ? '' : 'selected' }}>Select programme</option>
                                @foreach ($programmes as $programme)
                                    <option value="{{ $programme->id }}" {{ old('programme_applied') == $programme->id ? 'selected' : '' }}>
                                        {{ $programme->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('programme_applied') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="level_applied" class="block text-sm font-medium mb-2">Level applied for <span class="text-red-500">*</span></label>
                            <select id="level_applied" name="level_applied" required class="{{ $selectClass }} {{ $err('level_applied') }}">
                                <option value="" disabled {{ old('level_applied') ? '' : 'selected' }}>Select level</option>
                                @foreach ($levels as $value => $label)
                                    <option value="{{ $value }}" {{ old('level_applied') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('level_applied') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <!-- Documents -->
                <section class="grid lg:grid-cols-[260px_1fr] gap-6 lg:gap-10 p-8 md:p-10 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="grid place-items-center w-8 h-8 rounded-lg bg-brand-600 text-white text-sm font-bold">3</span>
                            <h2 class="text-lg font-bold">Documents</h2>
                        </div>
                        <p class="text-sm text-slate-500 leading-relaxed">Upload supporting documents. Certificate is required for 400 level entry.</p>
                    </div>

                    <div>
                        <label for="certificate" class="block text-sm font-medium mb-2">Certificate <span class="text-slate-400 font-normal">{{ in_array('400', array_keys(config('application.configuration.levels', []))) && in_array('400', config('application.configuration.certificate_required_levels', [])) ? '(required)' : '(optional)' }}</span></label>
                        <input id="certificate" type="file" name="certificate" accept=".pdf,.jpg,.jpeg,.png" class="{{ $err('certificate') }} block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-600 file:text-white hover:file:bg-brand-700">
                        @error('certificate') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </section>

                <!-- Submit -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-4 px-8 md:px-10 py-6 bg-slate-50 border-t border-slate-200">
                    <p class="text-xs text-slate-500">By submitting, you confirm the information provided is accurate.</p>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-brand-600 text-white font-semibold shadow-lg shadow-brand-600/25 hover:bg-brand-700 hover:-translate-y-0.5 transition-all">
                        Submit application
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5-5 5M6 12h12"/></svg>
                    </button>
                </div>
            </form>

            <p class="mt-10 text-center text-xs text-slate-500">&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
        </main>
    </div>

    <script>
        document.querySelectorAll('select[data-search]').forEach(function (select) {
            select.addEventListener('input', function () {
                const term = this.value.toLowerCase();
                Array.from(this.options).forEach(function (option) {
                    option.style.display = option.value === '' || option.text.toLowerCase().includes(term) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>