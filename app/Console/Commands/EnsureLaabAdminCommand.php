<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EnsureLaabAdminCommand extends Command
{
    protected $signature = 'laab:ensure-admin
                            {--password= : Si se indica, actualiza la contraseña del administrador (solo esa cuenta)}';

    protected $description = 'Crea la cuenta administrador si falta (sin tocar clientes) y asigna el rol Administrador';

    public function handle(): int
    {
        Role::findOrCreate('Administrador', 'web');
        Role::findOrCreate('Cliente', 'web');

        $email = strtolower(trim((string) config('laab.admin_email', 'admin@laab.com')));
        $plain = $this->option('password') ?: 'admin123';

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrador LAAB',
                'password' => Hash::make($plain),
            ]
        );

        if ($user->wasRecentlyCreated) {
            $this->info("Usuario creado: {$email}");
            if (! $this->option('password')) {
                $this->warn('Contraseña por defecto: admin123 (cámbiela en producción).');
            }
        } else {
            $this->info("Usuario ya existía: {$email} (contraseña no modificada salvo --password).");
            if ($this->option('password')) {
                $user->password = Hash::make($plain);
                $user->save();
                $this->info('Contraseña actualizada.');
            }
        }

        $user->syncRoles(['Administrador']);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->info('Rol Administrador asignado.');

        return self::SUCCESS;
    }
}
