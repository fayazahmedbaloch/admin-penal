<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $admin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $staff = Role::firstOrCreate(['name' => 'Production Staff', 'guard_name' => 'web']);
        $customer = Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'web']);

        // Create permissions
        $permissions = [
            // Orders
            'view orders', 'create orders', 'edit orders', 'delete orders',
            // Designs
            'view designs', 'create designs', 'edit designs', 'delete designs',
            // Users
            'view users', 'create users', 'edit users', 'delete users',
            // Roles
            'view roles', 'create roles', 'edit roles', 'delete roles',
            // SMS
            'view sms', 'send sms', 'edit sms templates',
            // Reports
            'view reports',
            // Settings
            'view settings', 'edit settings',
            // Dashboard
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        // Administrator has all permissions
        $admin->givePermissionTo(Permission::all());

        // Manager
        $manager->givePermissionTo([
            'view dashboard',
            'view orders',
            'view designs',
            'view sms',
            'view reports',
        ]);

        // Production Staff
        $staff->givePermissionTo([
            'view orders',
            'edit orders',
            'view dashboard',
            'send sms',
        ]);

        // Customer
        $customer->givePermissionTo([
            'view orders',
        ]);
    }
}
