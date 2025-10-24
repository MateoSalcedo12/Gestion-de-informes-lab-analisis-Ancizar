<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

/**
 * Helper de Logging Personalizado
 * 
 * Facilita el registro de eventos específicos del sistema LAAB
 */
class Logger
{
    /**
     * Log de eventos de autenticación
     */
    public static function auth($message, $context = [])
    {
        Log::channel('auth')->info($message, array_merge($context, [
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toDateTimeString(),
        ]));
    }

    /**
     * Log de operaciones con muestras
     */
    public static function muestra($action, $muestraId, $context = [])
    {
        Log::channel('muestras')->info("Muestra {$action}", array_merge($context, [
            'muestra_id' => $muestraId,
            'user_id' => auth()->id(),
            'timestamp' => now()->toDateTimeString(),
        ]));
    }

    /**
     * Log de errores críticos
     */
    public static function critical($message, $exception = null, $context = [])
    {
        $logData = array_merge($context, [
            'message' => $message,
            'timestamp' => now()->toDateTimeString(),
            'user_id' => auth()->id(),
            'url' => request()->fullUrl(),
        ]);

        if ($exception) {
            $logData['exception'] = [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ];
        }

        Log::channel('critical')->critical($message, $logData);
    }

    /**
     * Log de llamadas API
     */
    public static function api($endpoint, $method, $responseTime, $status, $context = [])
    {
        Log::channel('api')->info("API Call: {$method} {$endpoint}", array_merge($context, [
            'response_time_ms' => $responseTime,
            'status_code' => $status,
            'timestamp' => now()->toDateTimeString(),
        ]));
    }

    /**
     * Log de performance (tiempos de ejecución)
     */
    public static function performance($action, $duration, $threshold = 1000)
    {
        if ($duration > $threshold) {
            Log::channel('performance')->warning("Slow operation detected: {$action}", [
                'duration_ms' => $duration,
                'threshold_ms' => $threshold,
                'timestamp' => now()->toDateTimeString(),
                'memory_usage' => memory_get_usage(true) / 1024 / 1024 . ' MB',
            ]);
        }
    }

    /**
     * Log de debug con contexto completo
     */
    public static function debug($message, $data = [])
    {
        if (config('app.debug')) {
            Log::debug($message, [
                'data' => $data,
                'user_id' => auth()->id(),
                'url' => request()->fullUrl(),
                'memory' => memory_get_usage(true) / 1024 / 1024 . ' MB',
                'timestamp' => now()->toDateTimeString(),
            ]);
        }
    }
}

