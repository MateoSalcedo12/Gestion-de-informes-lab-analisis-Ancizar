<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ReadExcelData extends Command
{
    protected $signature = 'excel:read {file}';
    protected $description = 'Leer y mostrar datos del archivo Excel';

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
            
            $this->info("\nPrimeras 10 filas de datos:");
            $this->table($headers, array_slice($rows, 0, 10));
            
            $this->info("\nTotal de filas de datos: " . count($rows));
            
        } catch (\Exception $e) {
            $this->error("Error al leer el archivo: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
