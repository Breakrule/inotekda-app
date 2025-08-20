<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();

        // Buat Super Admin
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('1'),
            'role' => 'super-admin',
            'nama_opd' => null,
        ]);

        // Buat satu user untuk setiap OPD dengan email berbasis nomor
        $opds = config('inotekda.opds');
        $i = 1; // (BARU) Inisialisasi nomor urut

        foreach ($opds as $opd) {
            User::factory()->create([
                'name' => "User " . $opd,
                // (DIUBAH) Gunakan nomor urut untuk email
                'email' => $i . '@gmail.com',
                'password' => Hash::make('kotabaru'),
                'role' => 'user',
                'nama_opd' => $opd,
            ]);

            $i++; // (BARU) Naikkan nomor urut untuk user berikutnya
        }
    }
}
