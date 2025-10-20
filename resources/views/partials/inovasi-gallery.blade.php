<section>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($inovasis as $inovasi)
            <div
                class="bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden group transition-all duration-300 hover:shadow-xl hover:-translate-y-1">

                <a href="{{ route('portal.show', $inovasi) }}" class="block relative">
                    <div class="h-48 w-full bg-slate-200 dark:bg-slate-900 flex items-center justify-center">
                        <img class="h-full w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                            src="{{ $inovasi->cover_thumbnail_path ? Storage::url($inovasi->cover_thumbnail_path) : ($inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : 'https://via.placeholder.com/400x300.png/E2E8F0/4A5568?text=Inotekda') }}"
                            alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}" loading="lazy" decoding="async">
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
                Tidak ada inovasi yang ditemukan.
            </p>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $inovasis->links() }}
    </div>
</section>
