<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Animal;
use App\Models\Category;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $animals = [
            [
                'category' => 'Anjing',
                'name' => 'Milo',
                'species' => 'Golden Retriever',
                'age' => 2,
                'gender' => 'male',
                'description' => 'Anjing ramah dan aktif.',
            ],
            [
                'category' => 'Anjing',
                'name' => 'Bruno',
                'species' => 'Bulldog',
                'age' => 3,
                'gender' => 'male',
                'description' => 'Anjing tenang dan bersahabat.',
            ],
            [
                'category' => 'Kucing',
                'name' => 'Mochi',
                'species' => 'Persia',
                'age' => 1,
                'gender' => 'female',
                'description' => 'Kucing manis dan suka bermain.',
            ],
            [
                'category' => 'Kucing',
                'name' => 'Luna',
                'species' => 'Domestic Shorthair',
                'age' => 2,
                'gender' => 'female',
                'description' => 'Kucing jinak dan mudah beradaptasi.',
            ],
            [
                'category' => 'Burung',
                'name' => 'Kiwi',
                'species' => 'Lovebird',
                'age' => 1,
                'gender' => 'unknown',
                'description' => 'Burung aktif dan memiliki warna menarik.',
            ],
            [
                'category' => 'Ikan',
                'name' => 'Nemo',
                'species' => 'Clownfish',
                'age' => 1,
                'gender' => 'unknown',
                'description' => 'Ikan hias dengan warna oranye dan putih.',
            ],
            [
                'category' => 'Reptil',
                'name' => 'Rex',
                'species' => 'Leopard Gecko',
                'age' => 2,
                'gender' => 'male',
                'description' => 'Reptil kecil yang dipelihara sebagai hewan eksotis.',
            ],
        ];

        foreach ($animals as $animal) {
            $category = Category::where(
                'name',
                $animal['category']
            )->firstOrFail();

            Animal::updateOrCreate(
                ['name' => $animal['name']],
                [
                    'category_id' => $category->id,
                    'species' => $animal['species'],
                    'age' => $animal['age'],
                    'gender' => $animal['gender'],
                    'description' => $animal['description'],
                    'status' => 'available',
                ]
            );
        }
    }
}
