<div x-data="{ 
    isUploading: false, 
    progress: 0,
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
        <div class="flex flex-col gap-4">
            {{-- Back Navigation --}}
            <div>
                <a href="{{ route('inovasi.edit', $inovasi) }}"
                   class="inline-flex items-center text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Detail Inovasi
                </a>
            </div>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                        Data Dukung: {{ $inovasi->nama_inovasi }}
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Unggah dan kelola file penunjang penilaian inovasi daerah</p>
                </div>
                @if (auth()->user()?->isSuperAdmin())
                    <div x-data="{ isDownloadingZip: false }">
                        <a href="{{ route('inovasi.download-zip', $inovasi) }}" 
                           x-on:click="isDownloadingZip = true; setTimeout(() => isDownloadingZip = false, 5000)"
                           class="inline-flex items-center px-5 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow-md transition-all gap-2">
                            <svg x-show="!isDownloadingZip" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            <svg x-show="isDownloadingZip" x-cloak class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="isDownloadingZip ? 'Memproses ZIP...' : 'Download Semua ZIP'"></span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Total Score + Completion Progress Indicator --}}
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 dark:from-indigo-600 dark:to-purple-700 shadow-lg sm:rounded-2xl overflow-hidden relative">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white opacity-10 rounded-full blur-xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-white opacity-10 rounded-full blur-lg"></div>
                
                <div class="p-8 relative z-10">
                    <div class="text-center">
                        <h3 class="text-xl font-semibold text-white tracking-wide">Total Nilai Keterisian Data Dukung</h3>
                        <div class="mt-4 flex items-center justify-center gap-2">
                            <span class="text-7xl font-extrabold text-white drop-shadow-md">{{ $totalScore }}</span>
                            <span class="mt-6 text-2xl text-indigo-100 font-semibold">/ 100</span>
                        </div>
                        @if (auth()->user()?->isSuperAdmin())
                            <p class="mt-3 text-indigo-200 text-sm font-medium uppercase tracking-widest">
                                Mode: {{ $scoringMode === 'category' ? 'Scoring per Kategori' : 'Custom Scoring' }}
                            </p>
                        @else
                            <p class="mt-3 text-indigo-200 text-sm font-medium">
                                Nilai dihitung berdasarkan kategori dokumen yang dipilih
                            </p>
                        @endif
                    </div>

                    {{-- Completion Progress --}}
                    <div class="mt-7 max-w-xl mx-auto">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-semibold text-indigo-100">
                                {{ $this->uploadedCount }}/{{ $this->totalDocumentTypes }} dokumen terunggah
                            </span>
                            <span class="text-sm font-bold text-white">{{ $this->completionPercent }}%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden">
                            <div class="bg-white h-3 rounded-full transition-all duration-500" style="width: {{ $this->completionPercent }}%"></div>
                        </div>
                        <p class="mt-2 text-sm text-indigo-200 text-center font-medium">
                            Dokumen wajib: <span class="font-bold text-white">{{ $this->mandatoryDone }}/{{ $this->mandatoryTotal }}</span> terpenuhi
                        </p>
                    </div>
                </div>
            </div>

            {{-- Floating Upload Progress Bar --}}
            <div x-show="isUploading" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="fixed top-20 inset-x-0 z-50 flex justify-center px-4 pointer-events-none">
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-indigo-100 dark:border-slate-700 px-6 py-4 flex items-center space-x-4 max-w-md w-full">
                    <div class="flex-1">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">Sedang mengunggah...</span>
                            <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400" x-text="progress + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-indigo-600 h-2.5 rounded-full transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filter Chips + Document Cards Grid --}}
            <div x-data="{ 
                filter: 'all',
                matchesFilter(status, isMandatory) {
                    if (this.filter === 'all') return true;
                    if (this.filter === 'incomplete') return status !== 'complete';
                    if (this.filter === 'mandatory') return isMandatory;
                    if (this.filter === 'complete') return status === 'complete';
                    return true;
                }
            }">
                {{-- Filter Bar --}}
                <div class="flex flex-wrap items-center gap-3 mb-7">
                    <span class="text-sm font-bold text-slate-600 dark:text-slate-300 mr-1">Filter:</span>
                    <template x-for="f in [
                        { key: 'all', label: 'Semua' },
                        { key: 'incomplete', label: 'Belum Lengkap' },
                        { key: 'mandatory', label: 'Wajib' },
                        { key: 'complete', label: 'Selesai' }
                    ]" :key="f.key">
                        <button @click="filter = f.key"
                                :class="filter === f.key
                                    ? 'bg-indigo-600 text-white border-indigo-600 shadow'
                                    : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-gray-200 dark:border-slate-700 hover:border-indigo-300 dark:hover:border-indigo-600'"
                                class="px-5 py-2.5 text-sm font-semibold rounded-full border transition-all"
                                x-text="f.label"></button>
                    </template>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
                    @foreach ($documentTypes as $docType)
                        @php
                            $isUploaded = isset($uploadedDocuments[$docType->slug]);
                            $needsCategory = $scoringMode === 'category'
                                && $docType->categories->where('is_active', true)->isNotEmpty();
                            $hasCategory = $isUploaded && !empty($uploadedDocuments[$docType->slug]->document_category_id);
                            $status = $isUploaded && (!$needsCategory || $hasCategory) ? 'complete'
                                    : ($isUploaded ? 'incomplete'
                                    : ($docType->is_mandatory ? 'missing-mandatory' : 'missing'));
                            $borderClass = match ($status) {
                                'complete' => 'border-l-emerald-500',
                                'incomplete' => 'border-l-amber-400',
                                'missing-mandatory' => 'border-l-rose-500',
                                default => 'border-l-slate-200 dark:border-l-slate-700',
                            };
                        @endphp
                        <div x-show="matchesFilter('{{ $status }}', {{ $docType->is_mandatory ? 'true' : 'false' }})"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             :class="'{{ $borderClass }}'"
                             class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 border-l-4 shadow-sm hover:shadow-lg transition-shadow duration-300 rounded-2xl p-7 flex flex-col relative overflow-hidden">
                            
                            {{-- Card Header --}}
                            <div class="flex justify-between items-start mb-5">
                                <div class="flex items-start space-x-4">
                                    {{-- Larger icon badge --}}
                                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-indigo-50 dark:bg-slate-700 flex items-center justify-center text-indigo-500 dark:text-indigo-400 mt-0.5">
                                        @if ($docType->upload_type === 'video')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        @elseif($docType->upload_type === 'image')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        @endif
                                    </div>
                                    <div>
                                        {{-- Title — no truncate, allow wrap for readability --}}
                                        <h4 class="font-bold text-base text-gray-900 dark:text-white leading-snug" title="{{ $docType->name }}">
                                            <span class="text-indigo-500 dark:text-indigo-400">{{ $loop->iteration }}.</span> {{ $docType->name }}
                                        </h4>
                                        <div class="flex flex-wrap items-center mt-2 gap-2">
                                            @php
                                                $displayScore = $docType->score;
                                                if ($scoringMode === 'category' && isset($selectedCategories[$docType->slug]) && $selectedCategories[$docType->slug]) {
                                                    $displayScore = $docType->getScoreForCategory($selectedCategories[$docType->slug]);
                                                }
                                            @endphp
                                            <span class="text-sm font-semibold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 dark:text-indigo-400 px-2.5 py-1 rounded-lg border border-indigo-100 dark:border-indigo-800">
                                                {{ $displayScore }} Poin
                                            </span>
                                            @if ($docType->is_mandatory)
                                                <span class="text-xs font-bold text-rose-600 bg-rose-50 dark:bg-rose-900/30 dark:text-rose-400 px-2.5 py-1 rounded-lg border border-rose-100 dark:border-rose-800 tracking-wide uppercase">
                                                    Wajib
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Status dot indicator --}}
                                @if ($status === 'complete')
                                    <span class="flex-shrink-0 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 dark:bg-emerald-900/30 dark:text-emerald-400 px-3 py-1.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        Lengkap
                                    </span>
                                @elseif ($status === 'incomplete')
                                    <span class="flex-shrink-0 inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 bg-amber-50 dark:bg-amber-900/30 dark:text-amber-400 px-3 py-1.5 rounded-full border border-amber-200 dark:border-amber-800">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        Belum Kategori
                                    </span>
                                @elseif ($status === 'missing-mandatory')
                                    <span class="flex-shrink-0 inline-flex items-center gap-1.5 text-xs font-bold text-rose-700 bg-rose-50 dark:bg-rose-900/30 dark:text-rose-400 px-3 py-1.5 rounded-full border border-rose-200 dark:border-rose-800">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                        Wajib
                                    </span>
                                @endif
                            </div>

                            {{-- Category Selection (auto-saves on change) --}}
                            @if ($scoringMode === 'category' && $docType->categories->where('is_active', true)->isNotEmpty())
                                <div class="mb-5">
                                    @if ($docType->slug === 'layanan-terintegrasi' || $docType->slug === 'layanan_terintegrasi')
                                        @php
                                            $guide = $this->getGuideForType($docType);
                                        @endphp
                                        @if ($guide)
                                            <div class="p-4 bg-indigo-50/70 dark:bg-slate-900/60 rounded-xl border border-indigo-100 dark:border-slate-700 space-y-3 mb-4">
                                                <div>
                                                    <span class="text-sm font-bold text-indigo-700 dark:text-indigo-300 block mb-1">🔍 Petunjuk / Evidence:</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $guide['parameter'] }}</p>
                                                </div>
                                                <div class="pt-3 border-t border-indigo-200 dark:border-slate-700/60">
                                                    @if ($subTypeLayananTerintegrasi === 'non-digital')
                                                        <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 Data Pendukung (Non-Digital):</span>
                                                        <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ $guide['non_digital_info'] ?? Str::after($guide['info'], ': ') }}</p>
                                                    @elseif ($subTypeLayananTerintegrasi === 'digital')
                                                        <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 Data Pendukung (Digital):</span>
                                                        <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ $guide['digital_info'] ?? Str::after($guide['info'], ': ') }}</p>
                                                    @else
                                                        <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 Data Pendukung:</span>
                                                        <div class="space-y-2 text-sm text-slate-700 dark:text-slate-200 leading-relaxed">
                                                            <p><strong class="text-indigo-700 dark:text-indigo-300">[Non-Digital]:</strong> Dibuktikan dengan dokumen/foto kegiatan yang menggambarkan integrasi layanan. Contoh: Tergabung dalam Mal Pelayanan Publik (MPP) (jpg/jpeg/png).</p>
                                                            <p><strong class="text-indigo-700 dark:text-indigo-300">[Digital]:</strong> Dibuktikan dengan screenshot web aplikasi/aplikasi mobile/superApps layanan inovasi pada bagian beranda/halaman depan dan bagian proses layanan atau layanan lainnya yang terintegrasi (jpg/jpeg/png). Contoh: Tergabung dalam superApps layanan.</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Two-level cascading dropdown for Layanan Terintegrasi --}}
                                        <label class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2 block">Jenis Layanan</label>
                                        <select wire:model.live="subTypeLayananTerintegrasi"
                                            class="w-full rounded-xl text-base border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm mb-3 py-2.5">
                                            <option value="">-- Pilih Jenis Layanan --</option>
                                            <option value="non-digital">Non-Digital</option>
                                            <option value="digital">Digital</option>
                                        </select>

                                        @if ($subTypeLayananTerintegrasi)
                                            <label class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2 block">Kategori Dokumen</label>
                                            <select wire:model.live="selectedCategories.{{ $docType->slug }}"
                                                wire:change="updateCategory('{{ $docType->slug }}')"
                                                class="w-full rounded-xl text-base border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm py-2.5">
                                                <option value="">-- Pilih Kategori --</option>
                                                @php
                                                    $prefix = $subTypeLayananTerintegrasi === 'non-digital' ? '[Non-Digital]' : '[Digital]';
                                                @endphp
                                                @foreach ($docType->categories->where('is_active', true)->filter(fn($c) => str_starts_with($c->name, $prefix)) as $category)
                                                    <option value="{{ $category->id }}">{{ Str::after($category->name, $prefix . ' ') }} ({{ $category->score }} Poin)</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    @elseif ($docType->slug === 'kemanfaatan-inovasi' || $docType->slug === 'kemanfaatan_inovasi')
                                        {{-- Sub-indicator selection for Kemanfaatan Inovasi (18.1 - 18.6) --}}
                                        <label class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2 block">Sub-Indikator Inovasi <span class="text-rose-500">(Wajib diisi salah satu)</span></label>
                                        <select wire:model.live="subTypeKemanfaatanInovasi"
                                            class="w-full rounded-xl text-base border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm mb-4 py-2.5">
                                            @foreach ($this->subIndicatorsKemanfaatan as $code => $subInd)
                                                <option value="{{ $code }}">{{ $subInd['title'] }}</option>
                                            @endforeach
                                        </select>

                                        @if ($subTypeKemanfaatanInovasi && isset($this->subIndicatorsKemanfaatan[$subTypeKemanfaatanInovasi]))
                                            @php
                                                $currentSub = $this->subIndicatorsKemanfaatan[$subTypeKemanfaatanInovasi];
                                            @endphp
                                            <div class="p-4 bg-indigo-50/70 dark:bg-slate-900/60 rounded-xl border border-indigo-100 dark:border-slate-700 space-y-3 mb-4">
                                                <div>
                                                    <span class="text-sm font-bold text-indigo-700 dark:text-indigo-300 block mb-1">🔍 Petunjuk / Evidence:</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $currentSub['parameter'] }}</p>
                                                </div>
                                                <div class="pt-3 border-t border-indigo-200 dark:border-slate-700/60">
                                                    <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 {{ Str::before($currentSub['info'], ':') }}:</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ Str::after($currentSub['info'], ': ') }}</p>
                                                </div>
                                            </div>
                                        @endif

                                        <label class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2 block">Kategori Dokumen</label>
                                        <select wire:model.live="selectedCategories.{{ $docType->slug }}"
                                            wire:change="updateCategory('{{ $docType->slug }}')"
                                            class="w-full rounded-xl text-base border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm py-2.5">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($docType->categories->where('is_active', true) as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->score }} Poin)</option>
                                            @endforeach
                                        </select>
                                    @else
                                        {{-- Standard single dropdown with Petunjuk / Evidence and Data Pendukung info --}}
                                        @php
                                            $guide = $this->getGuideForType($docType);
                                        @endphp

                                        @if ($guide)
                                            <div class="p-4 bg-indigo-50/70 dark:bg-slate-900/60 rounded-xl border border-indigo-100 dark:border-slate-700 space-y-3 mb-4">
                                                <div>
                                                    <span class="text-sm font-bold text-indigo-700 dark:text-indigo-300 block mb-1">🔍 Petunjuk / Evidence:</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $guide['parameter'] }}</p>
                                                </div>
                                                <div class="pt-3 border-t border-indigo-200 dark:border-slate-700/60">
                                                    <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 {{ Str::before($guide['info'], ':') }}:</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ Str::after($guide['info'], ': ') }}</p>
                                                </div>
                                            </div>
                                        @endif

                                        <label class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2 block">Kategori Dokumen</label>
                                        <select wire:model.live="selectedCategories.{{ $docType->slug }}"
                                            wire:change="updateCategory('{{ $docType->slug }}')"
                                            class="w-full rounded-xl text-base border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm py-2.5">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($docType->categories->where('is_active', true) as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->score }} Poin)</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    @error('selectedCategories.' . $docType->slug) <span class="text-sm font-semibold text-red-500 mt-2 block">⚠️ {{ $message }}</span> @enderror
                                </div>
                            @else
                                {{-- Non-category mode guide presentation --}}
                                @php
                                    $guide = $this->getGuideForType($docType);
                                @endphp

                                @if ($docType->slug === 'kemanfaatan-inovasi' || $docType->slug === 'kemanfaatan_inovasi')
                                    <div class="mb-5">
                                        <label class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2 block">Sub-Indikator Inovasi <span class="text-rose-500">(Wajib diisi salah satu)</span></label>
                                        <select wire:model.live="subTypeKemanfaatanInovasi"
                                            class="w-full rounded-xl text-base border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm mb-4 py-2.5">
                                            @foreach ($this->subIndicatorsKemanfaatan as $code => $subInd)
                                                <option value="{{ $code }}">{{ $subInd['title'] }}</option>
                                            @endforeach
                                        </select>

                                        @if ($subTypeKemanfaatanInovasi && isset($this->subIndicatorsKemanfaatan[$subTypeKemanfaatanInovasi]))
                                            @php
                                                $currentSub = $this->subIndicatorsKemanfaatan[$subTypeKemanfaatanInovasi];
                                            @endphp
                                            <div class="p-4 bg-indigo-50/70 dark:bg-slate-900/60 rounded-xl border border-indigo-100 dark:border-slate-700 space-y-3">
                                                <div>
                                                    <span class="text-sm font-bold text-indigo-700 dark:text-indigo-300 block mb-1">🔍 Petunjuk / Evidence:</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $currentSub['parameter'] }}</p>
                                                </div>
                                                <div class="pt-3 border-t border-indigo-200 dark:border-slate-700/60">
                                                    <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 {{ Str::before($currentSub['info'], ':') }}:</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ Str::after($currentSub['info'], ': ') }}</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @elseif ($docType->slug === 'layanan-terintegrasi' || $docType->slug === 'layanan_terintegrasi')
                                    @if ($guide)
                                        <div class="p-4 bg-indigo-50/70 dark:bg-slate-900/60 rounded-xl border border-indigo-100 dark:border-slate-700 space-y-3 mb-5">
                                            <div>
                                                <span class="text-sm font-bold text-indigo-700 dark:text-indigo-300 block mb-1">🔍 Petunjuk / Evidence:</span>
                                                <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $guide['parameter'] }}</p>
                                            </div>
                                            <div class="pt-3 border-t border-indigo-200 dark:border-slate-700/60">
                                                @if ($subTypeLayananTerintegrasi === 'non-digital')
                                                    <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 Data Pendukung (Non-Digital):</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ $guide['non_digital_info'] ?? Str::after($guide['info'], ': ') }}</p>
                                                @elseif ($subTypeLayananTerintegrasi === 'digital')
                                                    <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 Data Pendukung (Digital):</span>
                                                    <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ $guide['digital_info'] ?? Str::after($guide['info'], ': ') }}</p>
                                                @else
                                                    <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 Data Pendukung:</span>
                                                    <div class="space-y-2 text-sm text-slate-700 dark:text-slate-200 leading-relaxed">
                                                        <p><strong class="text-indigo-700 dark:text-indigo-300">[Non-Digital]:</strong> Dibuktikan dengan dokumen/foto kegiatan yang menggambarkan integrasi layanan. Contoh: Tergabung dalam Mal Pelayanan Publik (MPP) (jpg/jpeg/png).</p>
                                                        <p><strong class="text-indigo-700 dark:text-indigo-300">[Digital]:</strong> Dibuktikan dengan screenshot web aplikasi/aplikasi mobile/superApps layanan inovasi pada bagian beranda/halaman depan dan bagian proses layanan atau layanan lainnya yang terintegrasi (jpg/jpeg/png). Contoh: Tergabung dalam superApps layanan.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @elseif ($guide)
                                    <div class="p-4 bg-indigo-50/70 dark:bg-slate-900/60 rounded-xl border border-indigo-100 dark:border-slate-700 space-y-3 mb-5">
                                        <div>
                                            <span class="text-sm font-bold text-indigo-700 dark:text-indigo-300 block mb-1">🔍 Petunjuk / Evidence:</span>
                                            <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $guide['parameter'] }}</p>
                                        </div>
                                        <div class="pt-3 border-t border-indigo-200 dark:border-slate-700/60">
                                            <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400 block mb-1">📎 {{ Str::before($guide['info'], ':') }}:</span>
                                            <p class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-relaxed">{{ Str::after($guide['info'], ': ') }}</p>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            {{-- Requirement Indicator (format badge) --}}
                            <div class="mb-5">
                                <div class="text-sm text-gray-600 dark:text-gray-300 font-medium bg-gray-50 dark:bg-slate-900/30 px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700/30 flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <span class="text-gray-500 dark:text-gray-400">Format:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100">
                                        @if ($docType->upload_type === 'video') Tautan Video @elseif($docType->upload_type === 'image') .JPG, .PNG @elseif($docType->upload_type === 'document') .PDF, .DOCX @else .PDF, .DOCX, .JPG @endif
                                    </span>
                                    @if ($docType->upload_type !== 'video')
                                        <span class="text-gray-400">|</span>
                                        <span class="text-gray-500 dark:text-gray-400">Maks.</span>
                                        <span class="font-bold text-gray-900 dark:text-gray-100">{{ round(($docType->size_limit_kb ?: 10240)/1024, 1) }} MB</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Uploaded State / Preview --}}
                            <div class="flex-grow flex flex-col justify-end">
                                <div class="bg-indigo-50/30 dark:bg-slate-900/50 rounded-xl p-5 border border-indigo-100/50 dark:border-slate-700/50 mb-4">
                                    @if ($isUploaded)
                                        <div class="relative">
                                            {{-- Delete button — larger target --}}
                                            <button @click="confirmDelete({{ $uploadedDocuments[$docType->slug]->id }})" 
                                                    class="absolute -top-1 -right-1 p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-full transition-all focus:outline-none focus:ring-2 focus:ring-red-400" 
                                                    title="Hapus Dokumen"
                                                    aria-label="Hapus dokumen {{ $docType->name }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>

                                            <div class="flex items-start pr-10 gap-3">
                                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center shadow-sm">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                </div>
                                                <div class="overflow-hidden flex-1">
                                                    <p class="text-xs font-bold text-green-600 dark:text-green-400 uppercase tracking-widest mb-1">✅ Sudah Diunggah</p>

                                                    {{-- Image thumbnail preview --}}
                                                    @if ($docType->upload_type === 'image' && Storage::disk('public')->exists($uploadedDocuments[$docType->slug]->file_path))
                                                        <img src="{{ Storage::url($uploadedDocuments[$docType->slug]->file_path) }}" 
                                                             alt="Pratinjau {{ $uploadedDocuments[$docType->slug]->document_name }}"
                                                             class="w-20 h-20 object-cover rounded-xl border border-slate-200 dark:border-slate-600 mb-2 shadow-sm">
                                                    @endif

                                                    {{-- Video thumbnail preview --}}
                                                    @if ($docType->upload_type === 'video' && $this->getYoutubeThumbnail($uploadedDocuments[$docType->slug]->file_path))
                                                        <img src="{{ $this->getYoutubeThumbnail($uploadedDocuments[$docType->slug]->file_path) }}" 
                                                             alt="Pratinjau video"
                                                             class="w-32 h-20 object-cover rounded-xl border border-slate-200 dark:border-slate-600 mb-2 shadow-sm">
                                                    @endif

                                                    <a href="{{ $docType->upload_type === 'video' ? $uploadedDocuments[$docType->slug]->file_path : route('supporting-documents.download', $uploadedDocuments[$docType->slug]->id) }}" 
                                                       target="_blank" class="text-sm font-bold text-slate-800 dark:text-slate-100 hover:text-indigo-600 dark:hover:text-indigo-400 truncate block transition-colors underline decoration-dotted">
                                                        {{ $docType->upload_type === 'video' ? Str::limit($uploadedDocuments[$docType->slug]->file_path, 35) : $uploadedDocuments[$docType->slug]->document_name }}
                                                    </a>
                                                    @if ($uploadedDocuments[$docType->slug]->category)
                                                        <div class="mt-2 inline-flex items-center text-xs font-bold text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30 px-2.5 py-1 rounded-lg border border-purple-100 dark:border-purple-800 max-w-full">
                                                            <span class="truncate">{{ $uploadedDocuments[$docType->slug]->category->name }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <p class="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Belum Ada Dokumen</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Upload Forms with loading states and progress --}}
                                <div class="relative" 
                                     x-on:livewire-upload-start="isUploading = true"
                                     x-on:livewire-upload-finish="isUploading = false; progress = 0"
                                     x-on:livewire-upload-error="isUploading = false; progress = 0"
                                     x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    
                                    @if ($docType->upload_type === 'video')
                                        <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')" class="flex gap-2">
                                            <x-text-input wire:model="video_links.{{ $docType->slug }}" type="url" placeholder="https://youtube.com/..." class="text-base w-full shadow-sm py-2.5" required />
                                            <button type="submit" wire:loading.attr="disabled" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2.5 text-sm font-bold shadow-sm transition-all flex items-center gap-2 whitespace-nowrap">
                                                <span wire:loading.remove wire:target="uploadDocument('{{ $docType->slug }}')">{{ $isUploaded ? 'Perbarui' : 'Simpan' }}</span>
                                                <svg wire:loading wire:target="uploadDocument('{{ $docType->slug }}')" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            </button>
                                        </form>
                                    @else
                                        <form wire:submit.prevent="uploadDocument('{{ $docType->slug }}')" class="flex flex-col space-y-3" x-data="{ dragging: false }">
                                            {{-- Drag & Drop Zone — enlarged for accessibility --}}
                                            <label class="relative flex flex-col items-center justify-center border-2 border-dashed rounded-xl px-4 py-5 transition-all cursor-pointer overflow-hidden"
                                                   :class="dragging
                                                       ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20'
                                                       : 'border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 hover:border-indigo-400 dark:hover:border-indigo-500'"
                                                   x-on:dragover.prevent="dragging = true"
                                                   x-on:dragleave.prevent="dragging = false"
                                                   x-on:drop.prevent="dragging = false; const input = $el.querySelector('input[type=file]'); input.files = e.dataTransfer.files; input.dispatchEvent(new Event('change', { bubbles: true }));">
                                                <input wire:model="document.{{ $docType->slug }}" 
                                                       @change="checkFileSize($event, {{ $docType->size_limit_kb ?: 10240 }})" 
                                                       type="file" 
                                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                                                       @click.stop
                                                       required>
                                                <div class="flex flex-col items-center gap-2 pointer-events-none text-center">
                                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                                        <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ $isUploaded ? 'Ganti file' : 'Pilih file' }}</span> atau tarik ke sini
                                                    </span>
                                                </div>
                                            </label>

                                            <div class="flex items-center justify-between gap-3">
                                                @error('document.' . $docType->slug)
                                                    <span class="text-sm font-bold text-red-500">⚠️ {{ $message }}</span>
                                                @else
                                                    <span class="text-xs text-slate-400 dark:text-slate-500">
                                                        @if ($isUploaded) Mengunggah file baru akan menggantikan file lama. @else &nbsp; @endif
                                                    </span>
                                                @enderror
                                                <button type="submit" wire:loading.attr="disabled" 
                                                        class="flex-shrink-0 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition-colors flex items-center gap-2 shadow-sm">
                                                    <span wire:loading.remove wire:target="uploadDocument('{{ $docType->slug }}')">{{ $isUploaded ? 'Ganti File' : 'Unggah' }}</span>
                                                    <svg wire:loading wire:target="uploadDocument('{{ $docType->slug }}')" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                    <span wire:loading wire:target="uploadDocument('{{ $docType->slug }}')">Proses...</span>
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Empty state when filter yields no results --}}
                <div x-show="filter === 'incomplete' && {{ $this->notCompleteCount }} === 0" 
                     x-cloak
                     class="text-center py-16">
                    <div class="w-20 h-20 mx-auto rounded-full bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-500 mb-5">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-base font-bold text-slate-700 dark:text-slate-200">Semua dokumen sudah lengkap!</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Tidak ada dokumen yang belum diunggah.</p>
                </div>
            </div>

            @include('partials.revision-notes')
        </div>
    </div>
</div>
