<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // Important : Import du modèle User
use Illuminate\Support\Facades\Hash; // Important : Import pour le hachage du mot de passe

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name' => 'Admin Level Boost',
            'email' => 'admin@levelboost.com',
            'phone' => '+242060000000',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 2. Community Manager (Roméo)
        User::create([
            'name' => 'Roméo ISMONDO',
            'email' => 'romeo@levelboost.com',
            'phone' => '+242060000001',
            'password' => Hash::make('password'),
            'role' => 'cm',
            'status' => 'active',
        ]);

        // 3. Directeur Artistique (Eliano)
        User::create([
            'name' => 'Eliano',
            'email' => 'eliano@levelboost.com',
            'phone' => '+242060000002',
            'password' => Hash::make('password'),
            'role' => 'da',
            'status' => 'active',
        ]);

        // 4. Sales / Commercial
        User::create([
            'name' => 'Chargé Commercial',
            'email' => 'sales@levelboost.com',
            'phone' => '+242060000003',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'status' => 'active',
        ]);

        // 5. Création de 10 clients de test aléatoires
        // Assurez-vous que UserFactory est bien configuré pour supporter 'role' et 'phone'
        // Sinon, commentez cette ligne pour l'instant
        // User::factory(10)->create(); 
    }
}