@props(['stats'])

<section class="relative overflow-hidden bg-slate-950 min-h-[92vh] flex items-center">
    {{-- Layered Background Effects --}}
    <div class="absolute inset-0 z-0" aria-hidden="true">
        {{-- Mesh gradient blobs --}}
        <div class="absolute top-[-30%] right-[-15%] w-[800px] h-[800px] bg-indigo-600/[0.07] blur-[180px] rounded-full"></div>
        <div class="absolute bottom-[-25%] left-[-10%] w-[700px] h-[700px] bg-cyan-600/[0.06] blur-[180px] rounded-full"></div>
        <div class="absolute top-[40%] left-[30%] w-[400px] h-[400px] bg-violet-600/[0.04] blur-[120px] rounded-full"></div>

        {{-- Subtle dot grid overlay --}}
        <div class="absolute inset-0 opacity-[0.03]"
             style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 32px 32px;">
        </div>

        {{-- Top edge gradient fade --}}
        <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-b from-black/30 to-transparent"></div>

        {{-- Bottom edge gradient fade into next section --}}
        <div class="absolute bottom-0 left-0 right-0 h-40 bg-gradient-to-t from-slate-950 to-transparent"></div>
    </div>

    <div class="relative z-10 w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-28 pb-16 sm:pt-36 sm:pb-20 lg:pt-40 lg:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            {{-- ─────────────────────────────────────────────────────────────────
                 LEFT: Brand Content
            ───────────────────────────────────────────────────────────────── --}}
            <div class="space-y-8 text-center lg:text-left order-2 lg:order-1">

                {{-- Status Badge --}}
                <div class="inline-flex items-center gap-x-2.5 rounded-full px-4 py-1.5 text-[11px] font-bold tracking-[0.15em] uppercase
                            text-cyan-400 ring-1 ring-inset ring-cyan-400/20 bg-cyan-500/5 backdrop-blur-sm
                            shadow-[0_0_20px_rgba(34,211,238,0.08)]
                            opacity-0 animate-[fadeDown_0.7s_ease-out_forwards]">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-400"></span>
                    </span>
                    Sistem Inovasi Daerah Kabupaten Kotabaru
                </div>

                {{-- Main Heading --}}
                <div class="space-y-3 opacity-0 animate-[fadeUp_0.8s_ease-out_0.15s_forwards]">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-black tracking-tight leading-[1.08]">
                        <span class="text-white">INOTEKDA</span>
                    </h1>
                    <p class="text-base sm:text-lg lg:text-xl font-bold tracking-wide uppercase
                              text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-indigo-400">
                        Inovasi & Teknologi Daerah
                    </p>
                </div>

                {{-- Description --}}
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-lg mx-auto lg:mx-0
                          opacity-0 animate-[fadeUp_0.8s_ease-out_0.3s_forwards]">
                    Platform digital terintegrasi untuk mendokumentasikan, memetakan, dan mempublikasikan rencana aksi inovasi daerah Kabupaten Kotabaru guna mewujudkan ekosistem inovasi yang inklusif.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3
                            opacity-0 animate-[fadeUp_0.8s_ease-out_0.45s_forwards]">
                    {{-- Primary CTA: Galeri Inovasi --}}
                    <a href="{{ route('portal.galery') }}"
                       class="group relative inline-flex items-center justify-center gap-2 w-full sm:w-auto
                              px-7 py-3.5 text-sm font-bold text-white
                              bg-gradient-to-r from-cyan-500 to-indigo-600
                              rounded-xl shadow-lg shadow-cyan-500/20
                              hover:shadow-cyan-500/40 hover:scale-[1.03]
                              transition-all duration-300 ease-out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Lihat Inovasi
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>

                    {{-- Secondary CTA: Dashboard / Inovasi Saya (role-aware) --}}
                    @auth
                        <a href="{{ auth()->user()->isSuperAdmin() ? url('/dashboard') : route('inovasi.saya') }}"
                           class="group inline-flex items-center justify-center gap-2 w-full sm:w-auto
                                  px-7 py-3.5 text-sm font-bold
                                  text-white bg-white/5 border border-white/10
                                  rounded-xl backdrop-blur-sm
                                  hover:bg-white/10 hover:border-white/20 hover:scale-[1.03]
                                  transition-all duration-300 ease-out">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            {{ auth()->user()->isSuperAdmin() ? 'Dashboard' : 'Inovasi Saya' }}
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="group inline-flex items-center justify-center gap-2 w-full sm:w-auto
                                  px-7 py-3.5 text-sm font-bold
                                  text-white bg-white/5 border border-white/10
                                  rounded-xl backdrop-blur-sm
                                  hover:bg-white/10 hover:border-white/20 hover:scale-[1.03]
                                  transition-all duration-300 ease-out">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Akses Dashboard
                        </a>
                    @endauth

                    {{-- Tertiary CTA: Peta Sebaran --}}
                    <a href="#map-sebaran"
                       class="inline-flex items-center justify-center gap-2 w-full sm:w-auto
                              px-7 py-3.5 text-sm font-bold text-slate-400
                              border border-slate-700/60 rounded-xl
                              hover:text-white hover:border-slate-600 hover:scale-[1.03]
                              transition-all duration-300 ease-out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        Peta Sebaran
                    </a>
                </div>
            </div>

            {{-- ─────────────────────────────────────────────────────────────────
                 RIGHT: Statistics Cards
            ───────────────────────────────────────────────────────────────── --}}
            <div class="order-1 lg:order-2 opacity-0 animate-[fadeUp_1s_ease-out_0.5s_forwards]">
                <div class="grid grid-cols-2 gap-3 sm:gap-4 max-w-md mx-auto lg:max-w-none">

                    {{-- Card: Total Inovasi --}}
                    <div class="group relative overflow-hidden p-5 sm:p-6 rounded-2xl
                                bg-white/[0.03] border border-white/[0.06] backdrop-blur-sm
                                hover:bg-white/[0.06] hover:border-indigo-500/30
                                transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-indigo-500/[0.07] rounded-full blur-2xl
                                    group-hover:bg-indigo-500/20 transition-all duration-500"></div>
                        <div class="relative">
                            <div class="flex items-start justify-between mb-3">
                                <div class="p-2 bg-indigo-500/10 rounded-lg text-indigo-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['total'] ?? 0 }}">0</div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Total Inovasi</div>
                            <div class="text-[10px] text-indigo-400/80 font-medium mt-2 flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full bg-indigo-400"></span>Terdaftar & Disetujui
                            </div>
                        </div>
                    </div>

                    {{-- Card: Inovasi Digital --}}
                    <div class="group relative overflow-hidden p-5 sm:p-6 rounded-2xl
                                bg-white/[0.03] border border-white/[0.06] backdrop-blur-sm
                                hover:bg-white/[0.06] hover:border-blue-500/30
                                transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-blue-500/[0.07] rounded-full blur-2xl
                                    group-hover:bg-blue-500/20 transition-all duration-500"></div>
                        <div class="relative">
                            <div class="flex items-start justify-between mb-3">
                                <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['digital'] ?? 0 }}">0</div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Digital</div>
                            <div class="text-[10px] text-blue-400/80 font-medium mt-2 flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full bg-blue-400"></span>Aplikasi & Sistem
                            </div>
                        </div>
                    </div>

                    {{-- Card: Non Digital --}}
                    <div class="group relative overflow-hidden p-5 sm:p-6 rounded-2xl
                                bg-white/[0.03] border border-white/[0.06] backdrop-blur-sm
                                hover:bg-white/[0.06] hover:border-emerald-500/30
                                transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-emerald-500/[0.07] rounded-full blur-2xl
                                    group-hover:bg-emerald-500/20 transition-all duration-500"></div>
                        <div class="relative">
                            <div class="flex items-start justify-between mb-3">
                                <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['non_digital'] ?? 0 }}">0</div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Non Digital</div>
                            <div class="text-[10px] text-emerald-400/80 font-medium mt-2 flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full bg-emerald-400"></span>Kebijakan & Sosial
                            </div>
                        </div>
                    </div>

                    {{-- Card: OPD Aktif --}}
                    <div class="group relative overflow-hidden p-5 sm:p-6 rounded-2xl
                                bg-white/[0.03] border border-white/[0.06] backdrop-blur-sm
                                hover:bg-white/[0.06] hover:border-amber-500/30
                                transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-amber-500/[0.07] rounded-full blur-2xl
                                    group-hover:bg-amber-500/20 transition-all duration-500"></div>
                        <div class="relative">
                            <div class="flex items-start justify-between mb-3">
                                <div class="p-2 bg-amber-500/10 rounded-lg text-amber-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['opd_count'] ?? 0 }}">0</div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-1">OPD Aktif</div>
                            <div class="text-[10px] text-amber-400/80 font-medium mt-2 flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full bg-amber-400"></span>Organisasi Pemerintah
                            </div>
                        </div>
                    </div>

                    {{-- Card: Sudah Diterapkan (Full width) --}}
                    <div class="group relative overflow-hidden p-5 sm:p-6 rounded-2xl col-span-2
                                bg-gradient-to-r from-rose-500/[0.04] to-transparent
                                border border-white/[0.06] backdrop-blur-sm
                                hover:from-rose-500/[0.08] hover:border-rose-500/30
                                transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-rose-500/[0.07] rounded-full blur-2xl
                                    group-hover:bg-rose-500/20 transition-all duration-500"></div>
                        <div class="relative flex items-center gap-4 sm:gap-6">
                            <div class="flex-shrink-0 p-3 bg-rose-500/10 rounded-xl text-rose-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-baseline gap-3">
                                    <div class="text-2xl sm:text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['penerapan'] ?? 0 }}">0</div>
                                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sudah Diterapkan</div>
                                </div>
                                <div class="text-[10px] text-rose-400/80 font-medium mt-1 flex items-center gap-1">
                                    <span class="w-1 h-1 rounded-full bg-rose-400"></span>Inovasi yang sudah beroperasi di masyarakat
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────────────────────────
         Scoped Styles & Animation Keyframes
    ───────────────────────────────────────────────────────────────── --}}
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-16px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    {{-- ─────────────────────────────────────────────────────────────────
         Count-Up Animation Script
    ───────────────────────────────────────────────────────────────── --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.dynamic-counter');

            const runCounters = () => {
                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    if (target === 0) { counter.textContent = '0'; return; }

                    const duration = 1800;
                    const startTime = performance.now();

                    const easeOutQuart = t => 1 - Math.pow(1 - t, 4);

                    function update(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const easedProgress = easeOutQuart(progress);
                        counter.textContent = Math.round(easedProgress * target);

                        if (progress < 1) {
                            requestAnimationFrame(update);
                        } else {
                            counter.textContent = target;
                        }
                    }

                    requestAnimationFrame(update);
                });
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        runCounters();
                        observer.disconnect();
                    }
                });
            }, { threshold: 0.15 });

            if (counters.length > 0) {
                const container = counters[0].closest('.grid') || counters[0];
                observer.observe(container);
            }
        });
    </script>
</section>

