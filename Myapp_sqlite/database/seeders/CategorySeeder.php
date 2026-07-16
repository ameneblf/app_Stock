<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'BRUT',
                'description' => 'Produits bruts non traités.',
                'status'      => '1',
            ],
            [
                'name'        => 'POLI',
                'description' => 'Produits polis et finis.',
                'status'      => '1',
            ],
            [
                'name'        => 'CARREAUX',
                'description' => 'Produits en carreaux.',
                'status'      => '1',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}