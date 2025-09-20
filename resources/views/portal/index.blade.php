<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <section class="text-center mb-16">
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl">Galeri Inovasi
                Daerah</h1>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">Menjelajahi kreativitas dan solusi dari seluruh
                OPD Kabupaten Kotabaru.</p>

            @if ($featuredInovasis->isNotEmpty())
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-200">Inovasi Unggulan</h2>
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach ($featuredInovasis as $inovasi)
                            <a href="{{ route('portal.show', $inovasi) }}"
                                class="block bg-white dark:bg-slate-800 rounded-lg shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 overflow-hidden">
                                <img class="h-48 w-full object-cover"
                                    src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : 'https://via.placeholder.com/400x200.png/E2E8F0/4A5568?text=Inotekda' }}"
                                    alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}">
                                <div class="p-6">
                                    <p class="text-sm text-indigo-500 dark:text-indigo-400">{{ $inovasi->nama_opd }}</p>
                                    <h3 class="mt-2 text-xl font-semibold text-slate-900 dark:text-slate-100 truncate">
                                        {{ $inovasi->nama_inovasi }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <section
            class="mb-12 sticky top-[65px] z-30 py-4 bg-slate-100 dark:bg-slate-900 bg-opacity-80 dark:bg-opacity-80 backdrop-blur-sm">
            <form action="{{ route('portal.index') }}" method="GET"
                class="bg-white dark:bg-slate-800 p-4 rounded-lg shadow-md">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama inovasi..."
                        class="md:col-span-2 w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <select name="opd"
                        class="w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua OPD</option>
                        @foreach ($opdList as $opd)
                            <option value="{{ $opd->name }}" {{ request('opd') == $opd->name ? 'selected' : '' }}>
                                {{ $opd->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="w-full px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-500 transition-colors">Cari</button>
                </div>
            </form>
        </section>

        <section>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($regularInovasis as $inovasi)
                    <a href="{{ route('portal.show', $inovasi) }}"
                        class="block bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                        <img class="h-40 w-full object-cover"
                            src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : 'https://via.placeholder.com/400x200.png/E2E8F0/4A5568?text=Inotekda' }}"
                            alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}">
                        <div class="p-6">
                            <p class="text-sm text-indigo-500 dark:text-indigo-400">{{ $inovasi->nama_opd }}</p>
                            <h3 class="mt-2 text-lg font-semibold text-slate-900 dark:text-slate-100 h-14">
                                {{ Str::limit($inovasi->nama_inovasi, 50) }}</h3>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">oleh: {{ $inovasi->inisiator }}
                            </p>
                        </div>
                        <div class="px-6 pb-4 border-t border-slate-100 dark:border-slate-700 mt-4 pt-4">
                            <span
                                class="inline-block bg-slate-200 dark:bg-slate-700 rounded-full px-3 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $inovasi->jenis }}</span>
                        </div>
                    </a>
                @empty
                    <p class="col-span-3 text-center text-slate-500 dark:text-slate-400 py-12">Tidak ada inovasi yang
                        ditemukan sesuai kriteria Anda.</p>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $regularInovasis->withQueryString()->links() }}
            </div>
        </section>

    </div>
</x-public-layout>
