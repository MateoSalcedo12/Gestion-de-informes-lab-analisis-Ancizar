<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resultados_laboratorio', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('muestra_id');
            $table->date('fecha_analisis')->nullable();
            $table->string('parametro');
            $table->string('unidades')->nullable();
            $table->string('metodo_utilizado')->nullable();
            $table->string('valor_referencia')->nullable();
            $table->string('identificacion_muestra')->nullable();
            $table->string('resultado');
            $table->string('incertidumbre')->nullable();
            $table->string('declaracion_conformidad')->nullable();
            $table->timestamps();
            
            $table->foreign('muestra_id')->references('id')->on('muestras')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultados_laboratorio');
    }
};
