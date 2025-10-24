@echo off
echo ====================================
echo   PROCESO COMPLETO - IMPORTACION
echo ====================================
echo.
echo Paso 1: Instalando Openpyxl...
echo.
python -m pip install --upgrade pip
python -m pip install openpyxl
echo.
echo ====================================
echo Paso 2: Convirtiendo Excel a CSV...
echo ====================================
echo.
python convertir_excel.py
echo.
echo ====================================
echo Paso 3: Importando datos a BD...
echo ====================================
echo.
php artisan importar:csv-real
echo.
echo Paso 4: Actualizando tipos...
echo.
php -r "require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); foreach(App\Models\Muestra::whereNull('tipo_muestra')->orWhere('tipo_muestra', '')->get() as $m) { if(!empty($m->tipo_agua)) { $m->tipo_muestra = $m->tipo_agua; $m->save(); } } echo 'OK';"
echo.
echo Paso 5: Limpiando cache...
echo.
php artisan cache:clear
php artisan view:clear
echo.
echo ====================================
echo   PROCESO COMPLETADO
echo ====================================
echo.
php scripts/verificar_datos.php
echo.
pause

