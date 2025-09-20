<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Manajemen Master Data Dukung
            </h2>
            <!-- (BARU) Tombol Tambah -->
            <a href="{{ route('admin.document-types.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                Tambah Dokumen Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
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
                                        class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-300 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-slate-800 divide-y divide-slate-200 dark:divide-slate-700">
                                @foreach ($documentTypes as $doc)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-slate-900 dark:text-slate-100">
                                            {{ $doc->name }}</td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('admin.document-types.update', $doc) }}"
                                                method="POST" class="flex items-center space-x-2">
                                                @csrf
                                                @method('PATCH')
                                                <!-- (DIUBAH) Tambahkan atribut min="0" -->
                                                <input type="number" name="score" value="{{ $doc->score }}"
                                                    min="0"
                                                    class="w-20 rounded-md shadow-sm border-gray-300 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                <button type="submit"
                                                    class="px-3 py-1 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-500">Simpan</button>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('admin.document-types.update', $doc) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="toggle_mandatory" value="1">
                                                <button type="submit"
                                                    class="{{ $doc->is_mandatory ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    <span
                                                        class="{{ $doc->is_mandatory ? 'translate-x-5' : 'translate-x-0' }} inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex justify-end items-center space-x-2">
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
                                                <!-- (BARU) Tombol Hapus -->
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
</x-app-layout>
