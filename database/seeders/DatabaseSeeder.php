<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Inovasi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();
        Inovasi::query()->delete();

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
        // (BARU) Generate 10 data inovasi dummy
        // ------------------------------------------------------------------
        // Ambil semua user yang role-nya 'user' (perwakilan OPD)
        $opdUsers = User::where('role', 'user')->get();

        // Ambil 10 user OPD secara acak untuk diberi data inovasi
        // Jika jumlah OPD kurang dari 10, maka semua akan diberi inovasi
        $randomUsers = $opdUsers->shuffle()->take(10);

        foreach ($randomUsers as $user) {
            // Buat satu inovasi untuk setiap user yang terpilih secara acak
            Inovasi::factory()->create([
                'user_id' => $user->id,
                'nama_opd' => $user->nama_opd,
            ]);
        }
    }
}
