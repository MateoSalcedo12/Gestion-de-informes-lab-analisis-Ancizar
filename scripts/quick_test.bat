@echo off
REM ====================================================
REM Script Rápido de Pruebas - Sistema LAAB
REM Ejecuta pruebas esenciales en menos tiempo
REM ====================================================

echo.
echo ====================================================
echo   PRUEBAS RÁPIDAS - SISTEMA LAAB
echo ====================================================
echo.

REM Limpiar caché
echo [1/3] Limpiando caché...
call php artisan cache:clear >nul 2>&1
echo ✓ Caché limpiada
echo.

REM Ejecutar solo pruebas unitarias
echo [2/3] Ejecutando pruebas unitarias...
call php artisan test --testsuite=Unit --stop-on-failure
echo.

REM Ejecutar solo pruebas de autenticación
echo [3/3] Probando autenticación y seguridad...
call php artisan test --filter=AuthenticationTest
echo.

echo ====================================================
echo   PRUEBAS RÁPIDAS COMPLETADAS
echo ====================================================
echo.
pause

