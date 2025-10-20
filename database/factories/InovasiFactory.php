<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InovasiFactory extends Factory
{
    public function definition(): array
    {
        // (BARU) Daftar path gambar dummy yang sudah Anda siapkan
        $dummyImages = [
            'covers/dummy/1.jpg',
            'covers/dummy/2.jpg',
            'covers/dummy/3.jpg',
            'covers/dummy/4.jpg',
            'covers/dummy/5.jpg',
        ];
        return [
            'nama_inovasi' => fake()->unique()->sentence(4),
            'tahapan' => fake()->randomElement(['Inisiatif', 'Uji Coba', 'Penerapan']),
            'inisiator' => fake()->name(),
            'latitude' => fake()->latitude(-3.5, -3.2),
            'longitude' => fake()->longitude(116.1, 116.4),
            'jenis' => fake()->randomElement(['Digital', 'Non Digital']),
            'proposal_path' => 'proposals/placeholder.pdf',
            'approved_at' => null, // Secara default, inovasi tidak disetujui
            // (BARU) Pilih satu gambar secara acak dari daftar
            'cover_image_path' => fake()->randomElement($dummyImages),
            'cover_thumbnail_path' => fake()->randomElement($dummyImages), // <-- TAMBAHKAN INI
        ];
    }

    /**
     * (BARU) Mendefinisikan state untuk inovasi yang sudah disetujui.
     */
    public function approved(): static
    {
        return $this->state(fn(array $attributes) => [
            'approved_at' => fake()->dateTimeThisYear(),
        ]);
    }
}
