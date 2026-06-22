<x-app-layout>
    <div class="py-8">
        <div class="max-w-screen-2xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 flex items-center bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800/30 text-emerald-700 dark:text-emerald-300 px-5 py-4 rounded-xl"
                    role="alert">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <div>
                        <span class="font-semibold">Sukses!</span>
                        <span class="ml-1">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{-- Stat Cards Row --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                {{-- Total Inovasi --}}
                <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
                    <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full bg-indigo-100 dark:bg-indigo-900/30 opacity-60"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            </div>
                        </div>
                        <div class="text-3xl font-extrabold text-slate-800 dark:text-slate-100">{{ $totalInovasi }}</div>
                        <div class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-0.5">Total Inovasi</div>
                    </div>
                </div>

                {{-- Approved --}}
                <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
                    <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full bg-emerald-100 dark:bg-emerald-900/30 opacity-60"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="text-3xl font-extrabold text-slate-800 dark:text-slate-100">{{ $totalApproved }}</div>
                        <div class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-0.5">Disetujui</div>
                        @if ($totalInovasi > 0)
                            <div class="mt-2 w-full bg-gray-100 dark:bg-slate-700 rounded-full h-1.5">
                                <div class="bg-emerald-500 h-1.5 rounded-full transition-all duration-500" style="width: {{ round(($totalApproved / $totalInovasi) * 100) }}%"></div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Pending --}}
                <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
                    <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full bg-amber-100 dark:bg-amber-900/30 opacity-60"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="text-3xl font-extrabold text-slate-800 dark:text-slate-100">{{ $totalPending }}</div>
                        <div class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-0.5">Menunggu ACC</div>
                    </div>
                </div>

                {{-- Featured --}}
                <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
                    <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full bg-yellow-100 dark:bg-yellow-900/30 opacity-60"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-yellow-400 to-amber-500 flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            </div>
                        </div>
                        <div class="text-3xl font-extrabold text-slate-800 dark:text-slate-100">{{ $totalFeatured }}</div>
                        <div class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-0.5">Unggulan</div>
                    </div>
                </div>
            </div>

            {{-- Quick Stats: Jenis & Tahapan --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                {{-- Jenis Breakdown --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
                    <h4 class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                        Berdasarkan Jenis
                    </h4>
                    <div class="flex items-center gap-4">
                        <div class="flex-1 bg-blue-50 dark:bg-blue-900/20 rounded-xl p-3 text-center border border-blue-100 dark:border-blue-800/30">
                            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $jenisDigital }}</div>
                            <div class="text-xs text-blue-500/70 dark:text-blue-400/70 font-medium mt-0.5">Digital</div>
                        </div>
                        <div class="flex-1 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-3 text-center border border-emerald-100 dark:border-emerald-800/30">
                            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $jenisNonDigital }}</div>
                            <div class="text-xs text-emerald-500/70 dark:text-emerald-400/70 font-medium mt-0.5">Non Digital</div>
                        </div>
                    </div>
                </div>

                {{-- Tahapan Breakdown --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
                    <h4 class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Berdasarkan Tahapan
                    </h4>
                    <div class="flex items-center gap-3">
                        <div class="flex-1 bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-3 text-center border border-indigo-100 dark:border-indigo-800/30">
                            <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $tahapanStats['Inisiatif'] ?? 0 }}</div>
                            <div class="text-xs text-indigo-500/70 dark:text-indigo-400/70 font-medium mt-0.5">Inisiatif</div>
                        </div>
                        <div class="flex-1 bg-amber-50 dark:bg-amber-900/20 rounded-xl p-3 text-center border border-amber-100 dark:border-amber-800/30">
                            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $tahapanStats['Uji Coba'] ?? 0 }}</div>
                            <div class="text-xs text-amber-500/70 dark:text-amber-400/70 font-medium mt-0.5">Uji Coba</div>
                        </div>
                        <div class="flex-1 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-3 text-center border border-emerald-100 dark:border-emerald-800/30">
                            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $tahapanStats['Penerapan'] ?? 0 }}</div>
                            <div class="text-xs text-emerald-500/70 dark:text-emerald-400/70 font-medium mt-0.5">Penerapan</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Chart & OPD Stats Table --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="lg:col-span-1 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700">
                    <div class="p-6">
                        <h3 class="text-base font-semibold text-slate-700 dark:text-slate-200 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                            Sebaran per OPD
                        </h3>
                        <div class="relative mx-auto max-w-[280px] p-2">
                            <canvas id="opdChart"></canvas>
                            <div id="chartjs-tooltip"
                                class="absolute opacity-0 pointer-events-none bg-slate-900 text-white rounded-xl shadow-xl p-3 text-xs transition-opacity duration-200 border border-slate-700/50 max-w-xs backdrop-blur-sm">
                            </div>
                        </div>
                        <div class="mt-4 text-center text-xs text-slate-400 dark:text-slate-500">
                            Hover pada area chart untuk melihat detail
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-base font-semibold text-slate-700 dark:text-slate-200 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            Statistik Inovasi per OPD
                        </h3>
                        <div class="overflow-x-auto max-h-[350px] overflow-y-auto rounded-xl border border-gray-100 dark:border-slate-700">
                            @include('partials.opd-stats-table')
                        </div>
                    </div>
                </div>
            </div>

            {{-- Livewire Table --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <livewire:dashboard-inovasi-table />
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"
            crossorigin="anonymous"
            onerror="document.getElementById('opdChart')?.closest('.lg\\:col-span-1')?.querySelector('.text-center')?.remove(); document.getElementById('opdChart')?.parentElement?.insertAdjacentHTML('afterend', '<p class=\'text-center text-sm text-red-400 py-4\'>Chart library gagal dimuat. Periksa koneksi internet Anda.</p>')"></script>
        <script>
            const opdCtx = document.getElementById('opdChart');

            if (opdCtx && typeof Chart !== 'undefined') {
                // Curated color palette (indigo → teal → emerald → amber spectrum)
                const colorPalette = [
                    '#6366f1', '#818cf8', '#a78bfa', '#c084fc', '#e879f9',
                    '#f472b6', '#fb7185', '#f87171', '#fb923c', '#fbbf24',
                    '#facc15', '#a3e635', '#4ade80', '#34d399', '#2dd4bf',
                    '#22d3ee', '#38bdf8', '#60a5fa', '#818cf8', '#a78bfa',
                    '#c4b5fd', '#ddd6fe', '#e9d5ff', '#f5d0fe', '#fce7f3',
                    '#ffe4e6', '#fed7aa', '#fef08a', '#d9f99d', '#bbf7d0',
                    '#a7f3d0', '#99f6e4', '#a5f3fc', '#bae6fd', '#bfdbfe',
                    '#c7d2fe', '#ddd6fe', '#e9d5ff', '#fbcfe8', '#fecdd3',
                    '#ededed', '#d4d4d8', '#a1a1aa', '#71717a', '#52525b',
                    '#3f3f46', '#27272a', '#f5f5f4', '#d6d3d1', '#a8a29e'
                ];

                const chartData = @json($chartData);
                const chartLabels = @json($chartLabels);

                // --- Custom Tooltip ---
                const getOrCreateTooltip = (chart) => {
                    return chart.canvas.parentNode.querySelector('#chartjs-tooltip');
                };

                const externalTooltipHandler = (context) => {
                    const { chart, tooltip } = context;
                    const tooltipEl = getOrCreateTooltip(chart);

                    if (tooltip.opacity === 0) {
                        tooltipEl.style.opacity = 0;
                        return;
                    }

                    if (tooltip.body) {
                        const titleLines = tooltip.title || [];
                        const bodyLines = tooltip.body.map(b => b.lines);

                        let innerHtml = '<div style="font-weight:700; font-size:13px; margin-bottom:4px; white-space:normal; word-wrap:break-word; max-width:200px;">' + (titleLines[0] || '') + '</div>';
                        bodyLines.forEach(function(body) {
                            const parts = body[0].split(': ');
                            innerHtml += '<div style="display:flex; justify-content:space-between; align-items:center; gap:8px;"><span style="color:#94a3b8;">' + parts[0] + ':</span><span style="font-weight:700; color:#fff;">' + parts[1] + '</span></div>';
                        });
                        tooltipEl.innerHTML = innerHtml;
                    }

                    // Use canvas-relative positioning within the relative container
                    const canvasRect = chart.canvas.getBoundingClientRect();
                    const containerRect = chart.canvas.parentNode.getBoundingClientRect();

                    tooltipEl.style.opacity = 1;
                    tooltipEl.style.left = (canvasRect.left - containerRect.left + tooltip.caretX) + 'px';
                    tooltipEl.style.top = (canvasRect.top - containerRect.top + tooltip.caretY) + 'px';
                };

                new Chart(opdCtx, {
                    type: 'doughnut',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Jumlah Inovasi',
                            data: chartData,
                            backgroundColor: colorPalette.slice(0, chartData.length),
                            borderColor: '#ffffff',
                            borderWidth: 2,
                            hoverOffset: 12,
                            hoverBorderWidth: 3,
                        }]
                    },
                    options: {
                        layout: { padding: 15 },
                        responsive: true,
                        cutout: '60%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: false,
                                external: externalTooltipHandler
                            }
                        },
                        animation: {
                            animateRotate: true,
                            animateScale: true,
                            duration: 800,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }
        </script>
    @endpush
</x-app-layout>
