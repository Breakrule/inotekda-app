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

                        <!-- Nama OPD -->
                        <div class="mb-4">
                            <x-input-label for="nama_opd" value="Nama OPD" />
                            @if (auth()->user()->isSuperAdmin())
                                <select id="nama_opd" name="nama_opd"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="" disabled>-- Pilih OPD --</option>
                                    @foreach ($opds as $opd)
                                        <option value="{{ $opd->name }}"
                                            {{ old('nama_opd', $inovasi->nama_opd) == $opd->name ? 'selected' : '' }}>
                                            {{ $opd->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" id="nama_opd" value="{{ auth()->user()->nama_opd }}"
                                    class="mt-1 block w-full rounded-md bg-gray-100 dark:bg-slate-900 border-gray-300 dark:border-slate-700"
                                    readonly>
                            @endif
                            <x-input-error :messages="$errors->get('nama_opd')" class="mt-2" />
                        </div>

                        <!-- Nama Inovasi -->
                        <div class="mb-4">
                            <x-input-label for="nama_inovasi" value="Nama Inovasi" />
                            <x-text-input id="nama_inovasi" name="nama_inovasi" type="text" class="mt-1 block w-full"
                                :value="old('nama_inovasi', $inovasi->nama_inovasi)" required />
                            <x-input-error :messages="$errors->get('nama_inovasi')" class="mt-2" />
                        </div>

                        <!-- Tahapan Inovasi -->
                        <div class="mb-4">
                            <x-input-label value="Tahapan Inovasi" />
                            <div class="mt-2 flex space-x-4">
                                <label class="inline-flex items-center"><input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Inisiatif"
                                        {{ old('tahapan', $inovasi->tahapan) == 'Inisiatif' ? 'checked' : '' }}><span
                                        class="ms-2 text-sm text-gray-600 dark:text-gray-400">Inisiatif</span></label>
                                <label class="inline-flex items-center"><input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Uji Coba"
                                        {{ old('tahapan', $inovasi->tahapan) == 'Uji Coba' ? 'checked' : '' }}><span
                                        class="ms-2 text-sm text-gray-600 dark:text-gray-400">Uji Coba</span></label>
                                <label class="inline-flex items-center"><input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="tahapan" value="Penerapan"
                                        {{ old('tahapan', $inovasi->tahapan) == 'Penerapan' ? 'checked' : '' }}><span
                                        class="ms-2 text-sm text-gray-600 dark:text-gray-400">Penerapan</span></label>
                            </div>
                            <x-input-error :messages="$errors->get('tahapan')" class="mt-2" />
                        </div>

                        <!-- Nama Inisiator -->
                        <div class="mb-4">
                            <x-input-label for="inisiator" value="Nama Inisiator" />
                            <x-text-input id="inisiator" name="inisiator" type="text" class="mt-1 block w-full"
                                :value="old('inisiator', $inovasi->inisiator)" required />
                            <x-input-error :messages="$errors->get('inisiator')" class="mt-2" />
                        </div>

                        <!-- Koordinat (Google Maps) -->
                        <div class="mb-4">
                            <x-input-label value="Pilih Koordinat (Gunakan Pencarian atau Klik Peta)" />

                            <!-- Input Pencarian -->
                            <x-text-input id="pac-input" type="text" placeholder="Cari Lokasi..."
                                class="mt-1 block w-full" />

                            <!-- Wadah Peta -->
                            <div id="map" class="mt-2 rounded-lg" style="height: 400px; width: 100%;"></div>

                            <input type="hidden" name="latitude" id="latitude"
                                value="{{ old('latitude', $inovasi->latitude) }}" required>
                            <input type="hidden" name="longitude" id="longitude"
                                value="{{ old('longitude', $inovasi->longitude) }}" required>
                            <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Koordinat Terpilih: <span id="koordinat-terpilih">Memuat...</span>
                            </div>
                        </div>

                        <!-- Jenis Inovasi -->
                        <div class="mb-4">
                            <x-input-label value="Jenis Inovasi" />
                            <div class="mt-2 flex space-x-4">
                                <label class="inline-flex items-center"><input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="jenis" value="Digital"
                                        {{ old('jenis', $inovasi->jenis) == 'Digital' ? 'checked' : '' }}><span
                                        class="ms-2 text-sm text-gray-600 dark:text-gray-400">Digital</span></label>
                                <label class="inline-flex items-center"><input type="radio"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        name="jenis" value="Non Digital"
                                        {{ old('jenis', $inovasi->jenis) == 'Non Digital' ? 'checked' : '' }}><span
                                        class="ms-2 text-sm text-gray-600 dark:text-gray-400">Non Digital</span></label>
                            </div>
                            <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
                        </div>

                        <!-- Upload Proposal -->
                        <div class="mb-4">
                            <x-input-label for="proposal" value="Upload Proposal Baru (Opsional)" />
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">File saat ini: <a
                                    href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                                    class="text-indigo-500 hover:underline">Lihat Proposal</a></p>
                            <x-text-input type="file" name="proposal" id="proposal" class="block mt-1 w-full" />
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kosongkan jika tidak ingin
                                mengubah proposal.</p>
                            <x-input-error :messages="$errors->get('proposal')" class="mt-2" />
                        </div>
                        <!-- (BARU) Input Gambar Sampul -->
                        <div class="mb-4">
                            <x-input-label for="cover_image" value="Gambar Sampul (Opsional)" />
                            @if ($inovasi->cover_image_path)
                                <img src="{{ Storage::url($inovasi->cover_image_path) }}" alt="Cover saat ini"
                                    class="mt-2 w-48 h-auto rounded-md">
                            @endif
                            <x-text-input id="cover_image" name="cover_image" type="file"
                                class="mt-2 block w-full" />
                            <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
                        </div>

                        <!-- (BARU) Toggle Unggulan (Hanya untuk Admin) -->
                        @if (auth()->user()->isSuperAdmin())
                            <div class="mb-4">
                                <label for="is_featured" class="inline-flex items-center">
                                    <input id="is_featured" type="checkbox" name="is_featured" value="1"
                                        @checked(old('is_featured', $inovasi->is_featured)) class="rounded ...">
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Tandai sebagai Inovasi
                                        Unggulan</span>
                                </label>
                            </div>
                        @endif
                        <!-- Tombol Aksi -->
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('dashboard') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Batal</a>
                            <x-primary-button class="ms-4">Update Inovasi</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function initMap() {
                const initialPosition = {
                    lat: {{ old('latitude', $inovasi->latitude) }},
                    lng: {{ old('longitude', $inovasi->longitude) }}
                };
                const map = new google.maps.Map(document.getElementById("map"), {
                    center: initialPosition,
                    zoom: 15,
                    mapTypeControl: false,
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
                    const lat = latLng.lat();
                    const lng = latLng.lng();
                    latInput.value = lat;
                    lonInput.value = lng;
                    koordinatDisplay.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                }

                // Panggil sekali di awal untuk mengisi nilai
                updateMarkerPosition(marker.getPosition());

                // Event Listeners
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
