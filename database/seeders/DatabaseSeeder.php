<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Roles and Permissions
        $this->call(RolePermissionSeeder::class);

        $admin = User::firstOrNew(['email' => 'admin@cartune.test']);
        $admin->fill([
            'name' => 'Admin CarTune',
            'password' => 'password',
        ]);
        $admin->save();
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $customer = User::firstOrNew(['email' => 'test@example.com']);
        $customer->fill([
            'name' => 'Test User',
            'password' => 'password',
        ]);
        $customer->save();
        if (! $customer->hasRole('pembeli')) {
            $customer->assignRole('pembeli');
        }

        $this->call(CatalogSeeder::class);
        $this->call(GalleryCategorySeeder::class);
        $this->call(GalleryReferenceSeeder::class);
    }
}
