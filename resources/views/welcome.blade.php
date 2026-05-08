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
    <div class="relative min-h-screen bg-slate-950 flex flex-col items-center justify-center">
        <!-- Navigation -->
        <div class="absolute top-0 right-0 p-6 z-20">
            @auth
                <a href="{{ url('/dashboard') }}" class="px-6 py-2 rounded-full border border-white/10 bg-white/5 text-sm font-semibold text-white hover:bg-white/10 transition-all backdrop-blur-md">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-6 py-2 rounded-full border border-white/10 bg-white/5 text-sm font-semibold text-white hover:bg-white/10 transition-all backdrop-blur-md">Log in</a>
            @endauth
        </div>

        <!-- Launch Hero Component -->
        <div class="w-full max-w-6xl mx-auto">
            <x-launch-hero />
        </div>

        <!-- Footer -->
        <div class="p-6 text-center w-full z-20">
            <p class="text-xs text-slate-500 uppercase tracking-[0.2em]">
                &copy; {{ date('Y') }} - Inotekda Kotabaru by
                <a href="#" class="text-indigo-400 hover:text-white transition-colors">REZKY MAULANA</a>
            </p>
        </div>
    </div>
</body>
</html>
