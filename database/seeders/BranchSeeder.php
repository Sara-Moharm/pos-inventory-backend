<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $branches = [
            [
                'name' => 'Main Branch',
                'code' => 'BR-001',
                'governorate' => 'North Sinai',
                'city' => 'Arish',
                'area' => 'Downtown',
                'street' => 'Main Street',
                'building_number' => '10',
                'floor_number' => null,
                'landmark' => 'Near Central Square',
                'phone_number' => '01000000001',
            ],
            [
                'name' => 'Second Branch',
                'code' => 'BR-002',
                'governorate' => 'North Sinai',
                'city' => 'Arish',
                'area' => 'El Massaeed',
                'street' => 'El Massaeed Street',
                'building_number' => '20',
                'floor_number' => null,
                'landmark' => null,
                'phone_number' => '01000000002',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['code' => $branch['code']],
                $branch
            );
        }
    }
}
