<div>
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 mb-6">
        <div class="p-5">
            <h3 class="text-base font-semibold text-slate-700 dark:text-slate-200 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Filter & Pencarian Inovasi
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

                <div class="md:col-span-2">
                    <label for="search_query" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Cari Inovasi/Inisiator</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" wire:model.live.debounce.500ms="search" id="search_query"
                            placeholder="Ketik nama inovasi atau inisiator..."
                            class="pl-9 block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 text-sm py-2.5">
                    </div>
                </div>

                <div>
                    <label for="filter_opd" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">OPD</label>
                    <select wire:model.live="opd" id="filter_opd"
                        class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 text-sm py-2.5">
                        <option value="">Semua OPD</option>
                        @foreach ($opdList as $opd_item)
                            <option value="{{ $opd_item->name }}">{{ $opd_item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_status" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                    <select wire:model.live="status" id="filter_status"
                        class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 text-sm py-2.5">
                        <option value="">Semua Status</option>
                        <option value="approved">Approved</option>
                        <option value="pending">Belum di ACC</option>
                    </select>
                </div>

                <div>
                    <label for="filter_perpage" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Tampilkan</label>
                    <select wire:model.live="perPage" id="filter_perpage"
                        class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 text-sm py-2.5">
                        <option value="10">10 per halaman</option>
                        <option value="20">20 per halaman</option>
                        <option value="50">50 per halaman</option>
                        <option value="100">Semua (100)</option>
                    </select>
                </div>

            </div>

            <div class="mt-5 flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0 pt-4 border-t border-gray-100 dark:border-slate-700">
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
                        }" class="flex items-center gap-2">
                            <button @click="buildUrl('excel')" type="button"
                                class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-300 dark:border-emerald-800/30 dark:hover:bg-emerald-900/30 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Excel
                            </button>
                            <button @click="buildUrl('pdf')" type="button"
                                class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800/30 dark:hover:bg-red-900/30 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                PDF
                            </button>
                        </div>
                    @endif
                </div>
                <button wire:click="resetFilters" type="button"
                    class="inline-flex items-center text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700">
        <div class="p-5 text-gray-900 dark:text-gray-100">
            <div class="overflow-x-auto max-h-[600px] overflow-y-auto rounded-xl border border-gray-100 dark:border-slate-700">
                @include('partials.inovasi-table', ['inovasis' => $inovasis, 'mandatorySlugs' => $mandatorySlugs])
            </div>
            <div class="mt-4">
                {{ $inovasis->links(data: ['scrollTo' => false]) }}
            </div>
        </div>
    </div>
</div>
