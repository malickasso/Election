<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // N'oubliez pas d'importer le modèle User
use Illuminate\Support\Facades\Hash; // Pour hasher le mot de passe

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // On vérifie d'abord si l'utilisateur n'existe pas déjà
        if (User::where('email', 'admin@example.com')->doesntExist()) {
            $superAdmin = User::create([
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'), // Mot de passe par défaut : 'password'
                'is_admin' => 1,
            ]);

            $superAdmin->assignRole('admin');
        }
    }
}
