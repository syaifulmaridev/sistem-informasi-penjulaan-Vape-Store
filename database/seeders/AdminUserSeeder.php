<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@vavestore.test'],
            [
                'name' => 'Admin VAVE STORE',
                'password' => Hash::make('VaveAdmin123!'),
            ]
        );

        $admin->assignRole('admin');
    }
}