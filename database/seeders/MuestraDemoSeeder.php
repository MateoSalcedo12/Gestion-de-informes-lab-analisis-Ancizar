<?php

namespace Database\Seeders;

use App\Models\Muestra;
use Illuminate\Database\Seeder;

/**
 * Carga muestras de demostración cuando no hay CSV/Excel en storage/app/private/.
 */
class MuestraDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Muestra::query()->exists()) {
            $this->command?->info('La tabla muestras ya tiene registros; no se insertaron filas demo (evita duplicar). Usa migrate:fresh --seed o vacía la tabla si quieres solo datos demo.');
            return;
        }

        Muestra::factory()
            ->count(45)
            ->create();

        $this->command?->info('Insertadas 45 muestras de demostración.');
    }
}
