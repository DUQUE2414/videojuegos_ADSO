<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrador',
                'email' => 'admin@gestor.com',
                'password' => 'Admin12345*',
                'role' => 'admin',
            ],
            [
                'name' => 'Vendedor Tienda',
                'email' => 'vendedor@gestor.com',
                'password' => 'Vendedor12345*',
                'role' => 'vendedor',
            ],
            [
                'name' => 'Cliente Demo',
                'email' => 'cliente@gestor.com',
                'password' => 'Cliente12345*',
                'role' => 'cliente',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}