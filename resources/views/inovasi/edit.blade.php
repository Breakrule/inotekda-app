<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Data Inovasi
        </h2>
    </x-slot>

    {{-- CSS & JS untuk Mapbox GL JS dan Geocoder --}}
    <script src='https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.js'></script>
    <link href='https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.css' rel='stylesheet' />
    <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.min.js"></script>
    <link rel="stylesheet"
        href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.css"
        type="text/css">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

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

                    <form method="POST" action="{{ route('inovasi.update', $inovasi) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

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
                            <label for="nama_inovasi"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nama Inovasi</label>
                            <input id="nama_inovasi" name="nama_inovasi" type="text"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                required value="{{ old('nama_inovasi', $inovasi->nama_inovasi) }}">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Tahapan
                                Inovasi</label>
                            <div class="mt-2 flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Inisiatif"
                                        {{ old('tahapan', $inovasi->tahapan) == 'Inisiatif' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Inisiatif</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Uji Coba"
                                        {{ old('tahapan', $inovasi->tahapan) == 'Uji Coba' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Uji Coba</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Penerapan"
                                        {{ old('tahapan', $inovasi->tahapan) == 'Penerapan' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Penerapan</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="inisiator"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nama
                                Inisiator</label>
                            <input id="inisiator" name="inisiator" type="text"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                required value="{{ old('inisiator', $inovasi->inisiator) }}">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Pilih Koordinat
                                (Gunakan Pencarian atau Klik Peta)</label>
                            <div id="map" style="height: 400px; width: 100%;" class="mt-1 z-0"></div>
                            <input type="hidden" name="latitude" id="latitude" required
                                value="{{ old('latitude', $inovasi->latitude) }}">
                            <input type="hidden" name="longitude" id="longitude" required
                                value="{{ old('longitude', $inovasi->longitude) }}">
                            <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Koordinat Terpilih: <span id="koordinat-terpilih">Belum ada</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Jenis
                                Inovasi</label>
                            <div class="mt-2 flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="jenis" value="Digital"
                                        {{ old('jenis', $inovasi->jenis) == 'Digital' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Digital</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="jenis" value="Non Digital"
                                        {{ old('jenis', $inovasi->jenis) == 'Non Digital' ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Non Digital</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="proposal"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">Upload Proposal Baru
                                (Opsional)</label>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">File saat ini: <a
                                    href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                                    class="text-indigo-500 hover:underline">Lihat Proposal</a></p>

                            <div x-data="{ fileName: '' }" class="mt-1 flex items-center">
                                <input type="file" name="proposal" id="proposal" x-ref="fileInput"
                                    class="hidden"
                                    @change="fileName = $event.target.files.length > 0 ? $event.target.files[0].name : ''">

                                <button type="button" @click="$refs.fileInput.click()"
                                    class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-sm font-medium text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600">
                                    Ganti File
                                </button>

                                <span x-text="fileName"
                                    class="ms-3 text-sm text-gray-500 dark:text-gray-400 truncate"></span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kosongkan jika tidak ingin
                                mengubah
                                proposal.</p>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit"
                                class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Update Data Inovasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        mapboxgl.accessToken = '{{ $mapboxToken }}';

        const map = new mapboxgl.Map({
            container: 'map',
            style: 'mapbox://styles/mapbox/streets-v12',
            // PETA DI-CENTER KE LOKASI TERSIMPAN
            center: [{{ $inovasi->longitude }}, {{ $inovasi->latitude }}],
            zoom: 12
        });

        const marker = new mapboxgl.Marker({
            draggable: true
        });
        const latInput = document.getElementById('latitude');
        const lonInput = document.getElementById('longitude');
        const koordinatDisplay = document.getElementById('koordinat-terpilih');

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

        // ---- BAGIAN YANG PERLU DIPERBAIKI ADA DI SINI ----

        // 1. Inisialisasi Geocoder (Fitur Pencarian)
        const geocoder = new MapboxGeocoder({
            accessToken: mapboxgl.accessToken,
            mapboxgl: mapboxgl,
            marker: false // Kita kelola marker sendiri
        });

        // 2. Tambahkan SEMUA kontrol ke peta
        map.addControl(geocoder); // <-- Baris ini PENTING untuk menampilkan kotak search
        map.addControl(new mapboxgl.NavigationControl());

        // ------------------------------------------------

        // 3. Tampilkan marker awal setelah halaman siap
        document.addEventListener('DOMContentLoaded', function() {
            const initialLng = {{ $inovasi->longitude }};
            const initialLat = {{ $inovasi->latitude }};
            updateMarkerPosition({
                lng: initialLng,
                lat: initialLat
            });
        });


        // ---- Event Listeners ----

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
