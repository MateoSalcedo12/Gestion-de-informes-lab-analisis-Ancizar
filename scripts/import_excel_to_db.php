<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

// Bootstrap Laravel console kernel
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$filePath = __DIR__ . '/../storage/app/private/data.xlsx';
if (!file_exists($filePath)) {
    fwrite(STDERR, "No existe: $filePath\n");
    exit(1);
}

// Cargar Excel
$spreadsheet = IOFactory::load($filePath);
$worksheet = $spreadsheet->getActiveSheet();
$rows = $worksheet->toArray();
if (!$rows || count($rows) < 2) {
    fwrite(STDERR, "Excel vacío o sin encabezados.\n");
    exit(1);
}

$headers = array_map(fn($h) => is_string($h) ? trim($h) : $h, array_shift($rows));

// Mapeo helper
$map = function(array $headers, array $row): array {
    $data = [];
    foreach ($headers as $i => $header) {
        $value = $row[$i] ?? null;
        $key = is_string($header) ? mb_strtolower(trim($header)) : $header;
        switch ($key) {
            case 'código de la muestra':
            case 'codigo de la muestra':
            case 'codigo muestra':
            case 'código':
            case 'codigo':
                $data['codigo_muestra'] = $value; break;
            case 'no. de recipientes':
            case 'no. de muestra':
            case 'numero de muestra':
            case 'nº muestra':
                $data['numero_muestra'] = $value; break;
            case 'parámetros solicitados':
            case 'parametros solicitados':
            case 'propuesta comercial':
                $data['propuesta_comercial'] = $value; break;
            case 'recibido por':
            case 'identificacion':
            case 'identificación':
                $data['identificacion'] = $value; break;
            case 'tipo de agua':
            case 'tipo de muestra':
                $data['tipo_muestra'] = $value; break;
            case 'asigando a':
            case 'asignado a':
            case 'empresa solicitante':
                $data['empresa_solicitante'] = $value; break;
            case 'fecha (aaaa-mm-dd) ins':
            case 'fecha de coleccion':
            case 'fecha colección':
            case 'fecha':
                // Parseo básico de fecha
                if (is_numeric($value)) {
                    $timestamp = ($value - 25569) * 86400; // Excel serial
                    $value = date('Y-m-d', $timestamp);
                }
                $data['fecha_coleccion'] = $value ?: null; break;
            case 'hora (hh:mm a.m./p.m)':
            case 'hora':
                $data['hora_coleccion'] = $value ?: null; break;
            case 'estado':
            case 'cumplimient o reporte':
                $data['estado'] = $value ?: 'Pendiente'; break;
            case 'aspecto de la muestra':
            case 'observaciones':
                $data['observaciones'] = $value; break;
        }
    }
    return $data;
};

$inserted = 0;
DB::beginTransaction();
try {
    foreach ($rows as $row) {
        if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
            continue;
        }
        $data = $map($headers, $row);
        if (!empty($data)) {
            DB::table('muestras')->insert(array_merge($data, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            $inserted++;
        }
    }
    DB::commit();
} catch (Throwable $e) {
    DB::rollBack();
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(1);
}

echo "IMPORTADOS=" . $inserted . PHP_EOL;


