<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuración de Logging Personalizado para LAAB
    |--------------------------------------------------------------------------
    |
    | Sistema avanzado de logging para debugging y monitoreo
    |
    */

    'channels' => [
        // Log de autenticación
        'auth' => [
            'driver' => 'daily',
            'path' => storage_path('logs/auth.log'),
            'level' => 'debug',
            'days' => 30,
        ],

        // Log de muestras
        'muestras' => [
            'driver' => 'daily',
            'path' => storage_path('logs/muestras.log'),
            'level' => 'info',
            'days' => 90,
        ],

        // Log de errores críticos
        'critical' => [
            'driver' => 'daily',
            'path' => storage_path('logs/critical.log'),
            'level' => 'critical',
            'days' => 180,
        ],

        // Log de API calls
        'api' => [
            'driver' => 'daily',
            'path' => storage_path('logs/api.log'),
            'level' => 'debug',
            'days' => 30,
        ],

        // Log de performance
        'performance' => [
            'driver' => 'daily',
            'path' => storage_path('logs/performance.log'),
            'level' => 'warning',
            'days' => 30,
        ],
    ],
];

