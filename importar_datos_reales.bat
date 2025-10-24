@echo off
echo ====================================
echo   SISTEMA LAABST - Importar Datos
echo ====================================
echo.
echo Este proceso importara tus datos reales del archivo Excel
echo almacenado en storage/app/private/data.csv
echo.
echo ADVERTENCIA: Esto eliminara los datos actuales
echo y los reemplazara con tus datos del Excel.
echo.
pause
echo.
echo Importando datos...
php artisan importar:csv-real
echo.
echo Actualizando tipos de muestra...
php scripts/actualizar_tipos.php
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

