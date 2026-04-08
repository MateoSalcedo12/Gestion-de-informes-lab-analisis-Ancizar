@echo off
echo ====================================
echo   SISTEMA LAABST - Iniciar Servidor
echo ====================================
echo.
echo Limpiando cache...
php artisan cache:clear
php artisan config:clear
php artisan view:clear
echo.
echo ====================================
echo   Iniciando servidor en puerto 8000
echo ====================================
echo.
echo   Dashboard: http://localhost:8000/admin/dashboard
echo   Login: http://localhost:8000/login
echo.
echo   Presiona Ctrl+C para detener
echo ====================================
echo.
php artisan serve --host=127.0.0.1 --port=8000
pause

