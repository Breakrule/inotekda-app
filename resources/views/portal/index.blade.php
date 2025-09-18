<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl">Galeri Inovasi
                Daerah</h1>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">Menjelajahi kreativitas dan solusi dari seluruh
                OPD Kabupaten Kotabaru.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($inovasis as $inovasi)
                <a href="{{ route('portal.show', $inovasi) }}"
                    class="block bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                    <div class="p-6">
                        <p class="text-sm text-indigo-500 dark:text-indigo-400">{{ $inovasi->nama_opd }}</p>
                        <h3 class="mt-2 text-xl font-semibold text-slate-900 dark:text-slate-100">
                            {{ $inovasi->nama_inovasi }}</h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">oleh: {{ $inovasi->inisiator }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-3 text-center text-slate-500 dark:text-slate-400">Belum ada inovasi yang
                    dipublikasikan.</p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $inovasis->links() }}
        </div>
    </div>
</x-public-layout>
