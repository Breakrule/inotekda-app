<table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
    <thead class="bg-slate-50 dark:bg-slate-700/50 sticky top-0 z-10">
        <tr>
            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-12">#</th>
            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama OPD</th>
            <th class="px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-28">Total</th>
            <th class="px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-28">Approved</th>
            <th class="px-4 py-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-40">Rasio</th>
        </tr>
    </thead>
    <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-100 dark:divide-gray-700/50">
        @forelse ($opdStats as $stat)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                <td class="px-4 py-3 text-sm">
                    @if ($loop->iteration <= 3)
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold
                            {{ $loop->iteration === 1 ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400' : '' }}
                            {{ $loop->iteration === 2 ? 'bg-slate-200 text-slate-600 dark:bg-slate-600/30 dark:text-slate-300' : '' }}
                            {{ $loop->iteration === 3 ? 'bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400' : '' }}">
                            {{ $loop->iteration }}
                        </span>
                    @else
                        <span class="text-slate-400 dark:text-slate-500 pl-1.5">{{ $loop->iteration }}</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-sm font-medium text-slate-800 dark:text-slate-200">
                    {{ $stat->nama_opd }}
                </td>
                <td class="px-4 py-3 text-sm text-center">
                    <span class="inline-flex items-center justify-center min-w-[28px] px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300">
                        {{ $stat->total_inovasi }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm text-center">
                    <span class="inline-flex items-center justify-center min-w-[28px] px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                        {{ $stat->total_approved }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm">
                    @php $ratio = $stat->total_inovasi > 0 ? round(($stat->total_approved / $stat->total_inovasi) * 100) : 0; @endphp
                    <div class="flex items-center gap-2">
                        <div class="flex-1 bg-gray-100 dark:bg-slate-700 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-500
                                {{ $ratio >= 80 ? 'bg-emerald-500' : ($ratio >= 50 ? 'bg-amber-500' : 'bg-red-400') }}"
                                style="width: {{ $ratio }}%"></div>
                        </div>
                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400 w-10 text-right">{{ $ratio }}%</span>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">
                    <svg class="mx-auto w-8 h-8 text-slate-300 dark:text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    Belum ada data.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
