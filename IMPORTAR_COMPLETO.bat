@echo off
echo ====================================
echo   IMPORTAR DATOS COMPLETOS
echo ====================================
echo.
echo Esto importara TODAS las filas de tu Excel
echo.
pause
echo.
echo Importando...
php artisan importar:csv-real
echo.
echo Actualizando tipos...
php -r "require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); foreach(App\Models\Muestra::whereNull('tipo_muestra')->orWhere('tipo_muestra', '')->get() as $m) { if(!empty($m->tipo_agua)) { $m->tipo_muestra = $m->tipo_agua; $m->save(); } }"
echo.
echo Limpiando cache...
php artisan cache:clear
php artisan view:clear
echo.
echo ====================================
echo   IMPORTACION COMPLETADA
echo ====================================
echo.
php -r "require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); echo 'Total importado: ' . App\Models\Muestra::count() . ' filas' . PHP_EOL;"
echo.
pause

