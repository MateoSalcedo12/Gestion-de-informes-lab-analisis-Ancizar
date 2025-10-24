<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== VERIFICACIÓN DE DATOS EN LA BASE DE DATOS ===\n\n";

try {
    $totalMuestras = App\Models\Muestra::count();
    echo "✓ Total de muestras en la base de datos: $totalMuestras\n\n";
    
    if ($totalMuestras > 0) {
        echo "--- Distribución por ESTADO ---\n";
        $porEstado = App\Models\Muestra::selectRaw('estado, COUNT(*) as count')
            ->groupBy('estado')
            ->get();
        
        foreach ($porEstado as $estado) {
            echo "  • {$estado->estado}: {$estado->count} muestras\n";
        }
        
        echo "\n--- Distribución por TIPO ---\n";
        $porTipo = App\Models\Muestra::selectRaw('tipo_muestra, COUNT(*) as count')
            ->whereNotNull('tipo_muestra')
            ->groupBy('tipo_muestra')
            ->get();
        
        foreach ($porTipo as $tipo) {
            echo "  • {$tipo->tipo_muestra}: {$tipo->count} muestras\n";
        }
        
        echo "\n--- PRIMERAS 3 MUESTRAS ---\n";
        $muestras = App\Models\Muestra::take(3)->get();
        
        foreach ($muestras as $muestra) {
            echo "\n  ID: {$muestra->id}\n";
            echo "  Código: {$muestra->codigo_muestra}\n";
            echo "  Estado: {$muestra->estado}\n";
            echo "  Tipo: {$muestra->tipo_muestra}\n";
            echo "  Lugar: {$muestra->lugar_toma}\n";
            echo "  -----------------------\n";
        }
    } else {
        echo "⚠ No hay muestras en la base de datos.\n";
        echo "Ejecuta: php artisan datos:ejemplo\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n✅ Verificación completada.\n";

