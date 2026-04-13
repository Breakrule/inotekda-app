<div>
    {{-- Filter Section --}}
    <section class="mb-10">
        <div class="p-5 bg-white border border-gray-100 rounded-xl shadow-sm dark:bg-slate-800 dark:border-slate-700">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4 items-end">

                <div class="md:col-span-2">
                    <label for="search_query" class="block mb-1.5 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <svg class="inline w-4 h-4 mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Cari Inovasi / Inisiator
                    </label>
                    <input type="text" wire:model.live.debounce.500ms="search" id="search_query"
                        placeholder="Ketik nama inovasi atau inisiator..."
                        class="block w-full px-4 py-2.5 text-sm border-gray-200 rounded-lg shadow-sm dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-shadow">
                </div>

                <div>
                    <label for="filter_opd"
                        class="block mb-1.5 text-sm font-semibold text-gray-700 dark:text-gray-300">OPD</label>
                    <select wire:model.live="opd" id="filter_opd"
                        class="block w-full px-4 py-2.5 text-sm border-gray-200 rounded-lg shadow-sm dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-shadow">
                        <option value="">Semua OPD</option>
                        @foreach ($opdList as $opd_item)
                            <option value="{{ $opd_item->name }}">{{ $opd_item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_jenis"
                        class="block mb-1.5 text-sm font-semibold text-gray-700 dark:text-gray-300">Jenis</label>
                    <select wire:model.live="jenis" id="filter_jenis"
                        class="block w-full px-4 py-2.5 text-sm border-gray-200 rounded-lg shadow-sm dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-shadow">
                        <option value="">Semua Jenis</option>
                        <option value="Digital">Digital</option>
                        <option value="Non Digital">Non Digital</option>
                    </select>
                </div>

            </div>
        </div>
    </section>

    {{-- Innovation Grid --}}
    <section class="relative min-h-[300px]">

        {{-- Loading Overlay --}}
        <div wire:loading.flex
            class="absolute inset-0 z-20 flex items-start justify-center pt-20 transition-opacity duration-300 rounded-lg bg-white/60 dark:bg-slate-900/60 backdrop-blur-sm">
            <div class="flex items-center px-5 py-2.5 space-x-2 text-white bg-indigo-600 rounded-full shadow-lg animate-pulse">
                <svg class="w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                <span class="text-sm font-semibold">Memuat data...</span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($inovasis as $inovasi)
                <div class="overflow-hidden transition-all duration-300 bg-white border border-gray-100 rounded-xl shadow-sm dark:bg-slate-800 dark:border-slate-700 group hover:shadow-lg hover:-translate-y-1.5">

                    <a href="{{ route('portal.show', $inovasi) }}" class="relative block">
                        {{-- Image Container --}}
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-900">
                            <img class="absolute inset-0 object-contain w-full h-full transition-transform duration-500 group-hover:scale-105"
                                src="{{ $inovasi->cover_thumbnail_path ? Storage::url($inovasi->cover_thumbnail_path) : ($inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp')) }}"
                                alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}" loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('images/placeholder-inovasi.webp') }}'">

                            {{-- Subtle background fallback --}}
                            <img class="absolute inset-0 object-cover w-full h-full opacity-10 blur-sm pointer-events-none"
                                src="{{ $inovasi->cover_thumbnail_path ? Storage::url($inovasi->cover_thumbnail_path) : ($inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.webp')) }}"
                                aria-hidden="true">
                        </div>

                        {{-- Featured Badge --}}
                        @if ($inovasi->is_featured)
                            <div class="absolute top-3 right-3 bg-gradient-to-r from-amber-400 to-amber-500 text-slate-900 text-xs font-bold px-2.5 py-1 rounded-full flex items-center shadow-md">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <span>Unggulan</span>
                            </div>
                        @endif

                        {{-- Type Badge --}}
                        <div class="absolute bottom-3 left-3">
                            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-md backdrop-blur-md
                                {{ $inovasi->jenis === 'Digital' ? 'bg-blue-500/80 text-white' : 'bg-emerald-500/80 text-white' }}">
                                @if ($inovasi->jenis === 'Digital')
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                @else
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                @endif
                                {{ $inovasi->jenis }}
                            </span>
                        </div>
                    </a>

                    {{-- Card Content --}}
                    <div class="p-4">
                        <h3 class="text-base font-bold leading-snug text-slate-900 dark:text-slate-100 line-clamp-2 min-h-[2.75rem]">
                            <a href="{{ route('portal.show', $inovasi) }}"
                                class="transition-colors hover:text-indigo-600 dark:hover:text-indigo-400">
                                {{ $inovasi->nama_inovasi }}
                            </a>
                        </h3>

                        <div class="flex items-center mt-2.5 text-sm text-slate-500 dark:text-slate-400">
                            <svg class="w-4 h-4 mr-1.5 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2">
                                </path>
                            </svg>
                            <span class="truncate">{{ $inovasi->nama_opd }}</span>
                        </div>

                        <div class="flex items-center mt-1.5 text-xs text-slate-400 dark:text-slate-500">
                            <svg class="w-3.5 h-3.5 mr-1.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="truncate">{{ $inovasi->inisiator }}</span>
                        </div>

                        {{-- Tahapan Badge --}}
                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100 dark:border-slate-700">
                            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full
                                @if($inovasi->tahapan === 'Penerapan') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                @elseif($inovasi->tahapan === 'Uji Coba') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400
                                @else bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                @endif">
                                {{ $inovasi->tahapan }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $inovasi->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-1 sm:col-span-2 lg:col-span-4">
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <svg class="w-16 h-16 mb-4 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-lg font-semibold text-slate-500 dark:text-slate-400">
                            Tidak ada inovasi yang ditemukan
                        </p>
                        <p class="mt-1 text-sm text-slate-400 dark:text-slate-500">
                            Coba ubah kata kunci atau reset filter pencarian.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $inovasis->links(data: ['scrollTo' => false]) }}
        </div>
    </section>
</div>
