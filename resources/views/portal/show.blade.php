<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-8">
            <h1 class="text-4xl font-bold text-slate-900 dark:text-slate-100">{{ $inovasi->nama_inovasi }}</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-400">Digagas oleh **{{ $inovasi->inisiator }}** dari
                **{{ $inovasi->nama_opd }}**</p>
            <p class="mt-1 text-sm text-slate-500">Diajukan pada: {{ $inovasi->created_at->format('d F Y') }}</p>

            <div class="mt-8 border-t dark:border-slate-700 pt-8">
                <h3 class="text-2xl font-semibold text-slate-800 dark:text-slate-200">Detail Inovasi</h3>
                <dl class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-lg">
                        <dt class="font-medium text-slate-600 dark:text-slate-400">Tahapan</dt>
                        <dd class="mt-1 font-semibold">{{ $inovasi->tahapan }}</dd>
                    </div>
                    <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-lg">
                        <dt class="font-medium text-slate-600 dark:text-slate-400">Jenis</dt>
                        <dd class="mt-1 font-semibold">{{ $inovasi->jenis }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-8 border-t dark:border-slate-700 pt-8">
                <h3 class="text-2xl font-semibold text-slate-800 dark:text-slate-200">Dokumen</h3>
                <ul class="mt-4 space-y-2">
                    <li><a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank"
                            class="text-indigo-600 dark:text-indigo-400 hover:underline">Lihat Proposal Utama</a></li>
                    @foreach ($inovasi->supportingDocuments as $doc)
                        <li><a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                class="text-indigo-600 dark:text-indigo-400 hover:underline">Lihat
                                {{ $doc->document_name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-public-layout>
