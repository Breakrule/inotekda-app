<div x-data="{ 
    isUploading: false, 
    progress: 0,
    isDownloadingZip: false,
    checkFileSize(event, maxKb) {
        if (maxKb > 0 && event.target.files.length > 0) {
            const fileSizeKb = event.target.files[0].size / 1024;
            if (fileSizeKb > maxKb) {
                event.stopImmediatePropagation();
                event.preventDefault();
                event.target.value = ''; // Reset input
                Swal.fire({
                    title: 'Ukuran File Terlalu Besar!',
                    html: `Maksimal ukuran yang diperbolehkan adalah <b>${(maxKb/1024).toFixed(1)} MB</b>.<br><br>
                           <div class='text-left bg-slate-50 dark:bg-slate-800 p-4 rounded-lg border border-slate-200 dark:border-slate-700 mt-2'>
                               <p class='text-sm font-semibold mb-2 text-slate-700 dark:text-slate-300'>Rekomendasi Kompresi PDF:</p>
                               <ul class='space-y-1 text-sm'>
                                   <li><a href='https://www.ilovepdf.com/compress_pdf' target='_blank' class='text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium hover:underline'>&rarr; ILovePDF</a></li>
                                   <li><a href='https://smallpdf.com/compress-pdf' target='_blank' class='text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium hover:underline'>&rarr; SmallPDF</a></li>
                                   <li><a href='https://pdf.pi7.org/reduce-pdf-size' target='_blank' class='text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium hover:underline'>&rarr; Pi7</a></li>
                               </ul>
                           </div>`,
                    icon: 'warning',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#4f46e5'
                });
            }
        }
    },
    confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Dokumen ini akan dihapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.deleteDocument(id);
            }
        })
    }
}" @trigger-download.window="window.location.href = $event.detail.url">
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Data Dukung: {{ $inovasi->nama_inovasi }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Unggah dan kelola file penunjang penilaian inovasi daerah</p>
            </div>
            @if (auth()->user()?->isSuperAdmin())
                <div x-data="{ isDownloadingZip: false }">
                    <a href="{{ route('inovasi.download-zip', $inovasi) }}" 
                       x-on:click="isDownloadingZip = true; setTimeout(() => isDownloadingZip = false, 5000)"
                       class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-xs font-semibold rounded-xl shadow-sm hover:shadow-md transition-all">
                        <!-- Default Icon -->
                        <svg x-show="!isDownloadingZip" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <!-- Loading Spinner -->
                        <svg x-show="isDownloadingZip" x-cloak class="animate-spin h-4 w-4 mr-2 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="isDownloadingZip ? 'Memproses ZIP...' : 'Download Semua ZIP'"></span>
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Total Score Indicator -->
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 dark:from-indigo-600 dark:to-purple-700 shadow-lg sm:rounded-2xl overflow-hidden relative">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-20 h-20 bg-white opacity-10 rounded-full blur-lg"></div>
                
                <div class="p-8 text-center relative z-10">
                    <h3 class="text-xl font-medium text-white tracking-wide">Total Nilai Keterisian Data Dukung</h3>
                    <div class="mt-4 flex items-center justify-center">
                        <span class="text-6xl font-extrabold text-white drop-shadow-md">{{ $totalScore }}</span>
                        <span class="ml-2 mt-4 text-indigo-100 font-medium">/ 100</span>
                    </div>
                    <p class="mt-2 text-indigo-200 text-xs font-medium uppercase tracking-widest">
                        Mode: {{ $scoringMode === 'category' ? 'Scoring per Kategori' : 'Custom Scoring' }}
                    </p>
                </div>
            </div>

            <!-- Upload Progress Bar (Floating) -->
            <div x-show="isUploading" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="fixed top-20 inset-x-0 z-50 flex justify-center px-4 pointer-events-none">
                <div class="bg-white dark:bg-slate-800 rounded-full shadow-2xl border border-indigo-100 dark:border-slate-700 px-6 py-3 flex items-center space-x-4 max-w-md w-full">
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400">Sedang mengunggah...</span>
                            <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400" x-text="progress + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-indigo-600 h-1.5 rounded-full transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-transparent">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    @foreach ($documentTypes as $docType)
                        <div class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow duration-300 rounded-2xl p-6 flex flex-col relative overflow-hidden group">
                            
                            <!-- Header Area -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 dark:bg-slate-700 flex items-center justify-center text-indigo-500 dark:text-indigo-400">
                                        @if ($docType->upload_type === 'video')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        @elseif($docType->upload_type === 'image')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        @endif
                                    </div>
                                    <div class="overflow-hidden">
                                        <h4 class="font-bold text-gray-900 dark:text-white leading-tight truncate" title="{{ $docType->name }}">
                                            {{ $docType->name }}
                                        </h4>
                                        <div class="flex items-center mt-1 space-x-2">
                                            @php
                                                $displayScore = $docType->score;
                                                if ($scoringMode === 'category' && isset($selectedCategories[$docType->slug]) && $selectedCategories[$docType->slug]) {
                                                    $displayScore = $docType->getScoreForCategory($selectedCategories[$docType->slug]);
                                                }
                                            @endphp
                                            <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 dark:text-indigo-400 px-2 py-0.5 rounded-md border border-indigo-100 dark:border-indigo-800">
                                                {{ $displayScore }} Poin
                                            </span>
                                            @if ($docType->is_mandatory)
                                                <span class="text-xs font-bold text-rose-600 bg-rose-50 dark:bg-rose-900/30 dark:text-rose-400 px-2 py-0.5 rounded-md border border-rose-100 dark:border-rose-800 tracking-wide uppercase">
                                                    Wajib
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Selection -->
                            @if ($scoringMode === 'category' && $docType->categories->where('is_active', true)->isNotEmpty())
                                <div class="mb-4">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5 block">Kategori Dokumen</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <select wire:model.live="selectedCategories.{{ $docType->slug }}"
                                            class="flex-1 min-w-0 rounded-lg text-sm border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($docType->categories->where('is_active', true) as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->score }} Poin)</option>
                                            @endforeach
                                        </select>
                                        @if (isset($uploadedDocuments[$docType->slug]) && isset($selectedCategories[$docType->slug]) && $selectedCategories[$docType->slug])
                                            @if (($uploadedDocuments[$docType->slug]->document_category_id ?? null) != $selectedCategories[$docType->slug])
                                                <button wire:click="updateCategory('{{ $docType->slug }}')"
                                                    class="px-3 py-2 bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 text-xs font-semibold rounded-lg hover:bg-amber-100 dark:hover:bg-amber-900/40 transition-colors border border-amber-200 dark:border-amber-800/40 whitespace-nowrap">
                                                    Update Skor
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                    @error('selectedCategories.' . $docType->slug) <span class="text-xs font-medium text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <!-- Requirement Indicator -->
                            <div class="mb-4">
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium bg-gray-50 dark:bg-slate-900/30 px-3 py-2 rounded-lg border border-gray-100 dark:border-slate-700/30">
                                    Format: 
                                    <span class="text-gray-900 dark:text-gray-200 font-bold">
                                        @if ($docType->upload_type === 'video') Tautan Video @elseif($docType->upload_type === 'image') .JPG, .PNG @elseif($docType->upload_type === 'document') .PDF, .DOCX @else .PDF, .DOCX, .JPG @endif
                                    </span>
                                    @if ($docType->upload_type !== 'video')
                                        <span class="mx-1">|</span> Max <span class="text-gray-900 dark:text-gray-200 font-bold">{{ round(($docType->size_limit_kb ?: 10240)/1024, 1) }} MB</span>
                                    @endif
                                </p>
                            </div>

                            <!-- Uploaded State -->
                            <div class="flex-grow flex flex-col justify-end">
                                <div class="bg-indigo-50/30 dark:bg-slate-900/50 rounded-xl p-4 border border-indigo-100/50 dark:border-slate-700/50 mb-4">
                                    @if (isset($uploadedDocuments[$docType->slug]))
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center mr-3 mt-0.5 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="text-[10px] font-bold text-green-600 dark:text-green-400 uppercase tracking-widest mb-0.5">Sudah Diunggah</p>
                                                <a href="{{ $docType->upload_type === 'video' ? $uploadedDocuments[$docType->slug]->file_path : route('supporting-documents.download', $uploadedDocuments[$docType->slug]->id) }}" 
                                                   target="_blank" class="text-sm font-bold text-slate-800 dark:text-slate-100 hover:text-indigo-600 dark:hover:text-indigo-400 truncate block transition-colors underline decoration-dotted">
                                                    {{ $docType->upload_type === 'video' ? Str::limit($uploadedDocuments[$docType->slug]->file_path, 35) : $uploadedDocuments[$docType->slug]->document_name }}
                                                </a>
                                                @if ($uploadedDocuments[$docType->slug]->category)
                                                    <div class="mt-1 inline-flex items-center text-[10px] font-bold text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30 px-2 py-0.5 rounded border border-purple-100 dark:border-purple-800 max-w-full">
                                                        <span class="truncate">{{ $uploadedDocuments[$docType->slug]->category->name }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-2">
                                            <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Belum Ada Data</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Forms with loading states and progress -->
                                <div class="relative" 
                                     x-on:livewire-upload-start="isUploading = true"
                                     x-on:livewire-upload-finish="isUploading = false; progress = 0"
                                     x-on:livewire-upload-error="isUploading = false; progress = 0"
                                     x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    
                                    @if ($docType->upload_type === 'video')
                                        <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')" class="flex space-x-2">
                                            <x-text-input wire:model="video_links.{{ $docType->slug }}" type="url" placeholder="https://youtube.com/..." class="text-sm w-full shadow-sm" required />
                                            <button type="submit" wire:loading.attr="disabled" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg px-4 py-2 text-sm font-bold shadow-sm transition-all flex items-center">
                                                <span wire:loading.remove wire:target="uploadDocument('{{ $docType->slug }}')">Simpan</span>
                                                <svg wire:loading wire:target="uploadDocument('{{ $docType->slug }}')" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            </button>
                                        </form>
                                    @else
                                        <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')" class="flex flex-col space-y-2">
                                            <div class="flex items-center border border-gray-300 dark:border-slate-600 rounded-xl overflow-hidden bg-white dark:bg-slate-800 focus-within:ring-2 focus-within:ring-indigo-500 transition-all shadow-sm">
                                                <input wire:model="document.{{ $docType->slug }}" @change="checkFileSize($event, {{ $docType->size_limit_kb ?: 10240 }})" type="file" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 dark:file:bg-slate-700 dark:file:text-slate-300 cursor-pointer" required>
                                                <button type="submit" wire:loading.attr="disabled" 
                                                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 text-xs font-bold transition-colors flex items-center space-x-2">
                                                    <span wire:loading.remove wire:target="uploadDocument('{{ $docType->slug }}')">Unggah</span>
                                                    <svg wire:loading wire:target="uploadDocument('{{ $docType->slug }}')" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                    <span wire:loading wire:target="uploadDocument('{{ $docType->slug }}')">Proses...</span>
                                                </button>
                                            </div>
                                            @error('document.' . $docType->slug) <span class="text-[11px] font-bold text-red-500 uppercase tracking-wide">{{ $message }}</span> @enderror
                                        </form>
                                    @endif
                                </div>
                                
                                @if (isset($uploadedDocuments[$docType->slug]))
                                    <button @click="confirmDelete({{ $uploadedDocuments[$docType->slug]->id }})" 
                                            class="absolute top-4 right-4 p-2.5 text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-full transition-all focus:outline-none" 
                                            title="Hapus Dokumen">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                @endif
                                
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @include('partials.revision-notes')
        </div>
    </div>
</div>
