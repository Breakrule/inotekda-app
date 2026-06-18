<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">Master Data Dukung</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Kelola jenis dokumen pendukung, nilai, dan status wajib</p>
            </div>
            <a href="{{ route('admin.document-types.create') }}"
                class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-xs font-semibold rounded-xl shadow-sm hover:shadow-md transition-all">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Dokumen
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Session Messages --}}
            @if (session('success'))
                <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800/40 rounded-2xl px-4 py-3 flex items-center">
                    <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="text-sm font-medium text-emerald-800 dark:text-emerald-300">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Document Type Cards --}}
            <div class="space-y-3">
                @forelse ($documentTypes as $doc)
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between p-5 gap-4">
                            {{-- Left: Info --}}
                            <div class="flex items-start gap-4 min-w-0 flex-1">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $doc->is_mandatory ? 'from-indigo-500 to-purple-600' : 'from-slate-400 to-slate-500' }} flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">{{ $doc->name }}</h3>
                                    <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                                        {{-- Upload Type Badge --}}
                                        <span class="inline-flex items-center text-xs text-slate-500 dark:text-slate-400">
                                            @if ($doc->upload_type === 'file')
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                                Upload File
                                            @elseif ($doc->upload_type === 'link')
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                                Link/URL
                                            @else
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                {{ ucfirst($doc->upload_type ?? 'File') }}
                                            @endif
                                        </span>
                                        @if ($doc->upload_type !== 'video')
                                            <span class="inline-flex items-center text-xs text-slate-400">
                                                Maks. {{ round(($doc->size_limit_kb ?: 10240) / 1024, 1) }}MB
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Right: Controls --}}
                            <div class="flex items-center gap-4 flex-shrink-0">
                                {{-- Score --}}
                                <form action="{{ route('admin.document-types.update', $doc) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <label class="text-xs font-medium text-slate-400 whitespace-nowrap">Nilai</label>
                                    <input type="number" name="score" value="{{ $doc->score }}" min="0"
                                        class="w-16 h-9 rounded-lg text-center text-sm font-semibold border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                                    <button type="submit"
                                        class="h-9 px-3 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 text-xs font-semibold rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/40 transition-colors border border-indigo-200 dark:border-indigo-800/40">
                                        Simpan
                                    </button>
                                </form>

                                {{-- Mandatory Toggle --}}
                                <form action="{{ route('admin.document-types.update', $doc) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="toggle_mandatory" value="1">
                                    <label class="text-xs font-medium text-slate-400 whitespace-nowrap">Wajib</label>
                                    <button type="submit"
                                        class="{{ $doc->is_mandatory ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                                        <span class="{{ $doc->is_mandatory ? 'translate-x-5' : 'translate-x-0' }} inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                    </button>
                                </form>

                                {{-- Actions --}}
                                <div class="flex items-center gap-1 border-l border-gray-100 dark:border-slate-700 pl-3">
                                    <a href="{{ route('admin.document-types.edit', $doc) }}"
                                        class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.document-types.destroy', $doc) }}" method="POST"
                                        onsubmit="return confirm('Hapus tipe dokumen {{ $doc->name }}?');">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-12 text-center">
                        <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada tipe dokumen. Klik tombol "Tambah Dokumen" untuk memulai.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
