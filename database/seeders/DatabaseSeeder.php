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
        // Ejecutar el seeder de roles primero
        $this->call(RolesSeeder::class);
        
        // Luego, ejecutar el seeder de usuarios
        $this->call(UserSeeder::class);
    }
}
