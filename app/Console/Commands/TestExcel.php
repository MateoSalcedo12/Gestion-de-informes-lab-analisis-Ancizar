<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TestExcel extends Command
{
    protected $signature = 'test:excel';
    protected $description = 'Probar la lectura del archivo Excel';

    public function handle()
    {
        $filePath = storage_path('app/private/data.xlsx');
        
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
            
            $this->info("Total de filas: " . count($rows));
            
            if (count($rows) > 0) {
                $headers = $rows[0];
                $this->info("Encabezados: " . implode(', ', $headers));
                
                if (count($rows) > 1) {
                    $this->info("Primera fila de datos: " . implode(', ', $rows[1]));
                }
                
                if (count($rows) > 2) {
                    $this->info("Segunda fila de datos: " . implode(', ', $rows[2]));
                }
            }
            
        } catch (\Exception $e) {
            $this->error("Error al leer el archivo: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
