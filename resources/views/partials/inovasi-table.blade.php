<table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 table-fixed">
    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
        <tr>
            <th scope="col"
                class="w-48 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                OPD
            </th>
            <th scope="col"
                class="w-64 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Inovasi / Inisiator
            </th>
            <th scope="col"
                class="w-28 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Pengembangan
            </th>
            <th scope="col"
                class="w-28 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Penerapan
            </th>
            <th scope="col"
                class="w-28 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Tgl. Input
            </th>
            <th scope="col"
                class="w-48 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Data Dukung
            </th>
            <th scope="col"
                class="w-36 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Status
            </th>
            <th scope="col"
                class="w-36 px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Aksi
            </th>
        </tr>
    </thead>
    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
        @forelse ($inovasis as $inovasi)
            <tr>
                <td class="px-6 py-4 whitespace-normal break-words text-sm text-gray-500 dark:text-gray-400 text-left">
                    {{ $inovasi->nama_opd }}
                </td>
                <td class="px-6 py-4 whitespace-normal break-words text-sm text-gray-900 dark:text-gray-100 text-left">
                    <strong class="text-base">{{ $inovasi->nama_inovasi }}</strong>
                    <br>
                    <span class="text-xs text-gray-500">oleh: {{ $inovasi->inisiator }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                    @if ($inovasi->waktu_pengembangan)
                        {{ \Carbon\Carbon::parse($inovasi->waktu_pengembangan)->format('d-m-Y') }}
                    @else
                        -
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                    @if ($inovasi->waktu_penerapan)
                        {{ \Carbon\Carbon::parse($inovasi->waktu_penerapan)->format('d-m-Y') }}
                    @else
                        -
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                    {{ $inovasi->created_at->format('d-m-Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                    @if ($inovasi->hasAllMandatoryDocuments())
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Wajib Terpenuhi
                        </span>
                    @else
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            Wajib Belum Lengkap
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                    @if ($inovasi->approved_at)
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            Approved
                        </span>
                    @else
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            Belum di ACC
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex items-center space-x-2 justify-center">
                        @can('update', $inovasi)
                            <div x-data="{ tooltip: false }" class="relative">
                                <a href="{{ route('data-dukung.index', $inovasi) }}" @mouseenter="tooltip = true"
                                    @mouseleave="tooltip = false"
                                    class="p-2.5 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-200 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                </a>
                                <div x-show="tooltip" x-cloak
                                    class="absolute z-10 bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-900 rounded-md whitespace-nowrap">
                                    Data Dukung</div>
                            </div>
                            <div x-data="{ tooltip: false }" class="relative">
                                <a href="{{ route('inovasi.edit', $inovasi) }}" @mouseenter="tooltip = true"
                                    @mouseleave="tooltip = false"
                                    class="p-2.5 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-200 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </a>
                                <div x-show="tooltip" x-cloak
                                    class="absolute z-10 bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-900 rounded-md">
                                    Edit</div>
                            </div>
                        @endcan

                        @can('delete', $inovasi)
                            <div x-data="{ tooltip: false }" class="relative">
                                <form action="{{ route('inovasi.destroy', $inovasi) }}" method="POST"
                                    onsubmit="return confirm('Anda yakin ingin menghapus inovasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" @mouseenter="tooltip = true" @mouseleave="tooltip = false"
                                        class="p-2.5 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-200 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                                <div x-show="tooltip" x-cloak
                                    class="absolute z-10 bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-900 rounded-md">
                                    Hapus</div>
                            </div>
                        @endcan

                        @can('approve', $inovasi)
                            @if (!$inovasi->approved_at)
                                <div x-data="{ tooltip: false }" class="relative">
                                    <form action="{{ route('inovasi.approve', $inovasi) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" @mouseenter="tooltip = true" @mouseleave="tooltip = false"
                                            class="p-2.5 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-200 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    <div x-show="tooltip" x-cloak
                                        class="absolute z-10 bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-900 rounded-md">
                                        Approve</div>
                                </div>
                            @endif
                        @endcan
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                    Tidak ada data inovasi yang ditemukan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
