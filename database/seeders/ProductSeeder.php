<?php

namespace Database\Seeders;

use App\Models\Subcategory;
use App\Models\Product;
use App\Models\Unit;
use App\Models\ProductUnit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'subcategory' => 'Refrigerators',
                'base_unit' => 'Piece',
                'sku' => 'PRD-001',
                'barcode' => '622100000001',
                'name' => 'Samsung Refrigerator 18 FT',
                'description' => 'Samsung refrigerator 18 cubic feet.',
                'selling_price' => 25000,
            ],
            [
                'subcategory' => 'Washing Machines',
                'base_unit' => 'Piece',
                'sku' => 'PRD-002',
                'barcode' => '622100000002',
                'name' => 'LG Washing Machine 8 KG',
                'description' => 'Automatic washing machine.',
                'selling_price' => 18000,
            ],
            [
                'subcategory' => 'Televisions',
                'base_unit' => 'Piece',
                'sku' => 'PRD-003',
                'barcode' => '622100000003',
                'name' => 'Samsung Smart TV 55 Inch',
                'description' => '4K Smart LED television.',
                'selling_price' => 22000,
            ],
            [
                'subcategory' => 'Cookware',
                'base_unit' => 'Piece',
                'sku' => 'PRD-004',
                'barcode' => '622100000004',
                'name' => 'Non-Stick Frying Pan',
                'description' => 'Non-stick frying pan.',
                'selling_price' => 850,
            ],
            [
                'subcategory' => 'Hair Care',
                'base_unit' => 'Piece',
                'sku' => 'PRD-005',
                'barcode' => '622100000005',
                'name' => 'Professional Hair Dryer',
                'description' => 'Professional hair dryer.',
                'selling_price' => 1200,
            ],
            [
                'subcategory' => 'Mobile Phones',
                'base_unit' => 'Piece',
                'sku' => 'PRD-006',
                'barcode' => '622100000006',
                'name' => 'Samsung Galaxy Smartphone',
                'description' => 'Android smartphone.',
                'selling_price' => 15000,
            ],
            [
                'subcategory' => 'Headphones',
                'base_unit' => 'Piece',
                'sku' => 'PRD-007',
                'barcode' => '622100000007',
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'Wireless Bluetooth headphones.',
                'selling_price' => 1800,
            ],
        ];

        foreach ($products as $data) {
            $subcategory = Subcategory::where('name', $data['subcategory'])
                ->firstOrFail();

            $unit = Unit::where('name', $data['base_unit'])
                ->firstOrFail();

            $product = Product::firstOrCreate(
                ['sku' => $data['sku']],
                [
                    'subcategory_id' => $subcategory->id,
                    'base_unit_id' => $unit->id,
                    'barcode' => $data['barcode'],
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'selling_price' => $data['selling_price'],
                    'is_active' => true,
                ]
            );

            ProductUnit::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'unit_id' => $product->base_unit_id,
                ],
                [
                    'conversion_factor' => 1,
                ]
            );
        }
    }
}
