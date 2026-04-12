<div>
    {{-- Feedback Modal --}}
    <div x-data="{ show: false, message: '', type: 'success' }"
        @show-feedback.window="
            message = $event.detail.message;
            type = $event.detail.type;
            show = true;
            setTimeout(() => show = false, 3000);
        "
        x-show="show" x-transition x-cloak wire:ignore.self
        class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>
        <div @click.outside="show = false"
            class="relative bg-white dark:bg-slate-800 rounded-lg shadow-xl p-6 w-full max-w-sm text-center">
            <div x-show="type === 'success'"
                class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-800/50 p-2 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div x-show="type === 'error'"
                class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-800/50 p-2 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-medium"
                :class="type === 'success' ? 'text-gray-900 dark:text-gray-100' : 'text-red-600 dark:text-red-400'"
                x-text="type === 'success' ? 'Berhasil!' : 'Gagal!'"></h3>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400" x-text="message"></p>
            <div class="mt-6">
                <button @click="show = false" type="button"
                    class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">Kategori Data Dukung</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Kelola kategori dokumen pendukung</p>
            </div>
            <a href="{{ route('admin.document-types.index') }}"
                class="inline-flex items-center px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 transition-all">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Master Data Dukung
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Add New Category Form --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Kategori Baru
                </h3>
                <form wire:submit.prevent="addCategory" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <input type="text" wire:model="newCategoryName" placeholder="Nama Kategori"
                            class="w-full rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                        @error('newCategoryName') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex-1">
                        <input type="text" wire:model="newCategoryDescription" placeholder="Deskripsi (opsional)"
                            class="w-full rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                    </div>
                    <button type="submit"
                        class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-xs font-semibold rounded-xl shadow-sm hover:shadow-md transition-all whitespace-nowrap">
                        Tambah
                    </button>
                </form>
            </div>

            {{-- Categories List --}}
            <div class="space-y-3">
                @forelse ($categories as $category)
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between p-5 gap-4">
                            {{-- Left: Info --}}
                            <div class="flex items-start gap-4 min-w-0 flex-1">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $category->is_active ? 'from-indigo-500 to-purple-600' : 'from-slate-400 to-slate-500' }} flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    @if ($editingId === $category->id)
                                        <form wire:submit.prevent="updateCategory" class="flex flex-col gap-2">
                                            <input type="text" wire:model="editName"
                                                class="rounded-lg text-sm font-semibold border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200">
                                            <input type="text" wire:model="editDescription" placeholder="Deskripsi (opsional)"
                                                class="rounded-lg text-sm border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200">
                                            @error('editName') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                            <div class="flex gap-2">
                                                <button type="submit" class="px-3 py-1 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-500">Simpan</button>
                                                <button type="button" wire:click="cancelEditing" class="px-3 py-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg hover:bg-gray-300">Batal</button>
                                            </div>
                                        </form>
                                    @else
                                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $category->name }}</h3>
                                        @if ($category->description)
                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $category->description }}</p>
                                        @endif
                                        <div class="flex items-center gap-2 mt-1.5">
                                            <span class="inline-flex items-center text-xs {{ $category->is_active ? 'text-green-600 dark:text-green-400' : 'text-slate-400' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $category->is_active ? 'bg-green-500' : 'bg-slate-400' }} mr-1"></span>
                                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                            <span class="text-xs text-slate-300 dark:text-slate-600">•</span>
                                            <span class="text-xs text-slate-400">{{ $category->supporting_documents_count ?? $category->supportingDocuments()->count() }} dokumen</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Right: Actions --}}
                            @if ($editingId !== $category->id)
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    {{-- Active Toggle --}}
                                    <button wire:click="toggleActive({{ $category->id }})"
                                        wire:confirm="Ubah status kategori ini?"
                                        class="{{ $category->is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                                        <span class="{{ $category->is_active ? 'translate-x-5' : 'translate-x-0' }} inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                    </button>

                                    <div class="flex items-center gap-1 border-l border-gray-100 dark:border-slate-700 pl-2">
                                        <button wire:click="startEditing({{ $category->id }})"
                                            class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <button wire:click="deleteCategory({{ $category->id }})"
                                            wire:confirm="Hapus kategori {{ $category->name }}?"
                                            class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-12 text-center">
                        <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada kategori. Tambahkan kategori pertama di form di atas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
