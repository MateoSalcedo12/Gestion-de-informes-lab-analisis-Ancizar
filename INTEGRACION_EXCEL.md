# Integración de Excel con Laravel

## Descripción
Se ha integrado `maatwebsite/excel` para mostrar los datos del archivo Excel en la interfaz web de PHP.

## Archivos Creados/Modificados

### 1. Controlador de Excel
- **Archivo**: `app/Http/Controllers/ExcelController.php`
- **Funcionalidades**:
  - Importar datos del archivo Excel
  - Mostrar datos con paginación
  - Filtros de búsqueda
  - Estadísticas de datos
  - Limpiar datos

### 2. Clase de Importación
- **Archivo**: `app/Imports/DataImport.php`
- **Funcionalidades**:
  - Mapeo de columnas del Excel a campos de la base de datos
  - Validación de datos
  - Conversión de fechas y horas

### 3. Vista de Datos
- **Archivo**: `resources/views/excel/datos.blade.php`
- **Funcionalidades**:
  - Interfaz web para visualizar datos
  - Filtros de búsqueda
  - Paginación
  - Estadísticas en modal

### 4. Comando de Artisan
- **Archivo**: `app/Console/Commands/ImportExcelData.php`
- **Funcionalidades**:
  - Importación desde línea de comandos
  - Mapeo automático de columnas
  - Procesamiento por lotes

### 5. Rutas
- **Archivo**: `routes/web.php`
- **Rutas agregadas**:
  - `GET /excel/datos` - Vista principal
  - `GET /excel/importar` - Importar datos
  - `GET /excel/datos-paginados` - API de datos paginados
  - `GET /excel/estadisticas` - API de estadísticas
  - `DELETE /excel/limpiar` - Limpiar datos

### 6. Menú de Navegación
- **Archivo**: `config/adminlte.php`
- **Agregado**: Enlace "Datos del Excel" en el menú lateral

## Uso

### 1. Acceso Web
1. Iniciar sesión en el sistema
2. Hacer clic en "Datos del Excel" en el menú lateral
3. Usar los botones para:
   - **Importar Datos**: Carga los datos del archivo Excel
   - **Actualizar**: Recarga los datos mostrados
   - **Estadísticas**: Muestra estadísticas de los datos
   - **Limpiar Datos**: Elimina todos los datos importados

### 2. Filtros Disponibles
- **Búsqueda**: Por código, número, identificación o empresa
- **Estado**: Pendiente, En Proceso, Completado, Rechazado
- **Empresa**: Filtro por empresa solicitante
- **Tipo**: Filtro por tipo de muestra

### 3. Línea de Comandos
```bash
# Importar datos del Excel
php artisan import:excel "storage/app/private/data.xlsx"

# O usar el script batch
importar_excel.bat
```

## Estructura del Archivo Excel

El sistema espera que el archivo Excel tenga las siguientes columnas (nombres flexibles):

- **Código de Muestra**: Código único de la muestra
- **Número de Muestra**: Número secuencial
- **Propuesta Comercial**: Referencia comercial
- **Identificación**: Identificación del cliente
- **Tipo de Muestra**: Tipo de análisis
- **Empresa Solicitante**: Nombre de la empresa
- **Fecha de Colección**: Fecha de recolección
- **Hora**: Hora de recolección
- **Estado**: Estado actual de la muestra
- **Observaciones**: Notas adicionales

## Características Técnicas

### Validaciones
- Fechas en formato válido
- Estados predefinidos
- Campos opcionales y requeridos

### Rendimiento
- Paginación de resultados
- Procesamiento por lotes
- Índices de base de datos

### Seguridad
- Rutas protegidas por middleware
- Validación de datos de entrada
- Sanitización de inputs

## Solución de Problemas

### Error de Extensión GD
Si aparece el error "ext-gd is missing":
```bash
composer require maatwebsite/excel --ignore-platform-req=ext-gd
```

### Archivo Excel No Encontrado
Verificar que el archivo existe en:
`storage/app/private/data.xlsx`

### Errores de Importación
1. Verificar formato de fechas en Excel
2. Revisar nombres de columnas
3. Comprobar permisos de archivo

## Próximos Pasos

1. **Exportación**: Agregar funcionalidad para exportar datos a Excel
2. **Validaciones Avanzadas**: Implementar validaciones más específicas
3. **Reportes**: Generar reportes automáticos
4. **Notificaciones**: Alertas por cambios de estado
5. **API REST**: Crear endpoints para integración externa
