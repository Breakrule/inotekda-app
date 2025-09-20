<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kelola Data Dukung untuk: {{ $inovasi->nama_inovasi }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- (BARU) Kartu Total Nilai -->
            <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg">
                <div class="p-6 text-center">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Total Nilai Keterisian Data Dukung</h3>
                    <p class="mt-2 text-5xl font-bold text-indigo-600 dark:text-indigo-400">{{ $totalScore }}</p>
                </div>
            </div>
            <!-- Kartu Checklist Dokumen -->
            <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <ul class="space-y-4">
                        @foreach ($documentTypes as $docType)
                            <li class="p-4 border rounded-lg dark:border-slate-700 flex flex-col md:flex-row md:items-center md:justify-between">
                                <!-- Informasi Dokumen -->
                                <div class="flex-grow mb-4 md:mb-0">
                                    <span class="font-semibold text-gray-800 dark:text-gray-200">
                                        {{ $docType->name }}
                                        <span class="font-normal text-gray-500">({{ $docType->score }} Poin)</span>
                                    </span>
                                    @if ($docType->is_mandatory)
                                        <span class="ml-2 text-xs font-bold text-red-500">(WAJIB)</span>
                                    @endif
                                    
                                    {{-- (DIUBAH) Menggunakan slug sebagai kunci --}}
                                    @if(isset($uploadedDocuments[$docType->slug]))
                                        <p class="text-xs text-green-600 dark:text-green-400 mt-1">Sudah Diunggah: 
                                            <a href="{{ Storage::url($uploadedDocuments[$docType->slug]->file_path) }}" target="_blank" class="hover:underline font-medium">{{ $uploadedDocuments[$docType->slug]->document_name }}</a>
                                        </p>
                                    @else
                                        <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">Belum Diunggah</p>
                                    @endif
                                </div>
                                
                                <!-- Form Aksi -->
                                <div class="flex-shrink-0 flex items-center space-x-2">
                                    @if(isset($uploadedDocuments[$docType->slug]))
                                        <!-- Form Hapus -->
                                        <form action="{{ route('data-dukung.destroy', $uploadedDocuments[$docType->slug]) }}" method="POST" onsubmit="return confirm('Anda yakin?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline text-xs">Hapus</button>
                                        </form>
                                    @endif
                                    <!-- Form Upload -->
                                    <form action="{{ route('data-dukung.store', $inovasi) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        {{-- (DIUBAH) Mengirim slug sebagai tipe --}}
                                        <input type="hidden" name="type" value="{{ $docType->slug }}">
                                        <input type="file" name="document" class="text-xs text-gray-600 dark:text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-900 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-100" onchange="this.form.submit()">
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Kartu Catatan Revisi -->
            <div class="p-4 sm:p-8 bg-white dark:bg-slate-800 shadow sm:rounded-lg">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Catatan Revisi</h2>
                
                @can('approve', $inovasi)
                <form method="post" action="{{ route('notes.store', $inovasi) }}" class="mb-6">
                    @csrf
                    <x-input-label for="content" value="Tambah Catatan Baru" class="sr-only" />
                    <textarea name="content" id="content" rows="3" class="w-full border-gray-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" placeholder="Tulis catatan atau arahan revisi di sini..."></textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('content')" />
                    <x-primary-button class="mt-2">Simpan Catatan</x-primary-button>
                </form>
                @endcan

                <div class="space-y-4">
                    @forelse ($inovasi->revisionNotes as $note)
                        <div class="p-3 border-l-4 @if($note->user->isSuperAdmin()) border-indigo-500 bg-slate-50 dark:bg-slate-900 @else border-gray-300 @endif rounded-r-lg">
                            <p class="text-sm text-gray-800 dark:text-gray-200">{{ $note->content }}</p>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-2 flex justify-between items-center">
                                <span>Oleh: <strong>{{ $note->user->name }}</strong> - {{ $note->created_at->diffForHumans() }}</span>
                                @can('approve', $inovasi)
                                    <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Hapus catatan ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada catatan revisi.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

