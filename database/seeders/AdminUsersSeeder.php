<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUsersSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Admin12345');

        $admins = [
            ['name' => 'Jihan', 'email' => 'admin@jihan'],
            ['name' => 'Queen', 'email' => 'admin@queen'],
            ['name' => 'Meymey', 'email' => 'admin@meymey'],
            ['name' => 'Ciwa', 'email' => 'admin@ciwa'],
            ['name' => 'Alin', 'email' => 'admin@alin'],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => $password,
                    'role' => 'admin',
                ]
            );
        }
    }
}
