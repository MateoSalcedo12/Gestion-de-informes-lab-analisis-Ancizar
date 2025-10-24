<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Muestra - Gestión de muestras del laboratorio
 * 
 * Este modelo representa las muestras que se procesan en el laboratorio.
 * Contiene toda la información relacionada con el ciclo de vida de una muestra:
 * desde su recepción hasta la disposición final, incluyendo análisis y reportes.
 * 
 * @author Sistema LAAB
 * @version 1.0
 * @since 2024
 */
class Muestra extends Model
{
    use HasFactory;

    protected $fillable = [
        // CLIENTE
        'cliente',
        'direccion',
        'telefono',
        'email',
        'empresa_solicitante',
        // TOMA DE MUESTRA
        'fecha_ins',
        'hora_ins',
        'fecha_coleccion',
        // RECEPCIÓN DE MUESTRA
        'fecha_asig',
        'hora_asig',
        'codigo_muestra',
        'lugar_toma',
        'aspecto',
        'tipo_agua',
        'recibido_por',
        'numero_muestra',
        'estado',
        // SERVICIO
        'parametros',
        'asignado_a',
        // ANÁLISIS
        'fecha_asignacion',
        'fecha_analisis',
        'tiempo_real_analisis',
        'tiempo_planificado_analisis',
        'cumplimiento_tiempo_analisis',
        // REPORTE DE RESULTADOS
        'codigo_informe',
        'fecha_emision',
        'tiempo_servicio',
        'cumplimiento_reporte',
        // DISPOSICIÓN FINAL
        'fecha_disposicion',
        'responsable',
        // RESULTADOS DE LABORATORIO
        'resultados_laboratorio',
        // CONTROL DEL SERVICIO
        'no_conformidades',
        'observaciones',
        // DESVIACIONES
        'desviaciones_texto',
        // OBSERVACIONES PERSONALIZADAS
        'observaciones_personalizadas',
        // REGLA DE DECISIÓN
        'regla_decision_texto',
        // VERSIÓN
        'version_texto',
    ];

    protected $casts = [
        'fecha_coleccion' => 'date',
        'hora_coleccion' => 'datetime:H:i',
    ];

    /**
     * Scopes HOOK para filtros de consulta
     */
    
    /**
     * Filtro por estado de la muestra
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $estado
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    /**
     * Filtro por empresa solicitante
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $empresa
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorEmpresa($query, $empresa)
    {
        return $query->where('empresa_solicitante', 'like', "%{$empresa}%");
    }

    /**
     * Filtro por tipo de muestra
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $tipo
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_muestra', 'like', "%{$tipo}%");
    }

    /**
     * Filtro por rango de fechas de colección
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $fechaInicio
     * @param string|null $fechaFin
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorFecha($query, $fechaInicio, $fechaFin = null)
    {
        $query = $query->where('fecha_coleccion', '>=', $fechaInicio);
        
        if ($fechaFin) {
            $query->where('fecha_coleccion', '<=', $fechaFin);
        }
        
        return $query;
    }

    /**
     * Accessor para formatear el código de muestra
     * 
     * @return string|null
     */
    public function getCodigoMuestraFormateadoAttribute()
    {
        return $this->codigo_muestra ? "M-{$this->codigo_muestra}" : null;
    }

    /**
     * Accessor para obtener el estado con color para la interfaz
     * 
     * @return array
     */
    public function getEstadoConColorAttribute()
    {
        $colores = [
            'Pendiente' => 'warning',
            'En Proceso' => 'info',
            'Completado' => 'success',
            'Rechazado' => 'danger',
        ];

        return [
            'estado' => $this->estado,
            'color' => $colores[$this->estado] ?? 'secondary'
        ];
    }
}
