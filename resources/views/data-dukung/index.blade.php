<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kelola Data Dukung untuk: {{ $inovasi->nama_inovasi }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <ul class="space-y-4">
                        @foreach ($documentTypes as $type => $details)
                            <li
                                class="p-4 border rounded-lg dark:border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex-grow mb-4 md:mb-0">
                                    <span
                                        class="font-semibold text-gray-800 dark:text-gray-200">{{ $details['name'] }}</span>
                                    @if ($details['mandatory'])
                                        <span class="ml-2 text-xs font-bold text-red-500">(WAJIB)</span>
                                    @endif

                                    @if (isset($uploadedDocuments[$type]))
                                        <p class="text-xs text-green-600 dark:text-green-400 mt-1">Sudah Diunggah:
                                            <a href="{{ Storage::url($uploadedDocuments[$type]->file_path) }}"
                                                target="_blank"
                                                class="hover:underline font-medium">{{ $uploadedDocuments[$type]->document_name }}</a>
                                        </p>
                                    @else
                                        <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">Belum Diunggah</p>
                                    @endif
                                </div>

                                <div class="flex-shrink-0 flex items-center space-x-2">
                                    @if (isset($uploadedDocuments[$type]))
                                        <form action="{{ route('data-dukung.destroy', $uploadedDocuments[$type]) }}"
                                            method="POST" onsubmit="return confirm('Anda yakin?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 hover:underline text-xs">Hapus</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('data-dukung.store', $inovasi) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="type" value="{{ $type }}">
                                        <input type="file" name="document"
                                            class="text-xs text-gray-600 dark:text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-900 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-100"
                                            onchange="this.form.submit()">
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
