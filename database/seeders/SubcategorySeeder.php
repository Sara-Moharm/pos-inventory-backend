<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subcategories = [
            'Home Appliances' => [
                [
                    'name' => 'Refrigerators',
                    'description' => 'Different types of refrigerators.',
                ],
                [
                    'name' => 'Washing Machines',
                    'description' => 'Washing machines and laundry appliances.',
                ],
                [
                    'name' => 'Air Conditioners',
                    'description' => 'Air conditioning units.',
                ],
                [
                    'name' => 'Microwaves',
                    'description' => 'Microwave ovens.',
                ],
                [
                    'name' => 'Electric Ovens',
                    'description' => 'Electric ovens and cooking appliances.',
                ],
            ],

            'Electronics' => [
                [
                    'name' => 'Mobile Phones',
                    'description' => 'Smartphones and mobile devices.',
                ],
                [
                    'name' => 'Laptops',
                    'description' => 'Laptops and notebooks.',
                ],
                [
                    'name' => 'Televisions',
                    'description' => 'Smart TVs and televisions.',
                ],
                [
                    'name' => 'Headphones',
                    'description' => 'Headphones and earphones.',
                ],
                [
                    'name' => 'Accessories',
                    'description' => 'Electronic accessories.',
                ],
            ],

            'Furniture' => [
                [
                    'name' => 'Living Room Furniture',
                    'description' => 'Sofas, tables and living room furniture.',
                ],
                [
                    'name' => 'Bedroom Furniture',
                    'description' => 'Beds, wardrobes and bedroom furniture.',
                ],
                [
                    'name' => 'Office Furniture',
                    'description' => 'Desks, chairs and office furniture.',
                ],
            ],

            'Home & Kitchen' => [
                [
                    'name' => 'Cookware',
                    'description' => 'Pots, pans and cooking equipment.',
                ],
                [
                    'name' => 'Kitchen Tools',
                    'description' => 'Kitchen utensils and tools.',
                ],
                [
                    'name' => 'Tableware',
                    'description' => 'Plates, cups and serving items.',
                ],
            ],

            'Personal Care' => [
                [
                    'name' => 'Hair Care',
                    'description' => 'Hair care products and tools.',
                ],
                [
                    'name' => 'Skin Care',
                    'description' => 'Skin care products.',
                ],
                [
                    'name' => 'Grooming',
                    'description' => 'Personal grooming products.',
                ],
            ],
        ];

        foreach ($subcategories as $categoryName => $items) {

            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($items as $item) {
                Subcategory::firstOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                    ],
                    $item
                );
            }
        }
    }
}
