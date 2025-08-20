<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>INOTEKDA</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="antialiased bg-gray-100 dark:bg-gray-900">
    <div class="relative min-h-screen flex flex-col items-center justify-center">
        <div class="absolute top-0 right-0 p-6 text-right">
            @auth
                <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500">Log in</a>
            @endauth
        </div>

        <div class="max-w-2xl mx-auto p-8 text-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Inotekda" class="mx-auto h-20 w-auto mb-4">

            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 dark:text-white">
                Selamat Datang di Inotekda Kotabaru
            </h1>

            <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                "Inovasi Bersatu, Membangun Bumi Sa-ijaan."
            </p>

            <p class="mt-6 text-gray-500 dark:text-gray-500">
                Sebuah platform digital untuk menghimpun dan mengelola data inovasi daerah di lingkungan Pemerintah Kabupaten Kotabaru.
            </p>

            <div class="mt-8">
                <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}" class="inline-block px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                    Masuk ke Aplikasi
                </a>
            </div>
        </div>

        <div class="absolute bottom-0 p-6 text-center w-full">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Copyright © {{ date('Y') }} - Inotekda Kotabaru by
                <a href="https://www.linkedin.com/in/rezky-maulana/" target="_blank" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">REZKY MAULANA</a>
            </p>
        </div>
    </div>
</body>
</html>
