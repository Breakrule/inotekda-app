<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-xl overflow-hidden">
            @if ($inovasi->cover_image_path)
                <div class="h-80 w-full bg-slate-200 dark:bg-slate-900 flex items-center justify-center">
                    <img class="h-full w-auto object-contain" src="{{ Storage::url($inovasi->cover_image_path) }}"
                        alt="Gambar Inovasi {{ $inovasi->nama_inovasi }}">
                </div>
            @endif

            <div class="p-6 md:p-8">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-slate-100">
                    {{ $inovasi->nama_inovasi }}</h1>
                <p class="mt-2 text-lg text-slate-600 dark:text-slate-400">Digagas oleh **{{ $inovasi->inisiator }}**
                    dari **{{ $inovasi->nama_opd }}**</p>
                <p class="mt-1 text-sm text-slate-500">Diajukan pada: {{ $inovasi->created_at->format('d F Y') }}</p>
                <div class="mt-6 prose dark:prose-invert max-w-none">
                    {!! nl2br(e($inovasi->deskripsi)) !!}
                </div>
                <div class="mt-6 flex items-center space-x-2">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Bagikan:</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($inovasi->nama_inovasi . ' - ' . route('portal.show', $inovasi)) }}"
                        target="_blank"
                        class="p-2 rounded-full hover:bg-green-100 dark:hover:bg-slate-700 transition-colors"><svg
                            class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.894 11.892-1.99 0-3.903-.52-5.687-1.475L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.433-9.89-9.89-9.89-5.458 0-9.887 4.434-9.889 9.889.001 2.235.654 4.385 1.88 6.205l-1.232 4.485 4.629-1.247z" />
                        </svg></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('portal.show', $inovasi) }}"
                        target="_blank"
                        class="p-2 rounded-full hover:bg-blue-100 dark:hover:bg-slate-700 transition-colors"><svg
                            class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v2.385z" />
                        </svg></a>
                    <a href="https://twitter.com/intent/tweet?url={{ route('portal.show', $inovasi) }}&text={{ urlencode($inovasi->nama_inovasi) }}"
                        target="_blank"
                        class="p-2 rounded-full hover:bg-sky-100 dark:hover:bg-slate-700 transition-colors"><svg
                            class="w-5 h-5 text-sky-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.588-7.52 2.588-1.258 0-2.487-.074-3.71-.215 2.686 1.72 5.877 2.734 9.281 2.734 8.914 0 13.41-7.807 12.723-14.156.965-.69.808-1.636 1.233-2.502z" />
                        </svg></a>
                </div>

                <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8 border-t dark:border-slate-700 pt-8">
                    <div class="lg:col-span-2">
                        <h3 class="text-2xl font-semibold text-slate-800 dark:text-slate-200">Detail Inovasi</h3>
                        <dl class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-lg">
                                <dt class="font-medium text-slate-600 dark:text-slate-400">Tahapan</dt>
                                <dd class="mt-1 font-semibold text-lg text-slate-800 dark:text-slate-200">
                                    {{ $inovasi->tahapan }}</dd>
                            </div>
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-lg">
                                <dt class="font-medium text-slate-600 dark:text-slate-400">Jenis</dt>
                                <dd class="mt-1 font-semibold text-lg text-slate-800 dark:text-slate-200">
                                    {{ $inovasi->jenis }}</dd>
                            </div>
                        </dl>

                        <h3 class="text-2xl font-semibold text-slate-800 dark:text-slate-200 mt-8">Dokumen Terkait</h3>
                        <ul class="mt-4 space-y-2 list-disc list-inside text-indigo-600 dark:text-indigo-400">
                            <li><a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                                    class="hover:underline">Proposal Utama</a></li>
                            @foreach ($inovasi->supportingDocuments as $doc)
                                <li><a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                        class="hover:underline">{{ $doc->document_name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="lg:col-span-1">
                        <h3 class="text-2xl font-semibold text-slate-800 dark:text-slate-200 mb-4">Lokasi Inovasi</h3>
                        <div id="map" class="rounded-lg h-80 w-full z-0"></div>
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
                    mapTypeControl: true, // <-- Ubah menjadi true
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
