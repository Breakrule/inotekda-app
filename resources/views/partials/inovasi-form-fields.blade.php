<div class="mb-4">
    <x-input-label for="nama_inovasi" value="Nama Inovasi" />
    <x-text-input id="nama_inovasi" name="nama_inovasi" type="text" class="mt-1 block w-full" :value="old('nama_inovasi', @$inovasi->nama_inovasi)"
        required />
    <x-input-error :messages="$errors->get('nama_inovasi')" class="mt-2" />
</div>
