@echo off
REM ====================================================
REM Script para Ejecutar Suite Completa de Pruebas
REM Sistema LAAB - Universidad Mariana
REM ====================================================

echo.
echo ====================================================
echo   EJECUTANDO SUITE COMPLETA DE PRUEBAS - LAAB
echo ====================================================
echo.

REM Limpiar caché antes de las pruebas
echo [1/6] Limpiando caché...
call php artisan cache:clear
call php artisan config:clear
echo ✓ Caché limpiada
echo.

REM Ejecutar pruebas unitarias
echo [2/6] Ejecutando pruebas unitarias...
call php artisan test --testsuite=Unit
echo.

REM Ejecutar pruebas de integración
echo [3/6] Ejecutando pruebas de integración (Feature)...
call php artisan test --testsuite=Feature
echo.

REM Ejecutar análisis estático con PHPStan (si está instalado)
echo [4/6] Ejecutando análisis estático de código (PHPStan)...
if exist vendor\bin\phpstan (
    call vendor\bin\phpstan analyse --memory-limit=1G
) else (
    echo ⚠ PHPStan no instalado. Ejecuta: composer require --dev phpstan/phpstan
)
echo.

REM Generar reporte de cobertura de código
echo [5/6] Generando reporte de cobertura...
call php artisan test --coverage
echo.

REM Resumen final
echo [6/6] Generando resumen...
echo.
echo ====================================================
echo   SUITE DE PRUEBAS COMPLETADA
echo ====================================================
echo.
echo Revisa los logs en storage/logs/ para más detalles
echo Reporte de cobertura disponible en tests/coverage/
echo.
echo ====================================================
pause

