<div class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm rounded-2xl overflow-hidden" x-data="{ open: true }">
    {{-- Collapsible Header --}}
    <button @click="open = !open" class="w-full flex items-center justify-between p-6 text-left focus:outline-none">
        <div class="flex items-center space-x-3">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-amber-50 dark:bg-slate-700 flex items-center justify-center text-amber-500 dark:text-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">Catatan Revisi</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $inovasi->revisionNotes->count() }} catatan</p>
            </div>
        </div>
        <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
    </button>

    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="px-6 pb-6">
            {{-- Add Note Form (Super Admin / Approver only) --}}
            @can('approve', $inovasi)
                <form method="post" action="{{ route('notes.store', $inovasi) }}" class="mb-6">
                    @csrf
                    <x-input-label for="content" value="Tambah Catatan Baru" class="sr-only" />
                    <textarea name="content" id="content" rows="3"
                        class="w-full border-gray-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-xl shadow-sm text-sm"
                        placeholder="Tulis catatan atau arahan revisi di sini..."></textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('content')" />
                    <x-primary-button class="mt-2">Simpan Catatan</x-primary-button>
                </form>
            @endcan

            {{-- Notes List --}}
            <div class="space-y-3">
                @forelse ($inovasi->revisionNotes as $note)
                    <div class="p-4 border-l-4 @if ($note->user->isSuperAdmin()) border-indigo-500 bg-slate-50 dark:bg-slate-900/50 @else border-gray-300 bg-gray-50 dark:bg-slate-900/30 @endif rounded-r-xl border border-gray-100 dark:border-slate-700">
                        <p class="text-sm text-gray-800 dark:text-gray-200 whitespace-pre-line">{{ $note->content }}</p>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-2.5 flex justify-between items-center">
                            <span>Oleh: <strong>{{ $note->user->name }}</strong> &middot; {{ $note->created_at->diffForHumans() }}</span>
                            @can('approve', $inovasi)
                                <button @click="Swal.fire({
                                        title: 'Hapus catatan ini?',
                                        text: 'Catatan revisi akan dihapus secara permanen.',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#ef4444',
                                        cancelButtonColor: '#6b7280',
                                        confirmButtonText: 'Ya, Hapus!',
                                        cancelButtonText: 'Batal'
                                    }).then((result) => { if (result.isConfirmed) $wire.deleteNote({{ $note->id }}) })"
                                    class="inline-flex items-center text-red-500 hover:text-red-700 dark:hover:text-red-400 font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Hapus
                                </button>
                            @endcan
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Belum ada catatan revisi.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
