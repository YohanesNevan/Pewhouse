<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::updateOrCreate([
            'name' => 'Anjing',
            'description' => 'Kategori untuk hewan peliharaan anjing.',
        ]);

        Category::updateOrCreate([
            'name' => 'Kucing',
            'description' => 'Kategori untuk hewan peliharaan kucing.',
        ]);

        Category::updateOrCreate([
            'name' => 'Burung',
            'description' => 'Kategori untuk hewan peliharaan burung.',
        ]);

        Category::updateOrCreate([
            'name' => 'Ikan',
            'description' => 'Kategori untuk hewan peliharaan ikan.',
        ]);

        Category::updateOrCreate([
            'name' => 'Reptil',
            'description' => 'Kategori untuk hewan peliharaan reptil.',
        ]);
    }
}
