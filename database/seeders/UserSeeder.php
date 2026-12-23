<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\{User, Branch};


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles if they don't exist
        $ownerRole = Role::findOrCreate('owner', 'web');
        $managerRole = Role::findOrCreate('manager', 'web');
        $employeeRole = Role::findOrCreate('employee', 'web');

        // Get branches created by BranchSeeder
        $branches = Branch::orderBy('code')->get();

        if ($branches->isEmpty()) {
            throw new \RuntimeException(
                'No branches found. Run BranchSeeder first.'
            );
        }

        // Create Owner (not assigned to a branch)
        $owner = User::firstOrCreate(
            ['email' => 'owner@moasher.com'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'password' => '123456',
                'is_active' => true,
            ]
        );

        $owner->branch()->dissociate();
        $owner->save();
        $owner->syncRoles([$ownerRole]);

        // Create Managers
        for ($i = 1; $i <= 5; $i++) {
            $branch = $branches[($i - 1) % $branches->count()];

            $manager = User::firstOrCreate(
                ['email' => "manager{$i}@moasher.com"],
                [
                    'first_name' => 'Manager',
                    'last_name' => (string) $i,
                    'password' => '123456',
                    'is_active' => true,
                ]
            );

            $manager->branch()->associate($branch);
            $manager->save();
            $manager->syncRoles([$managerRole]);
        }

        // Create Employees
        for ($i = 1; $i <= 5; $i++) {
            $branch = $branches[($i - 1) % $branches->count()];

            $employee = User::firstOrCreate(
                ['email' => "employee{$i}@moasher.com"],
                [
                    'first_name' => 'Employee',
                    'last_name' => (string) $i,
                    'password' => '123456',
                    'is_active' => true,
                ]
            );

            $employee->branch()->associate($branch);
            $employee->save();
            $employee->syncRoles([$employeeRole]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
