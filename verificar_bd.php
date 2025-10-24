<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "========================================\n";
echo "    VERIFICACION DE BASE DE DATOS\n";
echo "========================================\n\n";

try {
    // 1. Verificar conexión
    echo "[1/6] Verificando conexión a la base de datos...\n";
    $pdo = DB::connection()->getPdo();
    echo "✅ Conexión exitosa\n\n";
    
    // 2. Verificar archivo SQLite
    echo "[2/6] Verificando archivo SQLite...\n";
    $dbPath = database_path('database.sqlite');
    if (file_exists($dbPath)) {
        $size = filesize($dbPath);
        echo "✅ Archivo encontrado: $dbPath\n";
        echo "✅ Tamaño: " . number_format($size) . " bytes\n\n";
    } else {
        echo "❌ Archivo no encontrado: $dbPath\n\n";
        exit(1);
    }
    
    // 3. Verificar tabla muestras
    echo "[3/6] Verificando tabla muestras...\n";
    $count = \App\Models\Muestra::count();
    echo "✅ Total de muestras: $count\n\n";
    
    // 4. Verificar algunas muestras
    echo "[4/6] Verificando datos de muestras...\n";
    $muestras = \App\Models\Muestra::take(3)->get(['id', 'codigo_muestra', 'tipo_agua', 'estado']);
    foreach ($muestras as $muestra) {
        echo "  - ID: {$muestra->id}, Código: {$muestra->codigo_muestra}, Tipo: {$muestra->tipo_agua}, Estado: {$muestra->estado}\n";
    }
    echo "\n";
    
    // 5. Verificar estadísticas
    echo "[5/6] Verificando estadísticas...\n";
    $buenos = \App\Models\Muestra::where('estado', 'Bueno')->count();
    $cumplen = \App\Models\Muestra::where('cumplimiento_tiempo_analisis', 'Cumple')->count();
    echo "✅ Muestras buenas: $buenos\n";
    echo "✅ Muestras que cumplen: $cumplen\n\n";
    
    // 6. Verificar permisos de storage
    echo "[6/6] Verificando permisos de storage...\n";
    $storagePath = storage_path();
    if (is_writable($storagePath)) {
        echo "✅ Storage es escribible\n";
    } else {
        echo "❌ Storage no es escribible\n";
    }
    
    echo "\n========================================\n";
    echo "    VERIFICACION COMPLETADA\n";
    echo "========================================\n";
    echo "✅ Base de datos funcionando correctamente\n";
    echo "✅ Listo para usar el sistema\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "❌ Archivo: " . $e->getFile() . "\n";
    echo "❌ Línea: " . $e->getLine() . "\n";
    exit(1);
}
