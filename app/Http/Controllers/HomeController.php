<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Muestra;
use Illuminate\Support\Facades\Auth;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Controlador HomeController - Control de acceso y redirección principal
 * 
 * Este controlador maneja la lógica de redirección después del login
 * y controla el acceso basado en roles de usuario. También incluye
 * funcionalidades para leer datos de archivos Excel.
 * 
 * @author Sistema LAAB
 * @version 1.0
 * @since 2024
 */
class HomeController extends Controller
{
    /**
     * Constructor del controlador
     * Aplica middleware de autenticación a todas las rutas
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Método principal de redirección después del login
     * 
     * Verifica el rol del usuario autenticado y redirige al dashboard
     * correspondiente. Solo permite acceso a usuarios con rol 'Administrador'.
     * 
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user(); // Obtener usuario autenticado

        if ($user->hasRole('Administrador')) {
            // Redirigir al dashboard de administrador
            return redirect()->route('admin.dashboard');
        }

        // Si no tiene el rol de Administrador, error 403
        return abort(403, 'Acceso no autorizado. Solo los administradores pueden acceder al sistema.');
    }

    /**
     * Lee datos de un archivo Excel almacenado
     * 
     * @return array Array con los datos del Excel o mensaje de error
     */
    private function getExcelData()
    {
        try {
            $filePath = storage_path('app/private/data.xlsx');
            
            if (!file_exists($filePath)) {
                return [
                    'success' => false,
                    'message' => 'El archivo data.xlsx no existe.'
                ];
            }

            // Verificar si PhpSpreadsheet está disponible
            if (!class_exists('PhpOffice\PhpSpreadsheet\IOFactory')) {
                return [
                    'success' => false,
                    'message' => 'PhpSpreadsheet no está instalado correctamente.'
                ];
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
                $data[] = (object) $rowData; // Convertir a objeto para compatibilidad
            }

            // Calcular estadísticas básicas
            $totalRows = count($rows);
            $stats = $this->calculateStats($rows, $headers);

            return [
                'success' => true,
                'headers' => $headers,
                'data' => $data,
                'total_rows' => $totalRows,
                'statistics' => $stats
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al leer el archivo Excel: ' . $e->getMessage()
            ];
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

            // Contar por estado - buscar en diferentes columnas posibles
            $estado = $this->getValueByHeader($rowData, [
                'Estado', 'estado', 'ESTADO',
                'Cumplimient o Reporte', 'Cumplimiento Reporte',
                'No conformidade s en el servicio', 'No conformidades en el servicio'
            ]);
            if ($estado) {
                $stats['por_estado'][$estado] = ($stats['por_estado'][$estado] ?? 0) + 1;
            }

            // Contar por tipo de agua
            $tipo = $this->getValueByHeader($rowData, [
                'Tipo de Agua', 'tipo de agua', 'TIPO DE AGUA',
                'Aspecto de la Muestra', 'aspecto de la muestra'
            ]);
            if ($tipo) {
                $stats['por_tipo'][$tipo] = ($stats['por_tipo'][$tipo] ?? 0) + 1;
            }

            // Contar por responsable o asignado
            $empresa = $this->getValueByHeader($rowData, [
                'Asigando a', 'asignado a', 'ASIGNADO A',
                'Responsable', 'responsable', 'RESPONSABLE',
                'Recibido por', 'recibido por', 'RECIBIDO POR'
            ]);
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
