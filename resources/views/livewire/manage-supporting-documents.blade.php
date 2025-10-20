<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session()->has('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg">
                <div class="p-6 text-center">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Total Nilai Keterisian Data Dukung
                    </h3>
                    <p class="mt-2 text-5xl font-bold text-indigo-600 dark:text-indigo-400">{{ $totalScore }}</Ganti>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <ul class="space-y-4">
                        @foreach ($documentTypes as $docType)
                            <li
                                class="p-4 border rounded-lg dark:border-slate-700 flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex-grow mb-4 md:mb-0">
                                    <div class="flex items-center">
                                        <span
                                            class="font-semibold text-gray-800 dark:text-gray-200">{{ $docType->name }}</span>
                                        <span class="font-normal text-gray-500 ml-2">({{ $docType->score }} Poin)</span>
                                        @if ($docType->is_mandatory)
                                            <span class="ml-2 text-xs font-bold text-red-500">(WAJIB)</span>
                                        @endif
                                    </div>
                                    <div class="mt-1">
                                        <span
                                            class="inline-block bg-slate-200 dark:bg-slate-700 rounded-full px-3 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                            Tipe: {{ Str::ucfirst($docType->upload_type) }}
                                            @if ($docType->upload_type !== 'video' && $docType->size_limit_kb)
                                                (Maks: {{ $docType->size_limit_kb }}KB)
                                            @endif
                                        </span>
                                    </div>

                                </div>

                                <div class="flex-shrink-0 flex flex-col items-start md:items-end space-y-2">
                                    <div class="flex items-center space-x-2">
                                        @if (isset($uploadedDocuments[$docType->slug]))
                                            <button
                                                wire:click="deleteDocument({{ $uploadedDocuments[$docType->slug]->id }})"
                                                wire:confirm="Anda yakin ingin menghapus dokumen ini?"
                                                class="text-red-500 hover:underline text-xs font-semibold">Hapus</button>
                                        @endif

                                        @if ($docType->upload_type === 'video')
                                            <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')"
                                                class="flex items-center space-x-2">
                                                <x-text-input wire:model="video_links.{{ $docType->slug }}"
                                                    type="url" placeholder="https://youtube.com/..."
                                                    class="text-xs" />
                                                <x-primary-button type="submit"
                                                    class="text-xs">Simpan</x-primary-button>
                                            </form>
                                        @else
                                            <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')"
                                                class="flex items-center space-x-2">
                                                <input wire:model="document.{{ $docType->slug }}" type="file"
                                                    id="document-{{ $docType->id }}"
                                                    class="text-xs text-gray-600 dark:text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-900 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-100">
                                                <x-primary-button type="submit"
                                                    class="text-xs">Unggah</x-primary-button>
                                            </form>
                                        @endif
                                    </div>

                                    @if ($docType->upload_type === 'video')
                                        @error('video_links.' . $docType->slug)
                                            <span class="text-xs text-red-500">{{ $message }}</span>
                                        @enderror
                                    @else
                                        @error('document.' . $docType->slug)
                                            <span class="text-xs text-red-500">{{ $message }}</span>
                                        @enderror
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @include('partials.revision-notes')

        </div>
    </div>
</div>
