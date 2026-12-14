<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create the Super Admin
        $owner = User::firstOrCreate(
            ['email' => 'owner@moasher.com'],
            [
                'first_name' => 'super',
                'last_name' => 'admin',
                'password' => '123456',
            ]
        );

        $owner->assignRole(
            Role::findOrCreate('owner', 'web')
        );

        // Create Managers
        for ($i = 1; $i <= 5; $i++) {
            $manager = User::firstOrCreate(
                ['email' => "manager{$i}@moasher.com"],
                [
                    'first_name' => "Manager",
                    'last_name' => "{$i}",
                    'password' => '123456',
                ]
            );

            $manager->assignRole(
                Role::findOrCreate('manager', 'web')
            );
        }

        // Create Employees
        for ($i = 1; $i <= 5; $i++) {
            $employee = User::firstOrCreate(
                ['email' => "employee{$i}@moasher.com"],
                [
                    'first_name' => "Employee",
                    'last_name' => "{$i}",
                    'password' => '123456',
                ]
            );

            $employee->assignRole(
                Role::findOrCreate('employee', 'web')
            );
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
