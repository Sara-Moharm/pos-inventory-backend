<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $categories = [
            [
                'name' => 'Home Appliances',
                'description' => 'Household electrical appliances.',
            ],
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and accessories.',
            ],
            [
                'name' => 'Furniture',
                'description' => 'Home and office furniture.',
            ],
            [
                'name' => 'Home & Kitchen',
                'description' => 'Kitchenware and household items.',
            ],
            [
                'name' => 'Personal Care',
                'description' => 'Personal care and grooming products.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
