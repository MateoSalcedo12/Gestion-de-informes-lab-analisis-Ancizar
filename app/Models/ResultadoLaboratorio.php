<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultadoLaboratorio extends Model
{
    protected $table = 'resultados_laboratorio';
    
    protected $fillable = [
        'muestra_id',
        'fecha_analisis',
        'parametro',
        'unidades',
        'metodo_utilizado',
        'valor_referencia',
        'identificacion_muestra',
        'resultado',
        'incertidumbre',
        'declaracion_conformidad'
    ];

    protected $casts = [
        'fecha_analisis' => 'date',
    ];

    public function muestra()
    {
        return $this->belongsTo(Muestra::class);
    }
}
