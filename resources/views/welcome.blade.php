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
<body class="antialiased bg-slate-950 text-slate-100">
    <div class="relative min-h-screen flex flex-col justify-between">
        <!-- Navigation Header -->
        <header class="fixed top-0 inset-x-0 z-50 border-b border-white/5 bg-slate-950/70 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                    <span class="text-xl font-black tracking-widest text-white group-hover:text-indigo-400 transition-colors">INOTEKDA</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                </a>

                <!-- Navigation Links -->
                <nav class="hidden sm:flex items-center gap-8">
                    <a href="{{ url('/') }}" class="text-sm font-semibold text-white/90 hover:text-white transition-colors">Beranda</a>
                    <a href="#map-sebaran" class="text-sm font-semibold text-white/60 hover:text-white transition-colors">Peta Sebaran</a>
                </nav>

                <!-- Auth Action Button -->
                <div>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-xs font-bold uppercase tracking-wider text-white border border-white/10 bg-white/5 hover:bg-white/10 rounded-xl transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2 text-xs font-bold uppercase tracking-wider text-slate-950 bg-white hover:bg-slate-200 rounded-xl transition-all">Masuk</a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="w-full max-w-6xl mx-auto pt-24 pb-8 flex-grow">
            <x-launch-hero />
        </main>

        <!-- Footer -->
        <footer class="p-6 text-center w-full border-t border-white/5 bg-slate-950">
            <p class="text-xs text-slate-500 uppercase tracking-[0.2em]">
                &copy; {{ date('Y') }} - Inotekda Kotabaru by
                <a href="#" class="text-indigo-400 hover:text-white transition-colors">REZKY MAULANA</a>
            </p>
        </footer>
    </div>
</body>
</html>
