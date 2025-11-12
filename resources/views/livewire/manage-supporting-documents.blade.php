<div>
    <div x-data="{ show: false, title: '', message: '', showCompressButton: false }"
        @upload-failed.window="
            show = true;
            title = $event.detail.title;
            message = $event.detail.message;
            showCompressButton = $event.detail.showCompressButton;
        "
        x-show="show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>

        <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
            class="relative bg-white dark:bg-slate-800 rounded-lg shadow-xl p-6 w-full max-w-md">
            <h3 class="text-xl font-bold text-red-600 dark:text-red-400" x-text="title"></h3>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300" x-text="message"></p>

            <div class="mt-6 flex justify-end space-x-3">
                <a x-show="showCompressButton" href="https://www.ilovepdf.com/compress_pdf" target="_blank"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-500">
                    Kompres File (PDF)
                </a>
                <button @click="show = false" type="button"
                    class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm font-medium rounded-md hover:bg-gray-300 dark:hover:bg-gray-600">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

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
                    <p class="mt-2 text-5xl font-bold text-indigo-600 dark:text-indigo-400">{{ $totalScore }}</p>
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
                                            @if ($docType->upload_type === 'video')
                                                Tipe: Link Video
                                            @elseif($docType->upload_type === 'image')
                                                Tipe: Gambar (jpg, png)
                                            @elseif($docType->upload_type === 'document')
                                                Tipe: Dokumen (pdf, doc)
                                            @elseif($docType->upload_type === 'file')
                                                Tipe: File (doc, pdf, jpg, png)
                                            @endif

                                            @if ($docType->upload_type !== 'video' && $docType->size_limit_kb)
                                                (Maks: {{ $docType->size_limit_kb }}KB)
                                            @endif
                                        </span>
                                    </div>
                                    @if (isset($uploadedDocuments[$docType->slug]))
                                        <p class="text-xs text-green-600 dark:text-green-400 mt-2">Sudah Diunggah:
                                            @if ($docType->upload_type === 'video')
                                                <a href="{{ $uploadedDocuments[$docType->slug]->file_path }}"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="hover:underline font-medium">{{ Str::limit($uploadedDocuments[$docType->slug]->file_path, 30) }}</a>
                                            @else
                                                <a href="{{ Storage::url($uploadedDocuments[$docType->slug]->file_path) }}"
                                                    target="_blank"
                                                    class="hover:underline font-medium">{{ $uploadedDocuments[$docType->slug]->document_name }}</a>
                                            @endif
                                        </p>
                                    @else
                                        <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-2">Belum Diunggah</p>
                                    @endif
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
