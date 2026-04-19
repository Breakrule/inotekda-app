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
                <div class="mb-6 bg-emerald-50 border border-emerald-200 dark:bg-emerald-900/30 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 px-6 py-4 rounded-xl flex items-center shadow-sm" role="alert">
                    <svg class="w-6 h-6 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-medium text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 dark:from-indigo-600 dark:to-purple-700 shadow-lg sm:rounded-2xl overflow-hidden relative">
                <!-- Decorative background elements -->
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-20 h-20 bg-white opacity-10 rounded-full blur-lg"></div>
                
                <div class="p-8 text-center relative z-10">
                    <h3 class="text-xl font-medium text-white tracking-wide">Total Nilai Keterisian Data Dukung</h3>
                    <div class="mt-4 flex items-center justify-center">
                        <span class="text-6xl font-extrabold text-white drop-shadow-md">{{ $totalScore }}</span>
                        <span class="ml-2 mt-4 text-indigo-100 font-medium">/ 100</span>
                    </div>
                    @if ($scoringMode === 'category')
                        <p class="mt-2 text-indigo-200 text-xs font-medium">Mode: Scoring per Kategori</p>
                    @else
                        <p class="mt-2 text-indigo-200 text-xs font-medium">Mode: Custom Scoring</p>
                    @endif
                </div>
            </div>

            <div class="bg-transparent">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    @foreach ($documentTypes as $docType)
                        <div class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow duration-300 rounded-2xl p-6 flex flex-col relative overflow-hidden group">
                            
                            <!-- Header Area -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center space-x-3">
                                    <!-- Icon based on type -->
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 dark:bg-slate-700 flex items-center justify-center text-indigo-500 dark:text-indigo-400">
                                        @if ($docType->upload_type === 'video')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        @elseif($docType->upload_type === 'image')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 dark:text-white leading-tight pr-8 shadow-sm truncate" title="{{ $docType->name }}">
                                            {{ $docType->name }}
                                        </h4>
                                        <div class="flex items-center mt-1 space-x-2">
                                            @if ($scoringMode === 'category' && isset($selectedCategories[$docType->slug]) && $selectedCategories[$docType->slug])
                                                @php
                                                    $selectedCatId = $selectedCategories[$docType->slug];
                                                    $catScore = $docType->getScoreForCategory($selectedCatId);
                                                @endphp
                                                <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 dark:text-indigo-400 px-2 py-0.5 rounded-md border border-indigo-100 dark:border-indigo-800">
                                                    {{ $catScore }} Poin
                                                </span>
                                            @else
                                                <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 dark:text-indigo-400 px-2 py-0.5 rounded-md border border-indigo-100 dark:border-indigo-800">
                                                    {{ $docType->score }} Poin
                                                </span>
                                            @endif
                                            @if ($docType->is_mandatory)
                                                <span class="text-xs font-bold text-rose-600 bg-rose-50 dark:bg-rose-900/30 dark:text-rose-400 px-2 py-0.5 rounded-md border border-rose-100 dark:border-rose-800 tracking-wide uppercase">
                                                    Wajib
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Dropdown (Category Mode) -->
                            @if ($scoringMode === 'category' && $docType->categories->where('is_active', true)->isNotEmpty())
                                <div class="mb-4">
                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5 block">Kategori Dokumen</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <select wire:model.live="selectedCategories.{{ $docType->slug }}"
                                            class="flex-1 min-w-0 rounded-lg text-sm border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($docType->categories->where('is_active', true) as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->score }} Poin)</option>
                                            @endforeach
                                        </select>
                                        @if (isset($uploadedDocuments[$docType->slug]) && isset($selectedCategories[$docType->slug]) && $selectedCategories[$docType->slug])
                                            @if (($uploadedDocuments[$docType->slug]->document_category_id ?? null) != ($selectedCategories[$docType->slug] ?? null))
                                                <button wire:click="updateCategory('{{ $docType->slug }}')"
                                                    class="px-3 py-2 bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 text-xs font-semibold rounded-lg hover:bg-amber-100 dark:hover:bg-amber-900/40 transition-colors border border-amber-200 dark:border-amber-800/40 whitespace-nowrap">
                                                    Update
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                    @error('selectedCategories.' . $docType->slug) <span class="text-xs font-medium text-red-500 mt-1">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <!-- Requirements Notice -->
                            <div class="mb-4">
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">
                                    Sesuai Format: 
                                    <span class="text-gray-700 dark:text-gray-300">
                                        @if ($docType->upload_type === 'video')
                                            Tautan Video Valid
                                        @elseif($docType->upload_type === 'image')
                                            .jpg, .png
                                        @elseif($docType->upload_type === 'document')
                                            .pdf, .doc, .docx
                                        @elseif($docType->upload_type === 'file')
                                            .pdf, .doc, .docx, .jpg, .png
                                        @endif
                                    </span>
                                    @if ($docType->upload_type !== 'video' && $docType->size_limit_kb)
                                        <span class="ml-1 px-1.5 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-gray-600 dark:text-gray-300">Max {{ $docType->size_limit_kb }} KB</span>
                                    @endif
                                </p>
                            </div>

                            <!-- Status Area (Uploaded Document or Empty State) -->
                            <div class="flex-grow flex flex-col justify-end">
                                <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl p-4 border border-gray-100 dark:border-slate-700/50 mb-4 h-full flex flex-col justify-center">
                                    @if (isset($uploadedDocuments[$docType->slug]))
                                        <div class="flex items-start">
                                            <div class="w-8 h-8 rounded bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center mr-3 mt-0.5 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="text-xs font-semibold text-green-700 dark:text-green-400 uppercase tracking-wider mb-1">Sudah Diunggah</p>
                                                @if ($docType->upload_type === 'video')
                                                    <a href="{{ $uploadedDocuments[$docType->slug]->file_path }}" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 truncate block transition-colors group-hover:underline">
                                                        {{ Str::limit($uploadedDocuments[$docType->slug]->file_path, 40) }}
                                                    </a>
                                                @else
                                                    <a href="{{ Storage::url($uploadedDocuments[$docType->slug]->file_path) }}" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 truncate block transition-colors group-hover:underline">
                                                        {{ $uploadedDocuments[$docType->slug]->document_name }}
                                                    </a>
                                                @endif
                                                @if ($uploadedDocuments[$docType->slug]->category)
                                                    <span class="inline-flex items-center mt-1 text-xs text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20 px-2 py-0.5 rounded-md max-w-full">
                                                        <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                                        <span class="truncate">{{ $uploadedDocuments[$docType->slug]->category->name }}</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-center h-full opacity-60">
                                            <div class="text-center">
                                                <svg class="w-6 h-6 mx-auto text-amber-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                <p class="text-xs font-semibold text-amber-600 dark:text-amber-500 uppercase tracking-widest">Belum Tersedia</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Action Forms -->
                                <div class="relative">
                                    @if ($docType->upload_type === 'video')
                                        <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')" class="flex flex-col space-y-2">
                                            <div class="flex space-x-2">
                                                <x-text-input wire:model="video_links.{{ $docType->slug }}" type="url" placeholder="https://youtube.com/..." class="text-sm w-full focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required />
                                                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                                    Simpan
                                                </button>
                                            </div>
                                            @error('video_links.' . $docType->slug) <span class="text-xs font-medium text-red-500 mt-1">{{ $message }}</span> @enderror
                                        </form>
                                    @else
                                        <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')" class="flex flex-col space-y-2">
                                            <div class="flex items-center border border-gray-300 dark:border-slate-600 rounded-md shadow-sm overflow-hidden bg-white dark:bg-slate-800 transition-colors focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-indigo-500">
                                                <input wire:model="document.{{ $docType->slug }}" type="file" id="document-{{ $docType->id }}" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900/30 dark:file:text-indigo-400 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800/50 cursor-pointer" required>
                                                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-colors flex-shrink-0">
                                                    Unggah
                                                </button>
                                            </div>
                                            @error('document.' . $docType->slug) <span class="text-xs font-medium text-red-500 mt-1">{{ $message }}</span> @enderror
                                        </form>
                                    @endif
                                </div>
                                
                                <!-- Delete Action (Absolute positioning in top right) -->
                                @if (isset($uploadedDocuments[$docType->slug]))
                                    <button wire:click="deleteDocument({{ $uploadedDocuments[$docType->slug]->id }})" wire:confirm="Anda yakin ingin menghapus dokumen ini?" class="absolute top-4 right-4 p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-full transition-colors focus:outline-none" title="Hapus Dokumen">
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
