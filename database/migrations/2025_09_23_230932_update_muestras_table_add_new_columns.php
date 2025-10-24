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
        Schema::table('muestras', function (Blueprint $table) {
            // TOMA DE MUESTRA
            $table->date('fecha_ins')->nullable();
            $table->time('hora_ins')->nullable();
            
            // RECEPCIÓN DE MUESTRA
            $table->date('fecha_asig')->nullable();
            $table->time('hora_asig')->nullable();
            $table->string('lugar_toma')->nullable();
            $table->string('aspecto')->nullable();
            $table->string('tipo_agua')->nullable();
            $table->string('recibido_por')->nullable();
            
            // SERVICIO
            $table->text('parametros')->nullable();
            $table->string('asignado_a')->nullable();
            
            // ANÁLISIS
            $table->date('fecha_asignacion')->nullable();
            $table->date('fecha_analisis')->nullable();
            $table->integer('tiempo_real_analisis')->nullable();
            $table->integer('tiempo_planificado_analisis')->nullable();
            $table->string('cumplimiento_tiempo_analisis')->nullable();
            
            // REPORTE DE RESULTADOS
            $table->string('codigo_informe')->nullable();
            $table->date('fecha_emision')->nullable();
            $table->integer('tiempo_servicio')->nullable();
            $table->string('cumplimiento_reporte')->nullable();
            
            // DISPOSICIÓN FINAL
            $table->date('fecha_disposicion')->nullable();
            $table->string('responsable')->nullable();
            
            // CONTROL DEL SERVICIO
            $table->text('no_conformidades')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('muestras', function (Blueprint $table) {
            $table->dropColumn([
                'fecha_ins', 'hora_ins', 'fecha_asig', 'hora_asig', 'lugar_toma', 'aspecto', 'tipo_agua', 'recibido_por',
                'parametros', 'asignado_a', 'fecha_asignacion', 'fecha_analisis', 'tiempo_real_analisis', 
                'tiempo_planificado_analisis', 'cumplimiento_tiempo_analisis', 'codigo_informe', 'fecha_emision', 
                'tiempo_servicio', 'cumplimiento_reporte', 'fecha_disposicion', 'responsable', 'no_conformidades'
            ]);
        });
    }
};
