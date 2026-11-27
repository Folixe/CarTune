<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define all permissions
        $permissions = [
            // Catalog
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'view services',
            'create services',
            'edit services',
            'delete services',

            // Product & Service Management
            'manage product images',
            'manage service images',
            'manage product stock',
            'manage service pricing',
            'manage service scheduling',

            // Workshop
            'view workshop schedules',
            'create workshop schedules',
            'edit workshop schedules',
            'delete workshop schedules',
            'manage workshop capacity',
            'manage vehicle types',
            'manage shop closures',

            // Orders
            'view orders',
            'manage orders',
            'update order status',

            // Payment
            'view payments',
            'verify payments',
            'manage bank accounts',

            // Users
            'view users',
            'manage users',
            'manage user roles',

            // Gallery
            'view gallery',
            'create gallery',
            'edit gallery',
            'delete gallery',

            // Customer
            'view catalog',
            'manage cart',
            'checkout',
            'view own orders',
            'manage own profile',
        ];

        foreach (array_unique($permissions) as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        // 2. Define roles
        $adminRole = Role::findOrCreate('admin', 'web');
        $pembeliRole = Role::findOrCreate('pembeli', 'web');

        // 3. Assign permissions to Admin (all permissions)
        $adminRole->syncPermissions(Permission::where('guard_name', 'web')->get());

        // 4. Assign permissions to Pembeli (customer permissions only)
        $pembeliPermissions = [
            'view catalog',
            'view gallery',
            'manage cart',
            'checkout',
            'view own orders',
            'manage own profile',
        ];
        $pembeliRole->syncPermissions($pembeliPermissions);

        // 5. Migrate existing users to Spatie roles
        $users = User::all();
        foreach ($users as $user) {
            // Assign admin role if user has legacy 'admin' role or is admin@cartune.test
            if ($user->role === 'admin' || $user->email === 'admin@cartune.test') {
                if (!$user->hasRole('admin')) {
                    $user->assignRole($adminRole);
                }
            } else {
                // Otherwise assign pembeli role if not already assigned
                if (!$user->hasRole('pembeli') && !$user->hasRole('admin')) {
                    $user->assignRole($pembeliRole);
                }
            }
        }

        // Final cache clear
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
