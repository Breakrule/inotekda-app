<div>
    <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Filter & Pencarian Inovasi</h3>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

                <div class="md:col-span-2">
                    <label for="search_query" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari
                        Inovasi/Inisiator</label>
                    <input type="text" wire:model.live.debounce.500ms="search" id="search_query"
                        placeholder="Ketik untuk mencari..."
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="filter_opd"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">OPD</label>
                    <select wire:model.live="opd" id="filter_opd"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua OPD</option>
                        @foreach ($opdList as $opd_item)
                            <option value="{{ $opd_item->name }}">{{ $opd_item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_status"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select wire:model.live="status" id="filter_status"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="approved">Approved</option>
                        <option value="pending">Belum di ACC</option>
                    </select>
                </div>

                <div>
                    <label for="filter_perpage"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tampilkan</label>
                    <select wire:model.live="perPage" id="filter_perpage"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="10">10 per halaman</option>
                        <option value="20">20 per halaman</option>
                        <option value="50">50 per halaman</option>
                        <option value="100">Semua (100)</option>
                    </select>
                </div>

            </div>

            <div class="mt-6 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <div>
                    @if (auth()->user()->isSuperAdmin())
                        <div x-data="{
                            buildUrl(exportType) {
                                const queryParams = new URLSearchParams({
                                    search: @js($search),
                                    opd: @js($opd),
                                    status: @js($status),
                                }).toString();
                                const baseUrl = exportType === 'excel' ? '{{ route('laporan.excel') }}' : '{{ route('laporan.pdf') }}';
                                window.location.href = baseUrl + '?' + queryParams;
                            }
                        }">
                            <button @click="buildUrl('excel')" type="button"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Excel
                            </button>
                            <button @click="buildUrl('pdf')" type="button"
                                class="ml-2 inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                PDF
                            </button>
                        </div>
                    @endif
                </div>
                <div class="text-right">
                    <button wire:click="resetFilters" type="button"
                        class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Reset Filter</button>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
                @include('partials.inovasi-table', ['inovasis' => $inovasis])
            </div>
            <div class="mt-4">
                {{ $inovasis->links(data: ['scrollTo' => false]) }}
            </div>
        </div>
    </div>
</div>
