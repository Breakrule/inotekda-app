<x-public-layout>
    @push('meta')
        <meta name="description" content="{{ Str::limit(strip_tags($inovasi->rancang_bangun), 150) }}">

        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ route('portal.show', $inovasi) }}">
        <meta property="og:title" content="{{ $inovasi->nama_inovasi }} - Inotekda Kotabaru">
        <meta property="og:description"
            content="Digagas oleh {{ $inovasi->inisiator }} dari {{ $inovasi->nama_opd }}. {{ Str::limit(strip_tags($inovasi->rancang_bangun), 100) }}">
        <meta property="og:image"
            content="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp') }}">

        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ route('portal.show', $inovasi) }}">
        <meta property="twitter:title" content="{{ $inovasi->nama_inovasi }}">
        <meta property="twitter:description" content="{{ Str::limit(strip_tags($inovasi->rancang_bangun), 100) }}">
        <meta property="twitter:image"
            content="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp') }}">
    @endpush

    {{-- ─────────────────────────────────────────────────────────────────
         SECTION: Cinematic Hero
    ───────────────────────────────────────────────────────────────── --}}
    <div class="relative w-full overflow-hidden bg-slate-950">
        {{-- Background Image with Blur --}}
        <div class="absolute inset-0">
            <img class="w-full h-full object-cover opacity-40 blur-sm scale-105"
                src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp') }}"
                alt="" aria-hidden="true"
                onerror="this.onerror=null;this.src='{{ asset('images/placeholder-inovasi.webp') }}'">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/70 to-slate-950/30"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/60 via-transparent to-slate-950/60"></div>
        </div>

        {{-- Hero Content --}}
        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 sm:pt-32 pb-12 sm:pb-16">
            {{-- Breadcrumb --}}
            <nav class="mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center flex-wrap gap-y-1 space-x-2 text-sm text-slate-400/80">
                    <li>
                        <a href="{{ route('portal.index') }}" class="hover:text-white transition-colors inline-flex items-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                    </li>
                    <li><svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                    <li>
                        <a href="{{ route('portal.index') }}" class="hover:text-white transition-colors">Portal Inovasi</a>
                    </li>
                    <li><svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                    <li class="font-medium text-white/70 truncate max-w-[200px] sm:max-w-xs">{{ $inovasi->nama_inovasi }}</li>
                </ol>
            </nav>

            {{-- Badges --}}
            <div class="flex flex-wrap items-center gap-2 mb-5">
                @if ($inovasi->is_featured)
                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold bg-gradient-to-r from-amber-400 to-amber-500 text-slate-900 rounded-full shadow-lg shadow-amber-500/20">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        Unggulan
                    </span>
                @endif
                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                    {{ $inovasi->jenis === 'Digital' ? 'bg-blue-500/20 text-blue-300 ring-1 ring-inset ring-blue-500/30' : 'bg-emerald-500/20 text-emerald-300 ring-1 ring-inset ring-emerald-500/30' }}">
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $inovasi->jenis === 'Digital' ? 'bg-blue-400' : 'bg-emerald-400' }}"></span>
                    {{ $inovasi->jenis }}
                </span>
                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                    @if($inovasi->tahapan === 'Penerapan') bg-green-500/20 text-green-300 ring-1 ring-inset ring-green-500/30
                    @elseif($inovasi->tahapan === 'Uji Coba') bg-amber-500/20 text-amber-300 ring-1 ring-inset ring-amber-500/30
                    @else bg-indigo-500/20 text-indigo-300 ring-1 ring-inset ring-indigo-500/30
                    @endif">
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5
                        @if($inovasi->tahapan === 'Penerapan') bg-green-400
                        @elseif($inovasi->tahapan === 'Uji Coba') bg-amber-400
                        @else bg-indigo-400
                        @endif"></span>
                    {{ $inovasi->tahapan }}
                </span>
            </div>

            {{-- Title --}}
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-[1.1] tracking-tight max-w-3xl">
                {{ $inovasi->nama_inovasi }}
            </h1>

            {{-- Meta Row --}}
            <div class="flex flex-wrap items-center gap-x-5 gap-y-3 mt-5 text-sm text-slate-400">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <strong class="text-slate-300 font-medium">{{ $inovasi->inisiator }}</strong>
                </span>
                <span class="w-1 h-1 rounded-full bg-slate-600 hidden sm:block"></span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                    <strong class="text-slate-300 font-medium">{{ $inovasi->nama_opd }}</strong>
                </span>
                <span class="w-1 h-1 rounded-full bg-slate-600 hidden sm:block"></span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    {{ $inovasi->created_at->translatedFormat('d F Y') }}
                </span>
            </div>

            {{-- Action Bar --}}
            <div class="flex flex-wrap items-center gap-3 mt-8">
                @if ($inovasi->jenis === 'Digital' && $inovasi->link_aplikasi)
                    <a href="{{ $inovasi->link_aplikasi }}" target="_blank" rel="noopener noreferrer"
                        class="group inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-white
                               bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl
                               shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40
                               hover:scale-[1.02] transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        Kunjungi Aplikasi
                        <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                @endif

                {{-- Back Button --}}
                <a href="{{ route('portal.galery') }}"
                    class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold text-slate-300
                           bg-white/5 border border-white/10 rounded-xl backdrop-blur-sm
                           hover:bg-white/10 hover:border-white/20 hover:text-white
                           transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Galeri
                </a>

                {{-- Share Buttons --}}
                <div class="flex items-center gap-1 ml-auto">
                    <span class="text-xs font-medium text-slate-500 mr-1.5 hidden sm:inline">Bagikan:</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($inovasi->nama_inovasi . ' - ' . route('portal.show', $inovasi)) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="p-2 rounded-lg hover:bg-green-500/10 transition-colors group" aria-label="Share on WhatsApp">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-green-400 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.894 11.892-1.99 0-3.903-.52-5.687-1.475L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.433-9.89-9.89-9.89-5.458 0-9.887 4.434-9.889 9.889.001 2.235.654 4.385 1.88 6.205l-1.232 4.485 4.629-1.247z" />
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('portal.show', $inovasi) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="p-2 rounded-lg hover:bg-blue-500/10 transition-colors group" aria-label="Share on Facebook">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-blue-400 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v2.385z" />
                        </svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ route('portal.show', $inovasi) }}&text={{ urlencode($inovasi->nama_inovasi) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="p-2 rounded-lg hover:bg-sky-500/10 transition-colors group" aria-label="Share on Twitter">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-sky-400 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.588-7.52 2.588-1.258 0-2.487-.074-3.71-.215 2.686 1.72 5.877 2.734 9.281 2.734 8.914 0 13.41-7.807 12.723-14.156.965-.69.808-1.636 1.233-2.502z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────────────────────────
         SECTION: Main Content
    ───────────────────────────────────────────────────────────────── --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12" x-data="{ showModal: false }">

            {{-- ─────────────────────────────────────────────────────────
                 LEFT: Primary Content (2/3)
            ───────────────────────────────────────────────────────── --}}
            <div class="lg:col-span-2 space-y-10">

                {{-- Rancang Bangun (Description) --}}
                @if ($inovasi->rancang_bangun)
                    <section>
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-9 h-9 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Rancang Bangun</h2>
                        </div>
                        <div class="pl-12 prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed text-[15px]">
                            {!! nl2br(e($inovasi->rancang_bangun)) !!}
                        </div>
                    </section>
                @endif

                {{-- Video Section --}}
                @php
                    $videoUrl = $inovasi->getVideoEmbedUrl();
                @endphp

                @if ($videoUrl)
                    <section>
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-9 h-9 rounded-lg bg-red-100 dark:bg-red-900/40 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Video Inovasi</h2>
                        </div>
                        @if (Str::contains($videoUrl, 'youtube.com/embed'))
                            <div class="relative w-full overflow-hidden rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 bg-black"
                                style="padding-bottom: 56.25%;">
                                <iframe src="{{ $videoUrl }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen class="absolute top-0 left-0 w-full h-full"
                                    title="Video inovasi {{ $inovasi->nama_inovasi }}">
                                </iframe>
                            </div>
                        @else
                            <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer"
                                class="group inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-white
                                       bg-gradient-to-r from-red-600 to-red-500 rounded-xl
                                       shadow-md hover:shadow-lg hover:scale-[1.02] transition-all duration-200">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                Lihat Video
                                <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        @endif
                    </section>
                @endif

                {{-- Detail Cards (Metadata Grid) --}}
                <section>
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 rounded-lg bg-violet-100 dark:bg-violet-900/40 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Detail Inovasi</h2>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        {{-- Tahapan --}}
                        <div class="group p-5 rounded-2xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 hover:border-indigo-300 dark:hover:border-indigo-500/40 transition-colors">
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Tahapan</dt>
                            <dd class="text-sm font-bold text-slate-800 dark:text-slate-200">
                                <span class="inline-flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full
                                        @if($inovasi->tahapan === 'Penerapan') bg-green-500
                                        @elseif($inovasi->tahapan === 'Uji Coba') bg-amber-500
                                        @else bg-blue-500
                                        @endif"></span>
                                    {{ $inovasi->tahapan }}
                                </span>
                            </dd>
                        </div>

                        {{-- Jenis Inovasi --}}
                        <div class="group p-5 rounded-2xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 hover:border-indigo-300 dark:hover:border-indigo-500/40 transition-colors">
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Jenis Inovasi</dt>
                            <dd class="text-sm font-bold text-slate-800 dark:text-slate-200">
                                <span class="inline-flex items-center gap-2">
                                    @if($inovasi->jenis === 'Digital')
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    @else
                                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                    @endif
                                    {{ $inovasi->jenis }}
                                </span>
                            </dd>
                        </div>

                        {{-- Optional Fields --}}
                        @foreach ([
                            'bentuk_inovasi' => ['label' => 'Bentuk Inovasi'],
                            'klasifikasi_inovasi' => ['label' => 'Klasifikasi Inovasi'],
                            'inisiator_inovasi_daerah' => ['label' => 'Inisiator Inovasi Daerah'],
                            'urusan_utama' => ['label' => 'Urusan Utama'],
                            'urusan_beririsan' => ['label' => 'Urusan Beririsan'],
                        ] as $field => $meta)
                            @if ($inovasi->{$field})
                                <div class="group p-5 rounded-2xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 hover:border-indigo-300 dark:hover:border-indigo-500/40 transition-colors">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">{{ $meta['label'] }}</dt>
                                    <dd class="text-sm font-bold text-slate-800 dark:text-slate-200 leading-snug">
                                        {{ $inovasi->{$field} }}
                                    </dd>
                                </div>
                            @endif
                        @endforeach

                        {{-- Waktu Pengembangan --}}
                        @if ($inovasi->waktu_pengembangan)
                            <div class="group p-5 rounded-2xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 hover:border-indigo-300 dark:hover:border-indigo-500/40 transition-colors">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Waktu Pengembangan</dt>
                                <dd class="text-sm font-bold text-slate-800 dark:text-slate-200">
                                    <span class="inline-flex items-center gap-2">
                                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ \Carbon\Carbon::parse($inovasi->waktu_pengembangan)->translatedFormat('d F Y') }}
                                    </span>
                                </dd>
                            </div>
                        @endif

                        {{-- Waktu Penerapan --}}
                        @if ($inovasi->waktu_penerapan)
                            <div class="group p-5 rounded-2xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 hover:border-indigo-300 dark:hover:border-indigo-500/40 transition-colors">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Waktu Penerapan</dt>
                                <dd class="text-sm font-bold text-slate-800 dark:text-slate-200">
                                    <span class="inline-flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ \Carbon\Carbon::parse($inovasi->waktu_penerapan)->translatedFormat('d F Y') }}
                                    </span>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </section>

                {{-- Documents Section --}}
                <section>
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Dokumen Terkait</h2>
                    </div>

                    <div class="space-y-2">
                        {{-- Proposal Utama --}}
                        @if ($inovasi->proposal_path)
                            <a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank" rel="noopener noreferrer"
                                class="group flex items-center w-full p-4 rounded-xl
                                       bg-indigo-50/80 dark:bg-indigo-900/15
                                       border border-indigo-200/60 dark:border-indigo-800/30
                                       hover:bg-indigo-100/80 dark:hover:bg-indigo-900/25
                                       hover:border-indigo-300 dark:hover:border-indigo-700/40
                                       transition-all duration-200">
                                <div class="flex-shrink-0 w-11 h-11 flex items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-600 text-white shadow-md shadow-indigo-500/20 mr-3.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-sm font-bold text-indigo-700 dark:text-indigo-300 group-hover:text-indigo-800 dark:group-hover:text-indigo-200">Proposal Utama</span>
                                    <p class="text-xs text-indigo-500/60 dark:text-indigo-400/60">Klik untuk melihat</p>
                                </div>
                                <svg class="w-4 h-4 ml-auto text-indigo-400/50 group-hover:translate-x-1 group-hover:text-indigo-500 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        @endif

                        {{-- Supporting Documents --}}
                        @foreach ($inovasi->supportingDocuments as $doc)
                            @if ($doc->documentType)
                                @auth
                                    <a href="{{ $doc->documentType->upload_type === 'video' ? $doc->file_path : route('supporting-documents.download', $doc->id) }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="group flex items-center w-full p-4 rounded-xl
                                               bg-white dark:bg-slate-800/30
                                               border border-slate-200 dark:border-slate-700/60
                                               hover:bg-slate-50 dark:hover:bg-slate-800/50
                                               hover:border-slate-300 dark:hover:border-slate-600
                                               transition-all duration-200">
                                        <div class="flex-shrink-0 w-11 h-11 flex items-center justify-center rounded-xl
                                            {{ $doc->documentType->upload_type === 'video' ? 'bg-gradient-to-br from-red-500 to-red-600 shadow-md shadow-red-500/20' : 'bg-gradient-to-br from-slate-400 to-slate-500 shadow-md shadow-slate-400/20' }} text-white mr-3.5">
                                            @if ($doc->documentType->upload_type === 'video')
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-sm font-bold text-slate-700 dark:text-slate-200 group-hover:text-slate-900 dark:group-hover:text-white truncate">{{ $doc->documentType->name }}</span>
                                            <p class="text-xs text-slate-400 dark:text-slate-500">{{ $doc->documentType->upload_type === 'video' ? 'Video' : 'Dokumen' }}</p>
                                        </div>
                                        <svg class="w-4 h-4 ml-auto text-slate-300 dark:text-slate-600 group-hover:translate-x-1 group-hover:text-slate-500 dark:group-hover:text-slate-400 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                @endauth

                                @guest
                                    <button type="button" @click.prevent="showModal = true"
                                        class="group flex items-center w-full p-4 rounded-xl text-left
                                               bg-white dark:bg-slate-800/30
                                               border border-slate-200 dark:border-slate-700/60
                                               hover:bg-slate-50 dark:hover:bg-slate-800/50
                                               transition-all duration-200 opacity-75">
                                        <div class="flex-shrink-0 w-11 h-11 flex items-center justify-center rounded-xl bg-slate-200 dark:bg-slate-700 text-slate-400 dark:text-slate-500 mr-3.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-sm font-bold text-slate-500 dark:text-slate-400 truncate">{{ $doc->documentType->name }}</span>
                                            <p class="text-xs text-slate-400 dark:text-slate-500">Login untuk mengakses</p>
                                        </div>
                                        <svg class="w-5 h-5 ml-auto text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </button>
                                @endguest
                            @endif
                        @endforeach
                    </div>

                    {{-- Login Required Modal --}}
                    <div x-show="showModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0" x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div @click="showModal = false" class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm"></div>
                        <div @click.outside="showModal = false"
                            class="relative w-full max-w-sm p-8 text-center bg-white rounded-2xl shadow-2xl dark:bg-slate-800 border border-gray-100 dark:border-slate-700">
                            <div class="flex items-center justify-center w-14 h-14 mx-auto bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-800/30 dark:to-indigo-800/30 rounded-2xl">
                                <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-gray-900 dark:text-gray-100">Akses Terbatas</h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                                Untuk mengakses dokumen pendukung ini, silakan menghubungi Super Admin BAPPERIDA.
                            </p>
                            <div class="mt-6">
                                <button @click="showModal = false" type="button"
                                    class="w-full px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-indigo-500 rounded-xl hover:from-indigo-500 hover:to-indigo-400 shadow-sm transition-all">
                                    Saya Mengerti
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- ─────────────────────────────────────────────────────────
                 RIGHT: Sidebar (1/3)
            ───────────────────────────────────────────────────────── --}}
            <aside class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">

                    {{-- Quick Info Card --}}
                    <div class="rounded-2xl bg-white dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/80">
                            <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300">Informasi Singkat</h3>
                        </div>
                        <div class="p-5">
                            <ul class="space-y-4">
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Organisasi</div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-slate-300 truncate">{{ $inovasi->nama_opd }}</div>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Inisiator</div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-slate-300 truncate">{{ $inovasi->inisiator }}</div>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Dipublikasikan</div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $inovasi->created_at->diffForHumans() }}</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Map Card --}}
                    <div class="rounded-2xl bg-white dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/80 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300">Lokasi Inovasi</h3>
                        </div>
                        <div id="map" class="w-full h-72" aria-label="Peta lokasi inovasi {{ $inovasi->nama_inovasi }}"></div>
                    </div>

                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function initMap() {
                const position = {
                    lat: {{ $inovasi->latitude }},
                    lng: {{ $inovasi->longitude }}
                };

                const lightStyles = [
                    { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] },
                    { featureType: "transit", elementType: "labels", stylers: [{ visibility: "off" }] },
                    { featureType: "water", elementType: "geometry", stylers: [{ color: "#c9d8ef" }] },
                    { featureType: "landscape", elementType: "geometry", stylers: [{ color: "#f1f5f9" }] },
                    { featureType: "road", elementType: "geometry", stylers: [{ color: "#ffffff" }] },
                    { featureType: "road.highway", elementType: "geometry", stylers: [{ color: "#e8f0e8" }] },
                ];

                const darkStyles = [
                    { elementType: "geometry", stylers: [{ color: "#0f172a" }] },
                    { elementType: "labels.text.stroke", stylers: [{ color: "#0f172a" }, { weight: 2 }] },
                    { elementType: "labels.text.fill", stylers: [{ color: "#94a3b8" }] },
                    { featureType: "water", elementType: "geometry", stylers: [{ color: "#020617" }] },
                    { featureType: "landscape", elementType: "geometry", stylers: [{ color: "#1e293b" }] },
                    { featureType: "road", elementType: "geometry", stylers: [{ color: "#334155" }] },
                    { featureType: "poi", stylers: [{ visibility: "off" }] },
                    { featureType: "transit", stylers: [{ visibility: "off" }] },
                ];

                const isDarkTheme = document.documentElement.classList.contains('dark');

                const map = new google.maps.Map(document.getElementById("map"), {
                    center: position,
                    zoom: 15,
                    mapTypeControl: false,
                    streetViewControl: false,
                    fullscreenControl: true,
                    zoomControl: true,
                    styles: isDarkTheme ? darkStyles : lightStyles,
                    zoomControlOptions: {
                        position: google.maps.ControlPosition.RIGHT_CENTER
                    }
                });

                // Dynamic theme update
                window.addEventListener('dark-mode-changed', (e) => {
                    if (map) map.setOptions({ styles: e.detail ? darkStyles : lightStyles });
                });

                const isFeatured = {{ $inovasi->is_featured ? 'true' : 'false' }};

                const marker = new google.maps.Marker({
                    position,
                    map,
                    title: "{{ addslashes($inovasi->nama_inovasi) }}",
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 12,
                        fillColor: isFeatured ? '#f59e0b' : '#6366f1',
                        fillOpacity: 1,
                        strokeColor: '#ffffff',
                        strokeWeight: 3,
                    },
                    animation: google.maps.Animation.DROP,
                });

                const infoContent = `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; min-width: 200px; padding: 4px;">
                        <div style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">{{ addslashes($inovasi->nama_inovasi) }}</div>
                        <div style="font-size: 12px; color: #64748b; display: flex; align-items: center; margin-bottom: 2px;">
                            <svg style="width:12px;height:12px;margin-right:4px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                            {{ addslashes($inovasi->nama_opd) }}
                        </div>
                        <div style="font-size: 11px; color: #94a3b8; display: flex; align-items: center;">
                            <svg style="width:12px;height:12px;margin-right:4px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            {{ addslashes($inovasi->inisiator) }}
                        </div>
                    </div>
                `;

                const infoWindow = new google.maps.InfoWindow({ content: infoContent, maxWidth: 280 });
                infoWindow.open(map, marker);

                marker.addListener('click', () => {
                    infoWindow.open(map, marker);
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap" async defer></script>
    @endpush

</x-public-layout>
<x-public-layout>
    @push('meta')
        <meta name="description" content="{{ Str::limit(strip_tags($inovasi->rancang_bangun), 150) }}">

        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ route('portal.show', $inovasi) }}">
        <meta property="og:title" content="{{ $inovasi->nama_inovasi }} - Inotekda Kotabaru">
        <meta property="og:description"
            content="Digagas oleh {{ $inovasi->inisiator }} dari {{ $inovasi->nama_opd }}. {{ Str::limit(strip_tags($inovasi->rancang_bangun), 100) }}">
        <meta property="og:image"
            content="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp') }}">

        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ route('portal.show', $inovasi) }}">
        <meta property="twitter:title" content="{{ $inovasi->nama_inovasi }}">
        <meta property="twitter:description" content="{{ Str::limit(strip_tags($inovasi->rancang_bangun), 100) }}">
        <meta property="twitter:image"
            content="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp') }}">
    @endpush

    <div class="container px-4 py-8 mx-auto sm:px-6 lg:px-8 max-w-6xl">

        {{-- Breadcrumb --}}
        <nav class="mb-6" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm text-slate-500 dark:text-slate-400">
                <li>
                    <a href="{{ route('portal.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li><svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li>
                    <a href="{{ route('portal.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Portal Inovasi</a>
                </li>
                <li><svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li class="font-medium text-slate-700 dark:text-slate-200 truncate max-w-xs">{{ $inovasi->nama_inovasi }}</li>
            </ol>
        </nav>

        {{-- Main Card --}}
        <div class="overflow-hidden bg-white border border-gray-100 rounded-2xl shadow-sm dark:bg-slate-800 dark:border-slate-700">

            {{-- Hero Image --}}
            <div class="relative w-full h-72 md:h-96 overflow-hidden bg-slate-100 dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800">
                {{-- Blurred Fallback Background --}}
                <img class="absolute inset-0 object-cover w-full h-full opacity-30 blur-xl scale-110 pointer-events-none"
                    src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp') }}"
                    aria-hidden="true">
                
                {{-- Sharp Main Image --}}
                <img class="relative z-10 object-contain w-full h-full mx-auto"
                    src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp') }}"
                    alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}"
                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder-inovasi.webp') }}'">

                {{-- Gradient Overlay Bottom --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>

                {{-- Badges on Image --}}
                <div class="absolute bottom-4 left-6 flex items-center gap-2">
                    @if ($inovasi->is_featured)
                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold bg-gradient-to-r from-amber-400 to-amber-500 text-slate-900 rounded-full shadow-md">
                            <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            Unggulan
                        </span>
                    @endif
                    <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full backdrop-blur-md shadow
                        {{ $inovasi->jenis === 'Digital' ? 'bg-blue-500/80 text-white' : 'bg-emerald-500/80 text-white' }}">
                        {{ $inovasi->jenis }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full backdrop-blur-md shadow
                        @if($inovasi->tahapan === 'Penerapan') bg-green-500/80 text-white
                        @elseif($inovasi->tahapan === 'Uji Coba') bg-yellow-500/80 text-white
                        @else bg-indigo-500/80 text-white
                        @endif">
                        {{ $inovasi->tahapan }}
                    </span>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-6 md:p-10">

                {{-- Title & Meta --}}
                <div class="border-b border-gray-100 dark:border-slate-700 pb-6 mb-6">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-slate-100 leading-tight">
                        {{ $inovasi->nama_inovasi }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 mt-4 text-sm text-slate-500 dark:text-slate-400">
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <strong class="text-slate-700 dark:text-slate-300">{{ $inovasi->inisiator }}</strong>
                        </span>
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                            <strong class="text-slate-700 dark:text-slate-300">{{ $inovasi->nama_opd }}</strong>
                        </span>
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $inovasi->created_at->format('d F Y') }}
                        </span>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-wrap items-center gap-3 mt-4">
                        @if ($inovasi->jenis === 'Digital' && $inovasi->link_aplikasi)
                            <a href="{{ $inovasi->link_aplikasi }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-indigo-500 rounded-lg hover:from-indigo-500 hover:to-indigo-400 shadow-sm transition-all hover:shadow-md">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                Kunjungi Aplikasi
                            </a>
                        @endif

                        {{-- Share Buttons --}}
                        <div class="flex items-center gap-1 ml-auto">
                            <span class="text-xs font-medium text-slate-400 dark:text-slate-500 mr-1">Bagikan:</span>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($inovasi->nama_inovasi . ' - ' . route('portal.show', $inovasi)) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="p-2 rounded-lg hover:bg-green-50 dark:hover:bg-slate-700 transition-colors group">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-green-500 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.894 11.892-1.99 0-3.903-.52-5.687-1.475L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.433-9.89-9.89-9.89-5.458 0-9.887 4.434-9.889 9.889.001 2.235.654 4.385 1.88 6.205l-1.232 4.485 4.629-1.247z" />
                                </svg>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('portal.show', $inovasi) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition-colors group">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v2.385z" />
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ route('portal.show', $inovasi) }}&text={{ urlencode($inovasi->nama_inovasi) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="p-2 rounded-lg hover:bg-sky-50 dark:hover:bg-slate-700 transition-colors group">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-sky-500 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.588-7.52 2.588-1.258 0-2.487-.074-3.71-.215 2.686 1.72 5.877 2.734 9.281 2.734 8.914 0 13.41-7.807 12.723-14.156.965-.69.808-1.636 1.233-2.502z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                {{-- Rancang Bangun --}}
                @if ($inovasi->rancang_bangun)
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Rancang Bangun
                        </h2>
                        <div class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed">
                            {!! nl2br(e($inovasi->rancang_bangun)) !!}
                        </div>
                    </div>
                @endif

                {{-- Two Column Layout --}}
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3" x-data="{ showModal: false }">

                    <div class="lg:col-span-2 space-y-8">

                        {{-- Video Section --}}
                        @php
                            $videoUrl = $inovasi->getVideoEmbedUrl();
                        @endphp

                        @if ($videoUrl)
                            <div>
                                <h2 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                    Video Inovasi
                                </h2>
                                @if (Str::contains($videoUrl, 'youtube.com/embed'))
                                    <div class="relative w-full overflow-hidden rounded-xl shadow-md border border-gray-100 dark:border-slate-700"
                                        style="padding-bottom: 56.25%;">
                                        <iframe src="{{ $videoUrl }}" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen class="absolute top-0 left-0 w-full h-full">
                                        </iframe>
                                    </div>
                                @else
                                    <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-red-600 to-red-500 rounded-lg hover:from-red-500 hover:to-red-400 shadow-sm transition-all hover:shadow-md">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                        Lihat Video
                                    </a>
                                @endif
                            </div>
                        @endif

                        {{-- Detail Cards --}}
                        <div>
                            <h2 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Detail Inovasi
                            </h2>
                            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Tahapan</dt>
                                    <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                        <span class="inline-flex items-center">
                                            @if($inovasi->tahapan === 'Penerapan')
                                                <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                                            @elseif($inovasi->tahapan === 'Uji Coba')
                                                <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2"></span>
                                            @else
                                                <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
                                            @endif
                                            {{ $inovasi->tahapan }}
                                        </span>
                                    </dd>
                                </div>
                                <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Jenis Inovasi</dt>
                                    <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                        <span class="inline-flex items-center">
                                            @if($inovasi->jenis === 'Digital')
                                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            @else
                                                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                            @endif
                                            {{ $inovasi->jenis }}
                                        </span>
                                    </dd>
                                </div>

                                @if ($inovasi->bentuk_inovasi)
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Bentuk Inovasi</dt>
                                        <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                            {{ $inovasi->bentuk_inovasi }}
                                        </dd>
                                    </div>
                                @endif

                                @if ($inovasi->klasifikasi_inovasi)
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Klasifikasi Inovasi</dt>
                                        <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                            {{ $inovasi->klasifikasi_inovasi }}
                                        </dd>
                                    </div>
                                @endif

                                @if ($inovasi->inisiator_inovasi_daerah)
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Inisiator Inovasi Daerah</dt>
                                        <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                            {{ $inovasi->inisiator_inovasi_daerah }}
                                        </dd>
                                    </div>
                                @endif

                                @if ($inovasi->urusan_utama)
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Urusan Utama</dt>
                                        <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                            {{ $inovasi->urusan_utama }}
                                        </dd>
                                    </div>
                                @endif

                                @if ($inovasi->urusan_beririsan)
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Urusan Beririsan</dt>
                                        <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                            {{ $inovasi->urusan_beririsan }}
                                        </dd>
                                    </div>
                                @endif

                                @if ($inovasi->waktu_penerapan)
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Waktu Penerapan</dt>
                                        <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                            {{ \Carbon\Carbon::parse($inovasi->waktu_penerapan)->format('d F Y') }}
                                        </dd>
                                    </div>
                                @endif

                                @if ($inovasi->waktu_pengembangan)
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900/50 dark:to-slate-800/50 border border-slate-100 dark:border-slate-700">
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">Waktu Pengembangan</dt>
                                        <dd class="mt-1.5 text-base font-bold text-slate-800 dark:text-slate-200">
                                            {{ \Carbon\Carbon::parse($inovasi->waktu_pengembangan)->format('d F Y') }}
                                        </dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        {{-- Documents Section --}}
                        <div>
                            <h2 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                Dokumen Terkait
                            </h2>

                            <div class="space-y-2">
                                @if ($inovasi->proposal_path)
                                    <a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex items-center w-full p-3.5 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800/30 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 transition-colors group">
                                        <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-lg bg-indigo-500 text-white mr-3">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-indigo-700 dark:text-indigo-300 group-hover:text-indigo-800 dark:group-hover:text-indigo-200">Proposal Utama</span>
                                            <p class="text-xs text-indigo-500/70 dark:text-indigo-400/70">Klik untuk melihat</p>
                                        </div>
                                        <svg class="w-4 h-4 ml-auto text-indigo-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                @endif

                                @foreach ($inovasi->supportingDocuments as $doc)
                                    @if ($doc->documentType)
                                        @auth
                                            <a href="{{ $doc->documentType->upload_type === 'video' ? $doc->file_path : route('supporting-documents.download', $doc->id) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="flex items-center w-full p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors group">
                                                <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-lg
                                                    {{ $doc->documentType->upload_type === 'video' ? 'bg-red-500' : 'bg-slate-500' }} text-white mr-3">
                                                    @if ($doc->documentType->upload_type === 'video')
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                                    @else
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="font-semibold text-slate-700 dark:text-slate-200 group-hover:text-slate-900 dark:group-hover:text-slate-100">{{ $doc->documentType->name }}</span>
                                                    <p class="text-xs text-slate-400 dark:text-slate-500">{{ $doc->documentType->upload_type === 'video' ? 'Video' : 'Dokumen' }}</p>
                                                </div>
                                                <svg class="w-4 h-4 ml-auto text-slate-300 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        @endauth

                                        @guest
                                            <button type="button" @click.prevent="showModal = true"
                                                class="flex items-center w-full p-3.5 text-left rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors group">
                                                <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-lg bg-slate-300 dark:bg-slate-600 text-white mr-3">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                </div>
                                                <div>
                                                    <span class="font-semibold text-slate-500 dark:text-slate-400">{{ $doc->documentType->name }}</span>
                                                    <p class="text-xs text-slate-400 dark:text-slate-500">Login untuk mengakses</p>
                                                </div>
                                                <svg class="w-5 h-5 ml-auto text-slate-300 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            </button>
                                        @endguest
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        {{-- Login Required Modal --}}
                        <div x-show="showModal" x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0" x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center p-4">
                            <div @click="showModal = false" class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm"></div>
                            <div @click.outside="showModal = false"
                                class="relative w-full max-w-sm p-8 text-center bg-white rounded-2xl shadow-2xl dark:bg-slate-800 border border-gray-100 dark:border-slate-700">
                                <div class="flex items-center justify-center w-14 h-14 mx-auto bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-800/30 dark:to-indigo-800/30 rounded-2xl">
                                    <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="mt-5 text-lg font-bold text-gray-900 dark:text-gray-100">Akses Terbatas</h3>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                                    Untuk mengakses dokumen pendukung ini, silakan hubungi Super Admin BAPPERIDA.
                                </p>
                                <div class="mt-6">
                                    <button @click="showModal = false" type="button"
                                        class="w-full px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-indigo-500 rounded-xl hover:from-indigo-500 hover:to-indigo-400 shadow-sm transition-all">
                                        Saya Mengerti
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Map Sidebar --}}
                    <div class="lg:col-span-1">
                        <div class="sticky top-6">
                            <h2 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Lokasi Inovasi
                            </h2>
                            <div id="map" class="w-full rounded-xl h-80 shadow-sm border border-gray-100 dark:border-slate-700"></div>

                            {{-- Quick Info Card --}}
                            <div class="mt-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700">
                                <h3 class="text-sm font-semibold text-slate-600 dark:text-slate-400 mb-2">Informasi Singkat</h3>
                                <ul class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
                                    <li class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                                        <span class="truncate">{{ $inovasi->nama_opd }}</span>
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span class="truncate">{{ $inovasi->inisiator }}</span>
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $inovasi->created_at->diffForHumans() }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Back Button --}}
        <div class="mt-6 text-center">
            <a href="{{ route('portal.index') }}"
                class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 shadow-sm transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Portal Inovasi
            </a>
        </div>
    </div>

    @push('scripts')
        <script>
            function initMap() {
                const position = {
                    lat: {{ $inovasi->latitude }},
                    lng: {{ $inovasi->longitude }}
                };

                const mapStyles = [
                    { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] },
                    { featureType: "transit", elementType: "labels", stylers: [{ visibility: "off" }] },
                    { featureType: "water", elementType: "geometry.fill", stylers: [{ color: "#c9d8ef" }] },
                    { featureType: "landscape.natural", elementType: "geometry.fill", stylers: [{ color: "#e8f0e8" }] },
                    { featureType: "road.highway", elementType: "geometry.fill", stylers: [{ color: "#f5d6a0" }] },
                    { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ color: "#e8c07a" }] }
                ];

                const map = new google.maps.Map(document.getElementById("map"), {
                    center: position,
                    zoom: 15,
                    mapTypeControl: true,
                    streetViewControl: false,
                    fullscreenControl: true,
                    styles: mapStyles,
                    mapTypeControlOptions: {
                        style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
                        position: google.maps.ControlPosition.TOP_RIGHT
                    }
                });

                const isFeatured = {{ $inovasi->is_featured ? 'true' : 'false' }};

                const marker = new google.maps.Marker({
                    position,
                    map,
                    title: "{{ addslashes($inovasi->nama_inovasi) }}",
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 12,
                        fillColor: isFeatured ? '#f59e0b' : '#6366f1',
                        fillOpacity: 1,
                        strokeColor: '#ffffff',
                        strokeWeight: 3,
                    },
                    animation: google.maps.Animation.DROP,
                });

                const infoContent = `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; min-width: 200px;">
                        <div style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">{{ addslashes($inovasi->nama_inovasi) }}</div>
                        <div style="font-size: 12px; color: #64748b; display: flex; align-items: center;">
                            <svg style="width:12px;height:12px;margin-right:4px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                            {{ addslashes($inovasi->nama_opd) }}
                        </div>
                        <div style="font-size: 11px; color: #94a3b8; margin-top: 2px; display: flex; align-items: center;">
                            <svg style="width:12px;height:12px;margin-right:4px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            {{ addslashes($inovasi->inisiator) }}
                        </div>
                    </div>
                `;

                const infoWindow = new google.maps.InfoWindow({ content: infoContent });

                // Show InfoWindow by default
                infoWindow.open(map, marker);

                marker.addListener('click', () => {
                    infoWindow.open(map, marker);
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap" async defer>
        </script>
    @endpush

</x-public-layout>
