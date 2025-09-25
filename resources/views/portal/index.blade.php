<x-public-layout>
    <section class="relative h-[45vh] min-h-[350px] flex items-center justify-center">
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

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <livewire:portal-inovasi :opdList="$opdList" />
    </div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <section>
            <h2 class="text-3xl font-bold text-slate-800 dark:text-slate-200 mb-8 text-center">Peta Sebaran Inovasi</h2>
            <div id="map-sebaran" class="rounded-lg shadow-md h-[500px] w-full"></div>
        </section>
    </div>

    @push('scripts')
        {{-- Script untuk Swiper.js (jika ada) --}}

        <script>
            function initSebaranMap() {
                const locations = @json($lokasiInovasi);

                const centerPos = {
                    lat: -3.228,
                    lng: 116.223
                };
                const map = new google.maps.Map(document.getElementById("map-sebaran"), {
                    center: centerPos,
                    zoom: 9,
                    mapTypeControl: true,
                });

                const infoWindow = new google.maps.InfoWindow();

                const markers = locations.map((location) => {
                    const latLng = new google.maps.LatLng(
                        parseFloat(location.latitude),
                        parseFloat(location.longitude)
                    );

                    const marker = new google.maps.Marker({
                        position: latLng,
                    });

                    // (DIUBAH) Event listener dengan konten kartu yang baru
                    marker.addListener("click", () => {
                        const contentString = `
                        <div style="width: 180px; font-family: sans-serif;">
                            <img src="${location.cover_image_url}" alt="${location.nama_inovasi}" style="width:100%; height:120px; object-fit:cover; border-radius: 4px; margin-bottom: 8px;">
                            <div style="font-weight: bold; margin-bottom: 4px; font-size: 14px; color: #1e293b;">${location.nama_inovasi}</div>
                            <div style="font-size: 12px; color: #64748b; margin-bottom: 8px;">${location.nama_opd}</div>
                            <a href="/inovasi/${location.slug}" target="_blank" style="color: #4f46e5; text-decoration: none; font-weight: 500; font-size: 12px;">Lihat Detail</a>
                        </div>
                    `;
                        infoWindow.setContent(contentString);
                        infoWindow.open(map, marker);
                    });

                    return marker;
                });

                new markerClusterer.MarkerClusterer({
                    markers,
                    map
                });
            }
        </script>

        <script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>

        <script
            src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initSebaranMap"
            async defer></script>
    @endpush
</x-public-layout>
