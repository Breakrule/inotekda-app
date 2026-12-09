<div>
    {{-- Page Header --}}
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Header --}}
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">Kelola Pengguna & OPD</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Manajemen akun pengguna dan organisasi perangkat daerah</p>
                </div>
            </div>

            {{-- Feedback Alert --}}
            @if ($showFeedback)
                <div x-data="{ visible: true }" x-show="visible" x-init="setTimeout(() => { visible = false; $wire.dismissFeedback() }, 5000)"
                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="{{ $feedbackType === 'success' ? 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-800/40' : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800/40' }} border rounded-2xl px-4 py-3 flex items-center">
                    @if ($feedbackType === 'success')
                        <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span class="text-sm font-medium text-emerald-800 dark:text-emerald-300">{{ $feedbackMessage }}</span>
                    @else
                        <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                        <span class="text-sm font-medium text-red-800 dark:text-red-300">{{ $feedbackMessage }}</span>
                    @endif
                    <button @click="visible = false; $wire.dismissFeedback()" class="ml-auto p-1 rounded-lg hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <svg class="w-4 h-4 {{ $feedbackType === 'success' ? 'text-emerald-400' : 'text-red-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            {{-- Main Card with Tabs --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">

                {{-- Tab Navigation --}}
                <div class="border-b border-gray-100 dark:border-slate-700 px-6 pt-4">
                    <div class="flex space-x-1">
                        <button wire:click="switchTab('users')"
                            class="flex items-center px-4 py-3 text-sm font-semibold border-b-2 transition-colors -mb-px
                                {{ $activeTab === 'users'
                                    ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400'
                                    : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 hover:border-slate-300' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Pengguna
                            <span class="ml-2 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-xs font-bold px-2 py-0.5 rounded-full">{{ $users->total() }}</span>
                        </button>
                        <button wire:click="switchTab('opds')"
                            class="flex items-center px-4 py-3 text-sm font-semibold border-b-2 transition-colors -mb-px
                                {{ $activeTab === 'opds'
                                    ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400'
                                    : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 hover:border-slate-300' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4"></path></svg>
                            Master OPD
                            <span class="ml-2 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-xs font-bold px-2 py-0.5 rounded-full">{{ $opds->total() }}</span>
                        </button>
                    </div>
                </div>

                {{-- ═══════ TAB: PENGGUNA ═══════ --}}
                @if ($activeTab === 'users')
                    <div class="p-6">
                        {{-- Actions Bar --}}
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-5">
                            <div class="flex-1 w-full sm:max-w-xs">
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    <input type="text" wire:model.live.debounce.300ms="userSearch" placeholder="Cari pengguna..."
                                        class="w-full pl-9 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-400 transition-all"
                                        aria-label="Cari pengguna">
                                    <div wire:loading wire:target="userSearch" class="absolute right-3 top-1/2 -translate-y-1/2">
                                        <svg class="w-4 h-4 text-indigo-500 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('users.create') }}"
                                class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-xs font-semibold rounded-xl shadow-sm hover:shadow-md transition-all">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Tambah User
                            </a>
                        </div>

                        {{-- Users Table --}}
                        <div class="relative">
                            {{-- Loading Overlay --}}
                            <div wire:loading.class.remove="hidden" wire:target="userSearch, gotoPage, previousPage, nextPage" class="hidden absolute inset-0 z-10 bg-white/60 dark:bg-slate-800/60 backdrop-blur-sm rounded-xl flex items-center justify-center">
                                <div class="flex items-center gap-2 text-sm font-medium text-indigo-600 dark:text-indigo-400">
                                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    Memuat data...
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-slate-700">
                                <table class="min-w-full divide-y divide-gray-100 dark:divide-slate-700">
                                    <thead class="bg-slate-50 dark:bg-slate-700/50">
                                        <tr>
                                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pengguna</th>
                                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Role</th>
                                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">OPD</th>
                                            <th class="px-5 py-3 text-right text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50 dark:divide-slate-700/50">
                                        @forelse ($users as $user)
                                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors" wire:key="user-{{ $user->id }}">
                                                <td class="px-5 py-3.5">
                                                    <div class="flex items-center">
                                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                                        </div>
                                                        <div class="ml-3">
                                                            <div class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $user->name }}</div>
                                                            <div class="text-xs text-slate-400 dark:text-slate-500">{{ $user->email }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-5 py-3.5">
                                                    @if ($user->role === 'super-admin')
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-900/20 dark:text-amber-300 dark:border-amber-800/40">
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                            Super Admin
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-50 text-slate-600 border border-slate-200 dark:bg-slate-700 dark:text-slate-400 dark:border-slate-600">
                                                            User
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-5 py-3.5 text-sm text-slate-500 dark:text-slate-400">
                                                    {{ $user->nama_opd ?? '—' }}
                                                </td>
                                                <td class="px-5 py-3.5">
                                                    <div class="flex items-center justify-end gap-1">
                                                        <a href="{{ route('users.edit', $user) }}"
                                                            class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors"
                                                            title="Edit" aria-label="Edit {{ $user->name }}">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                        </a>
                                                        @if (auth()->id() !== $user->id)
                                                            <button wire:click="confirmDeleteUser({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
                                                                title="Hapus" aria-label="Hapus {{ $user->name }}">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-5 py-12 text-center">
                                                    <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                                    <p class="text-sm text-slate-400 dark:text-slate-500">
                                                        @if ($userSearch)
                                                            Tidak ada pengguna yang cocok dengan "<strong>{{ $userSearch }}</strong>"
                                                        @else
                                                            Belum ada pengguna.
                                                        @endif
                                                    </p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if ($users->hasPages())
                            <div class="mt-4">{{ $users->links() }}</div>
                        @endif
                    </div>
                @endif

                {{-- ═══════ TAB: MASTER OPD ═══════ --}}
                @if ($activeTab === 'opds')
                    <div class="p-6">
                        {{-- Actions Bar --}}
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-5">
                            <div class="flex-1 w-full sm:max-w-xs">
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    <input type="text" wire:model.live.debounce.300ms="opdSearch" placeholder="Cari OPD..."
                                        class="w-full pl-9 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-400 transition-all"
                                        aria-label="Cari OPD">
                                    <div wire:loading wire:target="opdSearch" class="absolute right-3 top-1/2 -translate-y-1/2">
                                        <svg class="w-4 h-4 text-indigo-500 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('admin.opds.create') }}"
                                class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-xs font-semibold rounded-xl shadow-sm hover:shadow-md transition-all">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Tambah OPD
                            </a>
                        </div>

                        {{-- OPD Cards Grid --}}
                        <div class="relative">
                            {{-- Loading Overlay --}}
                            <div wire:loading.class.remove="hidden" wire:target="opdSearch, gotoPage('opd_page'), previousPage('opd_page'), nextPage('opd_page')" class="hidden absolute inset-0 z-10 bg-white/60 dark:bg-slate-800/60 backdrop-blur-sm rounded-xl flex items-center justify-center">
                                <div class="flex items-center gap-2 text-sm font-medium text-indigo-600 dark:text-indigo-400">
                                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    Memuat data...
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                @forelse ($opds as $opd)
                                    <div class="group flex items-center justify-between bg-slate-50 dark:bg-slate-700/30 rounded-xl px-4 py-3 border border-gray-100 dark:border-slate-700 hover:border-indigo-200 dark:hover:border-indigo-800/40 transition-colors"
                                        wire:key="opd-{{ $opd->id }}">
                                        <div class="flex items-center min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center text-white font-bold text-[10px] shadow-sm flex-shrink-0">
                                                {{ strtoupper(substr($opd->name, 0, 3)) }}
                                            </div>
                                            <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300 truncate">{{ $opd->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity ml-2 flex-shrink-0">
                                            <a href="{{ route('admin.opds.edit', $opd) }}"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors"
                                                title="Edit" aria-label="Edit {{ $opd->name }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <button wire:click="confirmDeleteOpd({{ $opd->id }}, '{{ addslashes($opd->name) }}')"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
                                                title="Hapus" aria-label="Hapus {{ $opd->name }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full py-12 text-center">
                                        <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4"></path></svg>
                                        <p class="text-sm text-slate-400 dark:text-slate-500">
                                            @if ($opdSearch)
                                                Tidak ada OPD yang cocok dengan "<strong>{{ $opdSearch }}</strong>"
                                            @else
                                                Belum ada data OPD.
                                            @endif
                                        </p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        @if ($opds->hasPages())
                            <div class="mt-4">{{ $opds->links() }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══════ DELETE USER MODAL ═══════ --}}
    @if ($deleteUserId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <div wire:click="deleteUserId = null" class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>
            <div class="relative w-full max-w-sm p-8 text-center bg-white rounded-2xl shadow-2xl dark:bg-slate-800 border border-gray-100 dark:border-slate-700"
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-center justify-center w-14 h-14 mx-auto bg-gradient-to-br from-red-100 to-red-50 dark:from-red-900/30 dark:to-red-800/20 rounded-2xl">
                    <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </div>
                <h3 class="mt-5 text-lg font-bold text-gray-900 dark:text-gray-100">Hapus Pengguna</h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                    Anda yakin ingin menghapus <strong>{{ $deleteUserName }}</strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="flex gap-3 mt-6">
                    <button wire:click="deleteUserId = null" type="button"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">
                        Batal
                    </button>
                    <button wire:click="deleteUser" type="button"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-red-600 to-red-500 rounded-xl hover:from-red-500 hover:to-red-400 shadow-sm transition-all">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ═══════ DELETE OPD MODAL ═══════ --}}
    @if ($deleteOpdId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <div wire:click="deleteOpdId = null" class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>
            <div class="relative w-full max-w-sm p-8 text-center bg-white rounded-2xl shadow-2xl dark:bg-slate-800 border border-gray-100 dark:border-slate-700"
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-center justify-center w-14 h-14 mx-auto bg-gradient-to-br from-red-100 to-red-50 dark:from-red-900/30 dark:to-red-800/20 rounded-2xl">
                    <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </div>
                <h3 class="mt-5 text-lg font-bold text-gray-900 dark:text-gray-100">Hapus OPD</h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                    Anda yakin ingin menghapus OPD <strong>{{ $deleteOpdName }}</strong>?
                </p>
                <div class="flex gap-3 mt-6">
                    <button wire:click="deleteOpdId = null" type="button"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">
                        Batal
                    </button>
                    <button wire:click="deleteOpd" type="button"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-red-600 to-red-500 rounded-xl hover:from-red-500 hover:to-red-400 shadow-sm transition-all">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
