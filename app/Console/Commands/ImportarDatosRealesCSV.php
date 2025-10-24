<?php

namespace App\Console\Commands;

use App\Models\Muestra;
use Illuminate\Console\Command;

class ImportarDatosRealesCSV extends Command
{
    protected $signature = 'importar:csv-real';
    protected $description = 'Importar datos reales desde el archivo CSV';

    public function handle()
    {
        $this->info('🚀 Importando datos reales desde CSV...');
        
        $filePath = storage_path('app/private/data.csv');
        
        if (!file_exists($filePath)) {
            $this->error("❌ Archivo no encontrado: {$filePath}");
            return 1;
        }
        
        // Limpiar datos existentes
        $this->warn('🧹 Limpiando datos existentes...');
        Muestra::truncate();
        
        // Leer archivo CSV
        $file = fopen($filePath, 'r');
        
        // Saltar las primeras 7 líneas (encabezados)
        // Los datos empiezan en la línea 8
        for ($i = 0; $i < 7; $i++) {
            fgetcsv($file);
        }
        
        $importadas = 0;
        $lineNumber = 8;
        
        // Crear barra de progreso
        $this->info("Contando filas...");
        $totalFilas = 0;
        while (fgetcsv($file) !== false) {
            $totalFilas++;
        }
        fclose($file);
        
        // Reabrir archivo
        $file = fopen($filePath, 'r');
        for ($i = 0; $i < 7; $i++) {
            fgetcsv($file);
        }
        
        $bar = $this->output->createProgressBar($totalFilas);
        $bar->start();
        
        while (($row = fgetcsv($file)) !== false) {
            // Saltar filas vacías
            if (empty(array_filter($row))) {
                $bar->advance();
                continue;
            }
            
            $codigoMuestra = trim($row[4] ?? '');
            
            // Si no hay código, saltar
            if (empty($codigoMuestra)) {
                $bar->advance();
                continue;
            }
            
            // Parsear fechas
            $fechaIns = $this->parseDate($row[0] ?? '');
            $fechaAsig = $this->parseDate($row[2] ?? '');
            $fechaAsignacion = $this->parseDate($row[13] ?? '');
            $fechaAnalisis = $this->parseDate($row[14] ?? '');
            $fechaEmision = $this->parseDate($row[19] ?? '');
            $fechaDisposicion = $this->parseDate($row[22] ?? '');
            
            $datos = [
                // TOMA DE MUESTRA
                'fecha_ins' => $fechaIns,
                'hora_ins' => $this->parseHora($row[1] ?? ''),
                
                // RECEPCIÓN DE MUESTRA
                'fecha_asig' => $fechaAsig,
                'hora_asig' => $this->parseHora($row[3] ?? ''),
                'codigo_muestra' => $codigoMuestra,
                'lugar_toma' => trim($row[5] ?? ''),
                'aspecto' => trim($row[6] ?? ''),
                'tipo_agua' => trim($row[7] ?? ''),
                'tipo_muestra' => trim($row[7] ?? ''),
                'recibido_por' => trim($row[8] ?? ''),
                'numero_muestra' => trim($row[9] ?? ''),
                'estado' => $this->normalizeEstado($row[10] ?? 'Bueno'),
                
                // SERVICIO - PARÁMETRO INDIVIDUAL
                'parametros' => trim($row[11] ?? ''),
                'asignado_a' => trim($row[12] ?? ''),
                
                // ANÁLISIS
                'fecha_asignacion' => $fechaAsignacion,
                'fecha_analisis' => $fechaAnalisis,
                'tiempo_real_analisis' => $this->parseNumber($row[15] ?? ''),
                'tiempo_planificado_analisis' => $this->parseNumber($row[16] ?? ''),
                'cumplimiento_tiempo_analisis' => trim($row[17] ?? ''),
                
                // REPORTE DE RESULTADOS
                'codigo_informe' => trim($row[18] ?? ''),
                'fecha_emision' => $fechaEmision,
                'tiempo_servicio' => $this->parseNumber($row[20] ?? ''),
                'cumplimiento_reporte' => trim($row[21] ?? ''),
                
                // DISPOSICIÓN FINAL
                'fecha_disposicion' => $fechaDisposicion,
                'responsable' => trim($row[23] ?? ''),
                
                // CONTROL DEL SERVICIO
                'no_conformidades' => trim($row[24] ?? ''),
                'observaciones' => trim($row[25] ?? ''),
            ];
            
            try {
                Muestra::create($datos);
                $importadas++;
            } catch (\Exception $e) {
                // Continuar aunque falle una fila
            }
            
            $bar->advance();
            $lineNumber++;
        }
        
        $bar->finish();
        $this->newLine(2);
        
        $this->info("✅ Se han importado {$importadas} muestras reales!");
        
        // Mostrar estadísticas
        $this->newLine();
        $this->info('📊 Estadísticas:');
        $porEstado = Muestra::selectRaw('estado, COUNT(*) as count')
            ->groupBy('estado')
            ->get();
        
        foreach ($porEstado as $estado) {
            $this->line("   • {$estado->estado}: {$estado->count} muestras");
        }
        
        $this->newLine();
        $this->info('🎉 ¡Tus datos reales han sido importados!');
        $this->info('👉 Accede a: http://localhost:8000/admin/dashboard');
        
        return 0;
    }
    
    private function parseDate($dateString)
    {
        $dateString = trim($dateString);
        
        if (empty($dateString)) {
            return null;
        }
        
        // Formatos posibles: 2025-01-28, 7/17/2025, etc.
        try {
            // Si ya está en formato YYYY-MM-DD
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
                return $dateString;
            }
            
            // Si está en formato M/D/YYYY
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dateString, $matches)) {
                $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $day = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                $year = $matches[3];
                return "{$year}-{$month}-{$day}";
            }
            
            // Intentar parsear con strtotime
            $timestamp = strtotime($dateString);
            if ($timestamp !== false) {
                return date('Y-m-d', $timestamp);
            }
            
        } catch (\Exception $e) {
            return null;
        }
        
        return null;
    }
    
    private function parseNumber($value)
    {
        $value = trim($value);
        
        if (empty($value) || !is_numeric($value)) {
            return null;
        }
        
        return (int)$value;
    }
    
    private function parseHora($horaString)
    {
        $horaString = trim($horaString);
        
        // Manejar casos especiales
        if (empty($horaString) || in_array(strtoupper($horaString), ['N/A', 'NR', 'N/R', 'N.R'])) {
            return null;
        }
        
        // Corregir formato con punto (8.30 -> 8:30)
        $horaString = str_replace('.', ':', $horaString);
        
        // Si es un rango de horas (ej: "6:00-13:00"), tomar la primera hora
        if (preg_match('/^(\d{1,2}:\d{2})/', $horaString, $matches)) {
            return $matches[1];
        }
        
        return $horaString;
    }
    
    private function normalizeEstado($estado)
    {
        $estado = trim($estado);
        
        // Mapeo de estados
        $mapping = [
            'Bueno' => 'Bueno',
            'bueno' => 'Bueno',
            'En Proceso' => 'En Proceso',
            'en proceso' => 'En Proceso',
            'Completado' => 'Completado',
            'completado' => 'Completado',
            'Cumple' => 'Completado',
            'cumple' => 'Completado',
            'Pendiente' => 'Pendiente',
            'pendiente' => 'Pendiente',
        ];
        
        return $mapping[$estado] ?? 'Bueno';
    }
}

