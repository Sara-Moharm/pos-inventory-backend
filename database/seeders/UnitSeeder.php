<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $units = [
            [
                'name' => 'Piece',
                'symbol' => 'pc',
                'description' => 'Individual items counted as pieces.',
            ],
            [
                'name' => 'Kilogram',
                'symbol' => 'kg',
                'description' => 'Unit of weight measurement.',
            ],
            [
                'name' => 'Gram',
                'symbol' => 'g',
                'description' => 'A smaller unit of weight measurement.',
            ],
            [
                'name' => 'Liter',
                'symbol' => 'L',
                'description' => 'Unit of liquid volume measurement.',
            ],
            [
                'name' => 'Milliliter',
                'symbol' => 'ml',
                'description' => 'A smaller unit of liquid volume measurement.',
            ],
            [
                'name' => 'Meter',
                'symbol' => 'm',
                'description' => 'Unit of length measurement.',
            ],
            [
                'name' => 'Centimeter',
                'symbol' => 'cm',
                'description' => 'A smaller unit of length measurement.',
            ],
            [
                'name' => 'Box',
                'symbol' => 'box',
                'description' => 'Packaging unit for products.',
            ],
            [
                'name' => 'Pack',
                'symbol' => 'pack',
                'description' => 'Packaging unit containing multiple items.',
            ],
            [
                'name' => 'Carton',
                'symbol' => 'ctn',
                'description' => 'Large packaging unit.',
            ],
            [
                'name' => 'Dozen',
                'symbol' => 'doz',
                'description' => 'A unit representing twelve items.',
            ],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['symbol' => $unit['symbol']],
                $unit
            );
        }
    }
}
