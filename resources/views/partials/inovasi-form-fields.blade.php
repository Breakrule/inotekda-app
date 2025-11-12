<div class="mb-4">
    <x-input-label for="nama_inovasi" value="Nama Inovasi" />
    <x-text-input id="nama_inovasi" name="nama_inovasi" type="text" class="block w-full mt-1" :value="old('nama_inovasi', @$inovasi->nama_inovasi)"
        required />
    <x-input-error :messages="$errors->get('nama_inovasi')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="deskripsi" value="Deskripsi Singkat Inovasi" />
    <textarea id="deskripsi" name="deskripsi" rows="4"
        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi', @$inovasi->deskripsi) }}</textarea>
    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
</div>

<div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-2">
    <div>
        <x-input-label for="waktu_penerapan" value="Waktu Penerapan (Opsional)" />
        <x-text-input id="waktu_penerapan" name="waktu_penerapan" type="date" class="block w-full mt-1"
            :value="old(
                'waktu_penerapan',
                @$inovasi->waktu_penerapan ? \Carbon\Carbon::parse(@$inovasi->waktu_penerapan)->format('Y-m-d') : '',
            )" />
        <x-input-error :messages="$errors->get('waktu_penerapan')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="waktu_pengembangan" value="Waktu Pengembangan (Opsional)" />
        <x-text-input id="waktu_pengembangan" name="waktu_pengembangan" type="date" class="block w-full mt-1"
            :value="old(
                'waktu_pengembangan',
                @$inovasi->waktu_pengembangan
                    ? \Carbon\Carbon::parse(@$inovasi->waktu_pengembangan)->format('Y-m-d')
                    : '',
            )" />
        <x-input-error :messages="$errors->get('waktu_pengembangan')" class="mt-2" />
    </div>
</div>

<div class="mb-4">
    <x-input-label value="Tahapan Inovasi" />
    <div class="flex flex-wrap gap-4 mt-2">
        <label class="inline-flex items-center"><input type="radio"
                class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500" name="tahapan"
                value="Inisiatif"
                {{ old('tahapan', @$inovasi->tahapan ?: 'Inisiatif') == 'Inisiatif' ? 'checked' : '' }}><span
                class="text-sm text-gray-600 ms-2 dark:text-gray-400">Inisiatif</span></label>
        <label class="inline-flex items-center"><input type="radio"
                class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500" name="tahapan"
                value="Uji Coba" {{ old('tahapan', @$inovasi->tahapan) == 'Uji Coba' ? 'checked' : '' }}><span
                class="text-sm text-gray-600 ms-2 dark:text-gray-400">Uji Coba</span></label>
        <label class="inline-flex items-center"><input type="radio"
                class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500" name="tahapan"
                value="Penerapan" {{ old('tahapan', @$inovasi->tahapan) == 'Penerapan' ? 'checked' : '' }}><span
                class="text-sm text-gray-600 ms-2 dark:text-gray-400">Penerapan</span></label>
    </div>
    <x-input-error :messages="$errors->get('tahapan')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="inisiator" value="Nama Inisiator" />
    <x-text-input id="inisiator" name="inisiator" type="text" class="block w-full mt-1" :value="old('inisiator', @$inovasi->inisiator)" required />
    <x-input-error :messages="$errors->get('inisiator')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label value="Pilih Koordinat (Gunakan Pencarian atau Klik Peta)" />
    <x-text-input id="pac-input" type="text" placeholder="Ketik nama jalan, gedung, atau lokasi..."
        class="block w-full mt-1" />
    <div id="map" class="mt-2 rounded-lg" style="height: 400px; width: 100%;"></div>
    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', @$inovasi->latitude) }}">
    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', @$inovasi->longitude) }}">
    <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
        Koordinat Terpilih: <span id="koordinat-terpilih">Memuat...</span>
    </div>
</div>

<div x-data="{ jenis: '{{ old('jenis', @$inovasi->jenis ?: 'Digital') }}' }" class="space-y-4">
    <div class="mb-4">
        <x-input-label value="Jenis Inovasi" />
        <div class="flex flex-wrap gap-4 mt-2">
            <label class="inline-flex items-center">
                <input type="radio" x-model="jenis"
                    class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500" name="jenis"
                    value="Digital">
                <span class="text-sm text-gray-600 ms-2 dark:text-gray-400">Digital</span>
            </label>
            <label class="inline-flex items-center">
                <input type="radio" x-model="jenis"
                    class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500" name="jenis"
                    value="Non Digital">
                <span class="text-sm text-gray-600 ms-2 dark:text-gray-400">Non Digital</span>
            </label>
        </div>
        <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
    </div>

    <div class="mb-4" x-show="jenis === 'Digital'" x-transition>
        <x-input-label for="link_aplikasi" value="Link Aplikasi (Opsional)" />
        <x-text-input id="link_aplikasi" name="link_aplikasi" type="url" class="block w-full mt-1"
            :value="old('link_aplikasi', @$inovasi->link_aplikasi)" placeholder="https://..." />
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Masukkan URL lengkap (diawali https://) jika inovasi
            ini berupa aplikasi web/mobile.</p>
        <x-input-error :messages="$errors->get('link_aplikasi')" class="mt-2" />
    </div>
</div>

<div class="mb-4">
    @if (isset($inovasi))
        <x-input-label for="proposal" value="Upload Proposal Baru (Opsional, Maks. 5MB)" />
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">File saat ini: <a
                href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                class="text-indigo-500 hover:underline">Lihat Proposal</a></p>
        <x-text-input type="file" name="proposal" id="proposal" class="block w-full mt-1" />
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Kosongkan jika tidak ingin mengubah proposal.</p>
    @else
        <x-input-label for="proposal" value="Upload Proposal (PDF/DOC/DOCX, Maks. 5MB)" />
        <x-text-input type="file" name="proposal" id="proposal" class="block w-full mt-1" required />
    @endif
    <x-input-error :messages="$errors->get('proposal')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="cover_image" value="Gambar Sampul (Opsional, Maks. 2MB)" />
    @isset($inovasi)
        @if ($inovasi->cover_thumbnail_path)
            <img src="{{ Storage::url($inovasi->cover_thumbnail_path) }}" alt="Cover saat ini"
                class="w-48 h-auto mt-2 rounded-md">
        @elseif ($inovasi->cover_image_path)
            <img src="{{ Storage::url($inovasi->cover_image_path) }}" alt="Cover saat ini"
                class="w-48 h-auto mt-2 rounded-md">
        @endif
    @endisset
    <x-text-input id="cover_image" name="cover_image" type="file" class="block w-full mt-2" />
    <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
</div>

@if (auth()->user()->isSuperAdmin())
    <div class="mb-4">
        <label for="is_featured" class="inline-flex items-center">
            <input id="is_featured" type="checkbox" name="is_featured" value="1"
                @if (isset($inovasi)) @checked(old('is_featured', $inovasi->is_featured)) @else @checked(old('is_featured', false)) @endif
                class="text-indigo-600 border-gray-300 rounded shadow-sm dark:bg-gray-900 dark:border-gray-700 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
            <span class="text-sm text-gray-600 ms-2 dark:text-gray-400">Tandai sebagai Inovasi Unggulan</span>
        </label>
    </div>
@endif
