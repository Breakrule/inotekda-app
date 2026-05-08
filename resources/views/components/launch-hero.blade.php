<!-- 
File: resources/views/components/launch-hero.blade.php
Description: Intensified Premium Launch Hero Section for INOTEKDA
-->
<div class="relative overflow-hidden bg-slate-900 py-24 sm:py-32 rounded-3xl shadow-[0_20px_50px_rgba(8,_112,_184,_0.7)] mx-4 my-8 border border-white/5">
    
    <!-- Hyper-Intensified background elements -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <div class="absolute -top-[10%] -right-[10%] w-[800px] h-[800px] bg-indigo-600/30 blur-[160px] rounded-full animate-pulse-slow"></div>
        <div class="absolute -bottom-[10%] -left-[10%] w-[800px] h-[800px] bg-cyan-600/30 blur-[160px] rounded-full animate-pulse-slow" style="animation-delay: 3s"></div>
        
        <!-- Moving Scanning Beam -->
        <div class="absolute inset-0 bg-gradient-to-t from-transparent via-cyan-500/10 to-transparent h-[100px] w-full animate-scan z-0"></div>

        <!-- Floating Cosmic Particles -->
        <div class="absolute top-1/4 left-1/4 w-3 h-3 bg-white rounded-full animate-float opacity-40 shadow-[0_0_15px_#fff]"></div>
        <div class="absolute top-1/2 right-1/4 w-4 h-4 bg-cyan-400 rounded-full animate-float-slow opacity-30 shadow-[0_0_20px_#22d3ee]"></div>
        <div class="absolute bottom-1/4 right-1/3 w-3 h-3 bg-indigo-400 rounded-full animate-float opacity-30 shadow-[0_0_20px_#6366f1]" style="animation-delay: 1.5s"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8 text-center">
        <!-- Badge with intense animation -->
        <div class="flex justify-center mb-10 translate-y-[-50px] opacity-0 animate-fade-down-intense">
            <span class="inline-flex items-center gap-x-2 rounded-full px-6 py-2.5 text-sm font-bold text-white ring-1 ring-inset ring-cyan-400/50 bg-cyan-500/20 backdrop-blur-xl shadow-[0_0_30px_rgba(34,_211,_238,_0.4)]">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-400 shadow-[0_0_10px_#22d3ee]"></span>
                </span>
                SYSTEM ONLINE: KOTABARU DIGITAL CORE
            </span>
        </div>

        <h2 class="text-sm font-black leading-7 text-indigo-400 uppercase tracking-[1em] mb-4 opacity-0 animate-fade-in" style="animation-delay: 0.3s">Empowering Governance</h2>
        
        <!-- GIANT GLITCH TITLE -->
        <h1 class="mt-4 text-7xl font-black tracking-tighter text-white sm:text-9xl leading-none perspective-1000">
            <span class="relative block opacity-0 animate-fade-up-intense group" style="animation-delay: 0.5s">
                <span class="animate-glitch inline-block" data-text="INOTEKDA">INOTEKDA</span>
                <!-- Glow Layer -->
                <span class="absolute inset-0 bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 via-white to-indigo-400 blur-2xl opacity-50 animate-pulse">INOTEKDA</span>
            </span>
            <span class="block text-2xl sm:text-5xl font-black text-cyan-400 tracking-[0.3em] mt-6 opacity-0 animate-fade-up-intense uppercase drop-shadow-[0_0_15px_rgba(34,_211,_238,0.5)]" style="animation-delay: 1s">
                Inovasi & Teknologi Daerah
            </span>
        </h1>
        
        <p class="mt-10 text-2xl leading-8 text-slate-200 max-w-3xl mx-auto font-bold tracking-widest opacity-0 animate-fade-in uppercase border-y border-white/10 py-4" style="animation-delay: 1.5s">
            "Kumpulan Inovasi Kabupaten Kotabaru"
        </p>

        <div class="mt-16 flex flex-col sm:flex-row items-center justify-center gap-10 opacity-0 animate-fade-up-intense" style="animation-delay: 2s">
            <!-- Hyper-Shimmer Button -->
            <a href="{{ route('login') }}" class="relative group overflow-hidden px-14 py-6 font-black text-xl text-white bg-indigo-600 rounded-3xl transition-all duration-500 hover:scale-110 hover:rotate-1 hover:shadow-[0_0_50px_rgba(79,_70,_229,_0.8)] border-t border-white/20">
                <span class="relative z-10 flex items-center">
                    LAUNCH CORE
                    <svg class="w-7 h-7 ml-4 transition-transform group-hover:translate-x-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </span>
                <div class="absolute inset-0 w-1/3 h-full bg-gradient-to-r from-transparent via-white/40 to-transparent -skew-x-12 -translate-x-full group-hover:animate-shimmer-fast"></div>
            </a>
            
            <div class="flex items-center gap-6 p-2 rounded-3xl bg-white/5 backdrop-blur-xl border border-white/10 pr-10 hover:bg-white/10 transition-colors cursor-default group">
                <div class="flex -space-x-4 overflow-hidden p-3 transition-transform group-hover:scale-110">
                    <div class="h-12 w-12 rounded-full bg-indigo-600 border-2 border-slate-900 flex items-center justify-center text-[10px] shadow-[0_0_15px_rgba(79,70,229,0.5)]">OPD</div>
                    <div class="h-12 w-12 rounded-full bg-cyan-600 border-2 border-slate-900 flex items-center justify-center text-[10px] shadow-[0_0_15px_rgba(34,211,238,0.5)]">DATA</div>
                    <div class="h-12 w-12 rounded-full bg-white border-2 border-slate-900 flex items-center justify-center text-[10px] text-slate-900 font-bold">KOT</div>
                </div>
                <div class="text-left">
                    <div class="text-white font-black text-2xl leading-none tracking-tighter">100% ONLINE</div>
                    <div class="text-cyan-400 text-sm font-bold uppercase tracking-[0.2em] mt-1">Bumi Sa-ijaan Core</div>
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
            from { opacity: 0; transform: translateY(60px) scale(0.9); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }
        @keyframes fade-down-intense {
            from { opacity: 0; transform: translateY(-60px); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        .perspective-1000 { perspective: 1000px; }
        .animate-scan { animation: scan 4s linear infinite; }
        .animate-glitch { animation: glitch 3s infinite; }
        .animate-shimmer-fast { animation: shimmer-fast 1s infinite; }
        .animate-fade-up-intense { animation: fade-up-intense 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-fade-down-intense { animation: fade-down-intense 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-float { animation: float 4s ease-in-out infinite; }
        .animate-float-slow { animation: float 7s ease-in-out infinite; }
        .animate-pulse-slow { animation: pulse 10s ease-in-out infinite; }
    </style>
</div>


</div>
