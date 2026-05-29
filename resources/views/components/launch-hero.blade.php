@props(['stats'])

<div class="relative overflow-hidden bg-slate-950 py-24 sm:py-32 rounded-[2.5rem] shadow-[0_20px_60px_rgba(99,_102,_241,_0.25)] mx-4 my-8 border border-slate-800/80 backdrop-blur-3xl">
    
    <!-- Hyper-Intensified background elements -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <div class="absolute -top-[10%] -right-[10%] w-[800px] h-[800px] bg-indigo-600/20 blur-[180px] rounded-full animate-pulse-slow"></div>
        <div class="absolute -bottom-[10%] -left-[10%] w-[800px] h-[800px] bg-cyan-600/20 blur-[180px] rounded-full animate-pulse-slow" style="animation-delay: 3s"></div>
        
        <!-- Moving Scanning Beam -->
        <div class="absolute inset-0 bg-gradient-to-t from-transparent via-cyan-500/5 to-transparent h-[120px] w-full animate-scan z-0"></div>

        <!-- Floating Cosmic Particles -->
        <div class="absolute top-1/4 left-1/4 w-3.5 h-3.5 bg-white rounded-full animate-float opacity-40 shadow-[0_0_15px_#fff]"></div>
        <div class="absolute top-1/2 right-1/4 w-4 h-4 bg-cyan-400 rounded-full animate-float-slow opacity-30 shadow-[0_0_20px_#22d3ee]"></div>
        <div class="absolute bottom-1/4 right-1/3 w-3 h-3 bg-indigo-400 rounded-full animate-float opacity-30 shadow-[0_0_20px_#6366f1]" style="animation-delay: 1.5s"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8 text-center">
        <!-- Badge with intense animation -->
        <div class="flex justify-center mb-10 translate-y-[-50px] opacity-0 animate-fade-down-intense">
            <span class="inline-flex items-center gap-x-2 rounded-full px-6 py-2.5 text-sm font-bold text-white ring-1 ring-inset ring-cyan-400/40 bg-cyan-500/10 backdrop-blur-xl shadow-[0_0_30px_rgba(34,_211,_238,_0.25)]">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-400 shadow-[0_0_10px_#22d3ee]"></span>
                </span>
                SYSTEM ONLINE: KOTABARU DIGITAL CORE
            </span>
        </div>

        <h2 class="text-sm font-black leading-7 text-indigo-400 uppercase tracking-[1em] mb-4 opacity-0 animate-fade-in" style="animation-delay: 0.3s">Empowering Governance</h2>
        
        <!-- GIANT GLITCH TITLE -->
        <h1 class="mt-4 text-7xl font-black tracking-tighter text-white sm:text-8xl leading-none perspective-1000">
            <span class="relative block opacity-0 animate-fade-up-intense group" style="animation-delay: 0.5s">
                <span class="animate-glitch inline-block" data-text="INOTEKDA">INOTEKDA</span>
                <!-- Glow Layer -->
                <span class="absolute inset-0 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 via-white to-indigo-400 blur-2xl opacity-40 animate-pulse">INOTEKDA</span>
            </span>
            <span class="block text-xl sm:text-4xl font-extrabold text-cyan-400 tracking-[0.2em] mt-6 opacity-0 animate-fade-up-intense uppercase drop-shadow-[0_0_15px_rgba(34,_211,_238,0.35)]" style="animation-delay: 0.8s">
                Inovasi & Teknologi Daerah
            </span>
        </h1>
        
        <p class="mt-8 text-lg sm:text-xl leading-8 text-slate-300 max-w-2xl mx-auto font-medium tracking-wide opacity-0 animate-fade-in border-y border-slate-800/80 py-4" style="animation-delay: 1.2s">
            Galeri Informasi dan Publikasi Rencana Aksi Inovasi Daerah Kabupaten Kotabaru
        </p>

        <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-6 opacity-0 animate-fade-up-intense" style="animation-delay: 1.4s">
            <!-- Hyper-Shimmer Button -->
            <a href="{{ route('login') }}" class="relative group overflow-hidden px-10 py-4.5 font-bold text-lg text-white bg-gradient-to-r from-indigo-600 to-violet-600 rounded-2xl transition-all duration-300 hover:scale-105 hover:shadow-[0_0_30px_rgba(99,102,241,0.5)] border border-indigo-400/30">
                <span class="relative z-10 flex items-center">
                    Akses Dashboard
                    <svg class="w-5 h-5 ml-3 transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </span>
                <div class="absolute inset-0 w-1/3 h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover:animate-shimmer-fast"></div>
            </a>
            
            <a href="#map-sebaran" class="relative group px-10 py-4.5 font-bold text-lg text-slate-300 bg-slate-900/60 rounded-2xl transition-all duration-300 hover:scale-105 hover:bg-slate-900 border border-slate-800 hover:border-indigo-500/50 hover:text-white">
                Peta Sebaran
            </a>
        </div>

        <!-- Stunning statistics dashboard section -->
        <div class="mt-20 grid grid-cols-2 gap-4 md:grid-cols-4 opacity-0 animate-fade-up-intense" style="animation-delay: 1.6s">
            <!-- Card 1: Total -->
            <div class="relative group overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-indigo-500/50 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl group-hover:bg-indigo-500/20 transition-all"></div>
                <div class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-1">Total Inovasi</div>
                <div class="text-4xl font-extrabold text-white tracking-tight dynamic-counter" data-target="{{ $stats['total'] ?? 0 }}">0</div>
                <div class="text-xs text-indigo-400 font-medium mt-1.5 flex items-center justify-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span> Terdaftar Aktif
                </div>
            </div>

            <!-- Card 2: OPD -->
            <div class="relative group overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-cyan-500/10 rounded-full blur-xl group-hover:bg-cyan-500/20 transition-all"></div>
                <div class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-1">OPD Pengisi</div>
                <div class="text-4xl font-extrabold text-white tracking-tight dynamic-counter" data-target="{{ $stats['opd_count'] ?? 0 }}">0</div>
                <div class="text-xs text-cyan-400 font-medium mt-1.5 flex items-center justify-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span> Unit Partisipasi
                </div>
            </div>

            <!-- Card 3: Digital -->
            <div class="relative group overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-amber-500/50 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/20 transition-all"></div>
                <div class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-1">Inovasi Digital</div>
                <div class="text-4xl font-extrabold text-white tracking-tight dynamic-counter" data-target="{{ $stats['digital'] ?? 0 }}">0</div>
                <div class="text-xs text-amber-400 font-medium mt-1.5 flex items-center justify-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Berbasis Aplikasi
                </div>
            </div>

            <!-- Card 4: Penerapan -->
            <div class="relative group overflow-hidden p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 backdrop-blur-md hover:border-emerald-500/50 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-1">Tahap Penerapan</div>
                <div class="text-4xl font-extrabold text-white tracking-tight dynamic-counter" data-target="{{ $stats['penerapan'] ?? 0 }}">0</div>
                <div class="text-xs text-emerald-400 font-medium mt-1.5 flex items-center justify-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Telah Diimplementasi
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
            from { opacity: 0; transform: translateY(40px) scale(0.95); filter: blur(8px); }
            to { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }
        @keyframes fade-down-intense {
            from { opacity: 0; transform: translateY(-40px); filter: blur(8px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }
        .perspective-1000 { perspective: 1000px; }
        .animate-scan { animation: scan 6s linear infinite; }
        .animate-glitch { animation: glitch 3.5s infinite; }
        .animate-shimmer-fast { animation: shimmer-fast 1.2s infinite; }
        .animate-fade-up-intense { animation: fade-up-intense 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-fade-down-intense { animation: fade-down-intense 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-float { animation: float 5s ease-in-out infinite; }
        .animate-float-slow { animation: float 9s ease-in-out infinite; }
        .animate-pulse-slow { animation: pulse 12s ease-in-out infinite; }
        .py-4\.5 { padding-top: 1.125rem; padding-bottom: 1.125rem; }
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

            // Run counters immediately or use Intersection Observer for perfect UI trigger
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        runCounters();
                        observer.disconnect(); // only animate once
                    }
                });
            }, { threshold: 0.1 });

            if (counters.length > 0) {
                observer.observe(counters[0]);
            }
        });
    </script>
</div>
