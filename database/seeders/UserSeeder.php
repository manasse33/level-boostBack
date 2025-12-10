<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin Level Boost',
            'email' => 'admin@levelboost.com',
            'phone' => '+242060000000',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Community Manager
        User::create([
            'name' => 'Roméo ISMONDO',
            'email' => 'romeo@levelboost.com',
            'phone' => '+242060000001',
            'password' => Hash::make('password'),
            'role' => 'cm',
            'status' => 'active',
        ]);

        // Directeur Artistique
        User::create([
            'name' => 'Eliano',
            'email' => 'eliano@levelboost.com',
            'phone' => '+242060000002',
            'password' => Hash::make('password'),
            'role' => 'da',
            'status' => 'active',
        ]);

        // Sales
        User::create([
            'name' => 'Chargé Commercial',
            'email' => 'sales@levelboost.com',
            'phone' => '+242060000003',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'status' => 'active',
        ]);

        // Clients test
        User::factory(10)->create();
    }
}
}
