<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Input Data Inovasi Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">

                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                            role="alert">
                            <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('inovasi.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="nama_opd" value="Nama OPD" />
                            @if (auth()->user()->isSuperAdmin())
                                <select id="nama_opd" name="nama_opd"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="" disabled selected>-- Pilih OPD --</option>
                                    @foreach ($opds as $opd)
                                        <option value="{{ $opd->name }}"
                                            {{ old('nama_opd') == $opd->name ? 'selected' : '' }}>{{ $opd->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" id="nama_opd" value="{{ auth()->user()->nama_opd }}"
                                    class="mt-1 block w-full rounded-md bg-gray-100 dark:bg-slate-900 border-gray-300 dark:border-slate-700"
                                    readonly>
                            @endif
                            <x-input-error :messages="$errors->get('nama_opd')" class="mt-2" />
                        </div>

                        @include('partials.inovasi-form-fields')

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('dashboard') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Batal</a>
                            <x-primary-button class="ms-4">Simpan Inovasi</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @include('partials.google-maps-script-create')
        <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initMap"
            async defer></script>
    @endpush
</x-app-layout>
