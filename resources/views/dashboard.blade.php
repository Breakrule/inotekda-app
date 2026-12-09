<x-app-layout>
    <div class="py-8">
        <div class="max-w-screen-2xl mx-auto sm:px-6 lg:px-8 space-y-7">

            @if (session('success'))
                <div class="flex items-center bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-300 px-5 py-4 rounded-2xl gap-3 shadow-sm"
                    role="alert">
                    <div class="flex-shrink-0 w-9 h-9 rounded-full bg-emerald-100 dark:bg-emerald-800/40 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div>
                        <span class="font-bold text-emerald-800 dark:text-emerald-200">Sukses!</span>
                        <span class="ml-1 text-sm">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{-- ── Hero Welcome Banner ──────────────────────────────────────────── --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-500 to-purple-600 dark:from-indigo-700 dark:via-indigo-600 dark:to-purple-700 shadow-xl">
                {{-- Decorative blobs --}}
                <div class="absolute -top-12 -right-12 w-64 h-64 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-16 -left-8 w-56 h-56 rounded-full bg-purple-400/20 blur-2xl pointer-events-none"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-32 rounded-full bg-indigo-300/10 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 px-8 py-8 md:py-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1 mb-4">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-xs font-semibold text-white/90 tracking-wide uppercase">Dashboard Aktif</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight tracking-tight">
                            Selamat datang, <br class="hidden md:block"><span class="text-indigo-200">{{ Auth::user()->name }}</span>
                        </h1>
                        <p class="text-indigo-200 text-sm mt-2 font-medium">Panel kontrol inovasi daerah Kabupaten Kotabaru — data real-time.</p>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <a href="{{ route('inovasi.create') }}"
                           class="inline-flex items-center gap-2 bg-white hover:bg-indigo-50 text-indigo-700 font-semibold text-sm px-5 py-3 rounded-2xl shadow-lg transition-all hover:shadow-xl hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Inovasi
                        </a>
                        <a href="{{ route('portal.galery') }}"
                           class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white font-semibold text-sm px-5 py-3 rounded-2xl border border-white/30 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M3 8h12a2 2 0 012 2v4a2 2 0 01-2 2H3a2 2 0 01-2-2V10a2 2 0 012-2z"/></svg>
                            Lihat Portal
                        </a>
                    </div>
                </div>
            </div>

            {{-- ── KPI Stat Cards ────────────────────────────────────────────────── --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">

                {{-- Total Inovasi --}}
                <div class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 p-6">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-transparent dark:from-indigo-950/30 dark:to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none rounded-2xl"></div>
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-indigo-100 dark:bg-indigo-900/30 opacity-40 group-hover:opacity-70 transition-opacity pointer-events-none"></div>
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center shadow-md shadow-indigo-200 dark:shadow-indigo-900/40 mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        </div>
                        <div class="text-4xl font-black text-slate-800 dark:text-slate-100 tabular-nums">{{ $totalInovasi }}</div>
                        <div class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1">Total Inovasi</div>
                    </div>
                </div>

                {{-- Disetujui --}}
                <div class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 p-6">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 to-transparent dark:from-emerald-950/30 dark:to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none rounded-2xl"></div>
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-emerald-100 dark:bg-emerald-900/30 opacity-40 group-hover:opacity-70 transition-opacity pointer-events-none"></div>
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-md shadow-emerald-200 dark:shadow-emerald-900/40 mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="text-4xl font-black text-slate-800 dark:text-slate-100 tabular-nums">{{ $totalApproved }}</div>
                        <div class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1">Disetujui</div>
                        @if ($totalInovasi > 0)
                            <div class="mt-3 w-full bg-gray-100 dark:bg-slate-700 rounded-full h-1.5">
                                <div class="bg-gradient-to-r from-emerald-400 to-emerald-600 h-1.5 rounded-full transition-all duration-700" style="width: {{ round(($totalApproved / $totalInovasi) * 100) }}%"></div>
                            </div>
                            <div class="text-xs text-emerald-600 dark:text-emerald-400 font-bold mt-1 tabular-nums">{{ round(($totalApproved / $totalInovasi) * 100) }}% dari total</div>
                        @endif
                    </div>
                </div>

                {{-- Menunggu ACC --}}
                <div class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 p-6">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-50 to-transparent dark:from-amber-950/30 dark:to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none rounded-2xl"></div>
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-amber-100 dark:bg-amber-900/30 opacity-40 group-hover:opacity-70 transition-opacity pointer-events-none"></div>
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-md shadow-amber-200 dark:shadow-amber-900/40 mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="text-4xl font-black text-slate-800 dark:text-slate-100 tabular-nums">{{ $totalPending }}</div>
                        <div class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1">Menunggu ACC</div>
                        @if ($totalPending > 0)
                            <div class="inline-flex items-center gap-1 mt-2 text-xs font-bold text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/30 px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Perlu ditindaklanjuti
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Unggulan --}}
                <div class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 p-6">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50 to-transparent dark:from-yellow-950/30 dark:to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none rounded-2xl"></div>
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-yellow-100 dark:bg-yellow-900/30 opacity-40 group-hover:opacity-70 transition-opacity pointer-events-none"></div>
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-yellow-400 to-amber-500 flex items-center justify-center shadow-md shadow-yellow-200 dark:shadow-yellow-900/40 mb-4">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <div class="text-4xl font-black text-slate-800 dark:text-slate-100 tabular-nums">{{ $totalFeatured }}</div>
                        <div class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1">Unggulan</div>
                    </div>
                </div>
            </div>

            {{-- ── Jenis & Tahapan Breakdown ─────────────────────────────────────── --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Jenis Breakdown --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                        </div>
                        <h4 class="text-base font-bold text-slate-700 dark:text-slate-200">Berdasarkan Jenis</h4>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-5 text-white shadow-md shadow-blue-200 dark:shadow-blue-900/40">
                            <div class="absolute -bottom-4 -right-4 w-20 h-20 rounded-full bg-white/10"></div>
                            <div class="relative">
                                <div class="text-3xl font-black tabular-nums">{{ $jenisDigital }}</div>
                                <div class="text-sm font-semibold text-blue-100 mt-1">Digital</div>
                            </div>
                        </div>
                        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-5 text-white shadow-md shadow-emerald-200 dark:shadow-emerald-900/40">
                            <div class="absolute -bottom-4 -right-4 w-20 h-20 rounded-full bg-white/10"></div>
                            <div class="relative">
                                <div class="text-3xl font-black tabular-nums">{{ $jenisNonDigital }}</div>
                                <div class="text-sm font-semibold text-emerald-100 mt-1">Non-Digital</div>
                            </div>
                        </div>
                    </div>
                    @if($totalInovasi > 0)
                        <div class="mt-5">
                            <div class="flex justify-between text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">
                                <span>Rasio Digital vs Non-Digital</span>
                                <span class="tabular-nums">{{ round(($jenisDigital / $totalInovasi) * 100) }}%</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-gray-100 dark:bg-slate-700 overflow-hidden flex">
                                <div class="h-full bg-gradient-to-r from-blue-400 to-blue-600 transition-all duration-700" style="width: {{ round(($jenisDigital / $totalInovasi) * 100) }}%"></div>
                                <div class="h-full bg-gradient-to-r from-emerald-400 to-teal-600 flex-1 transition-all duration-700"></div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Tahapan Breakdown --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 rounded-xl bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <h4 class="text-base font-bold text-slate-700 dark:text-slate-200">Berdasarkan Tahapan</h4>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="text-center p-4 rounded-2xl bg-gradient-to-b from-indigo-50 to-indigo-100/50 dark:from-indigo-900/30 dark:to-indigo-900/20 border border-indigo-100 dark:border-indigo-800/40">
                            <div class="text-2xl font-black text-indigo-700 dark:text-indigo-300 tabular-nums">{{ $tahapanStats['Inisiatif'] ?? 0 }}</div>
                            <div class="text-xs font-bold text-indigo-500 dark:text-indigo-400 mt-1 uppercase tracking-wide">Inisiatif</div>
                        </div>
                        <div class="text-center p-4 rounded-2xl bg-gradient-to-b from-amber-50 to-amber-100/50 dark:from-amber-900/30 dark:to-amber-900/20 border border-amber-100 dark:border-amber-800/40">
                            <div class="text-2xl font-black text-amber-700 dark:text-amber-300 tabular-nums">{{ $tahapanStats['Uji Coba'] ?? 0 }}</div>
                            <div class="text-xs font-bold text-amber-500 dark:text-amber-400 mt-1 uppercase tracking-wide">Uji Coba</div>
                        </div>
                        <div class="text-center p-4 rounded-2xl bg-gradient-to-b from-emerald-50 to-emerald-100/50 dark:from-emerald-900/30 dark:to-emerald-900/20 border border-emerald-100 dark:border-emerald-800/40">
                            <div class="text-2xl font-black text-emerald-700 dark:text-emerald-300 tabular-nums">{{ $tahapanStats['Penerapan'] ?? 0 }}</div>
                            <div class="text-xs font-bold text-emerald-500 dark:text-emerald-400 mt-1 uppercase tracking-wide">Penerapan</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Chart & OPD Stats Table ───────────────────────────────────────── --}}
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

                {{-- Doughnut Chart --}}
                <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm p-6 flex flex-col">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-700 dark:text-slate-200">Sebaran per OPD</h3>
                    </div>
                    <div class="flex-1 flex flex-col items-center justify-center">
                        <div class="relative mx-auto w-full max-w-[260px] aspect-square p-3">
                            <canvas id="opdChart"></canvas>
                            <div id="chartjs-tooltip"
                                class="absolute opacity-0 pointer-events-none bg-slate-900 text-white rounded-2xl shadow-2xl p-3.5 text-xs transition-opacity duration-150 border border-slate-700/50 max-w-xs backdrop-blur-sm z-10">
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-400 dark:text-slate-500 text-center">Hover pada area chart untuk detail OPD</p>
                    </div>
                </div>

                {{-- OPD Stats Table --}}
                <div class="lg:col-span-3 bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm p-6 flex flex-col">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-700 dark:text-slate-200">Statistik Inovasi per OPD</h3>
                    </div>
                    <div class="flex-1 overflow-x-auto max-h-[340px] overflow-y-auto rounded-xl border border-gray-100 dark:border-slate-700/60">
                        @include('partials.opd-stats-table')
                    </div>
                </div>
            </div>

            {{-- ── Inovasi Table with Filters ────────────────────────────────────── --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700/60 shadow-sm">
                <div class="px-6 pt-6 pb-0">
                    <div class="flex items-center gap-2 mb-1">
                        <div class="w-8 h-8 rounded-xl bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-700 dark:text-slate-200">Daftar Inovasi</h3>
                    </div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 ml-10 mb-0">Cari, filter, dan kelola seluruh inovasi daerah</p>
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <livewire:dashboard-inovasi-table />
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"
            crossorigin="anonymous"
            onerror="document.getElementById('opdChart')?.closest('.lg\\:col-span-2')?.querySelector('p')?.remove(); document.getElementById('opdChart')?.parentElement?.insertAdjacentHTML('afterend', '<p class=\\'text-center text-sm text-red-400 py-4\\'>Chart library gagal dimuat.</p>')"></script>
        <script>
            const opdCtx = document.getElementById('opdChart');

            if (opdCtx && typeof Chart !== 'undefined') {
                // Modern curated color palette
                const colorPalette = [
                    '#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316',
                    '#f59e0b', '#eab308', '#84cc16', '#22c55e', '#10b981',
                    '#14b8a6', '#06b6d4', '#0ea5e9', '#3b82f6', '#818cf8',
                    '#a78bfa', '#c084fc', '#e879f9', '#fb7185', '#fb923c',
                    '#fbbf24', '#a3e635', '#4ade80', '#34d399', '#2dd4bf',
                    '#38bdf8', '#60a5fa', '#7c3aed', '#be185d', '#b45309',
                    '#065f46', '#1e40af', '#7f1d1d', '#4d7c0f', '#0c4a6e',
                    '#d97706', '#dc2626', '#16a34a', '#2563eb', '#9333ea',
                    '#c2410c', '#0891b2', '#0d9488', '#15803d', '#1d4ed8',
                    '#7e22ce', '#be123c', '#92400e', '#3f6212', '#075985',
                ];

                const chartData = @json($chartData);
                const chartLabels = @json($chartLabels);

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

                        let innerHtml = '<div style="font-weight:700; font-size:12px; margin-bottom:6px; white-space:normal; word-wrap:break-word; max-width:180px; line-height:1.4;">' + (titleLines[0] || '') + '</div>';
                        bodyLines.forEach(function(body) {
                            const parts = body[0].split(': ');
                            innerHtml += '<div style="display:flex; justify-content:space-between; align-items:center; gap:10px;"><span style="color:#94a3b8; font-size:11px;">' + parts[0] + ':</span><span style="font-weight:800; color:#fff; font-size:13px;">' + parts[1] + '</span></div>';
                        });
                        tooltipEl.innerHTML = innerHtml;
                    }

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
                            borderColor: 'rgba(255,255,255,0)',
                            borderWidth: 0,
                            hoverOffset: 16,
                            hoverBorderWidth: 4,
                            hoverBorderColor: '#ffffff',
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        layout: { padding: 8 },
                        responsive: true,
                        cutout: '65%',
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
                            duration: 900,
                            easing: 'easeOutCubic'
                        }
                    }
                });
            }
        </script>
    @endpush
</x-app-layout>
