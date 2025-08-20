<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Input Data Inovasi Baru
        </h2>
    </x-slot>

    {{-- BARU: CSS & JS untuk Mapbox GL JS dan Geocoder --}}
    <script src='https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.js'></script>
    <link href='https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.css' rel='stylesheet' />
    <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.min.js"></script>
    <link rel="stylesheet"
        href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.css"
        type="text/css">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Menampilkan error validasi --}}
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                            role="alert">
                            <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('inovasi.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="nama_opd"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nama OPD</label>

                            @if (auth()->user()->isSuperAdmin())
                                <select id="nama_opd" name="nama_opd"
                                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-700 ..."
                                    required>
                                    <option value="" disabled selected>-- Pilih OPD --</option>
                                    @foreach (config('inotekda.opds') as $opd)
                                        <option value="{{ $opd }}"
                                            {{ old('nama_opd') == $opd ? 'selected' : '' }}>{{ $opd }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" id="nama_opd" value="{{ auth()->user()->nama_opd }}"
                                    class="block mt-1 w-full rounded-md bg-gray-100 dark:bg-gray-900 border-gray-300"
                                    readonly>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="nama_inovasi" class="block font-medium text-sm text-gray-700">Nama
                                Inovasi</label>
                            <input id="nama_inovasi" name="nama_inovasi" type="text"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                required value="{{ old('nama_inovasi') }}">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Tahapan Inovasi</label>
                            <div class="mt-2 flex space-x-4">
                                <label for="tahapan_inisiatif" class="inline-flex items-center">
                                    <input id="tahapan_inisiatif" type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Inisiatif"
                                        {{ old('tahapan', 'Inisiatif') == 'Inisiatif' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600">Inisiatif</span>
                                </label>
                                <label for="tahapan_uji_coba" class="inline-flex items-center">
                                    <input id="tahapan_uji_coba" type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Uji Coba"
                                        {{ old('tahapan') == 'Uji Coba' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600">Uji Coba</span>
                                </label>
                                <label for="tahapan_penerapan" class="inline-flex items-center">
                                    <input id="tahapan_penerapan" type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Penerapan"
                                        {{ old('tahapan') == 'Penerapan' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600">Penerapan</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="inisiator" class="block font-medium text-sm text-gray-700">Nama
                                Inisiator</label>
                            <input id="inisiator" name="inisiator" type="text"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                required value="{{ old('inisiator') }}">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Pilih Koordinat (Klik di Peta atau
                                Gunakan Pencarian)</label>
                            <div id="map" style="height: 400px;" class="mt-1 z-0"></div>
                            <input type="hidden" name="latitude" id="latitude" required
                                value="{{ old('latitude') }}">
                            <input type="hidden" name="longitude" id="longitude" required
                                value="{{ old('longitude') }}">
                            <div class="mt-2 text-sm text-gray-600">
                                Koordinat Terpilih: <span id="koordinat-terpilih">Belum ada</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Jenis Inovasi</label>
                            <div class="mt-2 flex space-x-4">
                                <label for="jenis_digital" class="inline-flex items-center">
                                    <input id="jenis_digital" type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="jenis" value="Digital"
                                        {{ old('jenis', 'Digital') == 'Digital' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600">Digital</span>
                                </label>
                                <label for="jenis_non_digital" class="inline-flex items-center">
                                    <input id="jenis_non_digital" type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="jenis" value="Non Digital"
                                        {{ old('jenis') == 'Non Digital' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600">Non Digital</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="proposal"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">Upload Proposal
                                (PDF/DOC/DOCX, max 5MB)</label>

                            <div x-data="{ fileName: '' }" class="mt-1 flex items-center">
                                <input type="file" name="proposal" id="proposal" x-ref="fileInput"
                                    class="hidden"
                                    @change="fileName = $event.target.files.length > 0 ? $event.target.files[0].name : ''"
                                    required>

                                <button type="button" @click="$refs.fileInput.click()"
                                    class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-sm font-medium text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600">
                                    Pilih File
                                </button>

                                <span x-text="fileName"
                                    class="ms-3 text-sm text-gray-500 dark:text-gray-400 truncate"></span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit"
                                class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Simpan Data Inovasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 1. Set Access Token dari controller
        mapboxgl.accessToken = '{{ $mapboxToken }}';

        // 2. Inisialisasi Peta
        const map = new mapboxgl.Map({
            container: 'map', // ID container
            style: 'mapbox://styles/mapbox/streets-v12', // Gaya peta standar
            center: [116.16, -3.44], // [longitude, latitude] untuk Kotabaru
            zoom: 9
        });

        // 3. Inisialisasi Marker yang bisa digeser
        const marker = new mapboxgl.Marker({
            draggable: true
        });

        // Ambil elemen input dari form
        const latInput = document.getElementById('latitude');
        const lonInput = document.getElementById('longitude');
        const koordinatDisplay = document.getElementById('koordinat-terpilih');

        // 4. Fungsi untuk update posisi marker dan input
        function updateMarkerPosition(lngLat) {
            marker.setLngLat(lngLat).addTo(map);

            const {
                lng,
                lat
            } = lngLat;
            lonInput.value = lng.toFixed(6);
            latInput.value = lat.toFixed(6);
            koordinatDisplay.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        }

        // 5. Inisialisasi Geocoder (Fitur Pencarian)
        const geocoder = new MapboxGeocoder({
            accessToken: mapboxgl.accessToken,
            mapboxgl: mapboxgl,
            marker: false // Kita akan kelola marker sendiri
        });

        // Tambahkan kontrol ke peta
        map.addControl(geocoder);
        map.addControl(new mapboxgl.NavigationControl());

        // 6. Event Listeners
        // Saat lokasi ditemukan dari pencarian
        geocoder.on('result', (e) => {
            const coords = e.result.geometry.coordinates;
            updateMarkerPosition({
                lng: coords[0],
                lat: coords[1]
            });
            map.flyTo({
                center: coords,
                zoom: 15
            });
        });

        // Saat peta diklik
        map.on('click', (e) => {
            updateMarkerPosition(e.lngLat);
        });

        // Saat marker selesai digeser
        marker.on('dragend', () => {
            updateMarkerPosition(marker.getLngLat());
        });
    </script>
</x-app-layout>
