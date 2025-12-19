<div>
    <section class="mb-12">
        <div class="p-4 bg-white rounded-lg shadow-lg dark:bg-slate-800">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div class="md:col-span-2">
                    <label for="search_query" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari
                        Inovasi/Inisiator</label>
                    <input type="text" wire:model.live.debounce.500ms="search" id="search_query"
                        placeholder="Ketik untuk mencari..."
                        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="filter_opd"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">OPD</label>
                    <select wire:model.live="opd" id="filter_opd"
                        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua OPD</option>
                        @foreach ($opdList as $opd_item)
                            <option value="{{ $opd_item->name }}">{{ $opd_item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_jenis"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis</label>
                    <select wire:model.live="jenis" id="filter_jenis"
                        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Jenis</option>
                        <option value="Digital">Digital</option>
                        <option value="Non Digital">Non Digital</option>
                    </select>
                </div>

            </div>
        </div>
    </section>

    <section class="relative min-h-[300px]">

        <div wire:loading.flex
            class="absolute inset-0 z-20 flex items-start justify-center pt-20 transition-opacity duration-300 rounded-lg bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm">
            <div class="flex items-center px-4 py-2 space-x-2 text-white bg-indigo-600 rounded-full shadow-lg">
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
                <div
                    class="overflow-hidden transition-all duration-300 bg-white rounded-lg shadow-md dark:bg-slate-800 group hover:shadow-xl hover:-translate-y-1">

                    <a href="{{ route('portal.show', $inovasi) }}" class="relative block">
                        <div class="relative h-48 overflow-hidden">
                            <img class="absolute object-cover w-full h-full transition-transform duration-300 group-hover:scale-105"
                                src="{{ $inovasi->cover_thumbnail_path ? Storage::url($inovasi->cover_thumbnail_path) : ($inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.jpg')) }}"
                                alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}" loading="lazy">
                        </div>

                        @if ($inovasi->is_featured)
                            <div
                                class="absolute top-3 right-3 bg-amber-400 text-slate-900 text-xs font-bold px-2.5 py-1 rounded-full flex items-center shadow-lg">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <span>Unggulan</span>
                            </div>
                        @endif
                    </a>

                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">
                            <a href="{{ route('portal.show', $inovasi) }}"
                                class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                {{ Str::limit($inovasi->nama_inovasi, 35) }}
                            </a>
                        </h3>
                        <p class="flex items-center mt-1 text-sm text-slate-500 dark:text-slate-400">
                            <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2">
                                </path>
                            </svg>
                            {{ Str::limit($inovasi->nama_opd, 30) }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="col-span-1 py-12 text-center sm:col-span-2 lg:col-span-4 text-slate-500 dark:text-slate-400">
                    Tidak ada inovasi yang ditemukan. Coba reset filter.
                </p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $inovasis->links(data: ['scrollTo' => false]) }}
        </div>
    </section>
</div>
