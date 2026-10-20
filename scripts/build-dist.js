#!/usr/bin/env node

/**
 * Netlify Distribution Builder for INOTEKDA Kotabaru
 * Assembles the static production bundle in `dist/` from compiled Vite assets,
 * static public assets, and generated portal HTML for edge deployment.
 */

import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, '..');
const DIST_DIR = path.resolve(ROOT_DIR, 'dist');
const PUBLIC_DIR = path.resolve(ROOT_DIR, 'public');
const BUILD_DIR = path.resolve(PUBLIC_DIR, 'build');

console.log('[Netlify Build] Preparing production distribution in:', DIST_DIR);

// 1. Ensure dist directory exists
if (!fs.existsSync(DIST_DIR)) {
  fs.mkdirSync(DIST_DIR, { recursive: true });
}

// 2. Copy public static assets to dist (images, favicon, robots.txt)
const copyIfExists = (src, dest) => {
  if (fs.existsSync(src)) {
    fs.cpSync(src, dest, { recursive: true });
    console.log(`[Netlify Build] Copied ${path.relative(ROOT_DIR, src)} -> ${path.relative(ROOT_DIR, dest)}`);
  }
};

const imagesSrc = path.join(PUBLIC_DIR, 'images');
const imagesDest = path.join(DIST_DIR, 'images');
copyIfExists(imagesSrc, imagesDest);

const faviconSrc = path.join(PUBLIC_DIR, 'favicon.ico');
const faviconDest = path.join(DIST_DIR, 'favicon.ico');
copyIfExists(faviconSrc, faviconDest);

const robotsSrc = path.join(PUBLIC_DIR, 'robots.txt');
const robotsDest = path.join(DIST_DIR, 'robots.txt');
copyIfExists(robotsSrc, robotsDest);

// 3. Locate compiled Vite assets from public/build/manifest.json
let cssAssetPath = '/assets/app.css';
let jsAssetPath = '/assets/app.js';

const manifestPath = path.join(BUILD_DIR, 'manifest.json');
if (fs.existsSync(manifestPath)) {
  try {
    const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf-8'));
    console.log('[Netlify Build] Successfully loaded Vite manifest');

    // Copy build directory to dist/build and dist/assets
    const buildAssetsSrc = path.join(BUILD_DIR, 'assets');
    const distAssetsDest = path.join(DIST_DIR, 'assets');
    const distBuildDest = path.join(DIST_DIR, 'build');

    copyIfExists(buildAssetsSrc, distAssetsDest);
    copyIfExists(BUILD_DIR, distBuildDest);
    copyIfExists(manifestPath, path.join(DIST_DIR, 'manifest.json'));

    if (manifest['resources/css/app.css'] && manifest['resources/css/app.css'].file) {
      cssAssetPath = '/' + manifest['resources/css/app.css'].file;
    }
    if (manifest['resources/js/app.js'] && manifest['resources/js/app.js'].file) {
      jsAssetPath = '/' + manifest['resources/js/app.js'].file;
    }
  } catch (err) {
    console.warn('[Netlify Build] Warning: Failed to parse manifest.json:', err.message);
  }
} else {
  console.log('[Netlify Build] Note: manifest.json not found yet; using standard asset fallbacks');
}

// 4. Generate the standalone production portal HTML
const portalHtml = `<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INOTEKDA — Inovasi &amp; Teknologi Daerah Kabupaten Kotabaru</title>

    <meta name="description" content="INOTEKDA — Platform digital inovasi dan teknologi daerah Kabupaten Kotabaru. Dokumentasi, pemetaan, dan publikasi inovasi daerah secara terbuka dan transparan.">
    <meta name="keywords" content="inovasi daerah, Kotabaru, INOTEKDA, teknologi daerah, Bapperida, inovasi digital, peta sebaran inovasi">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://beamish-biscotti-f1b502.netlify.app/">
    <meta property="og:title" content="INOTEKDA — Inovasi &amp; Teknologi Daerah Kabupaten Kotabaru">
    <meta property="og:description" content="Platform digital terintegrasi untuk mendokumentasikan, memetakan, dan mempublikasikan rencana aksi inovasi daerah Kabupaten Kotabaru.">
    <meta property="og:image" content="/images/og-banner.webp">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="INOTEKDA Kotabaru">
    <meta name="twitter:description" content="Dokumentasi dan publikasi inovasi daerah Kabupaten Kotabaru.">
    <meta name="twitter:image" content="/images/og-banner.webp">

    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://maps.googleapis.com">

    <!-- Compiled Application CSS -->
    <link rel="stylesheet" href="${cssAssetPath}">
    <!-- Alpine.js & Tailwind CDN Fallbacks for immediate interactive resilience -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Dark Mode Initializer -->
    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes glitch {
            0% { transform: translate(0) }
            20% { transform: translate(-2px, 2px) }
            40% { transform: translate(-2px, -2px) }
            60% { transform: translate(2px, 2px) }
            80% { transform: translate(2px, -2px) }
            100% { transform: translate(0) }
        }
        .animate-glitch:hover {
            animation: glitch 0.3s cubic-bezier(.25, .46, .45, .94) both infinite;
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-800 dark:text-slate-100 bg-slate-100 dark:bg-slate-900 transition-colors duration-300"
      x-data="{
          darkMode: document.documentElement.classList.contains('dark'),
          toggleDark() {
              this.darkMode = !this.darkMode;
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
                  localStorage.setItem('darkMode', 'true');
              } else {
                  document.documentElement.classList.remove('dark');
                  localStorage.setItem('darkMode', 'false');
              }
          }
      }">

    <!-- Header Navigation -->
    <header x-data="{ scrolled: false, mobileOpen: false }"
            @scroll.window="scrolled = window.scrollY > 40"
            :class="scrolled ? 'bg-white/95 dark:bg-slate-900/95 backdrop-blur-md shadow-md border-b border-slate-200/50 dark:border-slate-800/50' : 'bg-transparent'"
            class="fixed w-full z-50 transition-all duration-300">
        <nav class="container px-4 mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center gap-3 group">
                        <img src="/images/logo.png" alt="Logo Inotekda" class="block w-auto h-10 transition-transform duration-300 group-hover:scale-105" onerror="this.src='/favicon.ico'">
                        <div>
                            <span class="block font-bold text-xl leading-tight text-slate-900 dark:text-white">Inotekda Kotabaru</span>
                            <span class="block text-[11px] font-medium text-slate-500 dark:text-slate-400">Inovasi &amp; Teknologi Daerah</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#tentang" class="text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-cyan-400 transition-colors">Tentang</a>
                    <a href="#fitur" class="text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-cyan-400 transition-colors">Fitur</a>
                    <a href="#galeri-inovasi" class="text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-cyan-400 transition-colors">Galeri</a>
                    <a href="#map-sebaran" class="text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-cyan-400 transition-colors">Peta Sebaran</a>
                </div>

                <!-- Action Controls -->
                <div class="flex items-center space-x-3">
                    <!-- Dark Mode Toggle Button -->
                    <button @click="toggleDark()"
                            type="button"
                            aria-label="Toggle Mode Gelap/Terang"
                            class="p-2.5 rounded-xl text-slate-600 dark:text-slate-300 bg-slate-200/60 dark:bg-slate-800/80 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                        <svg x-show="!darkMode" class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5 text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                    </button>

                    <!-- Akses Dashboard CTA -->
                    <a href="#galeri-inovasi"
                       class="hidden sm:inline-flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-500 shadow-md shadow-indigo-500/20 transition-all">
                        <span>Akses Portal</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <!-- Mobile Menu Hamburger -->
                    <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-slate-500 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800">
                        <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Drawer -->
        <div x-show="mobileOpen" x-transition x-cloak class="md:hidden border-t border-slate-200/50 dark:border-slate-800 bg-white/95 dark:bg-slate-950/95 backdrop-blur-lg px-6 py-4 space-y-2">
            <a href="#tentang" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-700 dark:text-slate-200">Tentang</a>
            <a href="#fitur" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-700 dark:text-slate-200">Fitur</a>
            <a href="#galeri-inovasi" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-700 dark:text-slate-200">Galeri</a>
            <a href="#map-sebaran" @click="mobileOpen = false" class="block py-2 text-sm font-semibold text-slate-700 dark:text-slate-200">Peta Sebaran</a>
            <div class="pt-2">
                <a href="#galeri-inovasi" @click="mobileOpen = false" class="block py-2.5 text-center text-sm font-bold text-white bg-indigo-600 rounded-xl">Jelajahi Inovasi</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-slate-950 min-h-[92vh] flex items-center pt-24 pb-16">
            <!-- Background Radial Glows -->
            <div class="absolute inset-0 z-0 pointer-events-none" aria-hidden="true">
                <div class="absolute top-[-20%] right-[-10%] w-[600px] h-[600px] bg-indigo-600/10 blur-[150px] rounded-full"></div>
                <div class="absolute bottom-[-20%] left-[-10%] w-[600px] h-[600px] bg-cyan-600/10 blur-[150px] rounded-full"></div>
                <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 32px 32px;"></div>
                <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-slate-950 to-transparent"></div>
            </div>

            <div class="relative z-10 w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-4xl mx-auto space-y-6">
                    <!-- Status Badge -->
                    <div class="inline-flex items-center gap-x-2.5 rounded-full px-5 py-2 text-xs font-bold tracking-[0.15em] uppercase text-cyan-300 ring-1 ring-inset ring-cyan-400/30 bg-cyan-500/10 backdrop-blur-md shadow-[0_0_25px_rgba(34,211,238,0.2)]">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-400"></span>
                        </span>
                        Sistem Inovasi Daerah — Kabupaten Kotabaru
                    </div>

                    <!-- Main Animated Title -->
                    <h1 class="mt-4 leading-none tracking-tight">
                        <span class="block text-6xl sm:text-8xl font-black text-white tracking-tighter animate-glitch cursor-default">
                            INOTEKDA
                        </span>
                        <span class="block text-xl sm:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-sky-300 to-indigo-400 tracking-[0.15em] uppercase mt-3">
                            Inovasi &amp; Teknologi Daerah
                        </span>
                        <span class="block text-sm sm:text-lg font-semibold text-slate-400 tracking-[0.35em] mt-2 uppercase">
                            Kabupaten Kotabaru
                        </span>
                    </h1>

                    <!-- Description -->
                    <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto pt-2">
                        Platform digital terintegrasi untuk mendokumentasikan, memetakan, dan mempublikasikan rencana aksi inovasi daerah Kabupaten Kotabaru guna mewujudkan ekosistem inovasi yang inklusif dan berkelanjutan.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
                        <a href="#galeri-inovasi"
                           class="inline-flex items-center gap-2 px-7 py-3.5 text-sm font-bold text-white bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 rounded-xl shadow-lg shadow-cyan-500/20 hover:scale-[1.02] transition-all">
                            <span>Lihat Galeri Inovasi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#map-sebaran"
                           class="inline-flex items-center gap-2 px-7 py-3.5 text-sm font-bold text-slate-300 bg-slate-900/80 border border-slate-700/80 hover:bg-slate-800 rounded-xl hover:text-white transition-all">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <span>Peta Sebaran</span>
                        </a>
                    </div>

                    <!-- Statistics Grid (Clean 3-Column Layout) -->
                    <div class="mt-16 grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-3xl mx-auto pt-6 text-center"
                         x-data="{
                             total: 48,
                             digital: 32,
                             nondigital: 16
                         }">
                        <!-- Card 1: Total Inovasi -->
                        <div class="relative group overflow-hidden p-6 rounded-2xl bg-slate-900/60 border border-slate-800/80 backdrop-blur-md hover:border-indigo-500/50 transition-all">
                            <div class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Total Inovasi</div>
                            <div class="text-4xl sm:text-5xl font-black text-white tracking-tight" x-text="total">48</div>
                            <div class="text-xs text-indigo-400 font-medium mt-2 flex items-center justify-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span> Terdaftar &amp; Tervalidasi
                            </div>
                        </div>

                        <!-- Card 2: Inovasi Digital -->
                        <div class="relative group overflow-hidden p-6 rounded-2xl bg-slate-900/60 border border-slate-800/80 backdrop-blur-md hover:border-cyan-500/50 transition-all">
                            <div class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Inovasi Digital</div>
                            <div class="text-4xl sm:text-5xl font-black text-white tracking-tight" x-text="digital">32</div>
                            <div class="text-xs text-cyan-400 font-medium mt-2 flex items-center justify-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span> Berbasis Teknologi
                            </div>
                        </div>

                        <!-- Card 3: Inovasi Non Digital -->
                        <div class="relative group overflow-hidden p-6 rounded-2xl bg-slate-900/60 border border-slate-800/80 backdrop-blur-md hover:border-emerald-500/50 transition-all">
                            <div class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-2">Inovasi Non Digital</div>
                            <div class="text-4xl sm:text-5xl font-black text-white tracking-tight" x-text="nondigital">16</div>
                            <div class="text-xs text-emerald-400 font-medium mt-2 flex items-center justify-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Pelayanan &amp; Tata Kelola
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Inovasi Unggulan Daerah -->
        <section class="py-16 md:py-24 bg-slate-50 dark:bg-slate-950 border-b border-gray-100 dark:border-slate-800">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800 text-indigo-600 dark:text-indigo-400 text-xs font-bold uppercase tracking-wider mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                            Sorotan Utama
                        </div>
                        <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            Inovasi Unggulan Daerah
                        </h2>
                        <p class="mt-2 text-slate-500 dark:text-slate-400 text-sm md:text-base max-w-xl">
                            Karya inovasi pilihan yang telah terbukti memberikan dampak positif bagi pelayanan publik dan masyarakat Kotabaru.
                        </p>
                    </div>
                    <a href="#galeri-inovasi" class="mt-4 md:mt-0 inline-flex items-center gap-2 text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">
                        Lihat Seluruh Galeri &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Showcase Item 1 -->
                    <article class="group relative flex flex-col bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5">
                        <div class="relative h-48 w-full bg-gradient-to-br from-indigo-900 to-slate-900 overflow-hidden flex items-center justify-center">
                            <img src="/images/placeholder-inovasi.webp" alt="SILAYAR" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 text-xs font-bold rounded-lg text-white bg-blue-600/90 backdrop-blur-md">Digital</span>
                            </div>
                            <div class="absolute bottom-3 left-4 right-4">
                                <span class="text-xs font-semibold text-white/90 drop-shadow">Dinas Komunikasi dan Informatika</span>
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-cyan-400 transition-colors">
                                    SILAYAR (Sistem Informasi Layanan Aspirasi Rakyat)
                                </h3>
                                <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-2 line-clamp-3 leading-relaxed">
                                    Platform komunikasi digital terpadu untuk percepatan penerimaan dan tindak lanjut aspirasi serta pengaduan masyarakat secara real-time.
                                </p>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold">
                                <span class="inline-flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Penerapan
                                </span>
                                <span class="text-indigo-600 dark:text-cyan-400 group-hover:translate-x-1 transition-transform">Detail &rarr;</span>
                            </div>
                        </div>
                    </article>

                    <!-- Showcase Item 2 -->
                    <article class="group relative flex flex-col bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5">
                        <div class="relative h-48 w-full bg-gradient-to-br from-indigo-900 to-slate-900 overflow-hidden flex items-center justify-center">
                            <img src="/images/placeholder-inovasi.webp" alt="SIPENDEKAR" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 text-xs font-bold rounded-lg text-white bg-blue-600/90 backdrop-blur-md">Digital</span>
                            </div>
                            <div class="absolute bottom-3 left-4 right-4">
                                <span class="text-xs font-semibold text-white/90 drop-shadow">Dinas Pendidikan dan Kebudayaan</span>
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-cyan-400 transition-colors">
                                    SIPENDEKAR (Sistem Pelayanan Pendidikan Karakter)
                                </h3>
                                <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-2 line-clamp-3 leading-relaxed">
                                    Inovasi kurikulum dan aplikasi pemantauan tumbuh kembang budi pekerti peserta didik di sekolah pesisir dan kepulauan Kotabaru.
                                </p>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold">
                                <span class="inline-flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Penerapan
                                </span>
                                <span class="text-indigo-600 dark:text-cyan-400 group-hover:translate-x-1 transition-transform">Detail &rarr;</span>
                            </div>
                        </div>
                    </article>

                    <!-- Showcase Item 3 -->
                    <article class="group relative flex flex-col bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5">
                        <div class="relative h-48 w-full bg-gradient-to-br from-emerald-900 to-slate-900 overflow-hidden flex items-center justify-center">
                            <img src="/images/placeholder-inovasi.webp" alt="Bank Sampah Pesisir" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 text-xs font-bold rounded-lg text-white bg-emerald-600/90 backdrop-blur-md">Non Digital</span>
                            </div>
                            <div class="absolute bottom-3 left-4 right-4">
                                <span class="text-xs font-semibold text-white/90 drop-shadow">Dinas Lingkungan Hidup</span>
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-cyan-400 transition-colors">
                                    Bank Sampah Mandiri Pesisir Pulau Laut
                                </h3>
                                <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-2 line-clamp-3 leading-relaxed">
                                    Program pemberdayaan warga nelayan dalam pengelolaan limbah plastik terpadu yang dapat ditukar dengan sembako dan bibit mangrove.
                                </p>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold">
                                <span class="inline-flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Penerapan
                                </span>
                                <span class="text-indigo-600 dark:text-cyan-400 group-hover:translate-x-1 transition-transform">Detail &rarr;</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Section: Interactive Gallery & Filter Konsol -->
        <section id="galeri-inovasi" class="py-16 md:py-24 bg-white dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800"
                 x-data="{
                     search: '',
                     selectedOpd: '',
                     selectedJenis: '',
                     selectedTahapan: '',
                     inovasis: [
                         { id: 1, title: 'SILAYAR (Sistem Informasi Layanan Aspirasi Rakyat)', opd: 'Dinas Komunikasi dan Informatika', jenis: 'Digital', tahapan: 'Penerapan', inisiator: 'Diskominfo Kotabaru', desc: 'Platform komunikasi aspirasi publik terintegrasi di Kabupaten Kotabaru.' },
                         { id: 2, title: 'SIPENDEKAR (Sistem Pelayanan Pendidikan Karakter)', opd: 'Dinas Pendidikan dan Kebudayaan', jenis: 'Digital', tahapan: 'Penerapan', inisiator: 'Disdikbud Kotabaru', desc: 'Pemantauan penguatan budi pekerti siswa pada sekolah pesisir.' },
                         { id: 3, title: 'Posyandu Digital Terintegrasi Kotabaru', opd: 'Dinas Kesehatan', jenis: 'Digital', tahapan: 'Uji Coba', inisiator: 'Dinkes Kotabaru', desc: 'Pencatatan data stunting dan tumbuh kembang balita berbasis cloud.' },
                         { id: 4, title: 'Bank Sampah Mandiri Pesisir Pulau Laut', opd: 'Dinas Lingkungan Hidup', jenis: 'Non Digital', tahapan: 'Penerapan', inisiator: 'Komunitas Lingkungan Pesisir', desc: 'Model pengelolaan sampah berbasis masyarakat pesisir.' },
                         { id: 5, title: 'E-Retribusi Pasar Kemakmuran Kotabaru', opd: 'Dinas Koperasi, Perindustrian dan Perdagangan', jenis: 'Digital', tahapan: 'Penerapan', inisiator: 'Diskoperindag Kotabaru', desc: 'Digitalisasi pungutan retribusi pedagang pasar daerah.' },
                         { id: 6, title: 'Budidaya Kepiting Bakau Ramah Lingkungan', opd: 'Dinas Perikanan', jenis: 'Non Digital', tahapan: 'Penerapan', inisiator: 'Kelompok Nelayan Kotabaru', desc: 'Metode budidaya kepiting bakau tanpa merusak ekosistem mangrove.' },
                         { id: 7, title: 'Si Cantik (Sistem Informasi Cepat Tanggap Ibu dan Anak)', opd: 'Dinas Kesehatan', jenis: 'Digital', tahapan: 'Penerapan', inisiator: 'UPTD Puskesmas Kotabaru', desc: 'Layanan konsultasi kesehatan darurat bagi ibu hamil dan menyusui.' },
                         { id: 8, title: 'Pemanfaatan Energi Surya untuk Pengeringan Ikan Asin', opd: 'Bapperida Kabupaten Kotabaru', jenis: 'Non Digital', tahapan: 'Uji Coba', inisiator: 'Tim Riset Bapperida', desc: 'Alat pengering ikan hibrida surya untuk meningkatkan kualitas higienis hasil nelayan.' }
                     ],
                     get filtered() {
                         return this.inovasis.filter(i => {
                             const matchSearch = !this.search || i.title.toLowerCase().includes(this.search.toLowerCase()) || i.inisiator.toLowerCase().includes(this.search.toLowerCase()) || i.desc.toLowerCase().includes(this.search.toLowerCase());
                             const matchOpd = !this.selectedOpd || i.opd === this.selectedOpd;
                             const matchJenis = !this.selectedJenis || i.jenis === this.selectedJenis;
                             const matchTahapan = !this.selectedTahapan || i.tahapan === this.selectedTahapan;
                             return matchSearch && matchOpd && matchJenis && matchTahapan;
                         });
                     },
                     resetFilters() {
                         this.search = '';
                         this.selectedOpd = '';
                         this.selectedJenis = '';
                         this.selectedTahapan = '';
                     }
                 }">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-cyan-50 dark:bg-cyan-900/30 border border-cyan-100 dark:border-cyan-800 text-cyan-600 dark:text-cyan-400 text-xs font-bold uppercase tracking-wider mb-3">
                        Katalog &amp; Filter
                    </div>
                    <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Galeri Inovasi Daerah
                    </h2>
                    <p class="mt-2 text-slate-500 dark:text-slate-400 text-sm md:text-base">
                        Temukan berbagai karya inovasi dari seluruh Organisasi Perangkat Daerah (OPD) di Kabupaten Kotabaru.
                    </p>
                </div>

                <!-- Filter Console -->
                <div class="bg-slate-50 dark:bg-slate-950 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 mb-8 shadow-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Search Box -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1.5">Kata Kunci</label>
                            <input type="text"
                                   x-model="search"
                                   placeholder="Cari nama inovasi..."
                                   class="w-full px-4 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <!-- OPD Filter -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1.5">Perangkat Daerah (OPD)</label>
                            <select x-model="selectedOpd"
                                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="">Semua OPD</option>
                                <option value="Bapperida Kabupaten Kotabaru">Bapperida</option>
                                <option value="Dinas Komunikasi dan Informatika">Dinas Kominfo</option>
                                <option value="Dinas Pendidikan dan Kebudayaan">Dinas Pendidikan</option>
                                <option value="Dinas Kesehatan">Dinas Kesehatan</option>
                                <option value="Dinas Lingkungan Hidup">Dinas Lingkungan Hidup</option>
                                <option value="Dinas Koperasi, Perindustrian dan Perdagangan">Diskoperindag</option>
                                <option value="Dinas Perikanan">Dinas Perikanan</option>
                            </select>
                        </div>

                        <!-- Jenis Filter -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1.5">Jenis Inovasi</label>
                            <select x-model="selectedJenis"
                                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="">Semua Jenis</option>
                                <option value="Digital">Digital</option>
                                <option value="Non Digital">Non Digital</option>
                            </select>
                        </div>

                        <!-- Tahapan Filter -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1.5">Tahapan Inovasi</label>
                            <select x-model="selectedTahapan"
                                    class="w-full px-4 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="">Semua Tahapan</option>
                                <option value="Inisiatif">Inisiatif</option>
                                <option value="Uji Coba">Uji Coba</option>
                                <option value="Penerapan">Penerapan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Filter Status Bar -->
                    <div class="mt-4 pt-4 border-t border-slate-200/60 dark:border-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="text-slate-500 dark:text-slate-400">
                            Menampilkan <span class="font-bold text-slate-800 dark:text-white" x-text="filtered.length">8</span> dari <span class="font-bold" x-text="inovasis.length">8</span> inovasi
                        </div>
                        <button @click="resetFilters()"
                                x-show="search || selectedOpd || selectedJenis || selectedTahapan"
                                class="text-indigo-600 dark:text-cyan-400 font-semibold hover:underline">
                            Reset Filter &times;
                        </button>
                    </div>
                </div>

                <!-- Innovation Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <template x-for="item in filtered" :key="item.id">
                        <div class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between overflow-hidden">
                            <div class="p-5">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-md"
                                          :class="item.jenis === 'Digital' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'"
                                          x-text="item.jenis"></span>
                                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400" x-text="item.tahapan"></span>
                                </div>
                                <h4 class="font-bold text-sm text-slate-800 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-cyan-400 transition-colors line-clamp-2" x-text="item.title"></h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 line-clamp-2" x-text="item.desc"></p>
                            </div>
                            <div class="px-5 py-3 bg-slate-50/60 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-500 dark:text-slate-400 truncate" x-text="item.opd"></div>
                        </div>
                    </template>
                </div>

                <!-- Empty State -->
                <div x-show="filtered.length === 0" x-cloak class="text-center py-12">
                    <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 font-bold">Tidak ada inovasi yang sesuai</p>
                    <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci atau ganti filter Anda.</p>
                    <button @click="resetFilters()" class="mt-4 px-4 py-2 text-xs font-bold text-white bg-indigo-600 rounded-xl">Reset Pencarian</button>
                </div>
            </div>
        </section>

        <!-- Section: Fitur Utama -->
        <section id="fitur" class="py-16 md:py-24 bg-slate-50 dark:bg-slate-950 border-b border-gray-100 dark:border-slate-800">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 max-w-3xl mx-auto">
                    <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Fitur Utama Platform
                    </h2>
                    <p class="mt-4 text-base text-slate-600 dark:text-slate-400">
                        Fasilitas terintegrasi untuk mendukung ekosistem inovasi di Kabupaten Kotabaru
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-7xl mx-auto">
                    <!-- Feature 1 -->
                    <div class="bg-white dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md transition-all">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-2">Galeri Inovasi Publik</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm leading-relaxed">Akses terbuka bagi seluruh elemen masyarakat untuk menjelajahi karya inovasi daerah secara mendetail.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md transition-all">
                        <div class="w-12 h-12 bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 dark:text-cyan-400 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-2">Peta Sebaran Interaktif</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm leading-relaxed">Pemetaan visual lokasi penerapan inovasi di 22 kecamatan di seluruh wilayah Kabupaten Kotabaru.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md transition-all">
                        <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-2">Statistik Terintegrasi</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm leading-relaxed">Data statistik kuantitatif perkembangan inovasi berbasis digital dan non-digital yang transparan.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md transition-all">
                        <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-2">Validasi &amp; Penilaian</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm leading-relaxed">Sistem penjaminan mutu data dukung inovasi daerah sesuai regulasi Kemenpan RB dan Kemendagri.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Peta Sebaran Inovasi Preview -->
        <section id="map-sebaran" class="py-16 md:py-24 bg-white dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10 max-w-2xl mx-auto">
                    <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-cyan-500">Peta Sebaran Inovasi Daerah</span>
                    </h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Sebaran inisiatif dan rencana aksi inovasi di wilayah Kabupaten Kotabaru
                    </p>
                </div>

                <div class="relative overflow-hidden rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-950 p-8 text-center text-white min-h-[420px] flex flex-col items-center justify-center">
                    <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(circle, #38bdf8 1px, transparent 1px); background-size: 24px 24px;"></div>
                    <div class="relative z-10 max-w-lg space-y-4">
                        <div class="w-16 h-16 rounded-2xl bg-cyan-500/10 border border-cyan-400/30 flex items-center justify-center mx-auto text-cyan-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold">Kordinat Geospasial Kotabaru</h3>
                        <p class="text-slate-400 text-xs sm:text-sm">
                            Titik koordinat inovasi terhubung langsung dengan endpoint <code class="text-cyan-300 font-mono">/api/map-locations</code> melalui Netlify Serverless Functions.
                        </p>
                        <a href="/api/map-locations" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 hover:bg-cyan-500/30 text-xs font-bold transition-all">
                            <span>Periksa Endpoint JSON API</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Mengenal INOTEKDA -->
        <section id="tentang" class="py-16 md:py-24 bg-slate-50 dark:bg-slate-950 border-b border-gray-100 dark:border-slate-800">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl mx-auto text-center space-y-6">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Mengenal <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-cyan-500">INOTEKDA Kotabaru</span>
                    </h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-cyan-500 mx-auto rounded-full"></div>
                    <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed font-medium">
                        INOTEKDA (Inovasi &amp; Teknologi Daerah) Kabupaten Kotabaru adalah platform digital strategis yang diinisiasi oleh BAPPERIDA Kabupaten Kotabaru untuk mempermudah inventarisasi, validasi data dukung, dan publikasi transparansi inovasi daerah.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6">
                        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Terbuka untuk Publik</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Akses informasi bebas dan transparan bagi seluruh warga.</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Data Real-Time</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Dokumentasi dan skor kematangan inovasi selalu mutakhir.</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left">
                            <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Cakup Seluruh Daerah</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Menjangkau 22 kecamatan di daratan dan pulau-pulau Kotabaru.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 pt-16 pb-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-12">
                <div class="md:col-span-6 lg:col-span-4">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="/images/logo.png" alt="Logo Inotekda" class="block w-auto h-12" onerror="this.src='/favicon.ico'">
                        <div>
                            <span class="block font-bold text-lg text-slate-900 dark:text-white">Inotekda Kotabaru</span>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Inovasi &amp; Teknologi Daerah</span>
                        </div>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm leading-relaxed mb-4">
                        Wadah publikasi dan dokumentasi karya inovasi dari seluruh elemen di Kabupaten Kotabaru guna mewujudkan daerah yang lebih maju dan berdaya saing.
                    </p>
                </div>
                <div class="md:col-span-6 lg:col-span-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-800 dark:text-slate-200 mb-4">Kontak Resmi</h4>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mb-1 font-medium">BAPPERIDA Kabupaten Kotabaru</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Kabupaten Kotabaru, Kalimantan Selatan</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">Email: bappeda.kabkotabaru@gmail.com</p>
                </div>
                <div class="md:col-span-12 lg:col-span-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-800 dark:text-slate-200 mb-4">Akses Navigasi</h4>
                    <div class="grid grid-cols-2 gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                        <a href="#tentang" class="hover:text-indigo-600 dark:hover:text-cyan-400">Tentang Platform</a>
                        <a href="#fitur" class="hover:text-indigo-600 dark:hover:text-cyan-400">Fitur Utama</a>
                        <a href="#galeri-inovasi" class="hover:text-indigo-600 dark:hover:text-cyan-400">Galeri Inovasi</a>
                        <a href="#map-sebaran" class="hover:text-indigo-600 dark:hover:text-cyan-400">Peta Sebaran</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-200/80 dark:border-slate-800/80 pt-8 text-center md:text-left flex flex-col md:flex-row justify-between items-center text-xs text-slate-500 dark:text-slate-400">
                <p>&copy; 2026 BAPPERIDA Kabupaten Kotabaru — Inotekda App</p>
                <p class="mt-2 md:mt-0">Deploys smoothly on Netlify Edge Network</p>
            </div>
        </div>
    </footer>

    <!-- Compiled Application JS -->
    <script type="module" src="${jsAssetPath}"></script>
</body>
</html>
`;

// 5. Write dist/index.html
fs.writeFileSync(path.join(DIST_DIR, 'index.html'), portalHtml, 'utf-8');
console.log('[Netlify Build] Successfully generated dist/index.html');

// 6. Write dist/_redirects
const redirectsContent = `# Netlify Redirects
/api/map-locations    /.netlify/functions/map-locations    200
/*    /index.html    200
`;
fs.writeFileSync(path.join(DIST_DIR, '_redirects'), redirectsContent, 'utf-8');
console.log('[Netlify Build] Successfully wrote dist/_redirects');

// 7. Write dist/_headers
const headersContent = `# Netlify Headers
/assets/*
  Cache-Control: public, max-age=31536000, immutable

/build/assets/*
  Cache-Control: public, max-age=31536000, immutable

/images/*
  Cache-Control: public, max-age=86400, stale-while-revalidate=604800

/*
  X-Frame-Options: SAMEORIGIN
  X-Content-Type-Options: nosniff
  Referrer-Policy: strict-origin-when-cross-origin
`;
fs.writeFileSync(path.join(DIST_DIR, '_headers'), headersContent, 'utf-8');
console.log('[Netlify Build] Successfully wrote dist/_headers');

console.log('[Netlify Build] Distribution package ready for deployment!');
