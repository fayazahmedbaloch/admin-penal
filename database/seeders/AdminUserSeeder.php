<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Get role IDs
        $adminRole = Role::where('name', 'Administrator')->first();
        $managerRole = Role::where('name', 'Manager')->first();
        $staffRole = Role::where('name', 'Production Staff')->first();
        $customerRole = Role::where('name', 'Customer')->first();

        $admin = User::updateOrCreate(
            ['email' => 'admin@airbrush.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role_id' => $adminRole?->id,
            ]
        );

        $admin->assignRole('Administrator');

        // Create sample manager
        $manager = User::updateOrCreate(
            ['email' => 'manager@airbrush.test'],
            [
                'name' => 'Manager',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role_id' => $managerRole?->id,
            ]
        );

        $manager->assignRole('Manager');

        // Create sample production staff
        $staff = User::updateOrCreate(
            ['email' => 'staff@airbrush.test'],
            [
                'name' => 'Production Staff',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role_id' => $staffRole?->id,
            ]
        );

        $staff->assignRole('Production Staff');

        // Create sample customer
        $customer = User::updateOrCreate(
            ['email' => 'customer@airbrush.test'],
            [
                'name' => 'Customer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role_id' => $customerRole?->id,
            ]
        );

        $customer->assignRole('Customer');
    }
}
