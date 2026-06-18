<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class InovasiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_opd' => fake()->randomElement(['Dinas Pendidikan', 'Dinas Kesehatan', 'Bappeda', 'Dinas Kominfo']),
            'nama_inovasi' => fake()->unique()->sentence(4),
            'rancang_bangun' => fake()->paragraphs(3, true),
            'inisiator_inovasi_daerah' => 'OPD',
            'klasifikasi_inovasi' => 'Inovasi Perangkat Daerah',
            'bentuk_inovasi' => 'Inovasi Pelayanan Publik',
            'urusan_utama' => 'Kesehatan',
            'urusan_beririsan' => 'Pendidikan',
            'tahapan' => fake()->randomElement(['Inisiatif', 'Uji Coba', 'Penerapan']),
            'inisiator' => fake()->name(),
            'latitude' => fake()->latitude(-3.5, -3.2),
            'longitude' => fake()->longitude(116.1, 116.4),
            'jenis' => fake()->randomElement(['Digital', 'Non Digital']),
            'proposal_path' => 'proposals/placeholder.pdf',
            'approved_at' => null,
            // cover_image_path dan cover_thumbnail_path akan diisi oleh Seeder
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'approved_at' => fake()->dateTimeThisYear(),
        ]);
    }
}