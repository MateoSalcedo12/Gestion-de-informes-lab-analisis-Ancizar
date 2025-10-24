@echo off
echo Importando datos del archivo Excel...
php artisan import:excel "storage\app\private\data.xlsx"
pause
