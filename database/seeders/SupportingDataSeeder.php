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
            ["id" => 2, "name" => "Ketersediaan SDM Terhadap Inovasi Daerah", "slug" => "ketersediaan_sdm", "is_mandatory" => 1, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 3, "name" => "Dukungan Anggaran", "slug" => "dukungan_anggaran", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 4, "name" => "Alat Kerja", "slug" => "alat_kerja", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 5, "name" => "Bimtek Inovasi", "slug" => "bimtek_inovasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 6, "name" => "Integrasi Program dan Kegiatan Inovasi Dalam RKPD", "slug" => "integrasi_program", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 7, "name" => "Keterlibatan Aktor Inovasi", "slug" => "keterlibatan_aktor", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 8, "name" => "Pelaksana Inovasi Daerah", "slug" => "pelaksana_inovasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 9, "name" => "Jejaring Inovasi", "slug" => "jejaring_inovasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 10, "name" => "Sosialisasi Inovasi Daerah", "slug" => "sosialisasi_inovasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 11, "name" => "Pedoman Teknis", "slug" => "pedoman_teknis", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 12, "name" => "Kemudahan Informasi Layanan", "slug" => "kemudahan_informasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 13, "name" => "Kemudahan Proses Inovasi yang dihasilkan", "slug" => "kemudahan_proses", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 14, "name" => "Penyelesaian Layanan Pengaduan", "slug" => "penyelesaian_pengaduan", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 15, "name" => "Layanan Terintegrasi", "slug" => "layanan_terintegrasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 16, "name" => "Replikasi", "slug" => "replikasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 17, "name" => "Kecepatan Penciptaan Inovasi", "slug" => "kecepatan_penciptaan", "is_mandatory" => 1, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 18, "name" => "Kemanfaatan Inovasi", "slug" => "kemanfaatan_inovasi", "is_mandatory" => 1, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 19, "name" => "Monitoring dan Evaluasi Inovasi Daerah", "slug" => "monitoring_evaluasi", "is_mandatory" => 0, "upload_type" => "document", "size_limit_kb" => 10240],
            ["id" => 20, "name" => "Kualitas Inovasi Daerah", "slug" => "kualitas_inovasi", "is_mandatory" => 1, "upload_type" => "video", "size_limit_kb" => null],
        ];

        foreach ($types as $typeData) {
            DocumentType::updateOrCreate(
                ['slug' => $typeData['slug']],
                array_diff_key($typeData, ['id' => ''])
            );
        }

        $categories = [
            ['type_id' => 1, 'name' => 'Perarturan Daerah', 'score' => 10],
            ['type_id' => 1, 'name' => 'Peraturan Kepala Daerah', 'score' => 5],
            ['type_id' => 1, 'name' => 'SK Kepala Daerah atau Keputusan yang ditandatangani oleh Kepala Perangkat Daerah atas nama Kepala Daerah', 'score' => 2],
            ['type_id' => 2, 'name' => 'Lebih dari 30 SDM', 'score' => 10],
            ['type_id' => 2, 'name' => '11-30 SDM', 'score' => 5],
            ['type_id' => 2, 'name' => '1-10 SDM', 'score' => 2],
            ['type_id' => 3, 'name' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi di T-0, T-1 dan T-2', 'score' => 10],
            ['type_id' => 3, 'name' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi pada dua tahun berturut-turut (T-1 dan T-0 atau T-1 dan T-2)', 'score' => 5],
            ['type_id' => 3, 'name' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi pada salah satu tahun anggaran (T-2/T-1/T-0)', 'score' => 2],
            ['type_id' => 4, 'name' => 'Pelaksanaan kerja sudah didukung sistem informasi online/daring/Artificial Intelligence. (Pemanfaatan platform media sosial, AI, IoT, Superapp, dll)', 'score' => 10],
            ['type_id' => 4, 'name' => 'Pelaksanaan kerja didukung dengan perangkat elektronik (mesin edc, telpon, dll)', 'score' => 5],
            ['type_id' => 4, 'name' => 'Pelaksanaan kerja secara manual/non elektronik (Tatap muka / jemput bola / noken)', 'score' => 2],
            ['type_id' => 5, 'name' => 'Dalam 2 tahun terakhir pernah lebih dari 2 kali bimtek (bimtek, training dan TOT)', 'score' => 10],
            ['type_id' => 5, 'name' => 'Dalam 2 tahun terakhir pernah 2 kali bimtek (bimtek, training dan TOT)', 'score' => 5],
            ['type_id' => 5, 'name' => 'Dalam 2 tahun terakhir pernah 1 kali kegiatan transfer pengetahuan (bimtek, sharing, FGD, atau kegiatan transfer pengetahuan yang lain)', 'score' => 2],
            ['type_id' => 6, 'name' => 'Pemerintah daerah sudah menuangkan program inovasi daerah dalam RKPD T-1, T-2, dan T-0 (T-0 adalah tahun berjalan)', 'score' => 10],
            ['type_id' => 6, 'name' => 'Pemerintah daerah sudah menuangkan program inovasi daerah dalam RKPD T-1 and T-2', 'score' => 5],
            ['type_id' => 6, 'name' => 'Pemerintah daerah sudah menuangkan program inovasi daerah dalam RKPD T-1 atau T-2', 'score' => 2],
            ['type_id' => 7, 'name' => 'Inovasi melibatkan lebih dari 5 aktor', 'score' => 10],
            ['type_id' => 7, 'name' => 'Inovasi melibatkan 4 aktor', 'score' => 5],
            ['type_id' => 7, 'name' => 'Inovasi melibatkan 3 aktor', 'score' => 0],
            ['type_id' => 8, 'name' => 'Ada pelaksana dan ditetapkan dengan SK/Surat Penugasan/Surat Perintah Kepala Daerah', 'score' => 10],
            ['type_id' => 8, 'name' => 'Ada pelaksana dan ditetapkan dengan Surat Penugasan atau Surat Perintah Kepala Perangkat Daerah atau yang setara', 'score' => 5],
            ['type_id' => 8, 'name' => 'Ada pelaksana namun tidak ditetapkan dengan Surat Penugasan Kepala Perangkat Daerah atau SK Kepala Daerah', 'score' => 2],
            ['type_id' => 9, 'name' => 'Inovasi melibatkan 5 atau lebih Perangkat Daerah', 'score' => 10],
            ['type_id' => 9, 'name' => 'Inovasi melibatkan 3-4 Perangkat Daerah', 'score' => 5],
            ['type_id' => 9, 'name' => 'Inovasi melibatkan 1-2 Perangkat Daerah', 'score' => 2],
            ['type_id' => 10, 'name' => 'Media Berita', 'score' => 10],
            ['type_id' => 10, 'name' => 'Konten melalui Media Sosial atau pemberitaan yang dikeluarkan oleh Pemda', 'score' => 5],
            ['type_id' => 10, 'name' => 'Foto sosialisasi yang berlatar belakang spanduk kegiatan (luring/daring) atau kegiatan sosialisasi melalui pamflet, banner, baliho, pameran, dsb.', 'score' => 2],
            ['type_id' => 11, 'name' => 'Telah terdapat Pedoman Teknis berupa buku yang dapat diakses secara online atau berupa video tutorial', 'score' => 10],
            ['type_id' => 11, 'name' => 'Telah terdapat Pedoman teknis berupa buku dalam bentuk elektronik', 'score' => 5],
            ['type_id' => 11, 'name' => 'Telah terdapat Pedoman teknis berupa buku manual', 'score' => 2],
            ['type_id' => 12, 'name' => 'Informasi layanan diperoleh melalui 3 atau lebih metode (tatap muka, call center, digital/online', 'score' => 10],
            ['type_id' => 12, 'name' => 'Informasi layanan diperoleh melalui 2 dari 4 metode', 'score' => 5],
            ['type_id' => 12, 'name' => 'Informasai layanan diperoleh melalui 1 dari 4 metode', 'score' => 2],
            ['type_id' => 13, 'name' => 'Hasil inovasi diperoleh dalam waktu 1 hari', 'score' => 10],
            ['type_id' => 13, 'name' => 'Hasil inovasi diperoleh dalam waktu 2-5 hari', 'score' => 5],
            ['type_id' => 13, 'name' => 'Hasil inovasi diperoleh dalam waktu 6 hari atau lebih', 'score' => 2],
            ['type_id' => 14, 'name' => '>= 91% [ Jumlah pengaduan tertangani : jumlah pengaduan yang masuk X 100% ]', 'score' => 10],
            ['type_id' => 14, 'name' => '51% s.d. 90% [ Jumlah pengaduan tertangani : jumlah pengaduan yang masuk X 100% ]', 'score' => 5],
            ['type_id' => 14, 'name' => '<= 50% Tidak ada pengaduan', 'score' => 2],
            ['type_id' => 15, 'name' => 'Ada dukungan melalui webapp/mobile yang terintegrasi | Layanan telah terintegrasi dengan layanan lain pada program atau kegiatan pada unit organisasi lain', 'score' => 10],
            ['type_id' => 15, 'name' => 'Ada dukungan melalui informasi web,sosmed, webapp atau mobile yang terintegrasi dalam satu portal unit organisasi | Layanan telah terintegrasi dengan layanan lain pada program atau kegiatan lain pada satu unit organisasi', 'score' => 5],
            ['type_id' => 15, 'name' => 'Ada dukungan melalui informasi web/sosmed/webapp/mobile yang berjalan terpisah | Layanan inovasi berjalan secara tersendiri', 'score' => 2],
            ['type_id' => 16, 'name' => 'Pernah 3 kali direplikasi di daerah lain yang berbeda', 'score' => 10],
            ['type_id' => 16, 'name' => 'Pernah 2 kali direplikasi di daerah lain yang berbeda', 'score' => 5],
            ['type_id' => 16, 'name' => 'Pernah 1 kali direplikasi di daerah lain', 'score' => 2],
            ['type_id' => 17, 'name' => 'Inovasi dapat diciptakan dalam waktu 1-4 bulan', 'score' => 10],
            ['type_id' => 17, 'name' => 'Inovasi dapat diciptakan dalam waktu 5-8 bulan', 'score' => 5],
            ['type_id' => 17, 'name' => 'Inovasi dapat diciptakan dalam waktu 9 bulan atau lebih', 'score' => 2],
            ['type_id' => 18, 'name' => 'Cakupan manfaat 501 atau lebih | Unit 50.00% total unit | Efisiensi 20,01% - 30% | Pendapatan >=20% | Produk >200 barang', 'score' => 10],
            ['type_id' => 18, 'name' => 'Cakupan manfaat 201-500 orang | Unit 20,01% s.d 50.00% | Efisiensi 10.01% - 20.00% | Pendapatan 10.00%-19,99% | Produk 101-200 barang', 'score' => 5],
            ['type_id' => 18, 'name' => 'Cakupan manfaat 1-200 orang | Unit 5.00%-20.00% | Efisiensi 0.01%-10.00% | Pendapatan 0.01%-9.99% | Produk 1-100', 'score' => 2],
            ['type_id' => 19, 'name' => 'Hasil laporan monev eksternal berdasarkan hasil penelitian/kajian/analisis', 'score' => 10],
            ['type_id' => 19, 'name' => 'Laporan hasil pengukuran kepuasaan pengguna dari evaluasi Survei Kepuasan Masyarakat', 'score' => 5],
            ['type_id' => 19, 'name' => 'Hasil laporan monev internal pemerintah daerah', 'score' => 2],
            ['type_id' => 20, 'name' => 'Memenuhi 5 unsur subtansi (Latar Belakang, Penjaringan Ide, Pemilihan Ide, Manfaat, Dampak)', 'score' => 10],
            ['type_id' => 20, 'name' => 'Memenuhi 3 atau 4 unsur substansi', 'score' => 5],
            ['type_id' => 20, 'name' => 'Memenuhi 1 atau 2 unsur substansi', 'score' => 2],
        ];

        foreach ($categories as $cat) {
            $slug = Str::slug($cat['name']);
            DocumentCategory::updateOrCreate(
                ['slug' => $slug, 'document_type_id' => $cat['type_id']],
                [
                    'name' => $cat['name'],
                    'score' => $cat['score'],
                    'is_active' => true
                ]
            );
        }
    }
}
