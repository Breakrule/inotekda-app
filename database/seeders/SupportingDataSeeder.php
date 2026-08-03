<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentType;
use App\Models\DocumentCategory;
use Illuminate\Support\Str;

class SupportingDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ["id" => 1, "name" => "Regulasi Inovasi Daerah", "slug" => "regulasi_inovasi_daerah", "is_mandatory" => 1, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 2, "name" => "Ketersediaan dan Peran SDM Terhadap Inovasi Daerah", "slug" => "ketersediaan_sdm", "is_mandatory" => 1, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 3, "name" => "Dukungan Anggaran", "slug" => "dukungan_anggaran", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 4, "name" => "Alat Kerja", "slug" => "alat_kerja", "is_mandatory" => 0, "upload_type" => "mixed", "size_limit_kb" => 10240],
            ["id" => 5, "name" => "Bimtek Inovasi", "slug" => "bimtek_inovasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 6, "name" => "Integrasi Program dan Kegiatan Inovasi Dalam RKPD", "slug" => "integrasi_program", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 7, "name" => "Keterlibatan Aktor Inovasi", "slug" => "keterlibatan_aktor", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 8, "name" => "Pelaksana Inovasi Daerah", "slug" => "pelaksana_inovasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 9, "name" => "Jejaring Inovasi", "slug" => "jejaring_inovasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 10, "name" => "Sosialisasi Inovasi Daerah", "slug" => "sosialisasi_inovasi", "is_mandatory" => 0, "upload_type" => "image", "size_limit_kb" => 10240],
            ["id" => 11, "name" => "Pedoman Teknis", "slug" => "pedoman_teknis", "is_mandatory" => 0, "upload_type" => "mixed", "size_limit_kb" => 10240],
            ["id" => 12, "name" => "Kemudahan Informasi Layanan", "slug" => "kemudahan_informasi", "is_mandatory" => 0, "upload_type" => "mixed", "size_limit_kb" => 10240],
            ["id" => 13, "name" => "Kemudahan Proses Inovasi yang Dihasilkan", "slug" => "kemudahan_proses", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 14, "name" => "Penyelesaian Layanan Pengaduan", "slug" => "penyelesaian_pengaduan", "is_mandatory" => 0, "upload_type" => "mixed", "size_limit_kb" => 10240],
            ["id" => 15, "name" => "Layanan Terintegrasi", "slug" => "layanan_terintegrasi", "is_mandatory" => 0, "upload_type" => "image", "size_limit_kb" => 10240],
            ["id" => 16, "name" => "Replikasi", "slug" => "replikasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 17, "name" => "Kecepatan Penciptaan Inovasi", "slug" => "kecepatan_penciptaan", "is_mandatory" => 1, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 18, "name" => "Kemanfaatan Inovasi", "slug" => "kemanfaatan_inovasi", "is_mandatory" => 1, "upload_type" => "mixed", "size_limit_kb" => 10240],
            ["id" => 19, "name" => "Monitoring dan Evaluasi Inovasi Daerah", "slug" => "monitoring_evaluasi", "is_mandatory" => 0, "upload_type" => "mixed", "size_limit_kb" => 10240],
            ["id" => 20, "name" => "Video Inovasi Daerah", "slug" => "video_inovasi", "is_mandatory" => 1, "upload_type" => "video", "size_limit_kb" => null],
        ];

        // Build name => actual DB id map so categories always reference correct type
        // Note: DocumentType uses Spatie HasSlug which auto-generates slugs from name,
        // so we match by name (stable) instead of slug (auto-generated).
        $typeIdByName = [];
        foreach ($types as $typeData) {
            $type = DocumentType::updateOrCreate(
                ['name' => $typeData['name']],
                array_diff_key($typeData, ['id' => '', 'slug' => ''])
            );
            $typeIdByName[$typeData['name']] = $type->id;
        }

        // Map: seeder reference key => type name
        $typeNameMap = [
            1 => 'Regulasi Inovasi Daerah',
            2 => 'Ketersediaan dan Peran SDM Terhadap Inovasi Daerah',
            3 => 'Dukungan Anggaran',
            4 => 'Alat Kerja',
            5 => 'Bimtek Inovasi',
            6 => 'Integrasi Program dan Kegiatan Inovasi Dalam RKPD',
            7 => 'Keterlibatan Aktor Inovasi',
            8 => 'Pelaksana Inovasi Daerah',
            9 => 'Jejaring Inovasi',
            10 => 'Sosialisasi Inovasi Daerah',
            11 => 'Pedoman Teknis',
            12 => 'Kemudahan Informasi Layanan',
            13 => 'Kemudahan Proses Inovasi yang Dihasilkan',
            14 => 'Penyelesaian Layanan Pengaduan',
            15 => 'Layanan Terintegrasi',
            16 => 'Replikasi',
            17 => 'Kecepatan Penciptaan Inovasi',
            18 => 'Kemanfaatan Inovasi',
            19 => 'Monitoring dan Evaluasi Inovasi Daerah',
            20 => 'Video Inovasi Daerah',
        ];

        $categories = [
            // 1. Regulasi Inovasi Daerah
            ['type_id' => 1, 'name' => 'Peraturan Daerah', 'score' => 9],
            ['type_id' => 1, 'name' => 'Peraturan Kepala Daerah', 'score' => 6],
            ['type_id' => 1, 'name' => 'SK Kepala Daerah atau Keputusan yang ditandatangani oleh Kepala Perangkat Daerah atas nama Kepala Daerah', 'score' => 3],

            // 2. Ketersediaan dan Peran SDM
            ['type_id' => 2, 'name' => 'Lebih dari 30 SDM', 'score' => 6],
            ['type_id' => 2, 'name' => '11-30 SDM', 'score' => 4],
            ['type_id' => 2, 'name' => '1-10 SDM', 'score' => 2],

            // 3. Dukungan Anggaran
            ['type_id' => 3, 'name' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi di T-0, T-1 dan T-2', 'score' => 6],
            ['type_id' => 3, 'name' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi pada dua tahun berturut-turut (T-1 dan T-0 atau T-1 dan T-2)', 'score' => 4],
            ['type_id' => 3, 'name' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi pada salah satu tahun anggaran (T-2/T-1/T-0)', 'score' => 2],

            // 4. Alat Kerja
            ['type_id' => 4, 'name' => 'Pelaksanaan kerja sudah didukung sistem informasi online/daring/Artificial Intelligence', 'score' => 6],
            ['type_id' => 4, 'name' => 'Pelaksanaan kerja secara elektronik', 'score' => 4],
            ['type_id' => 4, 'name' => 'Pelaksanaan kerja secara manual/non elektronik', 'score' => 2],

            // 5. Bimtek Inovasi
            ['type_id' => 5, 'name' => 'Dalam 3 tahun (T-2, T-1, T-0) terakhir pernah 3 kali atau lebih bimtek (bimtek/training/TOT)', 'score' => 3],
            ['type_id' => 5, 'name' => 'Dalam 3 tahun (T-2, T-1, T-0) terakhir pernah 2 kali bimtek (bimtek/training/TOT)', 'score' => 2],
            ['type_id' => 5, 'name' => 'Dalam 3 tahun (T-2, T-1, T-0) terakhir pernah 1 kali bimtek (bimtek/training/TOT)', 'score' => 1],

            // 6. Integrasi Program dan Kegiatan Inovasi Dalam RKPD
            ['type_id' => 6, 'name' => 'Pemerintah daerah sudah menuangkan program inovasi daerah dalam RKPD T-1, T-2 dan T-0 (T-0 adalah tahun berjalan)', 'score' => 6],
            ['type_id' => 6, 'name' => 'Pemerintah daerah sudah menuangkan program inovasi daerah dalam RKPD T-1 dan T-2', 'score' => 4],
            ['type_id' => 6, 'name' => 'Pemerintah daerah sudah menuangkan program inovasi daerah dalam RKPD T-1 atau T-2', 'score' => 2],

            // 7. Keterlibatan Aktor Inovasi
            ['type_id' => 7, 'name' => 'Inovasi melibatkan 5 aktor atau lebih', 'score' => 3],
            ['type_id' => 7, 'name' => 'Inovasi melibatkan 4 aktor', 'score' => 2],
            ['type_id' => 7, 'name' => 'Inovasi melibatkan 3 aktor', 'score' => 1],

            // 8. Pelaksana Inovasi Daerah
            ['type_id' => 8, 'name' => 'Ada pelaksana dan ditetapkan dengan SK/Surat Penugasan/Surat Perintah Kepala Daerah dan/atau SK Kepala Perangkat Daerah atas nama Kepala Daerah', 'score' => 3],
            ['type_id' => 8, 'name' => 'Ada pelaksana dan ditetapkan dengan Surat Penugasan atau Surat Perintah Kepala Perangkat Daerah atau yang setara', 'score' => 2],
            ['type_id' => 8, 'name' => 'Ada pelaksana namun tidak ditetapkan dengan Surat Penugasan Kepala Perangkat Daerah atau SK Kepala Daerah', 'score' => 1],

            // 9. Jejaring Inovasi
            ['type_id' => 9, 'name' => 'Inovasi melibatkan 5 Perangkat Daerah atau lebih', 'score' => 3],
            ['type_id' => 9, 'name' => 'Inovasi melibatkan 3-4 Perangkat Daerah', 'score' => 2],
            ['type_id' => 9, 'name' => 'Inovasi melibatkan 1-2 Perangkat Daerah', 'score' => 1],

            // 10. Sosialisasi Inovasi Daerah
            ['type_id' => 10, 'name' => 'Media Berita (Bukan milik pemerintah daerah)', 'score' => 3],
            ['type_id' => 10, 'name' => 'Konten melalui Media Sosial atau pemberitaan yang dikeluarkan oleh pemda', 'score' => 2],
            ['type_id' => 10, 'name' => 'Foto kegiatan yang berlatar belakang spanduk kegiatan inovasi', 'score' => 1],

            // 11. Pedoman Teknis
            ['type_id' => 11, 'name' => 'Telah terdapat Pedoman teknis berupa buku yang dapat diakses secara online atau berupa video tutorial', 'score' => 3],
            ['type_id' => 11, 'name' => 'Telah terdapat Pedoman teknis berupa buku dalam bentuk elektronik', 'score' => 2],
            ['type_id' => 11, 'name' => 'Telah terdapat Pedoman teknis berupa buku manual', 'score' => 1],

            // 12. Kemudahan Informasi Layanan
            ['type_id' => 12, 'name' => 'Informasi layanan diperoleh melalui 3 atau lebih metode', 'score' => 3],
            ['type_id' => 12, 'name' => 'Informasi layanan diperoleh melalui 2 dari 4 metode', 'score' => 2],
            ['type_id' => 12, 'name' => 'Informasi layanan diperoleh melalui 1 dari 4 metode', 'score' => 1],

            // 13. Kemudahan Proses Inovasi yang Dihasilkan
            ['type_id' => 13, 'name' => 'Hasil inovasi diperoleh dalam waktu 1 hari', 'score' => 6],
            ['type_id' => 13, 'name' => 'Hasil inovasi diperoleh dalam waktu 2-5 hari', 'score' => 4],
            ['type_id' => 13, 'name' => 'Hasil inovasi diperoleh dalam waktu 6 hari atau lebih', 'score' => 2],

            // 14. Penyelesaian Layanan Pengaduan
            ['type_id' => 14, 'name' => 'Lebih dari sama dengan 91%', 'score' => 3],
            ['type_id' => 14, 'name' => '51% s.d. 90%', 'score' => 2],
            ['type_id' => 14, 'name' => 'Kurang dari sama dengan 50% atau Tidak ada pengaduan', 'score' => 1],

            // 15. Layanan Terintegrasi [Non-Digital]
            ['type_id' => 15, 'name' => '[Non-Digital] Layanan telah terintegrasi dengan layanan lain pada program atau kegiatan pada unit organisasi lain atau dalam lebih dari satu urusan pemerintahan', 'score' => 6],
            ['type_id' => 15, 'name' => '[Non-Digital] Layanan telah terintegrasi dengan layanan lain pada program atau kegiatan lain pada satu unit organisasi atau dalam satu urusan pemerintahan', 'score' => 4],
            ['type_id' => 15, 'name' => '[Non-Digital] Layanan inovasi berjalan secara tersendiri (independen)', 'score' => 2],
            ['type_id' => 15, 'name' => '[Non-Digital] Tidak dapat diukur', 'score' => 0],
            // 15. Layanan Terintegrasi [Digital]
            ['type_id' => 15, 'name' => '[Digital] Ada dukungan melalui web aplikasi atau aplikasi mobile (android atau ios) yang layanan sudah terintegrasi dengan unit organisasi lain', 'score' => 6],
            ['type_id' => 15, 'name' => '[Digital] Ada dukungan melalui informasi website, sosial media, web aplikasi atau aplikasi mobile (android atau ios) yang telah terintegrasi dalam satu portal pada unit organisasi bersangkutan', 'score' => 4],
            ['type_id' => 15, 'name' => '[Digital] Ada dukungan melalui informasi website/sosial media/web aplikasi/aplikasi mobile (android atau ios) yang berjalan secara terpisah', 'score' => 2],
            ['type_id' => 15, 'name' => '[Digital] Tidak dapat diukur', 'score' => 0],

            // 16. Replikasi
            ['type_id' => 16, 'name' => 'Pernah 3 kali direplikasi di daerah lain', 'score' => 9],
            ['type_id' => 16, 'name' => 'Pernah 2 kali direplikasi di daerah lain', 'score' => 6],
            ['type_id' => 16, 'name' => 'Pernah 1 kali direplikasi di daerah lain', 'score' => 3],

            // 17. Kecepatan Penciptaan Inovasi
            ['type_id' => 17, 'name' => 'Inovasi dapat diciptakan dalam waktu 1-4 bulan', 'score' => 6],
            ['type_id' => 17, 'name' => 'Inovasi dapat diciptakan dalam waktu 5-8 bulan', 'score' => 4],
            ['type_id' => 17, 'name' => 'Inovasi dapat diciptakan dalam waktu 9 bulan atau lebih', 'score' => 2],

            // 18. Kemanfaatan Inovasi
            ['type_id' => 18, 'name' => 'Cakupan penerima manfaat 501 orang atau lebih', 'score' => 9],
            ['type_id' => 18, 'name' => 'Cakupan penerima manfaat 201-500 orang', 'score' => 6],
            ['type_id' => 18, 'name' => 'Cakupan penerima manfaat 1-200 orang', 'score' => 3],

            // 19. Monitoring dan Evaluasi Inovasi Daerah
            ['type_id' => 19, 'name' => 'Hasil laporan monev eksternal berdasarkan hasil penelitian/kajian/analisis', 'score' => 6],
            ['type_id' => 19, 'name' => 'Hasil pengukuran kepuasan pengguna dari evaluasi Survei Kepuasan Masyarakat', 'score' => 4],
            ['type_id' => 19, 'name' => 'Hasil laporan monev internal Perangkat Daerah', 'score' => 2],

            // 20. Video Inovasi Daerah
            ['type_id' => 20, 'name' => 'Memenuhi 5 unsur substansi (Latar Belakang, Penjaringan Ide, Pemilihan Ide, Manfaat, Dampak)', 'score' => 12],
            ['type_id' => 20, 'name' => 'Memenuhi 3 atau 4 unsur substansi', 'score' => 8],
            ['type_id' => 20, 'name' => 'Memenuhi 1 atau 2 unsur substansi', 'score' => 4],
        ];

        // Add "Tidak dapat diukur" (score 0) for every document type except type 15 (has its own per sub-option)
        foreach ($typeNameMap as $refId => $typeName) {
            if ($refId === 15) continue;
            $categories[] = ['type_id' => $refId, 'name' => 'Tidak dapat diukur', 'score' => 0];
        }

        foreach ($categories as $cat) {
            $slug = Str::slug($cat['name']);
            $actualTypeId = $typeIdByName[$typeNameMap[$cat['type_id']]];
            DocumentCategory::updateOrCreate(
                ['slug' => $slug, 'document_type_id' => $actualTypeId],
                [
                    'name' => $cat['name'],
                    'score' => $cat['score'],
                    'is_active' => true
                ]
            );
        }
    }
}
