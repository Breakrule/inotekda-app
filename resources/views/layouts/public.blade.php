<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'INOTEKDA') }} — Inovasi & Teknologi Daerah Kotabaru</title>

    @stack('meta')

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://maps.googleapis.com">
    <link rel="preconnect" href="https://maps.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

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
    <div class="min-h-screen transition-colors duration-300 bg-slate-100 dark:bg-slate-900">

        <header
            x-data="{ scrolled: false, mobileOpen: false }"
            @scroll.window="scrolled = window.scrollY > 60"
            :class="scrolled ? 'bg-white/95 dark:bg-slate-900/95 backdrop-blur-md shadow-md border-b border-slate-200/50 dark:border-slate-800/50' : '{{ request()->routeIs('portal.index') ? 'bg-transparent' : 'bg-white dark:bg-slate-800 shadow-md' }}'"
            class="fixed w-full z-50 transition-all duration-300"
        >
            <nav class="container px-4 mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <div class="flex items-center">
                        <a href="{{ route('portal.index') }}" class="flex items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Inotekda" class="block w-auto h-10">
                            <div class="hidden ml-3 sm:block">
                                <span :class="(scrolled || {{ request()->routeIs('portal.index') ? 'false' : 'true' }}) ? 'text-slate-800 dark:text-slate-200' : 'text-slate-900 dark:text-white font-bold'" class="font-semibold text-xl leading-tight transition-colors duration-300">Inotekda Kotabaru</span>
                            </div>
                        </a>
                    </div>

                    <!-- Desktop Nav Links -->
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ request()->routeIs('portal.index') ? '#tentang' : route('portal.index') . '#tentang' }}" 
                           :class="(scrolled || {{ request()->routeIs('portal.index') ? 'false' : 'true' }}) ? 'text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-slate-800 dark:text-white/90 hover:text-indigo-600 dark:hover:text-white'"
                           class="text-sm font-semibold transition-colors duration-200">Tentang</a>
                        <a href="{{ request()->routeIs('portal.index') ? '#fitur' : route('portal.index') . '#fitur' }}" 
                           :class="(scrolled || {{ request()->routeIs('portal.index') ? 'false' : 'true' }}) ? 'text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-slate-800 dark:text-white/90 hover:text-indigo-600 dark:hover:text-white'"
                           class="text-sm font-semibold transition-colors duration-200">Fitur</a>
                        <a href="{{ route('portal.galery') }}" 
                           :class="(scrolled || {{ request()->routeIs('portal.index') ? 'false' : 'true' }}) ? 'text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-slate-800 dark:text-white/90 hover:text-indigo-600 dark:hover:text-white'"
                           class="text-sm font-semibold transition-colors duration-200">Galeri</a>
                        <a href="{{ request()->routeIs('portal.index') ? '#map-sebaran' : route('portal.index') . '#map-sebaran' }}" 
                           :class="(scrolled || {{ request()->routeIs('portal.index') ? 'false' : 'true' }}) ? 'text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-slate-800 dark:text-white/90 hover:text-indigo-600 dark:hover:text-white'"
                           class="text-sm font-semibold transition-colors duration-200">Peta Sebaran</a>
                    </div>

                    <div class="flex items-center space-x-2">
                        <x-dark-mode-toggle />
                        
                        @auth
                            <a href="{{ auth()->user()->isSuperAdmin() ? url('/dashboard') : route('inovasi.saya') }}" 
                               :class="(scrolled || {{ request()->routeIs('portal.index') ? 'false' : 'true' }}) ? 'bg-indigo-600 text-white hover:bg-indigo-500' : 'bg-indigo-50 dark:bg-white/20 text-indigo-700 dark:text-white hover:bg-indigo-100 dark:hover:bg-white/30 backdrop-blur-sm'"
                               class="hidden sm:inline-block px-4 py-2 text-xs font-semibold rounded-md transition-colors">{{ auth()->user()->isSuperAdmin() ? 'Dashboard' : 'Inovasi Saya' }}</a>
                        @else
                            <a href="{{ route('login') }}" 
                               :class="(scrolled || {{ request()->routeIs('portal.index') ? 'false' : 'true' }}) ? 'bg-indigo-600 text-white hover:bg-indigo-500' : 'bg-indigo-50 dark:bg-white/20 text-indigo-700 dark:text-white hover:bg-indigo-100 dark:hover:bg-white/30 backdrop-blur-sm'"
                               class="hidden sm:inline-block px-4 py-2 text-xs font-semibold rounded-md transition-colors">Log in</a>
                        @endauth

                        <!-- Mobile Hamburger Button -->
                        <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 transition-colors">
                            <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            </nav>

            <!-- Mobile Menu Panel -->
            <div x-show="mobileOpen" x-transition x-cloak class="md:hidden border-t border-slate-200/50 dark:border-white/10 bg-white/95 dark:bg-slate-950/95 backdrop-blur-lg px-4 pb-4 pt-2 space-y-1">
                <a href="{{ request()->routeIs('portal.index') ? '#tentang' : route('portal.index') . '#tentang' }}" @click="mobileOpen = false" class="block py-2 px-3 text-sm font-semibold text-slate-700 dark:text-white/80 hover:bg-slate-100 dark:hover:bg-white/10 rounded-lg">Tentang</a>
                <a href="{{ request()->routeIs('portal.index') ? '#fitur' : route('portal.index') . '#fitur' }}" @click="mobileOpen = false" class="block py-2 px-3 text-sm font-semibold text-slate-700 dark:text-white/80 hover:bg-slate-100 dark:hover:bg-white/10 rounded-lg">Fitur</a>
                <a href="{{ route('portal.galery') }}" @click="mobileOpen = false" class="block py-2 px-3 text-sm font-semibold text-slate-700 dark:text-white/80 hover:bg-slate-100 dark:hover:bg-white/10 rounded-lg">Galeri</a>
                <a href="{{ request()->routeIs('portal.index') ? '#map-sebaran' : route('portal.index') . '#map-sebaran' }}" @click="mobileOpen = false" class="block py-2 px-3 text-sm font-semibold text-slate-700 dark:text-white/80 hover:bg-slate-100 dark:hover:bg-white/10 rounded-lg">Peta Sebaran</a>
                
                <div class="border-t border-slate-200/50 dark:border-white/10 pt-2 mt-2">
                    @auth
                        <a href="{{ auth()->user()->isSuperAdmin() ? url('/dashboard') : route('inovasi.saya') }}" class="block py-2 px-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg text-center shadow-md">{{ auth()->user()->isSuperAdmin() ? 'Dashboard' : 'Inovasi Saya' }}</a>
                    @else
                        <a href="{{ route('login') }}" class="block py-2 px-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg text-center shadow-md">Log in</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="pt-20">
            {{ $slot }}
        </main>

        <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 pt-16 pb-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                {{-- Quick Stats Row --}}
                @php
                    $footerStats = \Illuminate\Support\Facades\Cache::remember('portal_statistics', now()->addMinutes(15), function () {
                        $row = \Illuminate\Support\Facades\DB::selectOne("
                            SELECT
                                COUNT(*) as total,
                                COUNT(DISTINCT nama_opd) as opd_count,
                                SUM(jenis = 'Digital') as digital,
                                SUM(jenis = 'Non Digital') as non_digital,
                                SUM(tahapan = 'Penerapan') as penerapan
                            FROM inovasis
                            WHERE approved_at IS NOT NULL
                        ");
                        return [
                            'total' => (int) ($row->total ?? 0),
                            'opd_count' => (int) ($row->opd_count ?? 0),
                            'digital' => (int) ($row->digital ?? 0),
                            'non_digital' => (int) ($row->non_digital ?? 0),
                            'penerapan' => (int) ($row->penerapan ?? 0),
                        ];
                    });
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-12 p-6 rounded-2xl bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-800/50 dark:to-slate-900/50 border border-slate-100 dark:border-slate-700">
                    <div class="text-center">
                        <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400">{{ $footerStats['total'] }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mt-1">Total Inovasi</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-black text-amber-600 dark:text-amber-400">{{ $footerStats['opd_count'] }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mt-1">OPD Aktif</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-black text-blue-600 dark:text-blue-400">{{ $footerStats['digital'] }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mt-1">Inovasi Digital</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ $footerStats['non_digital'] }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mt-1">Non Digital</div>
                    </div>
                    <div class="text-center col-span-2 sm:col-span-1">
                        <div class="text-2xl font-black text-rose-600 dark:text-rose-400">{{ $footerStats['penerapan'] }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mt-1">Sudah Diterapkan</div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 mb-12">
                    {{-- Brand Column --}}
                    <div class="md:col-span-6 lg:col-span-3">
                        <div class="flex items-center mb-6">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Inotekda" class="block w-auto h-12">
                            <div class="ml-3">
                                <span class="block font-bold text-xl text-slate-800 dark:text-white leading-tight">Inotekda Kotabaru</span>
                                <span class="block text-xs text-slate-500 dark:text-slate-400">Inovasi & Teknologi Daerah</span>
                            </div>
                        </div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">
                            Wadah publikasi dan dokumentasi karya inovasi dari seluruh elemen di Kabupaten Kotabaru guna mewujudkan daerah yang lebih maju dan berdaya saing.
                        </p>
                    </div>

                    {{-- Navigasi Column --}}
                    <div class="md:col-span-6 lg:col-span-3">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wider mb-6">Navigasi</h3>
                        <ul class="space-y-3">
                            <li><a href="{{ request()->routeIs('portal.index') ? '#tentang' : route('portal.index') . '#tentang' }}" class="text-slate-500 dark:text-slate-400 text-sm hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Tentang INOTEKDA</a></li>
                            <li><a href="{{ request()->routeIs('portal.index') ? '#fitur' : route('portal.index') . '#fitur' }}" class="text-slate-500 dark:text-slate-400 text-sm hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Fitur Utama</a></li>
                            <li><a href="{{ route('portal.galery') }}" class="text-slate-500 dark:text-slate-400 text-sm hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Galeri Inovasi</a></li>
                            <li><a href="{{ request()->routeIs('portal.index') ? '#map-sebaran' : route('portal.index') . '#map-sebaran' }}" class="text-slate-500 dark:text-slate-400 text-sm hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Peta Sebaran</a></li>
                        </ul>
                    </div>

                    {{-- Hubungi Kami --}}
                    <div class="md:col-span-6 lg:col-span-3">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wider mb-6">Hubungi Kami</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-indigo-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <div>
                                    <span class="block text-slate-600 dark:text-slate-300 text-sm font-medium">Bapperida Kabupaten Kotabaru</span>
                                    <a href="https://www.google.com/maps/search/?api=1&query=-3.3371784673785965,116.16291733077898" target="_blank" class="block text-slate-500 dark:text-slate-400 text-sm hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors mt-1">Lihat di Google Maps &rarr;</a>
                                </div>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 text-indigo-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <a href="https://wa.me/6282155624078" target="_blank" class="text-slate-600 dark:text-slate-300 text-sm hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">+62 821-5562-4078</a>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 text-indigo-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <a href="mailto:bappeda.kabkotabaru@gmail.com" class="text-slate-600 dark:text-slate-300 text-sm hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">bappeda.kabkotabaru@gmail.com</a>
                            </li>
                        </ul>
                    </div>

                    {{-- Sosial Media --}}
                    <div class="md:col-span-6 lg:col-span-3">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wider mb-6">Sosial Media</h3>
                        <div class="flex space-x-4 mb-6">
                            <a href="https://instagram.com/bapperida_kotabaru_kalsel" target="_blank" aria-label="Instagram Bapperida Kotabaru" class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-pink-100 hover:text-pink-600 dark:hover:bg-pink-900/50 dark:hover:text-pink-400 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="https://www.youtube.com/@bapperidakotabaru" target="_blank" aria-label="YouTube Bapperida Kotabaru" class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-red-100 hover:text-red-600 dark:hover:bg-red-900/50 dark:hover:text-red-400 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200 dark:border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center text-center md:text-left">
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4 md:mb-0">
                        Copyright © {{ date('Y') }} - Inotekda Kotabaru by
                        <a href="https://www.linkedin.com/in/rezky-maulana/" target="_blank"
                            class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">REZKY MAULANA</a>
                    </p>
                    <div class="flex space-x-6 text-sm">
                        <a href="{{ route('pages.privacy') }}" class="text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Kebijakan Privasi</a>
                        <a href="{{ route('pages.terms') }}" class="text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
    @livewireScriptConfig
</body>

</html>
