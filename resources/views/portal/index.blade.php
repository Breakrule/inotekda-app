<x-public-layout>
    {{-- Tambahkan Aset Swiper.js di atas --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- HERO SECTION MENJADI CAROUSEL -->
        @if ($featuredInovasis->isNotEmpty())
            <section class="mb-16">
                <!-- Slider main container -->
                <div class="swiper h-[450px] rounded-lg shadow-xl">
                    <!-- Additional required wrapper -->
                    <div class="swiper-wrapper">
                        <!-- Slides -->
                        @foreach ($featuredInovasis as $inovasi)
                            <div class="swiper-slide bg-white dark:bg-slate-800">
                                <div class="grid grid-cols-1 md:grid-cols-2 h-full">
                                    <!-- Gambar Slide -->
                                    <div class="relative h-64 md:h-full">
                                        <img class="absolute h-full w-full object-cover"
                                            src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : 'https://via.placeholder.com/600x450.png/E2E8F0/4A5568?text=Inotekda' }}"
                                            alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}">
                                    </div>
                                    <!-- Info Slide -->
                                    <div class="p-8 flex flex-col justify-center">
                                        <p class="text-sm font-semibold text-indigo-500 dark:text-indigo-400">INOVASI
                                            UNGGULAN</p>
                                        <h1
                                            class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                                            {{ $inovasi->nama_inovasi }}</h1>
                                        <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">dari
                                            {{ $inovasi->nama_opd }}</p>
                                        <div class="mt-6">
                                            <a href="{{ route('portal.show', $inovasi) }}"
                                                class="inline-block px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-500 transition-colors">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                    <!-- Navigation buttons -->
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </section>
        @endif

        <!-- Filter, Pencarian, dan Galeri Utama -->
        <div class="border-t border-slate-200 dark:border-slate-700 pt-12">
            <h2 class="text-3xl font-bold text-slate-800 dark:text-slate-200 mb-8 text-center">Semua Inovasi</h2>
            @include('partials.filter-search-form')
            @include('partials.inovasi-gallery')
        </div>
    </div>

    @push('scripts')
        <!-- Script untuk Inisialisasi Swiper.js -->
        <script>
            const swiper = new Swiper('.swiper', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });
        </script>
    @endpush
</x-public-layout>
