<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage products',
            'manage categories',
            'manage stock',
            'manage orders',
            'manage users',
            'view sales reports',
            'manage own profile',
            'manage own cart',
            'create orders',
            'write reviews',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $customer = Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions([
            'manage products',
            'manage categories',
            'manage stock',
            'manage orders',
            'manage users',
            'view sales reports',
        ]);

        $customer->syncPermissions([
            'manage own profile',
            'manage own cart',
            'create orders',
            'write reviews',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
