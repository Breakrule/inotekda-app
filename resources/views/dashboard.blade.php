<x-app-layout>
    <div class="py-12">
        <div class="max-w-screen-2xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                    role="alert">
                    <strong class="font-bold">Sukses!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="lg:col-span-1 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Sebaran Inovasi per OPD
                        </h3>
                        <div class="relative mx-auto max-w-xs p-4">
                            <canvas id="opdChart"></canvas>

                            <div id="chartjs-tooltip"
                                class="absolute opacity-0 pointer-events-none bg-gray-900 text-white rounded-lg shadow-lg p-2 text-xs transition-opacity duration-200 border border-gray-700 max-w-xs">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Statistik Inovasi per OPD</h3>
                        <div class="overflow-x-auto max-h-[320px] overflow-y-auto">
                            @include('partials.opd-stats-table')
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @include('partials.filter-search-form')
                    {{-- <div class="mt-6 overflow-x-auto"> --}}
                    <div
                        class="mt-6 overflow-x-auto @if ($inovasis->count() > 10) max-h-[600px] overflow-y-auto @endif">
                        @include('partials.inovasi-table')
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const opdCtx = document.getElementById('opdChart');

            if (opdCtx) {
                // Fungsi untuk menghasilkan warna acak
                function generateColors(count) {
                    const backgroundColors = [];
                    const borderColors = [];
                    for (let i = 0; i < count; i++) {
                        const r = Math.floor(Math.random() * 155) + 100;
                        const g = Math.floor(Math.random() * 155) + 100;
                        const b = Math.floor(Math.random() * 155) + 100;
                        backgroundColors.push(`rgba(${r}, ${g}, ${b}, 0.7)`);
                        borderColors.push(`rgba(${r}, ${g}, ${b}, 1)`);
                    }
                    return {
                        backgroundColors,
                        borderColors
                    };
                }

                const chartData = @json($chartData);
                const chartLabels = @json($chartLabels);
                const chartColors = generateColors(chartData.length);

                // --- Logika untuk Tooltip Kustom ---
                const getOrCreateTooltip = (chart) => {
                    let tooltipEl = chart.canvas.parentNode.querySelector('#chartjs-tooltip');
                    return tooltipEl;
                };

                const externalTooltipHandler = (context) => {
                    const {
                        chart,
                        tooltip
                    } = context;
                    const tooltipEl = getOrCreateTooltip(chart);

                    if (tooltip.opacity === 0) {
                        tooltipEl.style.opacity = 0;
                        return;
                    }

                    if (tooltip.body) {
                        const titleLines = tooltip.title || [];
                        const bodyLines = tooltip.body.map(b => b.lines);

                        let innerHtml =
                            '<div class="font-bold text-sm mb-1" style="white-space: normal; word-wrap: break-word;">' + (
                                titleLines[0] || '') + '</div>';
                        bodyLines.forEach(function(body) {
                            const parts = body[0].split(': ');
                            innerHtml += '<div class="flex justify-between items-center"><span>' + parts[0] +
                                ':</span><span class="font-semibold ml-2">' + parts[1] + '</span></div>';
                        });
                        tooltipEl.innerHTML = innerHtml;
                    }

                    const {
                        offsetLeft: positionX,
                        offsetTop: positionY
                    } = chart.canvas;
                    tooltipEl.style.opacity = 1;
                    tooltipEl.style.left = positionX + tooltip.caretX + 'px';
                    tooltipEl.style.top = positionY + tooltip.caretY + 'px';
                };

                new Chart(opdCtx, {
                    type: 'doughnut',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Jumlah Inovasi',
                            data: chartData,
                            backgroundColor: chartColors.backgroundColors,
                            borderColor: '#fff',
                            borderWidth: 2,
                            hoverOffset: 15
                        }]
                    },
                    options: {
                        layout: {
                            padding: 20
                        },
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            },
                            // Konfigurasi Tooltip Kustom
                            tooltip: {
                                enabled: false, // Nonaktifkan tooltip bawaan
                                external: externalTooltipHandler // Aktifkan handler kustom kita
                            }
                        }
                    }
                });
            }
        </script>
    @endpush
</x-app-layout>
