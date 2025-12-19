<x-public-layout>
    @push('meta')
        <meta name="description" content="{{ Str::limit(strip_tags($inovasi->deskripsi), 150) }}">

        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ route('portal.show', $inovasi) }}">
        <meta property="og:title" content="{{ $inovasi->nama_inovasi }} - Inotekda Kotabaru">
        <meta property="og:description"
            content="Digagas oleh {{ $inovasi->inisiator }} dari {{ $inovasi->nama_opd }}. {{ Str::limit(strip_tags($inovasi->deskripsi), 100) }}">
        <meta property="og:image"
            content="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.jpg') }}">

        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ route('portal.show', $inovasi) }}">
        <meta property="twitter:title" content="{{ $inovasi->nama_inovasi }}">
        <meta property="twitter:description" content="{{ Str::limit(strip_tags($inovasi->deskripsi), 100) }}">
        <meta property="twitter:image"
            content="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.jpg') }}">
    @endpush
    <div class="container px-4 py-12 mx-auto sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white rounded-lg shadow-xl dark:bg-slate-800">

            <div class="flex items-center justify-center w-full h-80 bg-slate-200 dark:bg-slate-900">
                <img class="object-contain w-auto h-full"
                    src="{{ $inovasi->cover_image_path ? Storage::url($inovasi->cover_image_path) : asset('images/placeholder-inovasi.jpg') }}"
                    alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}">
            </div>

            <div class="p-6 md:p-8">
                <h1 class="text-3xl font-bold md:text-4xl text-slate-900 dark:text-slate-100">
                    {{ $inovasi->nama_inovasi }}</h1>
                <p class="mt-2 text-lg text-slate-600 dark:text-slate-400">Digagas oleh
                    <strong>{{ $inovasi->inisiator }}</strong> dari <strong>{{ $inovasi->nama_opd }}</strong>
                </p>
                <p class="mt-1 text-sm text-slate-500">Diajukan pada: {{ $inovasi->created_at->format('d F Y') }}</p>

                @if ($inovasi->jenis === 'Digital' && $inovasi->link_aplikasi)
                    <a href="{{ $inovasi->link_aplikasi }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center px-4 py-2 mt-4 font-semibold text-white transition-colors bg-indigo-600 rounded-md hover:bg-indigo-500">
                        Kunjungi Aplikasi
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>
                @endif

                <div class="mt-6 prose dark:prose-invert max-w-none">
                    {!! nl2br(e($inovasi->deskripsi)) !!}
                </div>

                <div class="flex items-center mt-6 space-x-2">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Bagikan:</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($inovasi->nama_inovasi . ' - ' . route('portal.show', $inovasi)) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="p-2 transition-colors rounded-full hover:bg-green-100 dark:hover:bg-slate-700">
                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.894 11.892-1.99 0-3.903-.52-5.687-1.475L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.433-9.89-9.89-9.89-5.458 0-9.887 4.434-9.889 9.889.001 2.235.654 4.385 1.88 6.205l-1.232 4.485 4.629-1.247z" />
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('portal.show', $inovasi) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="p-2 transition-colors rounded-full hover:bg-blue-100 dark:hover:bg-slate-700">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v2.385z" />
                        </svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ route('portal.show', $inovasi) }}&text={{ urlencode($inovasi->nama_inovasi) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="p-2 transition-colors rounded-full hover:bg-sky-100 dark:hover:bg-slate-700">
                        <svg class="w-5 h-5 text-sky-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.588-7.52 2.588-1.258 0-2.487-.074-3.71-.215 2.686 1.72 5.877 2.734 9.281 2.734 8.914 0 13.41-7.807 12.723-14.156.965-.69.808-1.636 1.233-2.502z" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-8 pt-8 mt-8 border-t lg:grid-cols-3 dark:border-slate-700"
                    x-data="{ showModal: false }">

                    <div class="lg:col-span-2">

                        @php
                            $videoUrl = $inovasi->getVideoEmbedUrl();
                        @endphp

                        @if ($videoUrl)
                            <h3 class="text-2xl font-semibold text-slate-800 dark:text-slate-200">Video Inovasi</h3>
                            @if (Str::contains($videoUrl, 'youtube.com/embed'))
                                <div class="relative w-full mt-4 overflow-hidden rounded-lg shadow-lg"
                                    style="padding-bottom: 56.25%;">
                                    <iframe src="{{ $videoUrl }}" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen class="absolute top-0 left-0 w-full h-full">
                                    </iframe>
                                </div>
                            @else
                                <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center px-4 py-2 mt-4 font-semibold text-white transition-colors bg-gray-600 rounded-md hover:bg-gray-500">
                                    Lihat Video
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                </a>
                            @endif
                        @endif

                        <h3 class="mt-8 text-2xl font-semibold text-slate-800 dark:text-slate-200">Detail Inovasi</h3>
                        <dl class="grid grid-cols-1 gap-4 mt-4 md:grid-cols-2">
                            <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-900/50">
                                <dt class="font-medium text-slate-600 dark:text-slate-400">Tahapan</dt>
                                <dd class="mt-1 text-lg font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $inovasi->tahapan }}</dd>
                            </div>
                            <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-900/50">
                                <dt class="font-medium text-slate-600 dark:text-slate-400">Jenis</dt>
                                <dd class="mt-1 text-lg font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $inovasi->jenis }}</dd>
                            </div>

                            @if ($inovasi->waktu_penerapan)
                                <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-900/50">
                                    <dt class="font-medium text-slate-600 dark:text-slate-400">Waktu Penerapan</dt>
                                    <dd class="mt-1 text-lg font-semibold text-slate-800 dark:text-slate-200">
                                        {{ \Carbon\Carbon::parse($inovasi->waktu_penerapan)->format('d F Y') }}</dd>
                                </div>
                            @endif

                            @if ($inovasi->waktu_pengembangan)
                                <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-900/50">
                                    <dt class="font-medium text-slate-600 dark:text-slate-400">Waktu Pengembangan
                                    </dt>
                                    <dd class="mt-1 text-lg font-semibold text-slate-800 dark:text-slate-200">
                                        {{ \Carbon\Carbon::parse($inovasi->waktu_pengembangan)->format('d F Y') }}
                                    </dd>
                                </div>
                            @endif
                        </dl>

                        <h3 class="mt-8 text-2xl font-semibold text-slate-800 dark:text-slate-200">Dokumen Terkait</h3>

                        <div class="mt-4 space-y-3">
                            <a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center w-full p-3 transition-colors rounded-lg bg-slate-50 dark:bg-slate-700/50 hover:bg-slate-100 dark:hover:bg-slate-700">
                                <svg class="w-6 h-6 mr-3 text-indigo-500 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                <span class="font-semibold text-slate-700 dark:text-slate-200">Proposal Utama</span>
                            </a>

                            @foreach ($inovasi->supportingDocuments as $doc)
                                @if ($doc->documentType)
                                    @auth
                                        <a href="{{ $doc->documentType->upload_type === 'video' ? $doc->file_path : Storage::url($doc->file_path) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center w-full p-3 transition-colors rounded-lg bg-slate-50 dark:bg-slate-700/50 hover:bg-slate-100 dark:hover:bg-slate-700">
                                            <svg class="w-6 h-6 mr-3 text-indigo-500 dark:text-indigo-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                            </svg>
                                            <span
                                                class="font-semibold text-slate-700 dark:text-slate-200">{{ $doc->documentType->name }}</span>
                                        </a>
                                    @endauth

                                    @guest
                                        <button type="button" @click.prevent="showModal = true"
                                            class="inline-flex items-center w-full p-3 text-left transition-colors rounded-lg bg-slate-50 dark:bg-slate-700/50 hover:bg-slate-100 dark:hover:bg-slate-700">
                                            <svg class="w-6 h-6 mr-3 text-gray-400 dark:text-gray-500" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                            </svg>
                                            <span
                                                class="font-semibold text-slate-500 dark:text-slate-400">{{ $doc->documentType->name }}</span>
                                            <svg class="w-5 h-5 ml-auto text-slate-400 dark:text-slate-500" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                </path>
                                            </svg>
                                        </button>
                                    @endguest
                                @endif
                            @endforeach
                        </div>

                        <div x-show="showModal" x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0" x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center p-4">
                            <div @click="showModal = false" class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>
                            <div @click.outside="showModal = false"
                                class="relative w-full max-w-sm p-6 text-center bg-white rounded-lg shadow-xl dark:bg-slate-800">
                                <div
                                    class="flex items-center justify-center w-12 h-12 p-2 mx-auto bg-blue-100 rounded-full dark:bg-blue-800/50">
                                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-gray-100">Akses Terbatas
                                </h3>
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                    Untuk mengakses dokumen pendukung ini, silakan hubungi Super Admin BAPPERIDA.
                                </p>
                                <div class="mt-6">
                                    <button @click="showModal = false" type="button"
                                        class="w-full px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md hover:bg-indigo-500">
                                        Saya Mengerti
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="lg:col-span-1">
                        <h3 class="mb-4 text-2xl font-semibold text-slate-800 dark:text-slate-200">Lokasi Inovasi</h3>
                        <div id="map" class="w-full rounded-lg h-80"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            function initMap() {
                const position = {
                    lat: {{ $inovasi->latitude }},
                    lng: {{ $inovasi->longitude }}
                };
                const map = new google.maps.Map(document.getElementById("map"), {
                    center: position,
                    zoom: 15,
                    mapTypeControl: true,
                    streetViewControl: false,
                });
                new google.maps.Marker({
                    position,
                    map
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap" async defer>
        </script>
    @endpush
</x-public-layout>
