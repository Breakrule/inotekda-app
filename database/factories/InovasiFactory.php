<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inovasi>
 */
class InovasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_inovasi' => fake()->sentence(4),
            'tahapan' => fake()->randomElement(['Inisiatif', 'Uji Coba', 'Penerapan']),
            'inisiator' => fake()->name(),
            'latitude' => fake()->latitude(-3.5, -3.2), // Koordinat di sekitar Kotabaru
            'longitude' => fake()->longitude(116.1, 116.4),
            'jenis' => fake()->randomElement(['Digital', 'Non Digital']),
            'proposal_path' => 'proposals/placeholder.pdf', // Hanya path placeholder
            'approved_at' => fake()->optional(0.5)->dateTimeThisYear(), // 50% kemungkinan sudah di-approve
            // Catatan: user_id dan nama_opd akan kita tentukan dari Seeder
        ];
    }
}