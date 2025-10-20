<div class="p-4 sm:p-8 bg-white dark:bg-slate-800 shadow sm:rounded-lg">
    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Catatan Revisi</h2>

    @can('approve', $inovasi)
        <form method="post" action="{{ route('notes.store', $inovasi) }}" class="mb-6">
            @csrf
            <x-input-label for="content" value="Tambah Catatan Baru" class="sr-only" />
            <textarea name="content" id="content" rows="3"
                class="w-full border-gray-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                placeholder="Tulis catatan atau arahan revisi di sini..."></textarea>
            <x-input-error class="mt-2" :messages="$errors->get('content')" />
            <x-primary-button class="mt-2">Simpan Catatan</x-primary-button>
        </form>
    @endcan

    <div class="space-y-4">
        @forelse ($inovasi->revisionNotes as $note)
            <div
                class="p-3 border-l-4 @if ($note->user->isSuperAdmin()) border-indigo-500 bg-slate-50 dark:bg-slate-900 @else border-gray-300 @endif rounded-r-lg">
                <p class="text-sm text-gray-800 dark:text-gray-200">{{ $note->content }}</p>
                <div class="text-xs text-gray-500 dark:text-gray-400 mt-2 flex justify-between items-center">
                    <span>Oleh: <strong>{{ $note->user->name }}</strong> -
                        {{ $note->created_at->diffForHumans() }}</span>
                    @can('approve', $inovasi)
                        <form action="{{ route('notes.destroy', $note) }}" method="POST"
                            onsubmit="return confirm('Hapus catatan ini?');">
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
