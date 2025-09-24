<table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
        <tr>
            <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                OPD</th>
            <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Inovasi / Inisiator</th>
            <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Tgl. Input</th>
            <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Proposal</th>
            <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Data Dukung</th>
            <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Status</th>
            <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
        @forelse ($inovasis as $inovasi)
            <tr>
                <td class="px-6 py-4 text-sm md:text-base text-gray-600 dark:text-gray-300">{{ $inovasi->nama_opd }}
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm md:text-base font-medium text-gray-900 dark:text-gray-100">
                        {{ $inovasi->nama_inovasi }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">oleh: {{ $inovasi->inisiator }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                    {{ $inovasi->created_at->format('d-m-Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                        class="text-indigo-600 dark:text-indigo-400 hover:underline">Lihat File</a>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if ($inovasi->hasAllMandatoryDocuments())
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Wajib
                            Terpenuhi</span>
                    @else
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Wajib
                            Belum Lengkap</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if ($inovasi->approved_at)
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-le="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Approved
                        </span>
                    @else
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                            Belum di ACC
                        </span>
                    @endif
                </td>

                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <!-- (BARU) BLOK UNTUK DEBUGGING -->
                    <div class="text-xs text-red-500">
                        Auth ID: {{ auth()->id() }} <br>
                        Inovasi User ID: {{ $inovasi->user_id }} <br>
                        Is Owner: {{ auth()->id() === $inovasi->user_id ? 'YA' : 'TIDAK' }}
                    </div>
                    <div class="flex items-center space-x-1">
                        <!-- (DIUBAH) Gunakan pengecekan eksplisit -->
                        @can('update', $inovasi)
                            <div x-data="{ tooltip: false }" class="relative">
                                <button type="button"
                                    @click="window.location.href='{{ route('data-dukung.index', $inovasi) }}'"
                                    @mouseenter="tooltip = true" @mouseleave="tooltip = false"
                                    class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                </button>
                                <div x-show="tooltip" x-cloak
                                    class="absolute z-10 bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-900 rounded-md whitespace-nowrap">
                                    Data Dukung</div>
                            </div>
                            <!-- Tombol Edit -->
                            <div x-data="{ tooltip: false }" class="relative">
                                <button type="button"
                                    @click="window.location.href='{{ route('inovasi.edit', $inovasi) }}'"
                                    @mouseenter="tooltip = true" @mouseleave="tooltip = false"
                                    class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </button>
                                <div x-show="tooltip" x-cloak
                                    class="absolute z-10 bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 text-xs text-white bg-gray-900 rounded-md">
                                    Edit</div>
                            </div>
                        @endcan
                        <!-- Tombol Hapus -->
                        @can('delete', $inovasi)
                            <div x-data="{ tooltip: false }" class="relative">
                                <form action="{{ route('inovasi.destroy', $inovasi) }}" method="POST"
                                    onsubmit="return confirm('Anda yakin ingin menghapus inovasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" @mouseenter="tooltip = true" @mouseleave="tooltip = false"
                                        class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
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
                        <!-- Tombol Approve -->
                        @can('approve', $inovasi)
                            @if (!$inovasi->approved_at)
                                <div x-data="{ tooltip: false }" class="relative">
                                    <form action="{{ route('inovasi.approve', $inovasi) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" @mouseenter="tooltip = true" @mouseleave="tooltip = false"
                                            class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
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
                <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada
                    data inovasi yang diinput.</td>
            </tr>
        @endforelse
    </tbody>
</table>
