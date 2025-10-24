# Guía para Importar Datos desde Excel

## Pasos para Importar la Base de Datos

### 1. Instalar Dependencias

Ejecuta el siguiente comando en la terminal desde la carpeta del proyecto:

```bash
composer install
```

### 2. Configurar la Base de Datos

Asegúrate de que tu archivo `.env` tenga la configuración correcta de la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 3. Ejecutar las Migraciones

```bash
php artisan migrate
```

### 4. Copiar el Archivo Excel

Copia tu archivo Excel `Recepcion de muestras y entrega de informes 2025 (1).xlsx` a la carpeta del proyecto:

```bash
# Desde la carpeta Downloads
copy "C:\Users\Junior T\Downloads\Recepcion de muestras y entrega de informes 2025 (1).xlsx" "C:\Users\Junior T\Downloads\proyecto_roles\proyecto_roles\"
```

### 5. Ejecutar la Importación

```bash
php artisan import:excel "Recepcion de muestras y entrega de informes 2025 (1).xlsx"
```

## Estructura del Excel Esperada

El sistema espera las siguientes columnas en tu archivo Excel:

- **Código de Muestra** o **Código Muestra**
- **No. de Muestra** o **Número de Muestra**
- **Propuesta Comercial** o **Propuesta**
- **Identificación**
- **Tipo de Muestra** o **Tipo Muestra**
- **Empresa Solicitante** o **Empresa**
- **Fecha de Colección** o **Fecha**
- **Hora**
- **Estado** o **Estado de la Muestra**

## Verificar la Importación

Después de la importación, puedes verificar que los datos se importaron correctamente:

```bash
php artisan tinker
```

En tinker:
```php
App\Models\Muestra::count() // Ver cuántas muestras se importaron
App\Models\Muestra::first() // Ver la primera muestra
```

## Solución de Problemas

### Si hay errores de conexión a la base de datos:
1. Verifica que MySQL esté ejecutándose
2. Revisa las credenciales en `.env`
3. Asegúrate de que la base de datos existe

### Si hay errores de memoria:
```bash
php -d memory_limit=512M artisan import:excel "archivo.xlsx"
```

### Si faltan columnas:
El sistema intentará mapear automáticamente las columnas. Si hay problemas, puedes modificar el método `mapRowData` en `app/Console/Commands/ImportExcelData.php`.

## Comandos Útiles

```bash
# Ver todas las rutas
php artisan route:list

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Ver logs
tail -f storage/logs/laravel.log
```
