@echo off
echo Importando datos desde Excel...
php artisan import:excel "Recepcion de muestras y entrega de informes 2025 (1).xlsx"
echo.
echo Importacion completada.
pause
