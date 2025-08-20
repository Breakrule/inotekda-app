<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot> --}}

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
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Grafik Sebaran Inovasi</h3>
                        <div class="relative mx-auto max-w-xs">
                            <canvas id="opdChart"></canvas>

                            <div id="chartjs-tooltip"
                                class="absolute opacity-0 pointer-events-none bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded-lg shadow-lg p-2 text-sm transition-opacity duration-200 border border-gray-200 dark:border-gray-700 max-w-xs">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Statistik Inovasi per OPD</h3>
                        <div class="overflow-x-auto max-h-[320px] overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Peringkat</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Nama OPD</th>
                                        <th
                                            class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Total Inovasi</th>
                                        <th
                                            class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Approved</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($opdStats as $stat)
                                        <tr>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $loop->iteration }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">
                                                {{ $stat->nama_opd }}</td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 dark:text-gray-300">
                                                {{ $stat->total_inovasi }}</td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 dark:text-gray-300">
                                                {{ $stat->total_approved }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4"
                                                class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada data.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Daftar Inovasi Terbaru</h3>
                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Filter & Pencarian
                                Inovasi</h3>
                            <form action="{{ route('dashboard') }}" method="GET">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label for="filter_opd"
                                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">OPD</label>
                                        <select id="filter_opd" name="opd"
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">Semua OPD</option>
                                            @foreach ($opdList as $opd_filter)
                                                <option value="{{ $opd_filter->nama_opd }}"
                                                    {{ request('opd') == $opd_filter->nama_opd ? 'selected' : '' }}>
                                                    {{ $opd_filter->nama_opd }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="filter_status"
                                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                        <select id="filter_status" name="status"
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">Semua Status</option>
                                            <option value="approved"
                                                {{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                                            </option>
                                            <option value="pending"
                                                {{ request('status') == 'pending' ? 'selected' : '' }}>Belum di ACC
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="search_query"
                                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari
                                            Inovasi / Inisiator</label>
                                        <input type="text" name="search" id="search_query"
                                            value="{{ request('search') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            placeholder="Ketik di sini...">
                                    </div>
                                </div>
                                <div class="mt-4 text-right">
                                    <a href="{{ route('dashboard') }}"
                                        class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Reset
                                        Filter</a>
                                    <button type="submit"
                                        class="ml-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                                        Cari / Filter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        @include('partials.inovasi-table')
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('opdChart');

            if (ctx) {
                // ... (Fungsi generateColors tetap sama) ...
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

                // --- (BARU) Logika untuk Tooltip Kustom ---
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
                            '<div class="font-bold text-base mb-1" style="white-space: normal; word-wrap: break-word;">' + (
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

                new Chart(ctx, {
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
                            padding: {
                                top: 10,
                                bottom: 10,
                                left: 10,
                                right: 10
                            }
                        },
                        cutout: 60,
                        maintainAspectRatio: false,
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: '#4B5563', // Warna teks label
                                    font: {
                                        size: 14 // Ukuran font label
                                    }
                                }
                            },
                            // --- (UBAH) Konfigurasi Tooltip ---
                            tooltip: {
                                enabled: false, // Nonaktifkan tooltip bawaan
                                external: externalTooltipHandler // Aktifkan handler kustom kita
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            // --- (UBAH) Konfigurasi Tooltip ---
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
