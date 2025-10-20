<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kelola Data Dukung untuk: {{ $inovasi->nama_inovasi }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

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
                                            Tipe: {{ Str::ucfirst($docType->upload_type) }}
                                        </span>
                                    </div>

                                    @if (isset($uploadedDocuments[$docType->slug]))
                                        <p class="text-xs text-green-600 dark:text-green-400 mt-2">Sudah Diunggah:
                                            @if ($docType->upload_type === 'video')
                                                <a href="{{ $uploadedDocuments[$docType->slug]->file_path }}"
                                                    target="_blank"
                                                    class="hover:underline font-medium">{{ $uploadedDocuments[$docType->slug]->file_path }}</a>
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

                                <div class="flex-shrink-0 flex items-center space-x-2">
                                    @if (isset($uploadedDocuments[$docType->slug]))
                                        <form
                                            action="{{ route('data-dukung.destroy', $uploadedDocuments[$docType->slug]) }}"
                                            method="POST" onsubmit="return confirm('Anda yakin?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 hover:underline text-xs font-semibold">Hapus</button>
                                        </form>
                                    @endif

                                    @if ($docType->upload_type === 'video')
                                        <form action="{{ route('data-dukung.store', $inovasi) }}" method="POST"
                                            class="flex items-center space-x-2">
                                            @csrf
                                            <input type="hidden" name="type" value="{{ $docType->slug }}">
                                            <x-text-input type="url" name="document"
                                                placeholder="https://youtube.com/..." class="text-xs" required />
                                            <x-primary-button type="submit" class="text-xs">Simpan
                                                Link</x-primary-button>
                                        </form>
                                    @else
                                        <form action="{{ route('data-dukung.store', $inovasi) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="type" value="{{ $docType->slug }}">
                                            <input type="file" name="document"
                                                class="text-xs text-gray-600 dark:text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-900 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-100"
                                                onchange="this.form.submit()">
                                        </form>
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
</x-app-layout>
