<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario Administrador si no existe
        if (!User::where('email', 'admin@laab.com')->exists()) {
            $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@laab.com',
                'password' => Hash::make('admin123'),
            ]);
            $admin->assignRole('Administrador');
        }

        // Crear usuario Profesor si no existe
        if (!User::where('email', 'profesor@example.com')->exists()) {
            $profesor = User::create([
                'name' => 'Profesor User',
                'email' => 'profesor@example.com',
                'password' => Hash::make('password123'),
            ]);
            $profesor->assignRole('Profesor');
        }

        // Crear usuario Director si no existe
        if (!User::where('email', 'director@example.com')->exists()) {
            $director = User::create([
                'name' => 'Director User',
                'email' => 'director@example.com',
                'password' => Hash::make('password123'),
            ]);
            $director->assignRole('Director');
        }
    }
}
