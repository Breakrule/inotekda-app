<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use App\Models\Opd;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama untuk mencegah duplikasi
        Opd::query()->delete();
        DocumentType::query()->delete();

        // Pindahkan data OPD dari config ke database
        $opds = config('inotekda.opds');
        foreach ($opds as $opdName) {
            Opd::create(['name' => $opdName]);
        }

        // Pindahkan data Tipe Dokumen dari config ke database
        $documents = config('inotekda.supporting_documents');
        foreach ($documents as $slug => $details) {
            $uploadType = 'document'; // Default tipe
            $sizeLimit = 500; // Default ukuran 500KB

            if ($slug === 'kualitas_inovasi') {
                $uploadType = 'video';
                $sizeLimit = null; // Link video tidak punya batas ukuran
            }

            DocumentType::create([
                'slug' => $slug,
                'name' => $details['name'],
                'is_mandatory' => $details['mandatory'],
                'upload_type' => $uploadType,
                'size_limit_kb' => $sizeLimit,
            ]);
        }
    }
}
