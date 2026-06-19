<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ auth()->user()->isSuperAdmin() ? route('dashboard') : route('inovasi.saya') }}" class="mr-3 p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">Edit Inovasi</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $inovasi->nama_inovasi }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Error Alert --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800/40 rounded-2xl p-4" role="alert">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-red-800 dark:text-red-300">Terdapat {{ $errors->count() }} kesalahan:</h3>
                            <ul class="mt-1.5 text-sm text-red-600 dark:text-red-400 list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('inovasi.update', $inovasi) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                {{-- OPD Section --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/30">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center mr-3 shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Organisasi Perangkat Daerah</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">OPD yang mengajukan inovasi</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <label for="nama_opd" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Nama OPD <span class="text-red-500">*</span>
                        </label>
                        @if (auth()->user()->isSuperAdmin())
                            <select id="nama_opd" name="nama_opd" required
                                class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                                <option value="" disabled>-- Pilih OPD --</option>
                                @foreach ($opds as $opd)
                                    <option value="{{ $opd->name }}" {{ old('nama_opd', $inovasi->nama_opd) == $opd->name ? 'selected' : '' }}>{{ $opd->name }}</option>
                                @endforeach
                            </select>
                        @else
                            <div class="flex items-center bg-slate-50 dark:bg-slate-700/50 rounded-xl px-4 py-3 border border-gray-200 dark:border-slate-600">
                                <svg class="w-4 h-4 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ auth()->user()->nama_opd }}</span>
                            </div>
                        @endif
                        <x-input-error :messages="$errors->get('nama_opd')" class="mt-1.5" />
                    </div>
                </div>

                @include('partials.inovasi-form-fields')

                {{-- Submit --}}
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ auth()->user()->isSuperAdmin() ? route('dashboard') : route('inovasi.saya') }}" class="inline-flex items-center text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Update Inovasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        @include('partials.google-maps-script-edit')
        <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initMap"
            async defer></script>
    @endpush
</x-app-layout>
