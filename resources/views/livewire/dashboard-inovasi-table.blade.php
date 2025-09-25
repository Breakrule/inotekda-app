<div>
    <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Filter & Pencarian Inovasi</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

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
            </div>
            <div class="mt-4 text-right">
                <button wire:click="resetFilters" type="button"
                    class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Reset Filter</button>
            </div>
        </div>
    </div>

        <div class="p-6 text-gray-900 dark:text-gray-100">
            <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
                @include('partials.inovasi-table')
            </div>
            <div class="mt-4">
                {{ $inovasis->links() }}
            </div>
        </div>
    
</div>
