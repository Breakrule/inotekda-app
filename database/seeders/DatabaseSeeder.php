<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Inovasi;
use App\Models\Opd;
use App\Models\SupportingDocument; // <-- Tambahkan ini
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama (tambahkan juga SupportingDocument)
        User::query()->delete();
        Inovasi::query()->delete();
        Opd::query()->delete();
        SupportingDocument::query()->delete();

        // (DIUBAH) Panggil MasterDataSeeder untuk mengisi tabel opds dan document_types
        $this->call(MasterDataSeeder::class);

        // Buat Super Admin
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('1'),
            'role' => 'super-admin',
            'nama_opd' => null,
        ]);

        // Buat satu user untuk setiap OPD
        $opds = Opd::all();
        $i = 1;
        foreach ($opds as $opd) {
            User::factory()->create([
                'name' => "User " . $opd->name,
                'email' => $i . '@inotekda.com',
                'password' => Hash::make('kotabaru'),
                'role' => 'user',
                'nama_opd' => $opd->name,
            ]);
            $i++;
        }

        // (DIUBAH) Generate 50 data inovasi dummy dengan skenario
        // ------------------------------------------------------------------
        $opdUsers = User::where('role', 'user')->get();

        // Pastikan ada user untuk dijadikan pemilik inovasi
        if ($opdUsers->isNotEmpty()) {

            // Definisikan data dukung dummy
            $docSlug = 'regulasi-inovasi-daerah'; // Slug dari dokumen yang ingin kita isi
            $dummyPdfPath = 'proposals/placeholder.pdf'; // Kita bisa pakai placeholder yang sama
            $dummyPdfName = 'dummy_regulasi.pdf';

            // 1. Buat 20 inovasi yang SUDAH DISETUJUI (dengan 1 data dukung)
            for ($j = 0; $j < 20; $j++) {
                $randomUser = $opdUsers->random();
                $inovasi = Inovasi::factory()->approved()->create([
                    'user_id' => $randomUser->id,
                    'nama_opd' => $randomUser->nama_opd,
                ]);

                // Tambahkan data dukung wajib
                $inovasi->supportingDocuments()->create([
                    'type' => $docSlug,
                    'document_name' => $dummyPdfName,
                    'file_path' => $dummyPdfPath,
                ]);
            }

            // 2. Buat 20 inovasi yang BELUM DISETUJUI (tanpa data dukung)
            for ($k = 0; $k < 20; $k++) {
                $randomUser = $opdUsers->random();
                Inovasi::factory()->create([
                    'user_id' => $randomUser->id,
                    'nama_opd' => $randomUser->nama_opd,
                ]);
            }

            // 3. Buat 10 inovasi yang BELUM DISETUJUI (tapi DENGAN 1 data dukung)
            // Ini untuk menguji tombol "Approve"
            for ($l = 0; $l < 10; $l++) {
                $randomUser = $opdUsers->random();
                $inovasi = Inovasi::factory()->create([
                    'user_id' => $randomUser->id,
                    'nama_opd' => $randomUser->nama_opd,
                ]);

                // Tambahkan data dukung wajib
                $inovasi->supportingDocuments()->create([
                    'type' => $docSlug,
                    'document_name' => $dummyPdfName,
                    'file_path' => $dummyPdfPath,
                ]);
            }
        }
        // ------------------------------------------------------------------
    }
}
