<?php

namespace App\Imports;

use App\Models\Muestra;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;

class DataImport implements ToModel, WithHeadingRow, WithValidation
{

    public function model(array $row)
    {
        // Mapeo de columnas del Excel a los atributos del modelo Muestra
        // Basado en la estructura de tu Excel de análisis ambiental
        return new Muestra([
            'codigo_muestra' => $row['Código de la muestra'] ?? $row['codigo_muestra'] ?? null,
            'numero_muestra' => $row['No. de recipientes'] ?? $row['numero_muestra'] ?? null,
            'propuesta_comercial' => $row['Parámetros solicitados'] ?? $row['propuesta_comercial'] ?? null,
            'identificacion' => $row['Recibido por'] ?? $row['identificacion'] ?? null,
            'tipo_muestra' => $row['Tipo de Agua'] ?? $row['tipo_muestra'] ?? null,
            'empresa_solicitante' => $row['Asigando a'] ?? $row['empresa_solicitante'] ?? null,
            'fecha_coleccion' => $this->parseDate($row['Fecha (aaaa-mm-dd) ins'] ?? $row['fecha_coleccion'] ?? null),
            'hora_coleccion' => $this->parseTime($row['Hora (hh:mm a.m./p.m)'] ?? $row['hora_coleccion'] ?? null),
            'estado' => $row['Estado'] ?? $row['Cumplimient o Reporte'] ?? 'Pendiente',
            'observaciones' => $row['Aspecto de la Muestra'] ?? $row['observaciones'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'Código de la muestra' => 'nullable|string|max:255',
            'No. de recipientes' => 'nullable|string|max:255',
            'Parámetros solicitados' => 'nullable|string|max:255',
            'Recibido por' => 'nullable|string|max:255',
            'Tipo de Agua' => 'nullable|string|max:255',
            'Asigando a' => 'nullable|string|max:255',
            'Fecha (aaaa-mm-dd) ins' => 'nullable|date',
            'Hora (hh:mm a.m./p.m)' => 'nullable|string',
            'Estado' => 'nullable|string',
            'Cumplimient o Reporte' => 'nullable|string',
            'Aspecto de la Muestra' => 'nullable|string',
        ];
    }

    private function parseDate($date)
    {
        if (empty($date)) {
            return null;
        }

        try {
            // Intentar diferentes formatos de fecha
            if (is_numeric($date)) {
                // Si es un número (días desde 1900 en Excel)
                return Carbon::createFromFormat('Y-m-d', '1900-01-01')->addDays($date - 2);
            }
            
            return Carbon::parse($date);
        } catch (\Exception $e) {
            return null;
        }
    }

    private function parseTime($time)
    {
        if (empty($time)) {
            return null;
        }

        try {
            // Si es un número decimal (fracción del día en Excel)
            if (is_numeric($time)) {
                $hours = floor($time * 24);
                $minutes = floor(($time * 24 - $hours) * 60);
                return Carbon::createFromTime($hours, $minutes);
            }
            
            return Carbon::parse($time);
        } catch (\Exception $e) {
            return null;
        }
    }
}
