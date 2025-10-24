<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Si la extensión de SQLite no está cargada, no cambiamos la conexión
        // Priorizar MySQL de Docker si es accesible
        Config::set('database.default', 'mysql');
        Config::set('database.connections.mysql.host', env('DB_HOST', '127.0.0.1'));
        Config::set('database.connections.mysql.port', env('DB_PORT', '3307'));
        Config::set('database.connections.mysql.database', env('DB_DATABASE', 'laab_db'));
        Config::set('database.connections.mysql.username', env('DB_USERNAME', 'laab'));
        Config::set('database.connections.mysql.password', env('DB_PASSWORD', 'laabpass'));
    }
}
