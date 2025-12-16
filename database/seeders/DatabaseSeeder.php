<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Appel des autres seeders dans l'ordre
        $this->call([
            UserSeeder::class,
            PackageSeeder::class,
            ContestSeeder::class,
        ]);
    }
}