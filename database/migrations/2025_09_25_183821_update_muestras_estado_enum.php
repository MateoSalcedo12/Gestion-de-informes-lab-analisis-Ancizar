<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }
        // Cambiar el tipo de columna de ENUM a VARCHAR para permitir más flexibilidad
        DB::statement("ALTER TABLE muestras MODIFY COLUMN estado VARCHAR(50) DEFAULT 'Pendiente'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }
        // Revertir a ENUM original
        DB::statement("ALTER TABLE muestras MODIFY COLUMN estado ENUM('Pendiente', 'En Proceso', 'Completado', 'Rechazado') DEFAULT 'Pendiente'");
    }
};