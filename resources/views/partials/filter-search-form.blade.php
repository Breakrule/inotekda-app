<div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg mb-6">
    <div class="p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Filter & Pencarian Inovasi</h3>
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="filter_opd" class="block text-sm font-medium text-gray-700 dark:text-gray-300">OPD</label>
                    <select id="filter_opd" name="opd" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua OPD</option>
                        @foreach ($opdList as $opd_filter)
                            <option value="{{ $opd_filter->nama_opd }}" {{ request('opd') == $opd_filter->nama_opd ? 'selected' : '' }}>
                                {{ $opd_filter->nama_opd }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select id="filter_status" name="status" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum di ACC</option>
                    </select>
                </div>

                <div>
                    <label for="search_query" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari Inovasi / Inisiator</label>
                    <input type="text" name="search" id="search_query" value="{{ request('search') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Ketik di sini...">
                </div>
            </div>
            <div class="mt-4 text-right">
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Reset Filter</a>
                <button type="submit" class="ml-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                    Cari / Filter
                </button>
            </div>
        </form>
    </div>
</div>
