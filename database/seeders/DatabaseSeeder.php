<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Inovasi;
use App\Models\Opd;
use App\Models\SupportingDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data dari tabel
        User::query()->delete();
        Inovasi::query()->delete();
        Opd::query()->delete();
        SupportingDocument::query()->delete();

        // (DIUBAH) Membersihkan file di root folder, BUKAN seluruh direktorinya
        Storage::disk('public')->delete(Storage::disk('public')->files('covers'));
        Storage::disk('public')->delete(Storage::disk('public')->files('proposals'));

        // Pastikan folder ada (tidak akan error jika sudah ada)
        Storage::disk('public')->makeDirectory('covers');
        Storage::disk('public')->makeDirectory('proposals');

        $this->call([
            MasterDataSeeder::class,
            CategoryScoringSeeder::class,
            SupportingDataSeeder::class,
        ]);

        // --- Buat Super Admin ---
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@kotabaru.site',
            'password' => Hash::make('caca1234'),
            'role' => 'super-admin',
            'nama_opd' => null,
        ]);

        // --- Buat User OPD ---
        $opds = Opd::all();
        $i = 1;
        foreach ($opds as $opd) {
            User::factory()->create([
                'name' => "User " . $opd->name,
                'email' => $i . '@gmail.com',
                'password' => Hash::make('caca1234'),
                'role' => 'user',
                'nama_opd' => $opd->name,
            ]);
            $i++;
        }

        // --- Generate 50 Inovasi Dummy ---
        $opdUsers = User::where('role', 'user')->get();
        $imageManager = new ImageManager(new Driver());

        // Daftar gambar sumber yang SUDAH ADA di storage/app/public/covers/dummy/
        $dummyImagePaths = [
            'covers/dummy/1.jpg',
            'covers/dummy/2.jpg',
            'covers/dummy/3.jpg',
            'covers/dummy/4.jpg',
            'covers/dummy/5.jpg',
        ];

        // Buat placeholder.pdf jika tidak ada
        $dummyPdfPath = 'proposals/placeholder.pdf';
        if (!Storage::disk('public')->exists($dummyPdfPath)) {
            Storage::disk('public')->put($dummyPdfPath, 'This is a placeholder PDF.');
        }

        if ($opdUsers->isNotEmpty()) {
            $docSlug = 'regulasi-inovasi-daerah';
            $dummyPdfName = 'dummy_regulasi.pdf';

            for ($j = 0; $j < 50; $j++) {
                $randomUser = $opdUsers->random();
                $sourcePath = $dummyImagePaths[array_rand($dummyImagePaths)];

                // Pastikan file dummy ada sebelum mencoba membacanya
                if (!Storage::disk('public')->exists($sourcePath)) {
                    // Jika file dummy tidak ditemukan, lewati pembuatan gambar
                    // Anda bisa tambahkan 'throw new \Exception("File dummy tidak ditemukan: $sourcePath");' jika ingin prosesnya gagal total
                    continue;
                }

                $absoluteSourcePath = Storage::disk('public')->path($sourcePath);
                $fileName = Str::uuid() . '.jpg';
                $largePath = 'covers/' . $fileName;
                $thumbPath = 'covers/thumb_' . $fileName;

                // Buat dan simpan gambar besar (1600x900)
                $imageLarge = $imageManager->read($absoluteSourcePath)->cover(1600, 900);
                Storage::disk('public')->put($largePath, (string) $imageLarge->encode());

                // Buat dan simpan thumbnail (400x300)
                $imageThumb = $imageManager->read($absoluteSourcePath)->cover(400, 300);
                Storage::disk('public')->put($thumbPath, (string) $imageThumb->encode());

                // --- Skenario Approved (25 data) ---
                if ($j < 25) {
                    $inovasi = Inovasi::factory()->approved()->create([
                        'user_id' => $randomUser->id,
                        'nama_opd' => $randomUser->nama_opd,
                        'cover_image_path' => $largePath,
                        'cover_thumbnail_path' => $thumbPath,
                    ]);
                    $inovasi->supportingDocuments()->create([
                        'type' => $docSlug,
                        'document_name' => $dummyPdfName,
                        'file_path' => $dummyPdfPath,
                    ]);
                } else {
                    // --- Skenario Pending (25 data) ---
                    $inovasi = Inovasi::factory()->create([
                        'user_id' => $randomUser->id,
                        'nama_opd' => $randomUser->nama_opd,
                        'cover_image_path' => $largePath,
                        'cover_thumbnail_path' => $thumbPath,
                    ]);

                    if ($j >= 25 && $j < 35) {
                        $inovasi->supportingDocuments()->create([
                            'type' => $docSlug,
                            'document_name' => $dummyPdfName,
                            'file_path' => $dummyPdfPath,
                        ]);
                    }
                }
            }
        }
    }
}
