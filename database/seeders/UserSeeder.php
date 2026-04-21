<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Compte administrateur
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name'     => 'Administrateur',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Compte utilisateur simple
        User::firstOrCreate(
            ['email' => 'user@test.com'],
            [
                'name'     => 'Utilisateur',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]
        );
    }
}
