<x-public-layout>
@push('meta')
    <meta name="description" content="Galeri Inovasi Daerah Kabupaten Kotabaru — Jelajahi seluruh inovasi yang telah disetujui dan dipublikasikan melalui platform INOTEKDA.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('portal.galery') }}">
    <meta property="og:title" content="Galeri Inovasi Daerah — INOTEKDA Kotabaru">
    <meta property="og:description" content="Jelajahi seluruh inovasi daerah Kabupaten Kotabaru yang telah dipublikasikan.">
    <meta property="og:image" content="{{ asset('images/og-banner.webp') }}">
@endpush

    {{-- Page Header --}}
    <div class="relative overflow-hidden bg-slate-950 pt-28 pb-12">
        <div class="absolute inset-0 z-0">
            <div class="absolute -top-[20%] -right-[10%] w-[400px] h-[400px] bg-indigo-600/10 blur-[120px] rounded-full"></div>
            <div class="absolute -bottom-[20%] -left-[10%] w-[400px] h-[400px] bg-cyan-600/10 blur-[120px] rounded-full"></div>
        </div>
        <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 mb-4">
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-300">Galeri Inovasi Daerah</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">
                Jelajahi Inovasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">Kabupaten Kotabaru</span>
            </h1>
            <p class="mt-3 text-base text-slate-400 max-w-2xl mx-auto">
                Temukan seluruh inovasi yang telah disetujui dan dipublikasikan dari berbagai Organisasi Perangkat Daerah.
            </p>

            {{-- Quick Stats Bar --}}
            <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
                <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    <span class="text-sm font-bold text-white">{{ $stats['total'] }}</span>
                    <span class="text-xs text-slate-400">Total Inovasi</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span class="text-sm font-bold text-white">{{ $stats['digital'] }}</span>
                    <span class="text-xs text-slate-400">Digital</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span class="text-sm font-bold text-white">{{ $stats['non_digital'] }}</span>
                    <span class="text-xs text-slate-400">Non Digital</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                    <span class="text-sm font-bold text-white">{{ $stats['opd_count'] }}</span>
                    <span class="text-xs text-slate-400">OPD Aktif</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Galeri Content --}}
    <section id="galeri" class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <livewire:portal-inovasi />
    </section>
</x-public-layout>
