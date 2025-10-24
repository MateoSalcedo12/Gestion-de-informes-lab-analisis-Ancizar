<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración para crear la tabla principal de muestras del laboratorio
 * 
 * Esta migración crea la tabla 'muestras' que almacena toda la información
 * relacionada con las muestras del laboratorio, incluyendo códigos, fechas,
 * estados y observaciones básicas.
 * 
 * @author Sistema LAAB
 * @version 1.0
 * @since 2024-01-15
 */
return new class extends Migration
{
    /**
     * Ejecuta la migración para crear la tabla muestras
     * 
     * @return void
     */
    public function up()
    {
        Schema::create('muestras', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_muestra')->nullable();
            $table->string('numero_muestra')->nullable();
            $table->string('propuesta_comercial')->nullable();
            $table->string('identificacion')->nullable();
            $table->string('tipo_muestra')->nullable();
            $table->string('empresa_solicitante')->nullable();
            $table->date('fecha_coleccion')->nullable();
            $table->time('hora_coleccion')->nullable();
            $table->enum('estado', ['Pendiente', 'En Proceso', 'Completado', 'Rechazado'])->default('Pendiente');
            $table->text('observaciones')->nullable();
            $table->timestamps();
            
            // Índices para mejorar el rendimiento
            $table->index('codigo_muestra');
            $table->index('numero_muestra');
            $table->index('estado');
            $table->index('fecha_coleccion');
        });
    }

    /**
     * Revierte la migración eliminando la tabla muestras
     * 
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('muestras');
    }
};
