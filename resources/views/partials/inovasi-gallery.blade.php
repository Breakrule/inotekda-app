<section>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($regularInovasis as $inovasi)
            <a href="{{ route('portal.show', $inovasi) }}"
                class="block bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 overflow-hidden group">
                <div class="relative h-48 overflow-hidden">
                    <img class="absolute h-full w-full object-cover group-hover:scale-110 transition-transform duration-300"
                        src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : 'https://via.placeholder.com/400x200.png/E2E8F0/4A5568?text=Inotekda' }}"
                        alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}">
                </div>
                <div class="p-6">
                    <p class="text-sm text-indigo-500 dark:text-indigo-400">{{ $inovasi->nama_opd }}</p>
                    <h3 class="mt-2 text-lg font-semibold text-slate-900 dark:text-slate-100 h-14">
                        {{ Str::limit($inovasi->nama_inovasi, 50) }}</h3>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">oleh: {{ $inovasi->inisiator }}</p>
                </div>
                <div class="px-6 pb-4 border-t border-slate-100 dark:border-slate-700 mt-4 pt-4">
                    <span
                        class="inline-block bg-slate-200 dark:bg-slate-700 rounded-full px-3 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $inovasi->jenis }}</span>
                </div>
            </a>
        @empty
            <p class="col-span-3 text-center text-slate-500 dark:text-slate-400 py-12">Tidak ada inovasi yang ditemukan
                sesuai kriteria Anda.</p>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $regularInovasis->withQueryString()->links() }}
    </div>
</section>
