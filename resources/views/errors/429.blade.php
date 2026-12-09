<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>429 Too Many Requests - INOTEKDA</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 min-h-screen flex items-center justify-center p-4">
    @php
        $seconds = isset($exception) && method_exists($exception, 'getHeaders') ? ($exception->getHeaders()['Retry-After'] ?? 60) : 60;
    @endphp

    <div class="max-w-md w-full bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-100 dark:border-slate-700/60 p-8 text-center"
         x-data="{ 
            seconds: {{ (int) $seconds }},
            totalSeconds: {{ (int) $seconds }},
            timer: null,
            startTimer() {
                this.timer = setInterval(() => {
                    if (this.seconds > 0) {
                        this.seconds--;
                    } else {
                        clearInterval(this.timer);
                    }
                }, 1000);
            }
         }" 
         x-init="startTimer()">
        
        {{-- Animated Icon --}}
        <div class="relative w-20 h-20 mx-auto mb-6 flex items-center justify-center">
            <div class="absolute inset-0 rounded-full bg-amber-100 dark:bg-amber-900/30 animate-ping opacity-75"></div>
            <div class="relative w-20 h-20 rounded-full bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center text-amber-600 dark:text-amber-400">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <h1 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 mb-2">Terlalu Banyak Permintaan</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
            Anda melakukan permintaan terlalu cepat. Mohon tunggu sejenak untuk melanjutkan.
        </p>

        {{-- Inline Notification with Countdown --}}
        <div class="bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 rounded-2xl p-5 mb-6 text-left">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-amber-200/80 dark:bg-amber-800/60 flex items-center justify-center text-amber-700 dark:text-amber-300 font-bold text-xs mt-0.5">
                    ⏱️
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-amber-900 dark:text-amber-200">Batasan Permintaan Terdeteksi</h4>
                    <p class="text-xs text-amber-700 dark:text-amber-300/90 mt-1 leading-relaxed">
                        Akses akan dibuka kembali dalam:
                    </p>
                    
                    {{-- Big Live Countdown --}}
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-3xl font-black text-amber-800 dark:text-amber-200 tabular-nums" x-text="seconds"></span>
                        <span class="text-sm font-semibold text-amber-700 dark:text-amber-300">detik</span>
                    </div>

                    {{-- Countdown Progress Bar --}}
                    <div class="w-full bg-amber-200/60 dark:bg-amber-900/60 rounded-full h-2 mt-3 overflow-hidden">
                        <div class="bg-amber-500 dark:bg-amber-400 h-2 rounded-full transition-all duration-1000 ease-linear"
                             :style="'width: ' + ((seconds / totalSeconds) * 100) + '%'"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col gap-3">
            <button @click="window.location.reload()" 
                    :disabled="seconds > 0"
                    :class="seconds > 0 
                        ? 'opacity-50 cursor-not-allowed bg-slate-200 dark:bg-slate-700 text-slate-400 dark:text-slate-500' 
                        : 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-md hover:shadow-lg'"
                    class="w-full py-3 px-4 rounded-xl font-bold text-sm transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span x-text="seconds > 0 ? 'Mohon Tunggu Hitung Mundur...' : 'Coba Lagi Sekarang'"></span>
            </button>

            <a href="{{ url('/') }}" class="text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors py-1">
                Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</body>
</html>
