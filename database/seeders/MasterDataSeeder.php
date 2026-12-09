<?php

namespace Database\Seeders;

use App\Models\Opd;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama untuk mencegah duplikasi
        Opd::query()->delete();

        // Pindahkan data OPD dari config ke database
        $opds = config('inotekda.opds');
        foreach ($opds as $opdName) {
            Opd::create(['name' => $opdName]);
        }

        // NOTE: DocumentTypes are seeded by SupportingDataSeeder (with full data)
    }
}
