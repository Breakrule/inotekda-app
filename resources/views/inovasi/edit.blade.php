<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Data Inovasi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('inovasi.update', $inovasi) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <!-- ... (Semua form input lain: Nama OPD, Nama Inovasi, dll. disesuaikan untuk edit) ... -->

                        <!-- Koordinat (Google Maps) -->
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Pilih Koordinat
                                (Gunakan Pencarian atau Klik Peta)</label>

                            <input id="pac-input" type="text" placeholder="Cari Lokasi..."
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">

                            <div id="map" class="mt-2 rounded-lg" style="height: 400px; width: 100%;"></div>

                            <input type="hidden" name="latitude" id="latitude"
                                value="{{ old('latitude', $inovasi->latitude) }}" required>
                            <input type="hidden" name="longitude" id="longitude"
                                value="{{ old('longitude', $inovasi->longitude) }}" required>
                            <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Koordinat Terpilih: <span id="koordinat-terpilih">Belum ada</span>
                            </div>
                        </div>

                        <!-- ... (Sisa form: Proposal, Tombol Update) ... -->
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function initMap() {
                const savedLat = parseFloat("{{ $inovasi->latitude }}");
                const savedLng = parseFloat("{{ $inovasi->longitude }}");
                const initialPosition = {
                    lat: savedLat,
                    lng: savedLng
                };

                const map = new google.maps.Map(document.getElementById("map"), {
                    center: initialPosition,
                    zoom: 15,
                });
                const marker = new google.maps.Marker({
                    position: initialPosition,
                    map: map,
                    draggable: true,
                });
                const latInput = document.getElementById('latitude');
                const lonInput = document.getElementById('longitude');
                const koordinatDisplay = document.getElementById('koordinat-terpilih');

                function updateMarkerPosition(latLng) {
                    marker.setPosition(latLng);
                    latInput.value = latLng.lat();
                    lonInput.value = latLng.lng();
                    koordinatDisplay.textContent = `${latLng.lat().toFixed(6)}, ${latLng.lng().toFixed(6)}`;
                }

                // Tampilkan koordinat awal saat halaman dimuat
                updateMarkerPosition(marker.getPosition());

                // Event listener
                map.addListener('click', (e) => updateMarkerPosition(e.latLng));
                marker.addListener('dragend', () => updateMarkerPosition(marker.getPosition()));

                // Places Autocomplete
                const input = document.getElementById("pac-input");
                const autocomplete = new google.maps.places.Autocomplete(input);
                autocomplete.bindTo("bounds", map);
                autocomplete.addListener("place_changed", () => {
                    const place = autocomplete.getPlace();
                    if (!place.geometry || !place.geometry.location) {
                        return;
                    }
                    map.setCenter(place.geometry.location);
                    map.setZoom(17);
                    updateMarkerPosition(place.geometry.location);
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initMap"
            async defer></script>
    @endpush
</x-app-layout>
