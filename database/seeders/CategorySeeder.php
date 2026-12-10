<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Anjing', 'description' => 'Kategori untuk hewan peliharaan anjing.'],
            ['name' => 'Kucing', 'description' => 'Kategori untuk hewan peliharaan kucing.'],
            ['name' => 'Burung', 'description' => 'Kategori untuk hewan peliharaan burung.'],
            ['name' => 'Ikan', 'description' => 'Kategori untuk hewan peliharaan ikan.'],
            ['name' => 'Reptil', 'description' => 'Kategori untuk hewan peliharaan reptil.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
