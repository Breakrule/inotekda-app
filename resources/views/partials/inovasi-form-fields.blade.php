<div class="mb-4">
    <x-input-label for="nama_inovasi" value="Nama Inovasi" />
    <x-text-input id="nama_inovasi" name="nama_inovasi" type="text" class="mt-1 block w-full" :value="old('nama_inovasi', @$inovasi->nama_inovasi)"
        required />
    <x-input-error :messages="$errors->get('nama_inovasi')" class="mt-2" />
</div>
<div class="mb-4">
    <x-input-label for="deskripsi" value="Deskripsi Singkat Inovasi" />
    <textarea id="deskripsi" name="deskripsi" rows="4"
        class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi', @$inovasi->deskripsi) }}</textarea>
    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
</div>
<div class="mb-4">
    <x-input-label value="Tahapan Inovasi" />
    <div class="mt-2 flex flex-wrap gap-4">
        <label class="inline-flex items-center"><input type="radio"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="tahapan"
                value="Inisiatif"
                {{ old('tahapan', @$inovasi->tahapan ?: 'Inisiatif') == 'Inisiatif' ? 'checked' : '' }}><span
                class="ms-2 text-sm text-gray-600 dark:text-gray-400">Inisiatif</span></label>
        <label class="inline-flex items-center"><input type="radio"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="tahapan"
                value="Uji Coba" {{ old('tahapan', @$inovasi->tahapan) == 'Uji Coba' ? 'checked' : '' }}><span
                class="ms-2 text-sm text-gray-600 dark:text-gray-400">Uji Coba</span></label>
        <label class="inline-flex items-center"><input type="radio"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="tahapan"
                value="Penerapan" {{ old('tahapan', @$inovasi->tahapan) == 'Penerapan' ? 'checked' : '' }}><span
                class="ms-2 text-sm text-gray-600 dark:text-gray-400">Penerapan</span></label>
    </div>
    <x-input-error :messages="$errors->get('tahapan')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="inisiator" value="Nama Inisiator" />
    <x-text-input id="inisiator" name="inisiator" type="text" class="mt-1 block w-full" :value="old('inisiator', @$inovasi->inisiator)" required />
    <x-input-error :messages="$errors->get('inisiator')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label value="Pilih Koordinat (Gunakan Pencarian atau Klik Peta)" />
    <x-text-input id="pac-input" type="text" placeholder="Ketik nama jalan, gedung, atau lokasi..."
        class="mt-1 block w-full" />
    <div id="map" class="mt-2 rounded-lg" style="height: 400px; width: 100%;"></div>
    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', @$inovasi->latitude) }}">
    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', @$inovasi->longitude) }}">
    <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
        Koordinat Terpilih: <span id="koordinat-terpilih">Memuat...</span>
    </div>
</div>

<div class="mb-4">
    <x-input-label value="Jenis Inovasi" />
    <div class="mt-2 flex flex-wrap gap-4">
        <label class="inline-flex items-center"><input type="radio"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="jenis"
                value="Digital" {{ old('jenis', @$inovasi->jenis ?: 'Digital') == 'Digital' ? 'checked' : '' }}><span
                class="ms-2 text-sm text-gray-600 dark:text-gray-400">Digital</span></label>
        <label class="inline-flex items-center"><input type="radio"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="jenis"
                value="Non Digital" {{ old('jenis', @$inovasi->jenis) == 'Non Digital' ? 'checked' : '' }}><span
                class="ms-2 text-sm text-gray-600 dark:text-gray-400">Non Digital</span></label>
    </div>
    <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
</div>

<div class="mb-4">
    @if (isset($inovasi))
        <x-input-label for="proposal" value="Upload Proposal Baru (Opsional)" />
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">File saat ini: <a
                href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                class="text-indigo-500 hover:underline">Lihat Proposal</a></p>
        <x-text-input type="file" name="proposal" id="proposal" class="block mt-1 w-full" />
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah proposal.</p>
    @else
        <x-input-label for="proposal" value="Upload Proposal (PDF/DOC/DOCX, Maks. 5MB)" />
        <x-text-input type="file" name="proposal" id="proposal" class="block mt-1 w-full" required />
    @endif
    <x-input-error :messages="$errors->get('proposal')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="cover_image" value="Gambar Sampul (Opsional, Maks. 500KB)" />
    @isset($inovasi)
        @if ($inovasi->cover_thumbnail_path)
            <img src="{{ Storage::url($inovasi->cover_thumbnail_path) }}" alt="Cover saat ini" ...>
        @elseif ($inovasi->cover_image_path)
            <img src="{{ Storage::url($inovasi->cover_image_path) }}" alt="Cover saat ini" ...>
        @endif
    @endisset
    <x-text-input id="cover_image" name="cover_image" type="file" class="mt-2 block w-full" />
    <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
</div>

@if (auth()->user()->isSuperAdmin())
    <div class="mb-4">
        <label for="is_featured" class="inline-flex items-center">
            <input id="is_featured" type="checkbox" name="is_featured" value="1"
                @if (isset($inovasi)) @checked(old('is_featured', $inovasi->is_featured)) @else @checked(old('is_featured', false)) @endif
                class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
            <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Tandai sebagai Inovasi Unggulan</span>
        </label>
    </div>
@endif

@push('scripts')
    @include('partials.google-maps-script-create')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initMap"
        async defer></script>
@endpush
