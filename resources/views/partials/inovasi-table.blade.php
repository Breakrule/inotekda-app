<table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 table-fixed">
    <thead class="bg-slate-50 dark:bg-slate-700/50 sticky top-0 z-10">
        <tr>
            <th scope="col" class="w-44 px-4 py-3 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                OPD
            </th>
            <th scope="col" class="w-56 px-4 py-3 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                Inovasi / Inisiator
            </th>
            <th scope="col" class="w-28 px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                Pengembangan
            </th>
            <th scope="col" class="w-28 px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                Penerapan
            </th>
            <th scope="col" class="w-28 px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                Tgl. Input
            </th>
            <th scope="col" class="w-36 px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                Data Dukung
            </th>
            <th scope="col" class="w-28 px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                Status
            </th>
            <th scope="col" class="w-32 px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                Aksi
            </th>
        </tr>
    </thead>
    <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-100 dark:divide-gray-700/50">
        @forelse ($inovasis as $inovasi)
            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                <td class="px-4 py-3.5 whitespace-normal break-words text-sm text-slate-500 dark:text-slate-400 text-left">
                    <div class="flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                        <span class="line-clamp-2">{{ $inovasi->nama_opd }}</span>
                    </div>
                </td>
                <td class="px-4 py-3.5 whitespace-normal break-words text-sm text-left">
                    <div class="font-semibold text-slate-800 dark:text-slate-100 line-clamp-2">{{ $inovasi->nama_inovasi }}</div>
                    <div class="flex items-center mt-1 text-xs text-slate-400 dark:text-slate-500">
                        <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        {{ $inovasi->inisiator }}
                    </div>
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-center text-slate-500 dark:text-slate-400">
                    @if ($inovasi->waktu_pengembangan)
                        <span class="font-medium">{{ \Carbon\Carbon::parse($inovasi->waktu_pengembangan)->format('d M Y') }}</span>
                    @else
                        <span class="text-slate-300 dark:text-slate-600">—</span>
                    @endif
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-center text-slate-500 dark:text-slate-400">
                    @if ($inovasi->waktu_penerapan)
                        <span class="font-medium">{{ \Carbon\Carbon::parse($inovasi->waktu_penerapan)->format('d M Y') }}</span>
                    @else
                        <span class="text-slate-300 dark:text-slate-600">—</span>
                    @endif
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-center text-slate-500 dark:text-slate-400 font-medium">
                    {{ $inovasi->created_at->format('d M Y') }}
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap text-center">
                    @if ($inovasi->hasAllMandatoryDocuments($mandatorySlugs ?? null))
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/30">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Lengkap
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-amber-50 text-amber-700 dark:bg-amber-900/20 dark:text-amber-400 border border-amber-100 dark:border-amber-800/30">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            Belum Lengkap
                        </span>
                    @endif
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap text-center">
                    @if ($inovasi->approved_at)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400 border border-blue-100 dark:border-blue-800/30">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Approved
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400 border border-red-100 dark:border-red-800/30">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                            Belum ACC
                        </span>
                    @endif
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap text-sm font-medium">
                    <div class="flex items-center space-x-1 justify-center">
                        @can('update', $inovasi)
                            <a href="{{ route('data-dukung.index', $inovasi) }}"
                                class="p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 text-blue-500 hover:text-blue-700 dark:hover:text-blue-400 transition-colors"
                                title="Data Dukung">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                            </a>
                            <a href="{{ route('inovasi.edit', $inovasi) }}"
                                class="p-2 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/20 text-indigo-500 hover:text-indigo-700 dark:hover:text-indigo-400 transition-colors"
                                title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </a>
                        @endcan

                        @can('delete', $inovasi)
                            <form action="{{ route('inovasi.destroy', $inovasi) }}" method="POST"
                                onsubmit="return confirm('Anda yakin ingin menghapus inovasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 text-red-400 hover:text-red-600 dark:hover:text-red-400 transition-colors"
                                    title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </form>
                        @endcan

                        @can('approve', $inovasi)
                            @if (!$inovasi->approved_at)
                                <form action="{{ route('inovasi.approve', $inovasi) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="p-2 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-900/20 text-emerald-500 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors"
                                        title="Approve">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="px-6 py-12 text-center">
                    <svg class="mx-auto w-10 h-10 text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Tidak ada data inovasi yang ditemukan.</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Coba ubah filter atau kata kunci pencarian</p>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
