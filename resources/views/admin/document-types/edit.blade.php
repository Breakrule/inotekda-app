<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Tipe Dokumen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <form method="POST" action="{{ route('admin.document-types.update', $documentType) }}"
                        x-data="{ uploadType: '{{ old('upload_type', $documentType->upload_type) }}' }">
                        @csrf
                        @method('PATCH')
                        <div>
                            <x-input-label for="name" value="Nama Dokumen" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                                :value="old('name', $documentType->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="score" value="Nilai" />
                            <x-text-input id="score" class="block mt-1 w-full" type="number" name="score"
                                :value="old('score', $documentType->score)" min="0" required />
                            <x-input-error :messages="$errors->get('score')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="upload_type" value="Tipe Unggahan" />
                            <select name="upload_type" id="upload_type" x-model="uploadType"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="document">Dokumen (pdf, doc, docx)</option>
                                <option value="image">Gambar (jpg, png)</option>
                                <option value="video">Link Video (URL)</option>
                                <option value="file">File (Dokumen/Gambar)</option>
                            </select>
                        </div>

                        <div class="mt-4" x-show="uploadType !== 'video'" x-transition>
                            <x-input-label for="size_limit_kb" value="Batas Ukuran (dalam KB)" />
                            <x-text-input id="size_limit_kb" class="block mt-1 w-full" type="number"
                                name="size_limit_kb" :value="old('size_limit_kb', $documentType->size_limit_kb ?: 10240)" min="1" />
                            <p class="text-xs mt-1 text-gray-500 dark:text-gray-400">Contoh: 10240 untuk 10 MB, 5120 untuk 5 MB.
                            </p>
                            <x-input-error :messages="$errors->get('size_limit_kb')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <label for="is_mandatory" class="inline-flex items-center">
                                <input id="is_mandatory" type="checkbox" name="is_mandatory" value="1"
                                    @checked(old('is_mandatory', $documentType->is_mandatory))
                                    class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Jadikan Dokumen Wajib</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.document-types.index') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Batal</a>
                            <x-primary-button class="ms-4">Update</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
