<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use App\Models\Inovasi;
use App\Models\SupportingDocument;
use App\Models\DocumentType;
use App\Models\AppSetting;
use App\Models\RevisionNote;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

#[Layout('layouts.app')]
class ManageSupportingDocuments extends Component
{
    use WithFileUploads;

    // --- PROPERTI PUBLIK (STATE KOMPONEN) ---
    public Inovasi $inovasi;
    public $documentTypes;
    public $uploadedDocuments;
    public $totalScore;

    public $document = [];
    public $video_links = [];
    public $selectedCategories = []; // category per document type
    public $subTypeLayananTerintegrasi = ''; // 'non-digital' or 'digital' for type 15
    public $subTypeKemanfaatanInovasi = '18.1'; // '18.1', '18.2', '18.3', '18.4', '18.5', '18.6' for type 18

    public $scoringMode;

    /**
     * Data dictionary for sub-indicators of 18. Kemanfaatan Inovasi
     */
    public function getSubIndicatorsKemanfaatanProperty()
    {
        return [
            '18.1' => [
                'code' => '18.1',
                'title' => '18.1 Dibuktikan dengan daftar penerima manfaat inovasi (untuk layanan luring) dalam format pdf atau screenshoot jumlah pengguna/penerima manfaat inovasi daerah (untuk layanan daring) dalam format jpg/jpeg/png',
                'parameter' => 'Pilih satuan ukur dan rentang sesuai dengan satuan yang ukur yang telah dipilih manfaat inovasi daerah. Teruntuk inovasi nondigital, evidence berupa rekapitulasi harus melampirkan TTD/bukti tanda tangan dari penerima manfaat inovasi daerah (pdf)',
                'info' => 'Data Pendukung: Pilih satuan ukur dan rentang sesuai dengan satuan yang ukur yang telah dipilih manfaat inovasi daerah. Teruntuk inovasi nondigital, evidence berupa rekapitulasi harus melampirkan TTD/bukti tanda tangan dari penerima manfaat inovasi daerah (pdf)',
            ],
            '18.2' => [
                'code' => '18.2',
                'title' => '18.2 Perbandingan rekapitulasi jumlah unit sebelum dan sesudah yang menerima manfaat inovasi',
                'parameter' => 'Perbandingan rekapitulasi jumlah unit sebelum dan sesudah yang menerima manfaat inovasi Teruntuk inovasi nondigital, evidence harus melampirkan TTD/Testimoni dari penerima unit atau perwakilan dari kelompok/ unit terkait (pdf)',
                'info' => 'Data Pendukung: Perbandingan rekapitulasi jumlah unit sebelum dan sesudah yang menerima manfaat inovasi Teruntuk inovasi nondigital, evidence harus melampirkan TTD/Testimoni dari penerima unit atau perwakilan dari kelompok/ unit terkait (pdf)',
            ],
            '18.3' => [
                'code' => '18.3',
                'title' => '18.3 Laporan belanja yang memuat perbandingan biaya pengeluaran yang dibebankan sebelum dan sesudah penerapan inovasi',
                'parameter' => 'Laporan belanja yang memuat perbandingan biaya pengeluaran yang dibebankan sebelum dan sesudah penerapan inovasi',
                'info' => 'Data Pendukung: Laporan belanja yang memuat perbandingan biaya pengeluaran yang dibebankan sebelum dan sesudah penerapan inovasi',
            ],
            '18.4' => [
                'code' => '18.4',
                'title' => '18.4 Laporan Keuangan yang memuat pendapatan sebelum dan sesudah penerapan inovasi (laporan pembukuan, laporan kas, neraca, saldo, dsb)',
                'parameter' => 'Laporan Keuangan yang memuat pendapatan sebelum dan sesudah penerapan inovasi (laporan pembukuan, laporan kas, neraca, saldo, dsb) Contoh: a. Inovasi diterapkan tahun 2025 maka peningkatan diukur dari pendapatan tahun 2025 dibandingkan tahun 2024 b. Inovasi di terapkan sejak tahun 2024 sampai saat ini masih diterapkan maka peningkatan diukur dari pendapatan tahun 2025 dibanding 2024 c. Inovasi di terapkan sejak tahun 2023 dan dikembangkan di tahun 2024 serta sampai saat ini masih diterapkan maka peningkatan diukur dari pendapatan tahun 2025 dibanding tahun 2024 d. Inovasi yang diterapkan di tahun 2024 namun tidak lagi diterapkan di tahun 2025 maka peningkatan diukur dari pendapatan pada tahun 2024 dibanding tahun 2023',
                'info' => 'Data Pendukung: Laporan Keuangan yang memuat pendapatan sebelum dan sesudah penerapan inovasi (laporan pembukuan, laporan kas, neraca, saldo, dsb)',
            ],
            '18.5' => [
                'code' => '18.5',
                'title' => '18.5 Perbandingan rekapitulasi jumlah produk yang dihasilkan atau diperjualbelikan',
                'parameter' => 'Perbandingan rekapitulasi jumlah produk yang dihasilkan atau diperjualbelikan',
                'info' => 'Data Pendukung: Perbandingan rekapitulasi jumlah produk yang dihasilkan atau diperjualbelikan',
            ],
            '18.6' => [
                'code' => '18.6',
                'title' => '18.6 Dampak atau perubahan yang terukur melalui tren capaian yang positif dalam rentang waktu tertentu, sesuai dengan proses dan tahapan implementasi inovasi daerah yang dilaporkan',
                'parameter' => 'Digunakan terhadap pengukuran inovasi daerah berbasis kinerja pertumbuhan secara eksponensial dihitung berdasarkan basis waktu tertentu (bulan/triwulan/ trimester/semester/tahun) sesuai dengan konteks masing-masing inovasi daerah Contoh: 1. Nilai rata-rata siswa kelas 9 SMP N X mengalami peningkatan antar semester 2. Perkembangan rata-rata tinggi badan anak usia 5-10 tahun di desa Y dari waktu ke waktu Indikator ini hanya dibatasi pada konteks unit penerima manfaat dimana inovasi daerah tersebut dilaksanakan (tidak secara otomatis menggunakan data makro daerah) Hasil Analisis/Kajian/Riset/Laporan/Dokumen yang dikeluarkan oleh intansi pelaksana inovasi atau lembaga terkait (pdf)',
                'info' => 'Data Pendukung: Analisis/Kajian/Riset/Laporan/Dokumen yang dikeluarkan oleh intansi pelaksana inovasi atau lembaga terkait (pdf)',
            ],
        ];
    }

    /**
     * Data dictionary for Petunjuk / Evidence and Informasi Data Pendukung for all document types
     */
    public function getGuidesProperty()
    {
        $regulasi = [
            'parameter' => 'Regulasi yang menetapkan nama-nama inovasi daerah yang menjadi landasan operasional penerapan Inovasi Daerah.',
            'info' => 'Data Pendukung: Halaman depan Perda atau Perkada atau SK Kepala Daerah atau SK Kepala Perangkat Daerah atas nama Kepala Daerah serta halaman yang memuat nama inovasi yang sah dan valid serta sesuai pada tahun penerapan (pdf)',
        ];

        $sdm = [
            'parameter' => 'Jumlah SDM yang mengelola suatu inovasi daerah (dalam dua tahun terakhir) dan peran masing-masing dalam inovasi.',
            'info' => 'Data Pendukung: Pilih jumlah SDM yang mengelola inovasi daerah atau jumlah tim efektif yang dibentuk untuk menangani suatu inovasi dan peran masing-masing personil dalam inovasi (T-2, T-1, T-0). SK yang ditetapkan oleh Kepala Daerah/SK Kepala Perangkat Daerah atas nama Kepala Daerah/Surat Penugasan/Surat Perintah yang telah disahkan/ditandatangani baik elektronik maupun ttd basah (pdf). Apabila dokumen T-2 dan T-1 belum memuat peran masing-masing SDM, maka dapat melampirkan tambahan Surat Keputusan atau Surat Penugasan yang mencantumkan peran masing-masing SDM dan dikeluarkan pada tahun T-0.',
        ];

        $anggaran = [
            'parameter' => 'Anggaran inovasi daerah dalam APBD dengan tahapan penerapan (penyediaan sarana prasarana, sumber daya manusia dan layanan, bimtek, urusan jenis layanan). Penerapan inovasi yang dilakukan sudah menjadi bagian dari kegiatan yang mendapatkan alokasi anggaran.',
            'info' => 'Data Pendukung: Pilih tahun anggaran yang memuat mata anggaran penerapan dari Bantuan Operasional Satuan Pendidikan (BOSP); Sektor kesehatan (puskesmas, rumah sakit, klinik) dapat menggunakan anggaran yang bersumber dari Bantuan Operasional Kesehatan (BOK)/ Jaminan Kesehatan Nasional (JKN). Dibuktikan dengan bab, bagian, dan halaman dokumen anggaran yang memuat program dan kegiatan inovasi daerah sesuai dengan tahun anggaran (pdf). Wajib melakukan highlight/tanda pada mata item belanja yang digunakan untuk mendukung pelaksanaan inovasi.',
        ];

        $alatKerja = [
            'parameter' => 'Alat kerja yang digunakan dalam pelaksanaan inovasi yang mudah diakses oleh pengguna misalnya pemanfaatan platform digital untuk media sosialisasi, pemberian layanan inovasi, dan perolehan data/informasi dan lain-lain. (Contoh manual/non elektronik: tatap muka/jemput bola/noken; Contoh perangkat elektronik: mesin edc, telp; Sistem informasi online/daring: pemanfaatan platform media sosial, AI, IoT, superApp, dll.)',
            'info' => 'Data Pendukung: Foto kegiatan/gambar screenshot layar (pdf/jpeg/jpg/png)',
        ];

        $bimtek = [
            'parameter' => 'Peningkatan kapasitas dan kompetensi pelaksana inovasi daerah baik sebagai penyedia atau penerima bimtek.',
            'info' => 'Data Pendukung: Pilih frekuensi kegiatan bimtek atau kegiatan transfer pengetahuan terkait substansi urusan inovasi. Dibuktikan dengan SK Kegiatan/Surat Tugas/Undangan yang disertai dengan Daftar Hadir dan Sertifikat pada kegiatan bimtek atau kegiatan transfer pengetahuan (pdf). Sertakan bukti dukung sejumlah frekuensi pelaksanaan bimtek (Sertifikat minimal satu)',
        ];

        $rkpd = [
            'parameter' => 'Inovasi Perangkat Daerah telah dituangkan dalam program pembangunan daerah.',
            'info' => 'Data Pendukung: Pilih tahun RKPD yang memuat program kegiatan inovasi daerah. Dibuktikan dengan Bab, Bagian, dan Halaman Dokumen RKPD yang memuat program dan kegiatan inovasi daerah (pdf). Wajib melakukan highlight/tanda pada bagian yang memuat program/kegiatan inovasi dimaksud. Keterangan tambahan: penyesuaian dokumen perencanaan sejenis untuk masing-masing instansi (Sekolah: RKAS, Puskesmas: RUK/RPK, BLUD/BUMD: RBA/RKA, Desa: RKP Desa).',
        ];

        $aktor = [
            'parameter' => 'Keikutsertaan unsur stakeholder dalam pelaksanaan inovasi daerah (T-1 dan/atau T-2).',
            'info' => 'Data Pendukung: Pilih jumlah unsur stakeholder yang terlibat dalam pelaksanaan inovasi daerah yang terdiri atas unsur-unsur seperti akademisi, bisnis, komunitas, pemerintah, dan media. Untuk Tahun dokumen/berkas saat ini dapat dikeluarkan di tahun T-0, T-1, T-2. Dokumen dapat berupa SK, Dokumen Kerjasama, Dokumen Hibah, CSR, Publikasi Berita Media, terkhusus aktor masyarakat dapat berbentuk FGD/Rembug Warga/ Musrenbang/Sarasehan/Noken/dll (Undangan/ Foto kegiatan)',
        ];

        $pelaksana = [
            'parameter' => 'Penetapan tim pelaksana inovasi daerah.',
            'info' => 'Data Pendukung: Ada pelaksana dan ditetapkan dengan SK/Surat Penugasan/Surat Perintah Kepala Daerah dan/atau SK Kepala Perangkat Daerah atas nama Kepala Daerah (pdf)',
        ];

        $jejaring = [
            'parameter' => 'Jumlah Perangkat Daerah yang terlibat dalam penerapan inovasi (dalam 2 tahun terakhir).',
            'info' => 'Data Pendukung: Pilih jumlah perangkat daerah yang terlibat dalam penerapan masing-masing inovasi daerah. Dibuktikan dengan Surat Keputusan/Surat Penugasan/Surat Perintah dari Kepala Daerah atau Surat Penugasan/Surat Perintah dari Kepala Perangkat Daerah (pdf)',
        ];

        $sosialisasi = [
            'parameter' => 'Penyebarluasan informasi dan/atau advokasi kebijakan inovasi daerah (2 Tahun Terakhir).',
            'info' => 'Data Pendukung: Pilih bukti kegiatan penyebarluasan informasi kebijakan inovasi daerah. Dibuktikan dengan dokumentasi dan publikasi (Foto kegiatan/seminar/ display pameran inovasi atau screenshot konten pada media sosial/website atau pemberitaan media massa cetak/elektronik) (jpeg/jpg/png) serta Dokumen diperkenankan dikeluarkan pada T-0',
        ];

        $pedoman = [
            'parameter' => 'Ketentuan dasar penggunaan inovasi daerah berupa buku petunjuk/manual book.',
            'info' => 'Data Pendukung: Pilih jenis pedoman teknis yang tersedia. Dibuktikan dengan dokumen manual book/Buku petunjuk (pdf) atau screenshot penggunaan inovasi daerah dan link publikasi pedoman teknis inovasi dimaksud (jpg/jpeg/png).',
        ];

        $informasiLayanan = [
            'parameter' => 'Kemudahan mendapatkan informasi layanan, melalui metode: 1. Manual (tatap muka/jemput bola/noken) 2. Hotline (email/telp) 3. Media Sosial (instagram/facebook/whatsapp) 4. Layanan Online (website/web aplikasi/aplikasi mobile/Artificial Intelligence)',
            'info' => 'Data Pendukung: Pilih jumlah metode yang digunakan untuk memberikan informasi layanan yang tersedia. Dibuktikan dengan screenshot pada masing-masing metode dan dilampirkan secara terpisah (jpeg/jpg/png)',
        ];

        $prosesInovasi = [
            'parameter' => 'Indikator ini ditujukan untuk mengukur kecepatan layanan inovasi yang diperoleh oleh pengguna.',
            'info' => 'Data Pendukung: Pilih waktu yang diperlukan untuk memperoleh proses penggunaan hasil inovasi. Dibuktikan dengan SOP pelaksanaan inovasi daerah yang memuat tahapan pelaksanaan dan durasi waktu layanan (hari kalender) dan dokumen yang disahkan oleh pejabat atau pihak yang berwenang (pdf).',
        ];

        $pengaduan = [
            'parameter' => 'Rasio pengaduan yang tertangani dalam tahun terakhir, meliputi keluhan, kritik konstruktif, saran, dan pengaduan lainnya terkait layanan inovasi.',
            'info' => 'Data Pendukung: Pilih rentang rasio penyelesaian pengaduan dalam 2 (dua) tahun terakhir. Dibuktikan dengan dokumen Foto Kegiatan penyelesaian pengaduan/screenshot media layanan pengaduan yang disertai dengan rekapitulasi pengaduan dan persentase rasio penyelesaian pengaduan (jpg, jpeg, png)',
        ];

        $terintegrasi = [
            'parameter' => 'Inovasi dibangun secara terpadu dengan mengedepankan prinsip integrasi dan interoperabilitas layanan. Prinsip integrasi bermaksud menggabungkan beberapa layanan terpisah kedalam satu platform atau dalam satu siklus berkelanjutan, sedangkan interoperabilitas bermakna menghubungkan data antar layanan.',
            'info' => 'Data Pendukung: Non-Digital: Dibuktikan dengan dokumen/foto kegiatan yang menggambarkan integrasi layanan (misal: Tergabung dalam Mal Pelayanan Publik). Digital: Dibuktikan dengan screenshot web aplikasi/aplikasi mobile/superApps pada beranda & proses layanan terintegrasi (jpg/jpeg/png).',
            'non_digital_info' => 'Data Pendukung (Non-Digital): Dibuktikan dengan dokumen/foto kegiatan yang menggambarkan integrasi layanan. Contoh: Tergabung dalam Mal Pelayanan Publik (MPP).',
            'digital_info' => 'Data Pendukung (Digital): Dibuktikan dengan screenshot web aplikasi/aplikasi mobile/superApps layanan inovasi pada bagian beranda/halaman depan dan bagian proses layanan atau layanan lainnya yang terintegrasi (jpg/jpeg/png). Contoh: Tergabung dalam superApps layanan.',
        ];

        $replikasi = [
            'parameter' => 'Inovasi Daerah telah direplikasi oleh daerah lain.',
            'info' => 'Data Pendukung: Pilih frekuensi replikasi inovasi daerah oleh daerah lain. Dokumen Perjanjian kerjasama (PKS)/MoU/dokumen replikasi/surat korespondensi atau surat pernyataan telah mereplikasi (pdf)',
        ];

        $kecepatanPenciptaan = [
            'parameter' => 'Satuan waktu yang digunakan untuk menciptakan inovasi daerah yang kompleks.',
            'info' => 'Data Pendukung: Pilih rentang waktu yang digunakan untuk menciptakan inovasi daerah. Dibuktikan dengan dokumen/ laporan/ proposal inovasi daerah (Tahapan proses penciptaan inovasi daerah dan/atau tahapan pengembangan inovasi daerah) (pdf)',
        ];

        $kemanfaatanInovasi = [
            'parameter' => 'Pilih satuan ukur dan rentang sesuai dengan satuan yang ukur yang telah dipilih manfaat inovasi daerah.',
            'info' => 'Data Pendukung: Pilih sub-indikator kemanfaatan inovasi daerah yang sesuai.',
        ];

        $monev = [
            'parameter' => 'Monitoring dan Evaluasi Inovasi Daerah.',
            'info' => 'Data Pendukung: Pilih bentuk evaluasi inovasi daerah yang telah dilakukan. Laporan kegiatan monev internal pemerintah daerah atau screenshot testimoni pengguna (jpeg/jpg/png) atau laporan survei kepuasan masyarakat/laporan hasil penelitian (pdf)',
        ];

        $videoInovasi = [
            'parameter' => 'Video inovasi daerah dapat dibuktikan dengan video penerapan inovasi daerah.',
            'info' => 'Data Pendukung: Pilih jumlah substansi yang dipenuhi dalam video. Mengunggah video penerapan inovasi dengan durasi maksimal 5 menit (mp4) atau tautan google drive/youtube, dengan ketentuan video memvisualisasikan 5 substansi: 1. Latar belakang inovasi; 2. Penjaringan ide; 3. Pemilihan ide; 4. Manfaat inovasi; dan 5. Dampak inovasi. Video inovasi dilengkapi dengan cover thumbnail dan logo kemendagri (jpg/jpeg/png).',
        ];

        return [
            1 => $regulasi,
            'regulasi_inovasi_daerah' => $regulasi,
            'regulasi-inovasi-daerah' => $regulasi,

            2 => $sdm,
            'ketersediaan_sdm' => $sdm,
            'ketersediaan-sdm' => $sdm,
            'ketersediaan-dan-peran-sdm-terhadap-inovasi-daerah' => $sdm,

            3 => $anggaran,
            'dukungan_anggaran' => $anggaran,
            'dukungan-anggaran' => $anggaran,

            4 => $alatKerja,
            'alat_kerja' => $alatKerja,
            'alat-kerja' => $alatKerja,

            5 => $bimtek,
            'bimtek_inovasi' => $bimtek,
            'bimtek-inovasi' => $bimtek,

            6 => $rkpd,
            'integrasi_program' => $rkpd,
            'integrasi-program' => $rkpd,
            'integrasi-program-dan-kegiatan-inovasi-dalam-rkpd' => $rkpd,

            7 => $aktor,
            'keterlibatan_aktor' => $aktor,
            'keterlibatan-aktor' => $aktor,
            'keterlibatan-aktor-inovasi' => $aktor,

            8 => $pelaksana,
            'pelaksana_inovasi' => $pelaksana,
            'pelaksana-inovasi' => $pelaksana,
            'pelaksana-inovasi-daerah' => $pelaksana,

            9 => $jejaring,
            'jejaring_inovasi' => $jejaring,
            'jejaring-inovasi' => $jejaring,

            10 => $sosialisasi,
            'sosialisasi_inovasi' => $sosialisasi,
            'sosialisasi-inovasi' => $sosialisasi,
            'sosialisasi-inovasi-daerah' => $sosialisasi,

            11 => $pedoman,
            'pedoman_teknis' => $pedoman,
            'pedoman-teknis' => $pedoman,

            12 => $informasiLayanan,
            'kemudahan_informasi' => $informasiLayanan,
            'kemudahan-informasi' => $informasiLayanan,
            'kemudahan-informasi-layanan' => $informasiLayanan,

            13 => $prosesInovasi,
            'kemudahan_proses' => $prosesInovasi,
            'kemudahan-proses' => $prosesInovasi,
            'kemudahan-proses-inovasi-yang-dihasilkan' => $prosesInovasi,

            14 => $pengaduan,
            'penyelesaian_pengaduan' => $pengaduan,
            'penyelesaian-pengaduan' => $pengaduan,
            'penyelesaian-layanan-pengaduan' => $pengaduan,

            15 => $terintegrasi,
            'layanan_terintegrasi' => $terintegrasi,
            'layanan-terintegrasi' => $terintegrasi,

            16 => $replikasi,
            'replikasi' => $replikasi,

            17 => $kecepatanPenciptaan,
            'kecepatan_penciptaan' => $kecepatanPenciptaan,
            'kecepatan-penciptaan' => $kecepatanPenciptaan,
            'kecepatan-penciptaan-inovasi' => $kecepatanPenciptaan,

            18 => $kemanfaatanInovasi,
            'kemanfaatan_inovasi' => $kemanfaatanInovasi,
            'kemanfaatan-inovasi' => $kemanfaatanInovasi,

            19 => $monev,
            'monitoring_evaluasi' => $monev,
            'monitoring-evaluasi' => $monev,
            'monitoring-dan-evaluasi-inovasi-daerah' => $monev,

            20 => $videoInovasi,
            21 => $videoInovasi,
            'video_inovasi' => $videoInovasi,
            'video-inovasi' => $videoInovasi,
            'video-inovasi-daerah' => $videoInovasi,
        ];
    }

    public function getGuideForType($docType)
    {
        $guides = $this->guides;
        return $guides[$docType->id] ?? $guides[$docType->slug] ?? $guides[str_replace('-', '_', $docType->slug)] ?? null;
    }

    /**
     * Method 'mount' (constructor) berjalan sekali saat komponen dimuat.
     */
    public function mount(Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);
        $this->inovasi = $inovasi;
        $this->loadData();
    }

    /**
     * Method kustom untuk memuat/me-refresh data dari database.
     */
    public function loadData()
    {
        $this->documentTypes = DocumentType::with('categories')->orderBy('id')->get();
        $this->uploadedDocuments = $this->inovasi->supportingDocuments()->with('documentType', 'category')->get()->keyBy('type');
        $this->totalScore = $this->inovasi->calculateTotalScore();
        $this->scoringMode = AppSetting::scoringMode();

        // Pre-fill selected categories from existing documents
        foreach ($this->uploadedDocuments as $type => $doc) {
            $this->selectedCategories[$type] = $doc->document_category_id;
        }

        // Pre-fill sub-type for Layanan Terintegrasi based on existing category
        $layananSlug = 'layanan-terintegrasi';
        if (isset($this->selectedCategories[$layananSlug]) && $this->selectedCategories[$layananSlug]) {
            $cat = \App\Models\DocumentCategory::find($this->selectedCategories[$layananSlug]);
            if ($cat && str_starts_with($cat->name, '[Non-Digital]')) {
                $this->subTypeLayananTerintegrasi = 'non-digital';
            } elseif ($cat && str_starts_with($cat->name, '[Digital]')) {
                $this->subTypeLayananTerintegrasi = 'digital';
            }
        }
    }

    /**
     * When sub-type changes for Layanan Terintegrasi, clear the selected category
     * and also reset the saved category on the existing document (old category becomes invalid).
     */
    public function updatedSubTypeLayananTerintegrasi()
    {
        $this->selectedCategories['layanan-terintegrasi'] = '';

        if ($doc = $this->uploadedDocuments->get('layanan-terintegrasi')) {
            $doc->update(['document_category_id' => null]);
        }

        $this->loadData();
    }

    /**
     * Aksi ini dipanggil oleh form 'wire:submit' di view.
     */
    public function uploadDocument($type)
    {
        $this->authorize('update', $this->inovasi);

        $documentType = DocumentType::where('slug', $type)->firstOrFail();
        $fileName = '';
        $filePath = '';

        try {
            // Validate category if in category mode and document type has categories
            $categoryId = null;
            $docTypeCategories = $documentType->categories()->active()->get();
            if ($this->scoringMode === 'category' && $docTypeCategories->isNotEmpty()) {
                $categoryKey = 'selectedCategories.' . $type;
                $this->validate([$categoryKey => 'required|exists:document_categories,id'], [
                    $categoryKey . '.required' => 'Silakan pilih kategori terlebih dahulu.',
                ]);
                $categoryId = $this->selectedCategories[$type];
            }

            if ($documentType->upload_type === 'video') {
                $validationKey = 'video_links.' . $type;
                $this->validate([$validationKey => 'required|url']);
                $filePath = $this->video_links[$type];
                $fileName = $filePath;
            } else {
                $validationKey = 'document.' . $type;
                $validationRule = 'required|file';

                $maxSizeKb = $documentType->size_limit_kb ?: 10240;
                $validationRule .= '|max:' . $maxSizeKb;

                switch ($documentType->upload_type) {
                    case 'image':
                        $validationRule .= '|image|mimes:jpg,jpeg,png';
                        break;
                    case 'document':
                        $validationRule .= '|mimes:pdf,doc,docx';
                        break;
                    case 'file':
                        $validationRule .= '|mimes:pdf,doc,docx,jpg,jpeg,png';
                        break;
                }

                $customMessages = [
                    $validationKey . '.max' => 'Ukuran file terlalu besar. Maksimal ' . round($maxSizeKb / 1024, 1) . ' MB.',
                    $validationKey . '.required' => 'File wajib diunggah.',
                    $validationKey . '.mimes' => 'Format file tidak didukung.',
                    $validationKey . '.image' => 'File harus berupa gambar.',
                    $validationKey . '.file' => 'File tidak valid.'
                ];

                $this->validate([$validationKey => $validationRule], $customMessages);

                $file = $this->document[$type];
                $filePath = $file->store('data-dukung', 'public');
                $fileName = $file->getClientOriginalName();
            }


            if ($existingDoc = $this->uploadedDocuments->get($type)) {
                if ($existingDoc->documentType?->upload_type !== 'video') {
                    Storage::disk('public')->delete($existingDoc->file_path);
                }
            }
            $this->inovasi->supportingDocuments()->updateOrCreate(
                ['type' => $type],
                [
                    'document_name' => $fileName,
                    'file_path' => $filePath,
                    'document_category_id' => $categoryId,
                ]
            );

            $this->reset(['document', 'video_links']);
            $this->loadData();
            $this->dispatch('show-feedback', message: 'Data dukung berhasil disimpan.', type: 'success');
        } catch (ValidationException $e) {
            $errorMessage = $e->validator->errors()->first();
            $this->dispatch('show-feedback', message: 'Upload gagal: ' . $errorMessage, type: 'error');
        }
    }

    /**
     * Update only the category of an already uploaded document.
     */
    public function updateCategory($type)
    {
        $this->authorize('update', $this->inovasi);

        $doc = $this->uploadedDocuments->get($type);
        if (!$doc) {
            return;
        }

        $categoryId = $this->selectedCategories[$type] ?? null;
        $doc->update(['document_category_id' => $categoryId]);

        $this->loadData();
        $this->dispatch('show-feedback', message: 'Kategori berhasil diperbarui.', type: 'success');
    }

    /**
     * Aksi untuk menghapus dokumen.
     */
    public function deleteDocument($documentId)
    {
        $document = SupportingDocument::findOrFail($documentId);
        $this->authorize('update', $document->inovasi);

        if ($document->documentType?->upload_type !== 'video') {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        $this->loadData();
        $this->dispatch('show-feedback', message: 'Data dukung berhasil dihapus.', type: 'success');
    }

    /**
     * Aksi untuk menghapus catatan.
     */
    public function deleteNote($noteId)
    {
        $note = RevisionNote::findOrFail($noteId);
        $this->authorize('approve', $note->inovasi);
        $note->delete();
        $this->loadData();
        $this->dispatch('show-feedback', message: 'Catatan revisi berhasil dihapus.', type: 'success');
    }

    /**
     * Custom error messages for Livewire's internal and temporary upload validation.
     */
    public function messages()
    {
        return [
            'document.*.max' => 'Ukuran file terlalu besar. Silakan kompres file Anda terlebih dahulu (Maks: 10MB).',
            'document.*.required' => 'File wajib diunggah.',
            'document.*.mimes' => 'Format file tidak didukung.',
            'document.*.image' => 'File harus berupa gambar.',
            'document.*.file' => 'File tidak valid.',
            'video_links.*.required' => 'Link video wajib diisi.',
            'video_links.*.url' => 'Format link video tidak valid.'
        ];
    }

    /**
     * Batch download all supporting documents as a ZIP archive (Super Admin only).
     */
    public function downloadAllAsZip()
    {
        if (!auth()->user()?->isSuperAdmin()) {
            abort(403, 'Aksi ini hanya diperbolehkan untuk Super Admin.');
        }

        $documents = $this->inovasi->supportingDocuments()->with('documentType')->get();

        if ($documents->isEmpty()) {
            $this->dispatch('show-feedback', message: 'Tidak ada dokumen yang bisa diunduh.', type: 'error');
            return;
        }

        // Ensure temp directory exists in public disk
        if (!Storage::disk('public')->exists('temp-zip')) {
            Storage::disk('public')->makeDirectory('temp-zip');
        }

        // Clean up old ZIPs (older than 2 minutes) to save disk space
        $files = Storage::disk('public')->files('temp-zip');
        foreach ($files as $file) {
            if (time() - Storage::disk('public')->lastModified($file) > 120) {
                Storage::disk('public')->delete($file);
            }
        }

        $zipFileName = 'Data_Dukung_' . Str::slug($this->inovasi->nama_inovasi) . '_' . date('Ymd_His') . '.zip';
        $zipRelativePath = 'temp-zip/' . $zipFileName;
        $zipFullPath = Storage::disk('public')->path($zipRelativePath);

        $zip = new \ZipArchive;
        if ($zip->open($zipFullPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            $addedFiles = 0;
            foreach ($documents as $doc) {
                if ($doc->documentType?->upload_type === 'video') {
                    continue;
                }

                if (Storage::disk('public')->exists($doc->file_path)) {
                    $fileContent = Storage::disk('public')->get($doc->file_path);
                    $originalName = $doc->document_name ?: basename($doc->file_path);
                    $typeName = Str::slug($doc->documentType?->name ?? 'Dokumen');
                    $zipEntryName = $typeName . '_' . $originalName;

                    $zip->addFromString($zipEntryName, $fileContent);
                    $addedFiles++;
                }
            }
            $zip->close();

            if ($addedFiles > 0) {
                $this->dispatch('trigger-download', url: Storage::url($zipRelativePath));
                return;
            }
            
            if (file_exists($zipFullPath)) {
                unlink($zipFullPath);
            }
        }

        $this->dispatch('show-feedback', message: 'Gagal membuat file ZIP atau tidak ada file fisik.', type: 'error');
    }

    /**
     * Extract a YouTube thumbnail URL from a video link (for card preview).
     */
    public function getYoutubeThumbnail($url)
    {
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return 'https://img.youtube.com/vi/' . $matches[1] . '/mqdefault.jpg';
        }

        return null;
    }

    // --- COMPUTED PROPERTIES (progress indicator) ---

    #[Computed]
    public function totalDocumentTypes(): int
    {
        return $this->documentTypes->count();
    }

    #[Computed]
    public function uploadedCount(): int
    {
        return $this->uploadedDocuments->count();
    }

    #[Computed]
    public function mandatoryTotal(): int
    {
        return $this->documentTypes->where('is_mandatory', true)->count();
    }

    #[Computed]
    public function mandatoryDone(): int
    {
        return $this->documentTypes
            ->where('is_mandatory', true)
            ->filter(fn ($dt) => $this->uploadedDocuments->has($dt->slug))
            ->count();
    }

    #[Computed]
    public function completionPercent(): int
    {
        $total = $this->totalDocumentTypes;

        return $total > 0 ? round(($this->uploadedCount / $total) * 100) : 0;
    }

    /**
     * Count of document types that are NOT fully complete
     * (missing upload, or uploaded but still missing a required category).
     */
    #[Computed]
    public function notCompleteCount(): int
    {
        return $this->documentTypes->filter(function ($dt) {
            $doc = $this->uploadedDocuments->get($dt->slug);
            $isUploaded = $doc !== null;
            $needsCategory = $this->scoringMode === 'category'
                && $dt->categories->where('is_active', true)->isNotEmpty();
            $hasCategory = $isUploaded && !empty($doc->document_category_id);

            return !($isUploaded && (!$needsCategory || $hasCategory));
        })->count();
    }

    /**
     * Method 'render' menampilkan view Blade.
     */
    public function render()
    {
        return view('livewire.manage-supporting-documents');
    }
}
