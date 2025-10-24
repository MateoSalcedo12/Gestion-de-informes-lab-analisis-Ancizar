@echo off
echo ========================================
echo    INSTALACION BASE DE DATOS LAAB
echo ========================================
echo.

echo [1/6] Instalando dependencias de Composer...
call composer install --no-interaction
if %errorlevel% neq 0 (
    echo ERROR: No se pudieron instalar las dependencias de Composer
    pause
    exit /b 1
)

echo.
echo [2/6] Copiando archivo de configuracion...
if not exist .env (
    copy .env.example .env
    echo Archivo .env creado desde .env.example
) else (
    echo Archivo .env ya existe
)

echo.
echo [3/6] Generando clave de aplicacion...
call php artisan key:generate --no-interaction

echo.
echo [4/6] Ejecutando migraciones...
call php artisan migrate --no-interaction
if %errorlevel% neq 0 (
    echo ERROR: No se pudieron ejecutar las migraciones
    echo Verifique la configuracion de la base de datos en .env
    pause
    exit /b 1
)

echo.
echo [5/6] Limpiando cache...
call php artisan config:clear
call php artisan cache:clear
call php artisan view:clear

echo.
echo [6/6] Copiando archivo Excel para importacion...
if exist "C:\Users\Junior T\Downloads\Recepcion de muestras y entrega de informes 2025 (1).xlsx" (
    copy "C:\Users\Junior T\Downloads\Recepcion de muestras y entrega de informes 2025 (1).xlsx" .
    echo Archivo Excel copiado exitosamente
) else (
    echo ADVERTENCIA: No se encontro el archivo Excel en Downloads
    echo Por favor copie manualmente: "Recepcion de muestras y entrega de informes 2025 (1).xlsx"
)

echo.
echo ========================================
echo    INSTALACION COMPLETADA
echo ========================================
echo.
echo Para importar los datos del Excel, ejecute:
echo   php artisan import:excel "Recepcion de muestras y entrega de informes 2025 (1).xlsx"
echo.
echo Para iniciar el servidor de desarrollo:
echo   php artisan serve
echo.
echo Para acceder al sistema:
echo   http://localhost:8000
echo.
pause
