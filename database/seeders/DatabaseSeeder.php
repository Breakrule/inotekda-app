<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Inovasi;
use App\Models\Opd; // <-- Tambahkan ini
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama dari semua tabel terkait
        User::query()->delete();
        Inovasi::query()->delete();
        Opd::query()->delete(); // Hapus OPD lama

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

        // (DIUBAH) Ambil daftar OPD dari database, bukan dari config
        $opds = Opd::all();
        $i = 1;

        foreach ($opds as $opd) {
            User::factory()->create([
                'name' => "User " . $opd->name,
                'email' => $i . '@gmail.com',
                'password' => Hash::make('kotabaru'),
                'role' => 'user',
                'nama_opd' => $opd->name, // Ambil nama dari model OPD
            ]);
            $i++;
        }

        // (DIUBAH) Generate 50 data inovasi dummy dengan distribusi 25/25
        // ------------------------------------------------------------------
        // $opdUsers = User::where('role', 'user')->get();

        // if ($opdUsers->isNotEmpty()) {
        //     // Buat 25 inovasi yang SUDAH DISETUJUI
        //     for ($j = 0; $j < 25; $j++) {
        //         $randomUser = $opdUsers->random();
        //         Inovasi::factory()->approved()->create([ // Panggil state 'approved'
        //             'user_id' => $randomUser->id,
        //             'nama_opd' => $randomUser->nama_opd,
        //         ]);
        //     }

        //     // Buat 25 inovasi yang BELUM DISETUJUI
        //     for ($k = 0; $k < 25; $k++) {
        //         $randomUser = $opdUsers->random();
        //         Inovasi::factory()->create([ // Panggil factory biasa
        //             'user_id' => $randomUser->id,
        //             'nama_opd' => $randomUser->nama_opd,
        //         ]);
        //     }
        // }
        // ------------------------------------------------------------------
    }
}
