@echo off
echo ========================================
echo    MIGRACION DEL PROYECTO LARAVEL
echo ========================================
echo.

echo [1/8] Verificando PHP...
php --version
if %errorlevel% neq 0 (
    echo ERROR: PHP no esta instalado o no esta en el PATH
    pause
    exit /b 1
)

echo [2/8] Verificando Composer...
composer --version
if %errorlevel% neq 0 (
    echo ERROR: Composer no esta instalado o no esta en el PATH
    pause
    exit /b 1
)

echo [3/8] Verificando Node.js...
node --version
if %errorlevel% neq 0 (
    echo ERROR: Node.js no esta instalado o no esta en el PATH
    pause
    exit /b 1
)

echo [4/8] Instalando dependencias PHP...
composer install --no-dev --optimize-autoloader
if %errorlevel% neq 0 (
    echo ERROR: Fallo al instalar dependencias PHP
    pause
    exit /b 1
)

echo [5/8] Instalando dependencias Node.js...
npm install
if %errorlevel% neq 0 (
    echo ERROR: Fallo al instalar dependencias Node.js
    pause
    exit /b 1
)

echo [6/8] Compilando assets frontend...
npm run build
if %errorlevel% neq 0 (
    echo ADVERTENCIA: Fallo al compilar assets, intentando con dev...
    npm run dev
)

echo [7/8] Configurando archivo .env...
if not exist .env (
    copy .env.example .env
    echo Archivo .env creado desde .env.example
)

echo [8/8] Generando clave de aplicacion y limpiando cache...
php artisan key:generate
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo.
echo ========================================
echo    MIGRACION COMPLETADA EXITOSAMENTE
echo ========================================
echo.
echo Para iniciar el servidor ejecuta:
echo    php artisan serve
echo.
echo Luego abre tu navegador en:
echo    http://localhost:8000
echo.
pause
