@props(['stats'])

<div class="relative overflow-hidden bg-slate-950 px-6 py-16 sm:py-24 rounded-[2.5rem] mx-4 my-4 border border-slate-900">
    <!-- Ambient backgrounds -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <div class="absolute -top-[20%] -right-[10%] w-[600px] h-[600px] bg-indigo-600/10 blur-[150px] rounded-full animate-pulse-slow"></div>
        <div class="absolute -bottom-[20%] -left-[10%] w-[600px] h-[600px] bg-cyan-600/10 blur-[150px] rounded-full animate-pulse-slow" style="animation-delay: 3s"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-transparent via-cyan-500/5 to-transparent h-[120px] w-full animate-scan z-0"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Left Column: Content (7 Columns on Large Screens) -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <!-- Badge -->
                <div class="inline-flex items-center gap-x-2 rounded-full px-4 py-1.5 text-xs font-bold text-cyan-400 ring-1 ring-inset ring-cyan-500/30 bg-cyan-500/5 backdrop-blur-xl shadow-[0_0_15px_rgba(34,_211,_238,_0.1)] opacity-0 animate-fade-down-intense">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-400"></span>
                    </span>
                    SISTEM INOVASI DAERAH KABUPATEN KOTABARU
                </div>

                <!-- Main Heading -->
                <h1 class="leading-tight perspective-1000">
                    <span class="block text-5xl sm:text-6xl lg:text-7xl font-black tracking-tight text-white opacity-0 animate-fade-up-intense" style="animation-delay: 0.3s">
                        <span class="animate-glitch inline-block" data-text="INOTEKDA">INOTEKDA</span>
                    </span>
                    <span class="block text-lg sm:text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400 tracking-wider mt-2 uppercase opacity-0 animate-fade-up-intense" style="animation-delay: 0.6s">
                        Inovasi &amp; Teknologi Daerah
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl mx-auto lg:mx-0 opacity-0 animate-fade-in" style="animation-delay: 0.9s">
                    Platform digital terintegrasi untuk mendokumentasikan, memetakan, dan mempublikasikan rencana aksi inovasi daerah Kabupaten Kotabaru guna mewujudkan ekosistem inovasi yang inklusif.
                </p>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-2 opacity-0 animate-fade-up-intense" style="animation-delay: 1.1s">
                    <a href="{{ route('portal.galery') }}" class="relative group overflow-hidden w-full sm:w-auto px-8 py-3.5 font-bold text-sm text-white bg-gradient-to-r from-cyan-500 to-indigo-600 rounded-xl transition-all duration-300 hover:scale-105 hover:shadow-[0_0_20px_rgba(6,182,212,0.4)] border border-cyan-400/20 text-center">
                        <span class="relative z-10 flex items-center justify-center">
                            Lihat Inovasi
                            <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </span>
                        <div class="absolute inset-0 w-1/3 h-full bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 -translate-x-full group-hover:animate-shimmer-fast"></div>
                    </a>
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-3.5 font-bold text-sm text-white bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl transition-all duration-300 hover:scale-105 hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] border border-indigo-400/20 text-center">
                        <span class="flex items-center justify-center">
                            Akses Dashboard
                            <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </span>
                    </a>
                    <a href="#map-sebaran" class="w-full sm:w-auto px-8 py-3.5 font-bold text-sm text-slate-300 bg-slate-900/60 rounded-xl transition-all duration-300 hover:scale-105 hover:bg-slate-900 border border-slate-800 hover:border-indigo-500/50 hover:text-white text-center">
                        Peta Sebaran
                    </a>
                </div>
            </div>

            <!-- Right Column: Statistics Deck (5 Columns on Large Screens) -->
            <div class="lg:col-span-5 relative lg:pl-4 opacity-0 animate-fade-in" style="animation-delay: 0.8s">
                <div class="relative grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl mx-auto">
                    <!-- Ambient Glow behind stats -->
                    <div class="absolute inset-0 -m-6 bg-indigo-500/5 rounded-[2rem] blur-2xl -z-10"></div>
                    
                    {{-- Card 1: Total Inovasi --}}
                    <div class="group relative overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-indigo-500/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl group-hover:bg-indigo-500/20 transition-all"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Total Inovasi</div>
                                <div class="text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['total'] ?? 0 }}">0</div>
                            </div>
                            <div class="p-3 bg-indigo-500/10 rounded-xl text-indigo-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                            </div>
                        </div>
                        <div class="text-[10px] text-indigo-400 font-medium mt-3 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span> Terdaftar &amp; Disetujui
                        </div>
                    </div>

                    {{-- Card 2: Inovasi Digital --}}
                    <div class="group relative overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-blue-500/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-500/10 rounded-full blur-xl group-hover:bg-blue-500/20 transition-all"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Inovasi Digital</div>
                                <div class="text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['digital'] ?? 0 }}">0</div>
                            </div>
                            <div class="p-3 bg-blue-500/10 rounded-xl text-blue-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                        <div class="text-[10px] text-blue-400 font-medium mt-3 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span> Berbasis Aplikasi &amp; Sistem
                        </div>
                    </div>

                    {{-- Card 3: Inovasi Non Digital --}}
                    <div class="group relative overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-emerald-500/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:bg-emerald-500/20 transition-all"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Inovasi Non Digital</div>
                                <div class="text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['non_digital'] ?? 0 }}">0</div>
                            </div>
                            <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                        </div>
                        <div class="text-[10px] text-emerald-400 font-medium mt-3 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Inovasi Kebijakan &amp; Sosial
                        </div>
                    </div>

                    {{-- Card 4: OPD Berpartisipasi --}}
                    <div class="group relative overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-amber-500/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/20 transition-all"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">OPD Aktif</div>
                                <div class="text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['opd_count'] ?? 0 }}">0</div>
                            </div>
                            <div class="p-3 bg-amber-500/10 rounded-xl text-amber-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                            </div>
                        </div>
                        <div class="text-[10px] text-amber-400 font-medium mt-3 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Organisasi Perangkat Daerah
                        </div>
                    </div>

                    {{-- Card 5: Inovasi Penerapan (Full Width) --}}
                    <div class="group relative overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-rose-500/50 transition-all duration-300 hover:-translate-y-1 sm:col-span-2">
                        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-rose-500/10 rounded-full blur-xl group-hover:bg-rose-500/20 transition-all"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Sudah Diterapkan</div>
                                <div class="text-3xl font-black text-white tracking-tight dynamic-counter" data-target="{{ $stats['penerapan'] ?? 0 }}">0</div>
                            </div>
                            <div class="p-3 bg-rose-500/10 rounded-xl text-rose-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="text-[10px] text-rose-400 font-medium mt-3 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-pulse"></span> Inovasi yang Sudah Beroperasi di Masyarakat
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Scoped Hyper-Intensity Styles -->
    <style>
        @keyframes scan {
            0% { transform: translateY(-100vh); }
            100% { transform: translateY(100vh); }
        }
        @keyframes shimmer-fast {
            100% { transform: skewX(-12deg) translateX(400%); }
        }
        @keyframes glitch {
            0% { transform: none; opacity: 1; }
            7% { transform: skew(-0.5deg, -0.9deg); opacity: 0.75; }
            10% { transform: none; opacity: 1; }
            27% { transform: none; opacity: 1; }
            30% { transform: skew(0.8deg, -0.1deg); opacity: 0.75; }
            35% { transform: none; opacity: 1; }
            52% { transform: none; opacity: 1; }
            55% { transform: skew(-1deg, 0.2deg); opacity: 0.75; }
            50% { transform: none; opacity: 1; }
            72% { transform: none; opacity: 1; }
            75% { transform: skew(0.4deg, 1deg); opacity: 0.75; }
            80% { transform: none; opacity: 1; }
            100% { transform: none; opacity: 1; }
        }
        @keyframes fade-up-intense {
            from { opacity: 0; transform: translateY(30px) scale(0.97); filter: blur(5px); }
            to { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }
        @keyframes fade-down-intense {
            from { opacity: 0; transform: translateY(-30px); filter: blur(5px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        @keyframes fade-in {
            from { opacity: 0; filter: blur(5px); }
            to { opacity: 1; filter: blur(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }
        .perspective-1000 { perspective: 1000px; }
        .animate-scan { animation: scan 6s linear infinite; }
        .animate-glitch { animation: glitch 3.5s infinite; }
        .animate-shimmer-fast { animation: shimmer-fast 1.2s infinite; }
        .animate-fade-up-intense { animation: fade-up-intense 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-fade-down-intense { animation: fade-down-intense 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-fade-in { animation: fade-in 1s ease-out forwards; }
        .animate-float { animation: float 5s ease-in-out infinite; }
        .animate-float-slow { animation: float 9s ease-in-out infinite; }
        .animate-pulse-slow { animation: pulse 12s ease-in-out infinite; }
    </style>

    <!-- Dynamic JS Count-Up Effect -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.dynamic-counter');
            
            const runCounters = () => {
                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    const duration = 2000; // ms
                    const stepTime = Math.max(Math.floor(duration / target), 15);
                    let current = 0;
                    
                    if (target === 0) {
                        counter.textContent = '0';
                        return;
                    }

                    const timer = setInterval(() => {
                        current += Math.ceil(target / (duration / stepTime));
                        if (current >= target) {
                            counter.textContent = target;
                            clearInterval(timer);
                        } else {
                            counter.textContent = current;
                        }
                    }, stepTime);
                });
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        runCounters();
                        observer.disconnect();
                    }
                });
            }, { threshold: 0.1 });

            if (counters.length > 0) {
                observer.observe(counters[0]);
            }
        });
    </script>
</div>
