<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Portal Inovasi</title>

    @stack('meta')

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles {{-- <-- TAMBAHKAN INI --}}

    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        // Uncomment baris di bawah ini setelah punya ID
        // gtag('config', 'G-XXXXXXXXXX');
    </script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen transition-colors duration-300 bg-slate-100 dark:bg-slate-900">

        <header @class([
            'absolute w-full z-50 transition-colors duration-300',
            // Style untuk halaman utama (portal.index)
            'bg-transparent' => request()->routeIs('portal.index'),
            // Style untuk semua halaman lainnya
            'bg-white dark:bg-slate-800 shadow-md' => !request()->routeIs(
                'portal.index'),
        ])>
            <nav class="container px-4 mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <div class="flex items-center">
                        <a href="{{ route('portal.index') }}" class="flex items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Inotekda" class="block w-auto h-10">
                            <div class="hidden ml-3 sm:block">
                                <span @class([
                                    'font-semibold text-xl leading-tight',
                                    'text-white drop-shadow-md' => request()->routeIs('portal.index'),
                                    'text-slate-800 dark:text-slate-200' => !request()->routeIs('portal.index'),
                                ])>Inotekda Kotabaru</span>
                            </div>
                        </a>
                    </div>

                    <div class="flex items-center space-x-2">
                        <x-dark-mode-toggle />
                        @auth
                            <a href="{{ url('/dashboard') }}" @class([
                                'px-4 py-2 text-xs font-semibold rounded-md transition-colors',
                                'bg-white/20 dark:bg-slate-800/50 backdrop-blur-sm text-white dark:text-slate-200 hover:bg-white/30 dark:hover:bg-slate-700/50' => request()->routeIs(
                                    'portal.index'),
                                'bg-indigo-600 text-white hover:bg-indigo-500' => !request()->routeIs(
                                    'portal.index'),
                            ])>Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" @class([
                                'px-4 py-2 text-xs font-semibold rounded-md transition-colors',
                                'bg-white/20 dark:bg-slate-800/50 backdrop-blur-sm text-white dark:text-slate-200 hover:bg-white/30 dark:hover:bg-slate-700/50' => request()->routeIs(
                                    'portal.index'),
                                'bg-indigo-600 text-white hover:bg-indigo-500' => !request()->routeIs(
                                    'portal.index'),
                            ])>Log in</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </header>

        <main class="@if (!request()->routeIs('portal.index')) pt-20 @endif">
            {{ $slot }}
        </main>

        <footer class="w-full p-6 text-center bg-white border-t dark:bg-slate-800 dark:border-slate-700">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Copyright © {{ date('Y') }} - Inotekda Kotabaru by
                <a href="https://www.linkedin.com/in/rezky-maulana/" target="_blank"
                    class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">REZKY MAULANA</a>
            </p>
        </footer>
    </div>

    @stack('scripts')
    @livewireStyles {{-- <-- TAMBAHKAN INI --}}
</body>

</html>
