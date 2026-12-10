<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Register | {{ config('app.name', 'Laravel') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                @import "tailwindcss";
            </style>
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex items-center justify-center min-h-screen">
        <div class="w-full max-w-md p-6">
            <div class="bg-white dark:bg-[#161615] p-8 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-200 rounded">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Name</label>
                        <input type="text" name="name" required
                               class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded focus:ring-2 focus:ring-[#f53003] outline-none">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" required
                               class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded focus:ring-2 focus:ring-[#f53003] outline-none">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Password</label>
                        <input type="password" name="password" required
                               class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded focus:ring-2 focus:ring-[#f53003] outline-none">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded focus:ring-2 focus:ring-[#f53003] outline-none">
                    </div>

                    <button type="submit"
                            class="w-full bg-[#1b1b18] text-white px-5 py-2 rounded hover:bg-black transition-colors">
                        Register
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Already have an account? <a href="{{ route('login') }}" class="text-[#f53003] dark:text-[#FF4433] hover:underline">Login</a>
                </p>
            </div>
        </div>
    </body>
</html>
