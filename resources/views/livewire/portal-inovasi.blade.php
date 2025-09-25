<div>
    <section class="mb-12 sticky top-[65px] z-30 py-4 bg-slate-100/80 dark:bg-slate-900/80 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-800 p-4 rounded-lg shadow-lg">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div class="md:col-span-2">
                    <label for="search_query" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari
                        Inovasi/Inisiator</label>
                    <input type="text" wire:model.live.debounce.500ms="search" id="search_query"
                        placeholder="Ketik untuk mencari..."
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="filter_opd"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">OPD</label>
                    <select wire:model.live="opd" id="filter_opd"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Jenis</option>
                        <option value="Digital">Digital</option>
                        <option value="Non Digital">Non Digital</option>
                    </select>
                </div>

            </div>
        </div>
    </section>

    <section>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($inovasis as $inovasi)
                <div
                    class="bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden group transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <a href="{{ route('portal.show', $inovasi) }}" class="block relative">
                        <div class="h-48 overflow-hidden">
                            <img class="absolute h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : 'https://via.placeholder.com/400x300.png/E2E8F0/4A5568?text=Inotekda' }}"
                                alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}">
                        </div>
                    </a>
                    <div class="p-4">
                        <h3 class="font-semibold text-lg text-slate-900 dark:text-slate-100">
                            <a href="{{ route('portal.show', $inovasi) }}"
                                class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                {{ Str::limit($inovasi->nama_inovasi, 35) }}
                            </a>
                        </h3>
                        <p class="mt-1 flex items-center text-sm text-slate-500 dark:text-slate-400">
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
                <p class="col-span-1 sm:col-span-2 lg:col-span-4 text-center text-slate-500 dark:text-slate-400 py-12">
                    Tidak ada inovasi yang ditemukan sesuai kriteria. Coba reset filter.
                </p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $inovasis->links() }}
        </div>
    </section>
</div>
