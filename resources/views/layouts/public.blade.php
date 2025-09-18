<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Portal Inovasi</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Script untuk Mencegah "Flash" pada Dark Mode -->
    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-slate-100 dark:bg-slate-900 transition-colors duration-300 flex flex-col">

        <!-- Header Publik -->
        <header class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm sticky top-0 z-40 shadow-sm">
            <nav class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo & Nama Aplikasi -->
                    <div class="flex items-center">
                        <a href="{{ route('portal.index') }}" class="flex items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Inotekda" class="block h-10 w-auto">
                            <div class="ml-3 hidden sm:block">
                                <span
                                    class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Inotekda
                                    Kotabaru</span>
                                <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Inovasi Bersatu,
                                    Membangun Bumi Sa-ijaan</p>
                            </div>
                        </a>
                    </div>

                    <!-- Tombol Login/Dashboard & Dark Mode Toggle -->
                    <div class="flex items-center space-x-2">
                        <x-dark-mode-toggle />
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-500 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-500 transition-colors">Log
                                in</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </header>

        <!-- Page Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Footer Publik -->
        <footer class="w-full text-center p-6 bg-white dark:bg-slate-800 border-t dark:border-slate-700">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Copyright © {{ date('Y') }} -
                <a href="https://bapperida.kotabarukab.go.id/" target="_blank"
                    class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">BAPPERIDA</a> -
                <a href="https://www.linkedin.com/in/rezky-maulana/" target="_blank"
                    class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">REZKY MAULANA</a>
            </p>
        </footer>
    </div>

    @stack('scripts')
</body>

</html>
