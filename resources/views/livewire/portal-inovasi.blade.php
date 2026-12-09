<div class="space-y-12">
    {{-- High-Tech Filter Section --}}
    <section class="mb-10 animate-fade-in">
        <div class="p-6 bg-white/70 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800/80 rounded-2xl shadow-xl backdrop-blur-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-500 dark:text-cyan-400 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 dark:bg-cyan-400 animate-ping"></span>
                    Filter Konsol Inovasi
                </div>
                {{-- Active Filter Badge & Reset Button --}}
                <div class="flex items-center gap-2">
                    @if ($this->activeFilterCount > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">
                            {{ $this->activeFilterCount }} {{ $this->activeFilterCount === 1 ? 'filter' : 'filter' }} aktif
                        </span>
                        <button wire:click="resetFilters" type="button"
                            class="inline-flex items-center gap-1 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Reset
                        </button>
                    @endif
                </div>
            </div>
            
            <div class="grid grid-cols-1 gap-5 md:grid-cols-4 items-end">
                {{-- Search Query --}}
                <div class="md:col-span-2 group">
                    <label for="search_query" class="block mb-2 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Cari Inovasi / Inisiator
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-500 group-focus-within:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" wire:model.live.debounce.500ms="search" id="search_query"
                            placeholder="Ketik nama inovasi atau nama inisiator..."
                            aria-label="Cari inovasi atau inisiator"
                            class="block w-full pl-11 pr-4 py-3 text-sm bg-slate-50/50 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl shadow-inner dark:text-slate-300 focus:bg-white dark:focus:bg-slate-950/80 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:focus:ring-indigo-500/5 transition-all outline-none">
                    </div>
                </div>

                {{-- OPD Filter --}}
                <div class="group">
                    <label for="filter_opd" class="block mb-2 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Organisasi Perangkat Daerah
                    </label>
                    <select wire:model.live="opd" id="filter_opd"
                        aria-label="Filter berdasarkan Organisasi Perangkat Daerah"
                        class="block w-full px-4 py-3 text-sm bg-slate-50/50 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl shadow-inner dark:text-slate-300 focus:bg-white dark:focus:bg-slate-950/80 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                        <option value="">Semua OPD</option>
                        @foreach ($this->opdList as $opd_item)
                            <option value="{{ $opd_item->name }}" wire:key="opd-{{ $opd_item->id }}">{{ $opd_item->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Jenis Filter --}}
                <div class="group">
                    <label for="filter_jenis" class="block mb-2 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Model / Jenis Inovasi
                    </label>
                    <select wire:model.live="jenis" id="filter_jenis"
                        aria-label="Filter berdasarkan jenis inovasi"
                        class="block w-full px-4 py-3 text-sm bg-slate-50/50 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl shadow-inner dark:text-slate-300 focus:bg-white dark:focus:bg-slate-950/80 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                        <option value="">Semua Jenis</option>
                        <option value="Digital">Digital</option>
                        <option value="Non Digital">Non Digital</option>
                    </select>
                </div>
            </div>

            {{-- Result Count --}}
            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800/50 flex items-center justify-between">
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">
                    Menampilkan <span class="font-bold text-slate-700 dark:text-slate-200">{{ $inovasis->total() }}</span> inovasi
                </p>
                @if ($inovasis->total() > 12)
                    <p class="text-[10px] text-slate-400 dark:text-slate-500">
                        Halaman {{ $inovasis->currentPage() }} dari {{ $inovasis->lastPage() }}
                    </p>
                @endif
            </div>
        </div>
    </section>

    {{-- Innovation Grid --}}
    <section class="relative min-h-[300px]">
        {{-- Custom Loading Overlay --}}
        <div wire:loading.flex
            class="absolute inset-0 z-30 flex items-start justify-center pt-20 transition-opacity duration-300 rounded-2xl bg-white/60 dark:bg-slate-950/60 backdrop-blur-md">
            <div class="flex items-center px-6 py-3 space-x-3 text-white bg-gradient-to-r from-indigo-600 to-violet-600 rounded-full shadow-[0_10px_30px_rgba(99,102,241,0.3)] animate-bounce">
                <svg class="w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-sm font-bold tracking-wide">Menyelaraskan data...</span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($inovasis as $inovasi)
                <div class="relative overflow-hidden transition-all duration-300 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-[1.5rem] shadow-md hover:shadow-[0_20px_40px_rgba(99,102,241,0.12)] group hover:-translate-y-2 flex flex-col justify-between">
                    
                    {{-- Cyber Glow Border Hover Effect --}}
                    <div class="absolute inset-0 border-2 border-transparent group-hover:border-indigo-500/30 rounded-[1.5rem] transition-all duration-300 pointer-events-none z-20"></div>

                    <div>
                        <a href="{{ route('portal.show', $inovasi) }}" class="relative block overflow-hidden rounded-t-[1.5rem]">
                            {{-- Image Viewport --}}
                            <div class="relative aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-950">
                                <img class="absolute inset-0 object-cover w-full h-full transition-transform duration-700 ease-out group-hover:scale-105"
                                    src="{{ $inovasi->cover_thumbnail_path ? Storage::url($inovasi->cover_thumbnail_path) : ($inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp')) }}"
                                    alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}" loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder-inovasi.webp') }}'">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-60"></div>
                            </div>

                            {{-- Featured Badge --}}
                            @if ($inovasi->is_featured)
                                <div class="absolute top-3.5 right-3.5 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 text-white text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-full flex items-center shadow-lg animate-pulse-slow">
                                    <svg class="w-3.5 h-3.5 mr-1 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <span>Unggulan</span>
                                </div>
                            @endif

                            {{-- Dynamic Category Badge --}}
                            <div class="absolute bottom-3.5 left-3.5 z-10">
                                <span class="inline-flex items-center px-3 py-1 text-[11px] font-extrabold uppercase tracking-wide rounded-lg backdrop-blur-md shadow-md text-white
                                    {{ $inovasi->jenis === 'Digital' ? 'bg-indigo-600/90' : 'bg-emerald-600/90' }}">
                                    @if ($inovasi->jenis === 'Digital')
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                    @endif
                                    {{ $inovasi->jenis }}
                                </span>
                            </div>
                        </a>

                        {{-- Card Body --}}
                        <div class="p-5 space-y-4">
                            <div class="space-y-1.5">
                                <h3 class="text-base font-extrabold leading-snug text-slate-800 dark:text-slate-100 line-clamp-2 min-h-[2.75rem] group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                    <a href="{{ route('portal.show', $inovasi) }}">
                                        {{ $inovasi->nama_inovasi }}
                                    </a>
                                </h3>
                            </div>

                            {{-- OPD Badge --}}
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
                                    <svg class="w-3 h-3 mr-1 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path>
                                    </svg>
                                    <span class="truncate max-w-[180px]" title="{{ $inovasi->nama_opd }}">{{ $inovasi->nama_opd }}</span>
                                </span>
                            </div>

                            <div class="space-y-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-slate-400 dark:text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span class="truncate pr-1">{{ $inovasi->inisiator }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer with Tahapan Progress & CTA --}}
                    <div class="px-5 pb-5 pt-3 mt-auto border-t border-slate-50 dark:border-slate-800/60">
                        {{-- Tahapan Progress Indicator --}}
                        <div class="flex items-center gap-1 mb-3">
                            @php
                                $tahapanOrder = ['Inisiatif' => 1, 'Uji Coba' => 2, 'Penerapan' => 3];
                                $currentStep = $tahapanOrder[$inovasi->tahapan] ?? 1;
                            @endphp
                            @foreach (['Inisiatif', 'Uji Coba', 'Penerapan'] as $step => $label)
                                <div class="flex items-center flex-1">
                                    <div class="w-full">
                                        <div class="h-1.5 rounded-full transition-all duration-300
                                            @if ($step + 1 <= $currentStep)
                                                {{ $step + 1 === $currentStep ? 'bg-gradient-to-r from-indigo-500 to-indigo-400' : 'bg-indigo-300 dark:bg-indigo-700' }}
                                            @else
                                                bg-slate-200 dark:bg-slate-700
                                            @endif"></div>
                                        <span class="block text-[8px] font-bold mt-1 text-center
                                            @if ($step + 1 <= $currentStep)
                                                {{ $step + 1 === $currentStep ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-400 dark:text-slate-500' }}
                                            @else
                                                text-slate-300 dark:text-slate-600
                                            @endif">
                                            {{ $label }}
                                        </span>
                                    </div>
                                    @if (!$loop->last)
                                        <div class="w-1 flex-shrink-0"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('portal.show', $inovasi) }}" class="inline-flex items-center text-xs font-extrabold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-cyan-300 transition-colors gap-1 group/btn">
                                Lihat Detail 
                                <svg class="w-3.5 h-3.5 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-1 sm:col-span-2 lg:col-span-4">
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="p-4 bg-slate-50 dark:bg-slate-900 rounded-full mb-4">
                            <svg class="w-12 h-12 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-extrabold text-slate-700 dark:text-slate-300">
                            Tidak Ada Inovasi Ditemukan
                        </h4>
                        <p class="mt-2 text-sm text-slate-400 dark:text-slate-500 max-w-sm">
                            @if ($this->activeFilterCount > 0)
                                Coba sesuaikan kata kunci pencarian atau reset filter untuk melihat lebih banyak inovasi.
                            @else
                                Belum ada inovasi yang dipublikasikan. Silakan cek kembali nanti.
                            @endif
                        </p>
                        @if ($this->activeFilterCount > 0)
                            <button wire:click="resetFilters" type="button"
                                class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl hover:from-indigo-500 hover:to-violet-500 transition-all shadow-md hover:shadow-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Reset Semua Filter
                            </button>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Custom Pagination --}}
        @if ($inovasis->hasPages())
            <div class="mt-12 p-4 bg-slate-50/50 dark:bg-slate-900/20 border border-slate-100 dark:border-slate-800/40 rounded-2xl flex justify-center">
                {{ $inovasis->links(data: ['scrollTo' => false]) }}
            </div>
        @endif
    </section>
</div>
