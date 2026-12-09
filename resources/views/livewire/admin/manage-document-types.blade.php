<div>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Page Header --}}
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">Master Data Dukung</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Kelola jenis dokumen pendukung, kategori, nilai, dan mode scoring</p>
                </div>
                @if ($activeTab === 'types')
                    <a href="{{ route('admin.document-types.create') }}"
                        class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-xs font-semibold rounded-xl shadow-sm hover:shadow-md transition-all">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tambah Dokumen
                    </a>
                @endif
            </div>

            {{-- Tabs --}}
            <div class="flex gap-1 bg-white dark:bg-slate-800 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm p-1 w-fit">
                <button wire:click="$set('activeTab', 'types')"
                    class="px-4 py-2 text-xs font-semibold rounded-lg transition-all {{ $activeTab === 'types' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                    <svg class="w-4 h-4 inline-block mr-1.5 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Tipe Dokumen
                </button>
                <button wire:click="$set('activeTab', 'categories')"
                    class="px-4 py-2 text-xs font-semibold rounded-lg transition-all {{ $activeTab === 'categories' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                    <svg class="w-4 h-4 inline-block mr-1.5 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Kategori Global
                </button>
            </div>

            {{-- Tab: Tipe Dokumen --}}
            @if ($activeTab === 'types')
                {{-- Scoring Mode Switcher --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                Mode Scoring
                            </h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                @if ($scoringMode === 'custom')
                                    <span class="text-amber-500 font-medium">Custom Scoring</span> — Setiap dokumen memiliki satu nilai tetap.
                                @else
                                    <span class="text-indigo-500 font-medium">Scoring per Kategori</span> — Setiap dokumen memiliki kategori sendiri dengan nilai berbeda.
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-medium {{ $scoringMode === 'custom' ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400' }}">Custom</span>
                            <button wire:click="toggleScoringMode"
                                wire:confirm="Ubah mode scoring?"
                                class="{{ $scoringMode === 'category' ? 'bg-indigo-600' : 'bg-amber-500' }} relative inline-flex h-7 w-14 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                                <span class="{{ $scoringMode === 'category' ? 'translate-x-7' : 'translate-x-0' }} inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-300 ease-in-out"></span>
                            </button>
                            <span class="text-xs font-medium {{ $scoringMode === 'category' ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-400' }}">Kategori</span>
                        </div>
                    </div>
                </div>

                {{-- Document Types List --}}
                <div class="space-y-4">
                    @forelse ($documentTypes as $doc)
                        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between p-5 gap-4">
                                <div class="flex items-start gap-4 min-w-0 flex-1">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $doc->is_mandatory ? 'from-indigo-500 to-purple-600' : 'from-slate-400 to-slate-500' }} flex items-center justify-center flex-shrink-0 shadow-sm">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">{{ $doc->name }}</h3>
                                        <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                                            <span class="inline-flex items-center text-xs text-slate-500 dark:text-slate-400">{{ ucfirst($doc->upload_type ?? 'File') }}</span>
                                            @if ($doc->upload_type !== 'video')
                                                <span class="inline-flex items-center text-xs text-slate-400">Maks. {{ round(($doc->size_limit_kb ?: 10240) / 1024, 1) }}MB</span>
                                            @endif
                                            @if ($scoringMode === 'custom')
                                                <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $doc->score }} Poin</span>
                                            @else
                                                <span class="text-xs text-slate-400">{{ $doc->categories->count() }} kategori</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 flex-shrink-0">
                                    @if ($scoringMode === 'custom')
                                        <div class="flex items-center gap-2">
                                            <label class="text-xs font-medium text-slate-400 whitespace-nowrap">Nilai</label>
                                            <input type="number" wire:model.defer="scores.{{ $doc->id }}" min="0"
                                                class="w-16 h-9 rounded-lg text-center text-sm font-semibold border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                                            <button wire:click="saveScore({{ $doc->id }})" wire:confirm="Simpan nilai?"
                                                class="h-9 px-3 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 text-xs font-semibold rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/40 transition-colors border border-indigo-200 dark:border-indigo-800/40">Simpan</button>
                                        </div>
                                    @endif
                                    <div class="flex items-center gap-2">
                                        <label class="text-xs font-medium text-slate-400 whitespace-nowrap">Wajib</label>
                                        <button wire:click="toggleMandatory({{ $doc->id }})" wire:confirm="Ubah status?"
                                            class="{{ $doc->is_mandatory ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                                            <span class="{{ $doc->is_mandatory ? 'translate-x-5' : 'translate-x-0' }} inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                        </button>
                                    </div>
                                    <div class="flex items-center gap-1 border-l border-gray-100 dark:border-slate-700 pl-3">
                                        <a href="{{ route('admin.document-types.edit', $doc) }}" class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.document-types.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus {{ $doc->name }}?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Categories (Category Mode) --}}
                            @if ($scoringMode === 'category')
                                <div class="border-t border-gray-100 dark:border-slate-700 p-5 bg-slate-50/50 dark:bg-slate-900/30">
                                    <h4 class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider flex items-center mb-3">
                                        <svg class="w-3.5 h-3.5 mr-1.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                        Kategori untuk {{ $doc->name }}
                                    </h4>
                                    @if ($doc->categories->isNotEmpty())
                                        <div class="space-y-2 mb-3">
                                            @foreach ($doc->categories as $cat)
                                                <div class="flex items-center justify-between p-3 rounded-xl bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm">
                                                    @if ($editingCategoryId === $cat->id)
                                                        <form wire:submit.prevent="updateCategory" class="flex items-center gap-2 flex-1">
                                                            <input type="text" wire:model="editCategoryName" class="flex-1 rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 h-8" placeholder="Nama">
                                                            <input type="number" wire:model="editCategoryScore" min="0" class="w-20 rounded-lg text-center text-sm font-semibold border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 h-8" placeholder="Poin">
                                                            <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-500">Simpan</button>
                                                            <button type="button" wire:click="cancelEditCategory" class="px-3 py-1.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg hover:bg-gray-300">Batal</button>
                                                        </form>
                                                    @else
                                                        <div class="flex items-center gap-3 min-w-0">
                                                            <span class="w-2 h-2 rounded-full {{ $cat->is_active ? 'bg-green-500' : 'bg-slate-400' }} flex-shrink-0"></span>
                                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300 truncate">{{ $cat->name }}</span>
                                                            <span class="px-2 py-0.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-xs font-bold rounded-md border border-indigo-100 dark:border-indigo-800/40">{{ $cat->score }} Poin</span>
                                                            @if (!$cat->is_active) <span class="text-xs text-slate-400 italic">Nonaktif</span> @endif
                                                        </div>
                                                        <div class="flex items-center gap-1 flex-shrink-0">
                                                            <button wire:click="toggleCategoryActive({{ $cat->id }})" class="{{ $cat->is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600' }} relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none" title="{{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                                <span class="{{ $cat->is_active ? 'translate-x-4' : 'translate-x-0' }} inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                                            </button>
                                                            <button wire:click="startEditCategory({{ $cat->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors" title="Edit">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                            </button>
                                                            <button wire:click="deleteCategory({{ $cat->id }})" wire:confirm="Hapus {{ $cat->name }}?" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Hapus">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-slate-400 dark:text-slate-500 italic text-center py-3 mb-3">Belum ada kategori.</p>
                                    @endif
                                    <form wire:submit.prevent="addCategory({{ $doc->id }})" class="flex items-center gap-2">
                                        <input type="text" wire:model="newCategoryName.{{ $doc->id }}" placeholder="Nama Kategori Baru" class="flex-1 rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 h-9">
                                        <input type="number" wire:model="newCategoryScore.{{ $doc->id }}" placeholder="Poin" min="0" class="w-20 rounded-lg text-center text-sm font-semibold border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 h-9">
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm hover:shadow-md transition-all whitespace-nowrap h-9">+ Tambah</button>
                                    </form>
                                    @error("newCategoryName.{$doc->id}") <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                    @error("newCategoryScore.{$doc->id}") <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-12 text-center">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada tipe dokumen.</p>
                        </div>
                    @endforelse
                </div>
            @endif

            {{-- Tab: Kategori Global --}}
            @if ($activeTab === 'categories')
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tambah Kategori Global Baru
                    </h3>
                    <form wire:submit.prevent="addGlobalCategory" class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <input type="text" wire:model="newGlobalCategoryName" placeholder="Nama Kategori" class="w-full rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                            @error('newGlobalCategoryName') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex-1">
                            <input type="text" wire:model="newGlobalCategoryDescription" placeholder="Deskripsi (opsional)" class="w-full rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                        </div>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-xs font-semibold rounded-xl shadow-sm hover:shadow-md transition-all whitespace-nowrap">Tambah</button>
                    </form>
                </div>
                <div class="space-y-3">
                    @forelse ($globalCategories as $category)
                        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between p-5 gap-4">
                                <div class="flex items-start gap-4 min-w-0 flex-1">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $category->is_active ? 'from-indigo-500 to-purple-600' : 'from-slate-400 to-slate-500' }} flex items-center justify-center flex-shrink-0 shadow-sm">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        @if ($editingGlobalCategoryId === $category->id)
                                            <form wire:submit.prevent="updateGlobalCategory" class="flex flex-col gap-2">
                                                <input type="text" wire:model="editGlobalCategoryName" class="rounded-lg text-sm font-semibold border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200">
                                                <input type="text" wire:model="editGlobalCategoryDescription" placeholder="Deskripsi" class="rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200">
                                                @error('editGlobalCategoryName') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                                <div class="flex gap-2">
                                                    <button type="submit" class="px-3 py-1 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-500">Simpan</button>
                                                    <button type="button" wire:click="cancelEditGlobalCategory" class="px-3 py-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg hover:bg-gray-300">Batal</button>
                                                </div>
                                            </form>
                                        @else
                                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $category->name }}</h3>
                                            @if ($category->description) <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $category->description }}</p> @endif
                                            <div class="flex items-center gap-2 mt-1.5">
                                                <span class="inline-flex items-center text-xs {{ $category->is_active ? 'text-green-600 dark:text-green-400' : 'text-slate-400' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $category->is_active ? 'bg-green-500' : 'bg-slate-400' }} mr-1"></span>
                                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                                <span class="text-xs text-slate-300 dark:text-slate-600">&bull;</span>
                                                <span class="text-xs text-slate-400">{{ $category->supporting_documents_count }} dokumen</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @if ($editingGlobalCategoryId !== $category->id)
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <button wire:click="toggleGlobalCategoryActive({{ $category->id }})" wire:confirm="Ubah status?" class="{{ $category->is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                                            <span class="{{ $category->is_active ? 'translate-x-5' : 'translate-x-0' }} inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                        </button>
                                        <div class="flex items-center gap-1 border-l border-gray-100 dark:border-slate-700 pl-2">
                                            <button wire:click="startEditGlobalCategory({{ $category->id }})" class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>
                                            <button wire:click="deleteGlobalCategory({{ $category->id }})" wire:confirm="Hapus {{ $category->name }}?" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-12 text-center">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada kategori global.</p>
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </div>

    {{-- Feedback Modal --}}
    <div x-data="{ show: false, message: '', type: 'success' }"
        @show-feedback.window="message = $event.detail.message; type = $event.detail.type; show = true; setTimeout(() => show = false, 3000);"
        x-show="show" x-transition x-cloak wire:ignore.self
        class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>
        <div @click.outside="show = false" class="relative bg-white dark:bg-slate-800 rounded-lg shadow-xl p-6 w-full max-w-sm text-center">
            <div x-show="type === 'success'" class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-800/50 p-2 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div x-show="type === 'error'" class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-800/50 p-2 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
            <h3 class="mt-4 text-lg font-medium" :class="type === 'success' ? 'text-gray-900 dark:text-gray-100' : 'text-red-600 dark:text-red-400'" x-text="type === 'success' ? 'Berhasil!' : 'Gagal!'"></h3>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400" x-text="message"></p>
            <div class="mt-6">
                <button @click="show = false" type="button" class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">Tutup</button>
            </div>
        </div>
    </div>
</div>
