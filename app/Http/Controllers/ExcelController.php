<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\DataImport;
use App\Models\Muestra;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class ExcelController extends Controller
{
    public function showDataView()
    {
        return view('excel.datos');
    }

    public function importData()
    {
        try {
            $filePath = storage_path('app/private/data.xlsx');
            
            if (!file_exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El archivo data.xlsx no existe en la ruta especificada.'
                ], 404);
            }

            // Limpiar datos existentes (opcional)
            // Muestra::truncate();

            // Importar datos del Excel
            Excel::import(new DataImport, $filePath);

            $totalMuestras = Muestra::count();

            return response()->json([
                'success' => true,
                'message' => 'Datos importados exitosamente.',
                'total_muestras' => $totalMuestras
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al importar los datos: ' . $e->getMessage()
            ], 500);
        }
    }

    public function importarArchivo(Request $request)
    {
        try {
            // Validar que se haya subido un archivo
            if (!$request->hasFile('archivo_excel')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se ha seleccionado ningún archivo.'
                ], 400);
            }

            $archivo = $request->file('archivo_excel');

            // Validar tipo de archivo
            $extensionesPermitidas = ['xlsx', 'xls'];
            if (!in_array($archivo->getClientOriginalExtension(), $extensionesPermitidas)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El archivo debe ser un Excel (.xlsx o .xls).'
                ], 400);
            }

            // Validar tamaño (10MB)
            if ($archivo->getSize() > 10 * 1024 * 1024) {
                return response()->json([
                    'success' => false,
                    'message' => 'El archivo es demasiado grande. Tamaño máximo: 10MB.'
                ], 400);
            }

            // Limpiar datos existentes
            Muestra::truncate();

            // Importar datos del archivo subido
            Excel::import(new DataImport, $archivo);

            $totalMuestras = Muestra::count();

            return response()->json([
                'success' => true,
                'message' => 'Archivo importado exitosamente.',
                'total_muestras' => $totalMuestras
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al importar el archivo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getData()
    {
        try {
            $muestras = Muestra::orderBy('created_at', 'desc')->get();
            
            return response()->json([
                'success' => true,
                'data' => $muestras
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los datos: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDataPaginated(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');
            $estado = $request->get('estado', '');
            $empresa = $request->get('empresa', '');
            $tipo = $request->get('tipo', '');

            $query = Muestra::query();

            // Aplicar filtros
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('codigo_muestra', 'like', "%{$search}%")
                      ->orWhere('numero_muestra', 'like', "%{$search}%")
                      ->orWhere('identificacion', 'like', "%{$search}%")
                      ->orWhere('empresa_solicitante', 'like', "%{$search}%");
                });
            }

            if (!empty($estado)) {
                $query->where('estado', $estado);
            }

            if (!empty($empresa)) {
                $query->where('empresa_solicitante', 'like', "%{$empresa}%");
            }

            if (!empty($tipo)) {
                $query->where('tipo_muestra', 'like', "%{$tipo}%");
            }

            $muestras = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $muestras
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los datos: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getStatistics()
    {
        try {
            $total = Muestra::count();
            $porEstado = Muestra::selectRaw('estado, COUNT(*) as count')
                ->groupBy('estado')
                ->get()
                ->pluck('count', 'estado');

            $porTipo = Muestra::selectRaw('tipo_muestra, COUNT(*) as count')
                ->groupBy('tipo_muestra')
                ->get()
                ->pluck('count', 'tipo_muestra');

            $porEmpresa = Muestra::selectRaw('empresa_solicitante, COUNT(*) as count')
                ->groupBy('empresa_solicitante')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get()
                ->pluck('count', 'empresa_solicitante');

            return response()->json([
                'success' => true,
                'statistics' => [
                    'total' => $total,
                    'por_estado' => $porEstado,
                    'por_tipo' => $porTipo,
                    'por_empresa' => $porEmpresa
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function clearData()
    {
        try {
            Muestra::truncate();

            return response()->json([
                'success' => true,
                'message' => 'Datos eliminados exitosamente.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar los datos: ' . $e->getMessage()
            ], 500);
        }
    }
}
