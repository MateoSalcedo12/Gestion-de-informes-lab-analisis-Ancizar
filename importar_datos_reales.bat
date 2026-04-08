@echo off
echo ====================================
echo   SISTEMA LAABST - Importar Datos
echo ====================================
echo.
echo Este proceso importara tus datos reales del archivo Excel
echo almacenado en storage/app/private/data.csv
echo.
echo Por defecto se BORRAN todas las muestras y se cargan de nuevo desde data.csv
echo Si el CSV falla por completo, ahora se revierte el borrado.
echo Para NO borrar y solo actualizar por codigo: php artisan importar:csv-real --append
echo.
pause
echo.
echo Importando datos...
php artisan importar:csv-real
echo.
echo Actualizando tipos de muestra (tipo_muestra desde tipo_agua si falta)...
php -r "require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); foreach(App\Models\Muestra::whereNull('tipo_muestra')->orWhere('tipo_muestra', '')->get() as $m) { if(!empty($m->tipo_agua)) { $m->tipo_muestra = $m->tipo_agua; $m->save(); } } echo 'OK'.PHP_EOL;"
echo.
echo Limpiando cache...
php artisan cache:clear
php artisan config:clear
php artisan view:clear
echo.
echo ====================================
echo   Importacion completada!
echo ====================================
echo.
pause

