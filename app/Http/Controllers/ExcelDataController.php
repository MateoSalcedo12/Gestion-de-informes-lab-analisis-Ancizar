<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelDataController extends Controller
{
    public function getExcelData()
    {
        try {
            $filePath = storage_path('app/private/data.xlsx');
            
            if (!file_exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El archivo data.xlsx no existe.'
                ], 404);
            }

            // Cargar el archivo Excel
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            
            // Obtener todas las filas
            $rows = $worksheet->toArray();
            
            // La primera fila son los encabezados
            $headers = array_shift($rows);
            
            // Procesar las primeras 10 filas para mostrar
            $data = [];
            foreach (array_slice($rows, 0, 10) as $index => $row) {
                if (empty(array_filter($row))) {
                    continue; // Saltar filas vacías
                }
                
                $rowData = [];
                foreach ($headers as $colIndex => $header) {
                    $rowData[trim($header)] = $row[$colIndex] ?? '';
                }
                $data[] = $rowData;
            }

            // Calcular estadísticas básicas
            $totalRows = count($rows);
            $stats = $this->calculateStats($rows, $headers);

            return response()->json([
                'success' => true,
                'headers' => $headers,
                'data' => $data,
                'total_rows' => $totalRows,
                'statistics' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al leer el archivo Excel: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calculateStats($rows, $headers)
    {
        $stats = [
            'total' => 0,
            'por_estado' => [],
            'por_tipo' => [],
            'por_empresa' => []
        ];

        foreach ($rows as $row) {
            if (empty(array_filter($row))) {
                continue;
            }

            $stats['total']++;
            
            // Mapear los datos según los encabezados
            $rowData = [];
            foreach ($headers as $colIndex => $header) {
                $rowData[trim($header)] = $row[$colIndex] ?? '';
            }

            // Contar por estado
            $estado = $this->getValueByHeader($rowData, ['estado', 'Estado', 'ESTADO']);
            if ($estado) {
                $stats['por_estado'][$estado] = ($stats['por_estado'][$estado] ?? 0) + 1;
            }

            // Contar por tipo
            $tipo = $this->getValueByHeader($rowData, ['tipo_muestra', 'tipo de muestra', 'Tipo de Muestra', 'TIPO_MUESTRA']);
            if ($tipo) {
                $stats['por_tipo'][$tipo] = ($stats['por_tipo'][$tipo] ?? 0) + 1;
            }

            // Contar por empresa
            $empresa = $this->getValueByHeader($rowData, ['empresa_solicitante', 'empresa solicitante', 'Empresa Solicitante', 'EMPRESA_SOLICITANTE']);
            if ($empresa) {
                $stats['por_empresa'][$empresa] = ($stats['por_empresa'][$empresa] ?? 0) + 1;
            }
        }

        return $stats;
    }

    private function getValueByHeader($rowData, $possibleHeaders)
    {
        foreach ($possibleHeaders as $header) {
            if (isset($rowData[$header]) && !empty($rowData[$header])) {
                return $rowData[$header];
            }
        }
        return null;
    }
}
