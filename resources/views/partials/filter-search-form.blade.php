<div class="bg-white dark:bg-slate-800 p-4 rounded-lg shadow-lg">
    <!-- (DIUBAH) Tambahkan kembali x-data dan x-ref pada form -->
    <form x-data x-ref="filterForm" action="{{ $formAction }}" method="GET"
        class="flex flex-col md:flex-row md:items-end gap-4">

        <!-- Filter Inovasi/Inisiator -->
        <div class="w-full md:flex-1">
            <label for="search_query" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Filter
                berdasarkan Nama Inovasi/Inisiator</label>
            <!-- (DIUBAH) Tambahkan kembali event listener Alpine.js -->
            <input type="text" name="search" id="search_query" value="{{ request('search') }}"
                placeholder="Ketik untuk mencari otomatis..." @input.debounce.500ms="$refs.filterForm.submit()"
                class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        <!-- Filter OPD -->
        <div class="w-full md:w-1/3">
            <label for="filter_opd" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Filter
                berdasarkan OPD</label>
            <!-- (DIUBAH) Tambahkan kembali event listener Alpine.js -->
            <select name="opd" id="filter_opd" @change="$refs.filterForm.submit()"
                class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua OPD</option>
                @foreach ($opdList as $opd)
                    <option value="{{ $opd->name }}" {{ request('opd') == $opd->name ? 'selected' : '' }}>
                        {{ $opd->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex-shrink-0 flex items-center space-x-2">
            <!-- Tombol Search kini opsional karena pencarian sudah otomatis -->
            {{-- <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-500 transition-colors">
                Search
            </button> --}}
            <a href="{{ $resetUrl }}"
                class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700">
                Reset
            </a>
        </div>

    </form>
</div>
