<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nom' => 'Admin Principal',
                'prenom' => 'Admin',
                'email' => 'admin@test.com',
                'img' => 'admin.png',
                'password' => Hash::make('password123'),
                'user_type' => 'Ingerneur',
                'role' => 'admin',
                'statut' => 'actif'
            ],
            [
                'nom' => 'Responsable IT',
                'prenom' => 'Responsable',
                'email' => 'responsable@test.com',
                'img' => 'responsable.png',
                'password' => Hash::make('password123'),
                'user_type' => 'Enseignant',
                'role' => 'responsable',
                'statut' => 'actif'
            ],
            [
                'nom' => 'Loubna',
                'prenom' => 'Mekkaoui',
                'email' => 'user@test.com',
                'img' => 'user.png',
                'password' => Hash::make('password123'),
                'user_type' => 'externe',
                'role' => 'user',
                'statut' => 'actif'
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
