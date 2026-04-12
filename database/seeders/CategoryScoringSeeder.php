<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentCategory;
use App\Models\AppSetting;

class CategoryScoringSeeder extends Seeder
{
    public function run(): void
    {
        // Seed default categories
        $categories = ['Kategori A', 'Kategori B', 'Kategori C'];
        foreach ($categories as $name) {
            DocumentCategory::firstOrCreate(
                ['name' => $name],
                ['is_active' => true]
            );
        }

        // Seed default scoring mode
        AppSetting::setValue('scoring_mode', 'category');
    }
}
