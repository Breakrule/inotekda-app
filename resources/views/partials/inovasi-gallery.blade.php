<section>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($regularInovasis as $inovasi)
            <div
                class="bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden group transition-all duration-300 hover:shadow-xl border-2 border-transparent hover:border-indigo-500">
                <a href="{{ route('portal.show', $inovasi) }}" class="block relative">
                    <div class="h-48 overflow-hidden">
                        <img class="absolute h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                            src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : 'https://via.placeholder.com/400x300.png/E2E8F0/4A5568?text=Inotekda' }}"
                            alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}" loading="lazy" decoding="async">
                    </div>
                </a>

                <div class="p-4">
                    <div class="flex justify-between items-start">
                        <div>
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
                </div>
            </div>
        @empty
            <p class="col-span-1 sm:col-span-2 lg:col-span-4 text-center text-slate-500 dark:text-slate-400 py-12">
                Tidak ada inovasi yang ditemukan.
            </p>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $regularInovasis->withQueryString()->links() }}
    </div>
</section>
