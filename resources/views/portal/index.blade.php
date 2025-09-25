<x-public-layout>
    <section class="relative h-[60vh] min-h-[500px] flex items-center justify-center">
        <div class="absolute inset-0 bg-black/50 z-10"></div>

        <img src="{{ asset('images/bg-header.jpg') }}" alt="Latar Belakang Portal Inovasi"
            class="absolute h-full w-full object-cover z-0">

        <div class="relative z-20 text-center text-white px-4">
            <h1 class="text-4xl md:text-6xl font-bold tracking-tight drop-shadow-lg">
                Selamat Datang di Inotekda
            </h1>
            <p class="mt-4 text-lg md:text-xl max-w-3xl mx-auto drop-shadow-md">
                "Inovasi Bersatu, Membangun Bumi Sa-ijaan"
            </p>
        </div>
    </section>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10">
        @include('partials.filter-search-form')
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <section>
            <h2 class="text-3xl font-bold text-slate-800 dark:text-slate-200 mb-8 text-center">Jelajahi Inovasi</h2>
            @include('partials.inovasi-gallery')
        </section>
    </div>
</x-public-layout>
