<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportExcelData extends Command
{
    protected $signature = 'import:excel {file}';
    protected $description = 'Importar datos desde un archivo Excel';

    public function handle()
    {
        $filePath = $this->argument('file');
        
        if (!file_exists($filePath)) {
            $this->error("El archivo no existe: {$filePath}");
            return 1;
        }

        try {
            $this->info("Cargando archivo Excel...");
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            
            // Obtener todas las filas
            $rows = $worksheet->toArray();
            
            // La primera fila son los encabezados
            $headers = array_shift($rows);
            $this->info("Encabezados encontrados: " . implode(', ', $headers));
            
            // Procesar cada fila
            $imported = 0;
            foreach ($rows as $index => $row) {
                if (empty(array_filter($row))) {
                    continue; // Saltar filas vacías
                }
                
                // Mapear los datos según la estructura esperada
                $data = $this->mapRowData($headers, $row);
                
                if ($data) {
                    $this->insertSampleData($data);
                    $imported++;
                    
                    if ($imported % 10 == 0) {
                        $this->info("Procesadas {$imported} muestras...");
                    }
                }
            }
            
            $this->info("Importación completada. Total de muestras importadas: {$imported}");
            
        } catch (\Exception $e) {
            $this->error("Error al importar: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
    
    private function mapRowData($headers, $row)
    {
        // Mapear los datos según la estructura de tu Excel
        $data = [];
        
        foreach ($headers as $index => $header) {
            $value = $row[$index] ?? '';
            
            // Limpiar y normalizar el encabezado
            $cleanHeader = trim($header);
            
            // Mapear según los nombres de columnas esperados
            switch (strtolower($cleanHeader)) {
                case 'codigo de muestra':
                case 'codigo muestra':
                case 'código':
                    $data['codigo_muestra'] = $value;
                    break;
                case 'no. de muestra':
                case 'numero de muestra':
                case 'nº muestra':
                    $data['numero_muestra'] = $value;
                    break;
                case 'propuesta comercial':
                case 'propuesta':
                    $data['propuesta_comercial'] = $value;
                    break;
                case 'identificacion':
                case 'identificación':
                    $data['identificacion'] = $value;
                    break;
                case 'tipo de muestra':
                case 'tipo muestra':
                    $data['tipo_muestra'] = $value;
                    break;
                case 'empresa solicitante':
                case 'empresa':
                    $data['empresa_solicitante'] = $value;
                    break;
                case 'fecha de coleccion':
                case 'fecha colección':
                case 'fecha':
                    $data['fecha_coleccion'] = $this->parseDate($value);
                    break;
                case 'hora':
                    $data['hora_coleccion'] = $value;
                    break;
                case 'estado':
                case 'estado de la muestra':
                    $data['estado'] = $value;
                    break;
            }
        }
        
        return !empty($data) ? $data : null;
    }
    
    private function parseDate($dateValue)
    {
        if (empty($dateValue)) {
            return null;
        }
        
        // Si es un número de Excel (fecha serializada)
        if (is_numeric($dateValue)) {
            $timestamp = ($dateValue - 25569) * 86400;
            return date('Y-m-d', $timestamp);
        }
        
        // Intentar parsear como fecha
        try {
            $date = new \DateTime($dateValue);
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
    
    private function insertSampleData($data)
    {
        // Insertar en la tabla de muestras
        DB::table('muestras')->insert([
            'codigo_muestra' => $data['codigo_muestra'] ?? null,
            'numero_muestra' => $data['numero_muestra'] ?? null,
            'propuesta_comercial' => $data['propuesta_comercial'] ?? null,
            'identificacion' => $data['identificacion'] ?? null,
            'tipo_muestra' => $data['tipo_muestra'] ?? null,
            'empresa_solicitante' => $data['empresa_solicitante'] ?? null,
            'fecha_coleccion' => $data['fecha_coleccion'] ?? null,
            'hora_coleccion' => $data['hora_coleccion'] ?? null,
            'estado' => $data['estado'] ?? 'Pendiente',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
