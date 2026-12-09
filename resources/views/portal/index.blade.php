<x-public-layout>
@push('meta')
    <meta name="description" content="INOTEKDA — Platform digital inovasi dan teknologi daerah Kabupaten Kotabaru. Dokumentasi, pemetaan, dan publikasi inovasi daerah secara terbuka dan transparan.">
    <meta name="keywords" content="inovasi daerah, Kotabaru, INOTEKDA, teknologi daerah, Bapperida, inovasi digital, peta sebaran inovasi">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('portal.index') }}">
    <meta property="og:title" content="INOTEKDA — Inovasi & Teknologi Daerah Kabupaten Kotabaru">
    <meta property="og:description" content="Platform digital terintegrasi untuk mendokumentasikan, memetakan, dan mempublikasikan inovasi daerah Kabupaten Kotabaru.">
    <meta property="og:image" content="{{ asset('images/og-banner.webp') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="INOTEKDA Kotabaru">
    <meta name="twitter:description" content="Dokumentasi inovasi daerah Kabupaten Kotabaru.">
    <meta name="twitter:image" content="{{ asset('images/og-banner.webp') }}">
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "GovernmentOrganization",
      "name": "INOTEKDA Kotabaru",
      "alternateName": "Inovasi & Teknologi Daerah Kabupaten Kotabaru",
      "url": "{{ route('portal.index') }}",
      "logo": "{{ asset('images/logo.png') }}",
      "parentOrganization": {
        "@@type": "GovernmentOrganization",
        "name": "Bapperida Kabupaten Kotabaru"
      }
    }
    </script>
@endpush

    <x-launch-hero :stats="$stats" />

    {{-- Section: Inovasi Unggulan (Featured Showcase) --}}
    @php 
        $showcaseList = collect([$heroInovasi])->concat($featuredInovasis)->filter(); 
    @endphp

    @if($showcaseList->isNotEmpty())
    <section id="inovasi-unggulan" class="py-16 md:py-24 bg-slate-50 dark:bg-slate-950 border-b border-gray-100 dark:border-slate-800">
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
                <a href="{{ route('portal.galery') }}" 
                   class="mt-6 md:mt-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition-colors">
                    Jelajahi Semua Inovasi
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($showcaseList as $inovasi)
                    <article class="group relative flex flex-col bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-800 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5">
                        <div class="relative h-52 w-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <img src="{{ $inovasi->cover_thumbnail_path ? Storage::url($inovasi->cover_thumbnail_path) : ($inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp')) }}" 
                                 alt="{{ $inovasi->nama_inovasi }}" 
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 onerror="this.onerror=null;this.src='{{ asset('images/placeholder-inovasi.webp') }}'">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span class="px-3 py-1 text-[11px] font-bold rounded-lg text-white backdrop-blur-md shadow-sm {{ $inovasi->jenis === 'Digital' ? 'bg-blue-600/90' : 'bg-emerald-600/90' }}">
                                    {{ $inovasi->jenis }}
                                </span>
                            </div>
                            <div class="absolute bottom-3 left-4 right-4">
                                <span class="text-xs font-semibold text-white/90 drop-shadow truncate block">
                                    {{ $inovasi->nama_opd }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                    <a href="{{ route('portal.show', $inovasi->slug) }}" class="focus:outline-none">
                                        {{ $inovasi->nama_inovasi }}
                                    </a>
                                </h3>
                                <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-2.5 line-clamp-3 leading-relaxed">
                                    {{ Str::limit(strip_tags($inovasi->rancang_bangun), 130) }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400 font-medium">
                                    <span class="w-2 h-2 rounded-full {{ $inovasi->tahapan === 'Penerapan' ? 'bg-emerald-500' : ($inovasi->tahapan === 'Uji Coba' ? 'bg-amber-500' : 'bg-indigo-500') }}"></span>
                                    <span>{{ $inovasi->tahapan }}</span>
                                </div>
                                <a href="{{ route('portal.show', $inovasi->slug) }}" 
                                   class="font-bold text-indigo-600 dark:text-indigo-400 group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                                    Detail
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Section: Tentang INOTEKDA --}}
    <section id="tentang" class="py-16 md:py-24 bg-white dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800 relative overflow-hidden">
        {{-- Subtle Background Pattern --}}
        <div class="absolute inset-0 opacity-[0.02] dark:opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.4"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-4xl mx-auto text-center space-y-6">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Mengenal <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-cyan-500">INOTEKDA Kotabaru</span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-cyan-500 mx-auto rounded-full"></div>
                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-300 leading-relaxed font-medium">
                    INOTEKDA (Inovasi & Teknologi Daerah) Kabupaten Kotabaru adalah sebuah platform digital strategis yang dirancang oleh Bapperida Kabupaten Kotabaru untuk menjembatani, mendokumentasikan, dan mempublikasikan berbagai karya inovasi daerah. 
                </p>
                <p class="text-base text-slate-500 dark:text-slate-400 leading-relaxed">
                    Melalui sistem ini, pemerintah daerah berupaya mendorong ekosistem inovasi yang inklusif—baik dari instansi pemerintah (OPD), dunia pendidikan, hingga masyarakat umum—guna mewujudkan Kotabaru yang lebih maju, berdaya saing, dan inovatif.
                </p>
                {{-- Key Highlights --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6">
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="text-left">
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Terbuka untuk Publik</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Akses bebas untuk semua masyarakat</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div class="text-left">
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Data Real-time</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Informasi terkini dan terupdate</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        </div>
                        <div class="text-left">
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Seluruh Kecamatan</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Mencakup 22 kecamatan di Kotabaru</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section: Fitur INOTEKDA --}}
    <section id="fitur" class="py-16 md:py-24 bg-slate-50 dark:bg-slate-950 border-b border-gray-100 dark:border-slate-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Fitur Utama
                </h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">
                    Fasilitas terintegrasi untuk mendukung ekosistem inovasi di Kabupaten Kotabaru
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-7xl mx-auto">
                {{-- Feature 1 --}}
                <div class="group relative bg-white dark:bg-slate-900 p-8 rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] dark:shadow-none border border-slate-100 dark:border-slate-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-white dark:from-indigo-900/20 dark:to-slate-900 opacity-0 group-hover:opacity-100 rounded-3xl transition-opacity duration-300 pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-3">Galeri Inovasi Publik</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                            Akses terbuka bagi seluruh masyarakat untuk melihat inovasi yang ada secara mendetail.
                        </p>
                    </div>
                </div>

                {{-- Feature 2 --}}
                <div class="group relative bg-white dark:bg-slate-900 p-8 rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] dark:shadow-none border border-slate-100 dark:border-slate-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-cyan-50 to-white dark:from-cyan-900/20 dark:to-slate-900 opacity-0 group-hover:opacity-100 rounded-3xl transition-opacity duration-300 pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 dark:text-cyan-400 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-3">Peta Sebaran Interaktif</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                            Pemetaan lokasi inovasi di berbagai kecamatan/desa di Kotabaru secara visual dan real-time.
                        </p>
                    </div>
                </div>

                {{-- Feature 3 --}}
                <div class="group relative bg-white dark:bg-slate-900 p-8 rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] dark:shadow-none border border-slate-100 dark:border-slate-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-50 to-white dark:from-amber-900/20 dark:to-slate-900 opacity-0 group-hover:opacity-100 rounded-3xl transition-opacity duration-300 pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-3">Statistik Terintegrasi</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                            Data statistik kuantitatif perkembangan inovasi berbasis digital dan non-digital.
                        </p>
                    </div>
                </div>

                {{-- Feature 4 --}}
                <div class="group relative bg-white dark:bg-slate-900 p-8 rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] dark:shadow-none border border-slate-100 dark:border-slate-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 to-white dark:from-emerald-900/20 dark:to-slate-900 opacity-0 group-hover:opacity-100 rounded-3xl transition-opacity duration-300 pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-3">Keterbukaan Informasi</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                            Dokumentasi dan publikasi rencana aksi inovasi daerah yang terstruktur dan transparan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <section>
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-slate-800 dark:text-slate-200">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-indigo-400">Peta Sebaran Inovasi</span>
                </h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Klik pin untuk melihat detail inovasi di lokasi tersebut</p>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg border border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
                {{-- Skeleton Loader --}}
                <div id="map-skeleton" class="absolute inset-0 z-30 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900 transition-opacity duration-700">
                    <div class="w-12 h-12 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin mb-4"></div>
                    <p class="text-sm font-medium text-slate-500 animate-pulse">Menyiapkan peta inovasi...</p>
                </div>

                <div id="map-sebaran" class="h-[550px] w-full invisible"></div>
                {{-- Map Legend --}}
                <div id="map-legend" class="hidden absolute bottom-4 left-4 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm rounded-xl shadow-md px-4 py-3 text-xs border border-gray-100 dark:border-slate-700">
                    <div class="font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Keterangan</div>
                    <div class="flex items-center gap-3">
                        <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-indigo-500 mr-1.5 shadow-sm"></span> 1 Inovasi</span>
                        <span class="flex items-center"><span class="w-5 h-5 rounded-full bg-indigo-600 text-white text-[10px] font-bold flex items-center justify-center mr-1.5 shadow-sm">...</span> Beberapa Inovasi</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            let mapInitialized = false;
            let map;

            @if(empty($googleMapsApiKey))
                const skeletonEl = document.getElementById('map-skeleton');
                if (skeletonEl) {
                    skeletonEl.innerHTML = `
                        <div class="text-center p-8 space-y-3">
                            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-2xl flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-800 dark:text-slate-200">Peta Sebaran Dinonaktifkan</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">Google Maps API key belum dikonfigurasi dalam sistem.</p>
                        </div>
                    `;
                }
            @else
            // Intersection Observer to lazy load map
            const mapObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !mapInitialized) {
                        loadGoogleMaps();
                        mapInitialized = true;
                    }
                });
            }, { rootMargin: '200px' });

            mapObserver.observe(document.getElementById('map-sebaran'));

            function loadGoogleMaps() {
                const script = document.createElement('script');
                script.src = `https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initSebaranMap&loading=async`;
                script.async = true;
                script.defer = true;
                document.head.appendChild(script);
            }

            window.initSebaranMap = async function() {
                try {
                    const response = await fetch('{{ route("portal.map-locations") }}');
                    const locations = await response.json();
                    
                    const placeholderImg = '{{ asset("images/placeholder-inovasi.webp") }}';
                    const mapElement = document.getElementById("map-sebaran");

                    const lightStyles = [
                        { featureType: "water", elementType: "geometry", stylers: [{ color: "#c0e0ff" }] },
                        { featureType: "landscape", elementType: "geometry", stylers: [{ color: "#f8fafc" }] },
                        { featureType: "road", elementType: "geometry", stylers: [{ color: "#ffffff" }] },
                        { featureType: "road.highway", elementType: "geometry", stylers: [{ color: "#f1f5f9" }] },
                        { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ color: "#e2e8f0" }] },
                        { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] },
                        { featureType: "transit", stylers: [{ visibility: "off" }] },
                        { featureType: "administrative", elementType: "labels.text.fill", stylers: [{ color: "#475569" }] },
                        { featureType: "water", elementType: "labels.text.fill", stylers: [{ color: "#0284c7" }] }
                    ];

                    const darkStyles = [
                        { elementType: "geometry", stylers: [{ color: "#0f172a" }] },
                        { elementType: "labels.text.stroke", stylers: [{ color: "#0f172a" }, { weight: 2 }] },
                        { elementType: "labels.text.fill", stylers: [{ color: "#94a3b8" }] },
                        { featureType: "water", elementType: "geometry", stylers: [{ color: "#020617" }] },
                        { featureType: "water", elementType: "labels.text.fill", stylers: [{ color: "#38bdf8" }] },
                        { featureType: "landscape", elementType: "geometry", stylers: [{ color: "#1e293b" }] },
                        { featureType: "road", elementType: "geometry", stylers: [{ color: "#334155" }] },
                        { featureType: "road.highway", elementType: "geometry", stylers: [{ color: "#1e1b4b" }] },
                        { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ color: "#312e81" }] },
                        { featureType: "poi", stylers: [{ visibility: "off" }] },
                        { featureType: "transit", stylers: [{ visibility: "off" }] },
                        { featureType: "administrative.locality", elementType: "labels.text.fill", stylers: [{ color: "#e2e8f0" }] }
                    ];

                    const isDarkTheme = document.documentElement.classList.contains('dark');

                    map = new google.maps.Map(mapElement, {
                        center: { lat: -3.228, lng: 116.223 },
                        zoom: 9,
                        mapTypeControl: true,
                        streetViewControl: false,
                        fullscreenControl: true,
                        zoomControl: true,
                        styles: isDarkTheme ? darkStyles : lightStyles,
                        mapTypeControlOptions: {
                            style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
                            position: google.maps.ControlPosition.TOP_LEFT
                        },
                        zoomControlOptions: {
                            position: google.maps.ControlPosition.RIGHT_CENTER
                        }
                    });

                    // Dynamic Theme Update Listener
                    window.addEventListener('dark-mode-changed', (e) => {
                        if (map) {
                            map.setOptions({ styles: e.detail ? darkStyles : lightStyles });
                        }
                    });

                    const infoWindow = new google.maps.InfoWindow({ maxWidth: 360 });
                    const bounds = new google.maps.LatLngBounds();

                    // Group locations
                    const groups = {};
                    locations.forEach(loc => {
                        const lat = parseFloat(loc.latitude);
                        const lng = parseFloat(loc.longitude);
                        if (isNaN(lat) || isNaN(lng)) return;
                        const key = lat.toFixed(5) + ',' + lng.toFixed(5);
                        if (!groups[key]) groups[key] = { lat, lng, items: [] };
                        groups[key].items.push(loc);
                    });

                    for (const key in groups) {
                        const group = groups[key];
                        const count = group.items.length;
                        const position = { lat: group.lat, lng: group.lng };
                        bounds.extend(position);

                        let marker;
                        if (count === 1) {
                            const item = group.items[0];
                            marker = new google.maps.Marker({
                                position, map,
                                icon: {
                                    path: google.maps.SymbolPath.CIRCLE,
                                    scale: 10,
                                    fillColor: item.is_featured ? '#f59e0b' : '#6366f1',
                                    fillOpacity: 1,
                                    strokeColor: '#ffffff',
                                    strokeWeight: 2.5,
                                },
                            });
                            marker.addListener('click', () => {
                                infoWindow.setContent(buildSingleInfoWindow(item, placeholderImg));
                                infoWindow.open(map, marker);
                            });
                        } else {
                            marker = new google.maps.Marker({
                                position, map,
                                label: { text: String(count), color: '#ffffff', fontSize: '12px', fontWeight: 'bold' },
                                icon: {
                                    path: google.maps.SymbolPath.CIRCLE,
                                    scale: 16,
                                    fillColor: '#4338ca',
                                    fillOpacity: 1,
                                    strokeColor: '#ffffff',
                                    strokeWeight: 3,
                                },
                            });
                            marker.addListener('click', () => {
                                infoWindow.setContent(buildGroupInfoWindow(group.items, placeholderImg));
                                infoWindow.open(map, marker);
                            });
                        }
                    }

                    if (!bounds.isEmpty()) {
                        map.fitBounds(bounds, { top: 50, right: 50, bottom: 60, left: 50 });
                    }

                    // Hide skeleton and show map
                    document.getElementById('map-skeleton').style.opacity = '0';
                    setTimeout(() => {
                        document.getElementById('map-skeleton').style.display = 'none';
                        mapElement.classList.remove('invisible');
                        document.getElementById('map-legend').classList.remove('hidden');
                    }, 700);

                } catch (error) {
                    console.error('Error loading map data:', error);
                    document.getElementById('map-skeleton').innerHTML = '<p class="text-red-500">Gagal memuat peta sebaran.</p>';
                }
            }

            function buildSingleInfoWindow(item, placeholderImg) {
                const imgSrc = item.cover_image_url || placeholderImg;
                const jenisColor = item.jenis === 'Digital' ? '#3b82f6' : '#10b981';
                const tahapanColor = item.tahapan === 'Penerapan' ? '#22c55e' : (item.tahapan === 'Uji Coba' ? '#eab308' : '#6366f1');

                return `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; width: 280px; padding: 5px;">
                        <div style="position:relative; width:100%; height:140px; overflow:hidden; border-radius:10px; margin-bottom:10px; background:#f1f5f9;">
                            <img src="${imgSrc}" alt="${item.nama_inovasi}"
                                style="width:100%; height:100%; object-fit:cover;"
                                onerror="this.onerror=null;this.src='${placeholderImg}'">
                            <div style="position:absolute; bottom:6px; left:6px; display:flex; gap:4px;">
                                <span style="background:${jenisColor}; color:#fff; font-size:10px; font-weight:600; padding:2px 7px; border-radius:10px;">${item.jenis}</span>
                            </div>
                        </div>
                        <div style="font-size:15px; font-weight:700; color:#1e293b; line-height:1.3; margin-bottom:4px;">${item.nama_inovasi}</div>
                        <div style="font-size:12px; color:#64748b; margin-bottom:8px;">${item.nama_opd}</div>
                        <a href="${item.url}" style="display:inline-flex; align-items:center; background:linear-gradient(135deg,#6366f1,#4f46e5); color:#fff; text-decoration:none; font-weight:600; font-size:12px; padding:8px 16px; border-radius:8px; width: 100%; justify-content: center;">
                            Lihat Detail
                        </a>
                    </div>
                `;
            }

            function buildGroupInfoWindow(items, placeholderImg) {
                let listHTML = '';
                for (const item of items) {
                    const imgSrc = item.cover_image_url || placeholderImg;
                    listHTML += `
                        <a href="${item.url}" style="display:flex; align-items:center; padding:8px; border-radius:10px; text-decoration:none; color:inherit; transition:background 0.15s; margin-bottom:2px;"
                           onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                            <img src="${imgSrc}" alt="${item.nama_inovasi}"
                                style="width:40px; height:40px; object-fit:cover; border-radius:6px; flex-shrink:0; margin-right:10px;"
                                onerror="this.onerror=null;this.src='${placeholderImg}'">
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:13px; font-weight:600; color:#1e293b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.nama_inovasi}</div>
                                <div style="font-size:11px; color:#64748b;">${item.nama_opd}</div>
                            </div>
                        </a>
                    `;
                }

                return `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; width: 300px;">
                        <div style="font-size:14px; font-weight:700; color:#1e293b; margin-bottom:8px; padding-bottom:4px; border-bottom:1px solid #e2e8f0;">${items.length} Inovasi di Lokasi Ini</div>
                        <div style="max-height:240px; overflow-y:auto;">${listHTML}</div>
                    </div>
                `;
            }
            @endif
        </script>
    @endpush
</x-public-layout>
