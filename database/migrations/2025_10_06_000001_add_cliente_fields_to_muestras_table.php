<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('muestras', function (Blueprint $table) {
            $table->string('cliente')->nullable()->after('id');
            $table->string('direccion')->nullable()->after('cliente');
            $table->string('telefono')->nullable()->after('direccion');
            $table->string('email')->nullable()->after('telefono');
        });
    }

    public function down(): void
    {
        Schema::table('muestras', function (Blueprint $table) {
            $table->dropColumn(['cliente','direccion','telefono','email']);
        });
    }
};


