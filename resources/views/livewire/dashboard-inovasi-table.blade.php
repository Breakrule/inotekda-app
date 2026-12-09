<div>
    {{-- ── Filter Panel ──────────────────────────────────────────────────────── --}}
    <div class="bg-slate-50/60 dark:bg-slate-900/40 rounded-2xl border border-gray-100 dark:border-slate-700/60 mb-5 p-5">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

            {{-- Search --}}
            <div class="md:col-span-2">
                <label for="search_query" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Cari Inovasi / Inisiator</label>
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" wire:model.live.debounce.500ms="search" id="search_query"
                        placeholder="Ketik nama inovasi atau inisiator..."
                        class="pl-10 block w-full rounded-xl border-gray-200 dark:bg-slate-700/60 dark:border-slate-600/60 dark:text-slate-200 dark:placeholder-slate-500 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-700/40 text-sm py-2.5 transition-shadow">
                    <div wire:loading wire:target="search" class="absolute right-3 top-1/2 -translate-y-1/2">
                        <svg class="animate-spin h-4 w-4 text-indigo-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </div>
                </div>
            </div>

            {{-- OPD --}}
            <div>
                <label for="filter_opd" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">OPD</label>
                <select wire:model.live="opd" id="filter_opd"
                    class="block w-full rounded-xl border-gray-200 dark:bg-slate-700/60 dark:border-slate-600/60 dark:text-slate-200 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-700/40 text-sm py-2.5 transition-shadow">
                    <option value="">Semua OPD</option>
                    @foreach ($opdList as $opd_item)
                        <option value="{{ $opd_item->name }}">{{ $opd_item->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label for="filter_status" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                <select wire:model.live="status" id="filter_status"
                    class="block w-full rounded-xl border-gray-200 dark:bg-slate-700/60 dark:border-slate-600/60 dark:text-slate-200 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-700/40 text-sm py-2.5 transition-shadow">
                    <option value="">Semua Status</option>
                    <option value="approved">✅ Approved</option>
                    <option value="pending">🕐 Belum di ACC</option>
                </select>
            </div>

            {{-- Per-page --}}
            <div>
                <label for="filter_perpage" class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Tampilkan</label>
                <select wire:model.live="perPage" id="filter_perpage"
                    class="block w-full rounded-xl border-gray-200 dark:bg-slate-700/60 dark:border-slate-600/60 dark:text-slate-200 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-700/40 text-sm py-2.5 transition-shadow">
                    <option value="10">10 per halaman</option>
                    <option value="20">20 per halaman</option>
                    <option value="50">50 per halaman</option>
                    <option value="100">Semua (100)</option>
                </select>
            </div>

        </div>

        <div class="mt-4 flex flex-col sm:flex-row justify-between items-center gap-3 pt-4 border-t border-gray-100 dark:border-slate-700/50">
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
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-300 dark:border-emerald-800/40 dark:hover:bg-emerald-900/30 transition-all hover:shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Ekspor Excel
                        </button>
                        <button @click="buildUrl('pdf')" type="button"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800/40 dark:hover:bg-red-900/30 transition-all hover:shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Ekspor PDF
                        </button>
                    </div>
                @endif
            </div>
            <button wire:click="resetFilters" type="button"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors hover:bg-indigo-50 dark:hover:bg-indigo-900/20 px-3 py-1.5 rounded-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Reset Filter
            </button>
        </div>
    </div>

    {{-- ── Data Table ─────────────────────────────────────────────────────────── --}}
    <div class="overflow-x-auto max-h-[600px] overflow-y-auto rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm" wire:loading.class="opacity-60 pointer-events-none">
        @include('partials.inovasi-table', ['inovasis' => $inovasis, 'mandatorySlugs' => $mandatorySlugs])
    </div>
    <div class="mt-5">
        {{ $inovasis->links(data: ['scrollTo' => false]) }}
    </div>
</div>
