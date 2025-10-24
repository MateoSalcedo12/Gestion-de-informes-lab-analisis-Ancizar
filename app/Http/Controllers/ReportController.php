<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ReportController extends Controller
{
    /**
     * Display the reports index page with a table and filters.
     */
    public function index(): View
    {
        $reports = [
            [
                'codigo_muestra' => '2020486',
                'num_muestra' => '599815-1/2025.0',
                'propuesta' => 'COTIZACIÓN MADRE 2025',
                'identificacion' => 'ARD - Código LAA 0177-25',
                'tipo_muestra' => 'Agua residual - BOG',
                'empresa' => 'UNIVERSIDAD MARIANA',
                'fecha' => '12 Ago. 2025',
                'hora' => '18:00',
            ],
            [
                'codigo_muestra' => '2020488',
                'num_muestra' => '599819-1/2025.0',
                'propuesta' => 'COTIZACIÓN MADRE 2025',
                'identificacion' => 'ARD - Código LAA 0178-25',
                'tipo_muestra' => 'Agua residual - BOG',
                'empresa' => 'UNIVERSIDAD MARIANA',
                'fecha' => '12 Ago. 2025',
                'hora' => '18:00',
            ],
        ];

        return view('reports.index', [
            'reports' => $reports,
        ]);
    }
}


