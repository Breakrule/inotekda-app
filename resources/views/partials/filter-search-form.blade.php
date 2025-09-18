<!-- KARTU UNTUK FILTER DAN SEARCH -->
<div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg mb-6">
    <div class="p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Filter & Pencarian Inovasi</h3>
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Filter OPD -->
                <div>
                    <label for="filter_opd" class="block text-sm font-medium text-gray-700 dark:text-gray-300">OPD</label>
                    <select id="filter_opd" name="opd"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua OPD</option>
                        @foreach ($opdList as $opd_filter)
                            <option value="{{ $opd_filter->name }}"
                                {{ request('opd') == $opd_filter->name ? 'selected' : '' }}>
                                {{ $opd_filter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status -->
                <div>
                    <label for="filter_status"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select id="filter_status" name="status"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                        </option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum di ACC
                        </option>
                    </select>
                </div>

                <!-- Search Input -->
                <div>
                    <label for="search_query" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari
                        Inovasi / Inisiator</label>
                    <input type="text" name="search" id="search_query" value="{{ request('search') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Ketik di sini...">
                </div>
            </div>

            <!-- Tombol Aksi Bawah -->
            <div class="mt-6 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <!-- Tombol Ekspor (hanya untuk Admin) -->
                <div>
                    @if (auth()->user()->isSuperAdmin())
                        <div x-data="{
                            buildUrl(exportType) {
                                // Ambil semua parameter filter dari URL saat ini
                                const queryParams = new URLSearchParams(window.location.search);
                        
                                // Tentukan URL dasar untuk ekspor
                                const baseUrl = exportType === 'excel' ? '{{ route('laporan.excel') }}' : '{{ route('laporan.pdf') }}';
                        
                                // Gabungkan URL dasar dengan parameter filter
                                window.location.href = baseUrl + '?' + queryParams.toString();
                            }
                        }">
                            <button @click="buildUrl('excel')" type="button"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Excel
                            </button>
                            <button @click="buildUrl('pdf')" type="button"
                                class="ml-2 inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                PDF
                            </button>
                        </div>
                    @endif
                </div>
                <!-- Tombol Filter & Reset -->
                <div class="text-right">
                    <a href="{{ route('dashboard') }}"
                        class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Reset Filter</a>
                    <button type="submit"
                        class="ml-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        Cari / Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
