<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InovasiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_inovasi' => fake()->unique()->sentence(4),
            'tahapan' => fake()->randomElement(['Inisiatif', 'Uji Coba', 'Penerapan']),
            'inisiator' => fake()->name(),
            'latitude' => fake()->latitude(-3.5, -3.2),
            'longitude' => fake()->longitude(116.1, 116.4),
            'jenis' => fake()->randomElement(['Digital', 'Non Digital']),
            'proposal_path' => 'proposals/placeholder.pdf',
            'approved_at' => null, // Secara default, inovasi tidak disetujui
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
