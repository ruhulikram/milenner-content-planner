<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-indigo-600 to-purple-700 min-h-screen flex items-center justify-center">
    <div class="text-center text-white p-8">
        <h1 class="text-4xl font-bold mb-4">{{ config('app.name', 'Content Manager') }}</h1>
        <p class="text-white/80 mb-8">Content Management System</p>
        <div class="flex gap-4 justify-center">
            @auth
                <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="px-6 py-3 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Login
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-6 py-3 border-2 border-white text-white rounded-lg font-semibold hover:bg-white/10 transition">
                        Register
                    </a>
                @endif
            @endauth
        </div>
    </div>
</body>
</html>
