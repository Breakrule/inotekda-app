<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Manajemen Master Data Dukung
            </h2>
            <a href="{{ route('admin.document-types.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                Tambah Dokumen Baru
            </a>
        </div>
    </x-slot>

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
                x-show="type === 'success'">Berhasil!</h3>
            <h3 class="mt-4 text-lg font-medium"
                :class="type === 'success' ? 'text-gray-900 dark:text-gray-100' : 'text-red-600 dark:text-red-400'"
                x-show="type === 'error'">Gagal!</h3>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400" x-text="message"></p>
            <div class="mt-6">
                <button @click="show = false" type="button"
                    class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">
                    Tutup
                </button>
            </div>
        </div>
    </div>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div
                        class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <table class="min-w-full">
                            <thead class="bg-slate-50 dark:bg-slate-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase tracking-wider">
                                        Nama Dokumen</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase tracking-wider">
                                        Nilai</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase tracking-wider">
                                        Status Wajib</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase tracking-wider">
                                        Tipe Dokumen</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-300 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-slate-800 divide-y divide-slate-200 dark:divide-slate-700">
                                @foreach ($documentTypes as $doc)
                                    <tr wire:key="doc-{{ $doc->id }}">
                                        <td class="px-6 py-4 text-sm font-medium text-slate-900 dark:text-slate-100">
                                            {{ $doc->name }}</td>
                                        <td class="px-6 py-4">
                                            <form wire:submit.prevent="saveScore({{ $doc->id }})"
                                                wire:confirm="Anda yakin ingin menyimpan perubahan nilai ini?">
                                                <div class="flex items-center space-x-2">
                                                    <input type="number" wire:model.defer="scores.{{ $doc->id }}"
                                                        min="0"
                                                        class="w-20 rounded-md shadow-sm border-gray-300 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-500">Simpan</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4">
                                            <button wire:click="toggleMandatory({{ $doc->id }})"
                                                wire:confirm="Anda yakin ingin mengubah status dokumen ini?"
                                                type="button"
                                                class="{{ $doc->is_mandatory ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                <span
                                                    class="{{ $doc->is_mandatory ? 'translate-x-5' : 'translate-x-0' }} inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                            </button>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                            <span
                                                class="inline-block bg-slate-200 dark:bg-slate-700 rounded-full px-3 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                {{ Str::ucfirst($doc->upload_type) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex justify-end">
                                                <a href="{{ route('admin.document-types.edit', $doc) }}"
                                                    class="p-2 rounded-full text-indigo-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('admin.document-types.destroy', $doc) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Anda yakin ingin menghapus tipe dokumen ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="p-2 rounded-full text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
