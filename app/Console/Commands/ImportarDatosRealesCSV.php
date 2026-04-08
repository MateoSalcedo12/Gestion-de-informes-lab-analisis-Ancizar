<?php

namespace App\Console\Commands;

use App\Models\Muestra;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportarDatosRealesCSV extends Command
{
    protected $signature = 'importar:csv-real
                            {--append : No borrar la tabla; crear o actualizar cada fila por código de muestra}';

    protected $description = 'Importar datos reales desde storage/app/private/data.csv';

    public function handle()
    {
        $append = (bool) $this->option('append');

        $this->info('🚀 Importando datos reales desde CSV...');
        $this->comment('Nota: este proceso solo afecta la tabla de muestras; los usuarios (admin y clientes) no se eliminan.');

        $filePath = storage_path('app/private/data.csv');

        if (! file_exists($filePath)) {
            $this->error("❌ Archivo no encontrado: {$filePath}");

            return 1;
        }

        if ($append) {
            $this->warn('📎 Modo --append: se conservan las muestras actuales; solo se crean/actualizan filas del CSV por código de muestra.');
        } else {
            $this->warn('🧹 Modo reemplazo: se borrarán todas las muestras y se volverán a cargar desde el CSV.');
            $this->line('   (Si la importación falla por completo, se deshace el borrado.)');
        }

        $importadas = 0;
        $lineNumber = 8;

        $file = fopen($filePath, 'r');
        for ($i = 0; $i < 7; $i++) {
            fgetcsv($file);
        }

        $this->info('Contando filas...');
        $totalFilas = 0;
        while (fgetcsv($file) !== false) {
            $totalFilas++;
        }
        fclose($file);

        $file = fopen($filePath, 'r');
        for ($i = 0; $i < 7; $i++) {
            fgetcsv($file);
        }

        $bar = $this->output->createProgressBar($totalFilas);
        $bar->start();

        $abort = false;

        try {
            if ($append) {
                while (($row = fgetcsv($file)) !== false) {
                    $importadas += $this->processRow($row, $lineNumber, true);
                    $bar->advance();
                    $lineNumber++;
                }
            } else {
                DB::beginTransaction();
                Muestra::query()->delete();

                while (($row = fgetcsv($file)) !== false) {
                    $importadas += $this->processRow($row, $lineNumber, false);
                    $bar->advance();
                    $lineNumber++;
                }

                if ($importadas === 0) {
                    DB::rollBack();
                    $abort = true;
                } else {
                    DB::commit();
                }
            }
        } catch (\Throwable $e) {
            if (! $append && DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            $bar->finish();
            $this->newLine(2);
            $this->error('Error: '.$e->getMessage());

            return 1;
        } finally {
            if (is_resource($file)) {
                fclose($file);
            }
        }

        $bar->finish();
        $this->newLine(2);

        if ($abort) {
            $this->error('❌ No se importó ninguna fila válida. Se revirtió el borrado: sus datos anteriores siguen intactos.');
            $this->line('   Revise el CSV (columnas, código de muestra en la columna esperada, estados).');

            return 1;
        }

        if ($append && $importadas === 0) {
            $this->warn('No se procesó ninguna fila nueva del CSV (códigos vacíos o archivo sin filas de datos).');
        }

        $this->info("✅ Filas procesadas correctamente: {$importadas}");

        $this->newLine();
        $this->info('📊 Estadísticas:');
        $porEstado = Muestra::selectRaw('estado, COUNT(*) as count')
            ->groupBy('estado')
            ->get();

        foreach ($porEstado as $estado) {
            $this->line("   • {$estado->estado}: {$estado->count} muestras");
        }

        $this->newLine();
        $this->info('Listo. Panel: /admin/dashboard');

        return 0;
    }

    /**
     * @return int 1 si se importó/actualizó una fila, 0 si se omitió
     */
    private function processRow(array $row, int $lineNumber, bool $append): int
    {
        if (empty(array_filter($row))) {
            return 0;
        }

        $codigoMuestra = trim($row[4] ?? '');

        if ($codigoMuestra === '') {
            return 0;
        }

        $fechaIns = $this->parseDate($row[0] ?? '');
        $fechaAsig = $this->parseDate($row[2] ?? '');
        $fechaAsignacion = $this->parseDate($row[13] ?? '');
        $fechaAnalisis = $this->parseDate($row[14] ?? '');
        $fechaEmision = $this->parseDate($row[19] ?? '');
        $fechaDisposicion = $this->parseDate($row[22] ?? '');

        $datos = [
            'fecha_ins' => $fechaIns,
            'hora_ins' => $this->parseHora($row[1] ?? ''),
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
            'parametros' => trim($row[11] ?? ''),
            'asignado_a' => trim($row[12] ?? ''),
            'fecha_asignacion' => $fechaAsignacion,
            'fecha_analisis' => $fechaAnalisis,
            'tiempo_real_analisis' => $this->parseNumber($row[15] ?? ''),
            'tiempo_planificado_analisis' => $this->parseNumber($row[16] ?? ''),
            'cumplimiento_tiempo_analisis' => trim($row[17] ?? ''),
            'codigo_informe' => trim($row[18] ?? ''),
            'fecha_emision' => $fechaEmision,
            'tiempo_servicio' => $this->parseNumber($row[20] ?? ''),
            'cumplimiento_reporte' => trim($row[21] ?? ''),
            'fecha_disposicion' => $fechaDisposicion,
            'responsable' => trim($row[23] ?? ''),
            'no_conformidades' => trim($row[24] ?? ''),
            'observaciones' => trim($row[25] ?? ''),
        ];

        try {
            if ($append) {
                Muestra::query()->updateOrCreate(
                    ['codigo_muestra' => $codigoMuestra],
                    $datos
                );
            } else {
                Muestra::create($datos);
            }

            return 1;
        } catch (\Exception $e) {
            if ($lineNumber <= 15) {
                Log::warning('importar:csv-real', [
                    'line' => $lineNumber,
                    'codigo_muestra' => $codigoMuestra,
                    'message' => $e->getMessage(),
                ]);
            }

            return 0;
        }
    }

    private function parseDate($dateString)
    {
        $dateString = trim($dateString);

        if (empty($dateString)) {
            return null;
        }

        try {
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
                return $dateString;
            }

            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dateString, $matches)) {
                $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $day = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                $year = $matches[3];

                return "{$year}-{$month}-{$day}";
            }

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

        if (empty($value) || ! is_numeric($value)) {
            return null;
        }

        return (int) $value;
    }

    private function parseHora($horaString)
    {
        $horaString = trim($horaString);

        if (empty($horaString) || in_array(strtoupper($horaString), ['N/A', 'NR', 'N/R', 'N.R'])) {
            return null;
        }

        $horaString = str_replace('.', ':', $horaString);

        if (preg_match('/^(\d{1,2}:\d{2})/', $horaString, $matches)) {
            return $matches[1];
        }

        return $horaString;
    }

    private function normalizeEstado($estado)
    {
        $estado = trim($estado);

        $mapping = [
            'Bueno' => 'Pendiente',
            'bueno' => 'Pendiente',
            'En Proceso' => 'En Proceso',
            'en proceso' => 'En Proceso',
            'En Analisis' => 'En Proceso',
            'en analisis' => 'En Proceso',
            'Completado' => 'Completado',
            'completado' => 'Completado',
            'Cumple' => 'Completado',
            'cumple' => 'Completado',
            'Pendiente' => 'Pendiente',
            'pendiente' => 'Pendiente',
            'Rechazado' => 'Rechazado',
            'rechazado' => 'Rechazado',
            'No Cumple' => 'Rechazado',
            'no cumple' => 'Rechazado',
        ];

        return $mapping[$estado] ?? 'Pendiente';
    }
}
