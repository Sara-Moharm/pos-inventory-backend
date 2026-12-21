<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'first_name' => 'Ahmed',
                'last_name' => 'Mohamed',
                'phone_number' => '01000000001',
                'governorate' => 'North Sinai',
                'city' => 'Al-Arish',
                'area' => 'Downtown',
                'street' => 'El-Geish Street',
                'building_number' => '10',
                'floor_number' => '2',
                'apartment_number' => '5',
                'landmark' => 'Near the main square',
            ],
            [
                'first_name' => 'Sara',
                'last_name' => 'Ali',
                'phone_number' => '01000000002',
                'governorate' => 'North Sinai',
                'city' => 'Al-Arish',
                'area' => 'El-Masaeed',
                'street' => 'El-Bahr Street',
                'building_number' => null,
                'floor_number' => null,
                'apartment_number' => null,
                'landmark' => null,
            ],
            [
                'first_name' => 'Mona',
                'last_name' => 'Hassan',
                'phone_number' => '01000000003',
                'governorate' => 'Cairo',
                'city' => 'Nasr City',
                'area' => 'First District',
                'street' => 'Abbas El-Akkad',
                'building_number' => '20',
                'floor_number' => '3',
                'apartment_number' => '7',
                'landmark' => null,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::firstOrCreate(
                ['phone_number' => $customer['phone_number']],
                $customer
            );
        }
    }
}
