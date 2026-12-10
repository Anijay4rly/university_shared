<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Dashboard | {{ config('app.name', 'Laravel') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                @import "tailwindcss";
            </style>
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex min-h-screen">
        <nav class="w-64 bg-[#1b1b18] text-white hidden lg:block">
            <div class="p-6">
                <h1 class="text-xl font-bold mb-6">{{ config('app.name', 'Laravel') }}</h1>
                <ul class="space-y-2">
                    <li><a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-[#3E3E3A]">Dashboard</a></li>
                </ul>
                <hr class="my-6 border-[#3E3E3A]">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-[#f53003] hover:underline">Logout</button>
                </form>
            </div>
        </nav>

        <div class="flex-1 p-8">
            <header class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold">Dashboard</h1>
                <div class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Welcome, {{ auth()->user()->name }}
                </div>
            </header>

            <div class="bg-white dark:bg-[#161615] p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-bold mb-4">Welcome back!</h2>
                <p class="text-[#706f6c] dark:text-[#A1A09A]">
                    You are logged in as <strong>{{ auth()->user()->email }}</strong>.
                </p>
            </div>
        </div>
    </body>
</html>
