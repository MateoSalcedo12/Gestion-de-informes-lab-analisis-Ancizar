<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Garantiza la cuenta administrador sin borrar otros usuarios (clientes registrados no se tocan).
     * Puede ejecutarse varias veces: si el admin ya existe, no cambia su contraseña; sí reasigna el rol.
     */
    public function run(): void
    {
        $adminEmail = strtolower(trim((string) config('laab.admin_email', 'admin@laab.com')));

        $admin = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrador LAAB',
                'password' => Hash::make('admin123'),
            ]
        );

        $admin->syncRoles(['Administrador']);
    }
}
