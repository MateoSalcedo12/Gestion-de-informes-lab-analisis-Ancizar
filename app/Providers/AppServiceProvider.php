<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Configurar caché y sesiones ANTES de que se inicialicen los servicios
        // Esto es crítico para evitar que Laravel use base de datos para caché
        $connection = env('DB_CONNECTION', 'sqlite');
        
        if ($connection === 'sqlite' && extension_loaded('pdo_sqlite')) {
            // Forzar uso de archivos para caché y sesiones cuando se usa SQLite
            config(['cache.default' => 'file']);
            config(['session.driver' => 'file']);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /* Interfaz del laboratorio en español (menú AdminLTE, __(), validación). */
        App::setLocale(config('adminlte.locale', config('app.locale', 'es')));

        /* AdminLTE 3 = Bootstrap 4 */
        Paginator::useBootstrapFour();

        // Forzar uso de SQLite si está disponible y no se especifica explícitamente MySQL
        $connection = env('DB_CONNECTION', 'sqlite');
        
        if ($connection === 'sqlite' && extension_loaded('pdo_sqlite')) {
            // Asegurar que el archivo SQLite exista cuando se usa en local
            $databasePath = env('DB_DATABASE', database_path('database.sqlite'));

            // Si la ruta es relativa (empieza con database/), convertir a absoluta
            if (str_starts_with($databasePath, 'database/')) {
                $databasePath = database_path(basename($databasePath));
            }
            
            // Si no existe el archivo, crearlo
            if (!file_exists($databasePath)) {
                @touch($databasePath);
            }

            // Configurar SQLite como conexión por defecto
            Config::set('database.default', 'sqlite');
            Config::set('database.connections.sqlite.database', $databasePath);
            
            // Forzar uso de caché en archivos en lugar de base de datos cuando se usa SQLite
            Config::set('cache.default', 'file');
            Config::set('session.driver', 'file');
        } elseif ($connection === 'mysql') {
            // Solo usar MySQL si se especifica explícitamente
            Config::set('database.default', 'mysql');
            Config::set('database.connections.mysql.host', env('DB_HOST', '127.0.0.1'));
            Config::set('database.connections.mysql.port', env('DB_PORT', '3307'));
            Config::set('database.connections.mysql.database', env('DB_DATABASE', 'laab_db'));
            Config::set('database.connections.mysql.username', env('DB_USERNAME', 'laab'));
            Config::set('database.connections.mysql.password', env('DB_PASSWORD', 'laabpass'));
        } else {
            // Fallback: intentar SQLite si está disponible
            if (extension_loaded('pdo_sqlite')) {
                $databasePath = database_path('database.sqlite');
                if (!file_exists($databasePath)) {
                    @touch($databasePath);
                }
                Config::set('database.default', 'sqlite');
                Config::set('database.connections.sqlite.database', $databasePath);
                
                // Forzar uso de caché en archivos
                Config::set('cache.default', 'file');
                Config::set('session.driver', 'file');
            } else {
                \Log::warning('SQLite no disponible y no se configuró MySQL. Se requiere configuración de base de datos.');
            }
        }
    }
}
