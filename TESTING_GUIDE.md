# 🧪 Guía Completa de Testing - Sistema LAAB

## 📋 Índice
1. [Introducción](#introducción)
2. [Pruebas Unitarias](#pruebas-unitarias)
3. [Pruebas de Integración](#pruebas-de-integración)
4. [Sistema de Logging](#sistema-de-logging)
5. [Análisis Estático de Código](#análisis-estático)
6. [Ejecutar las Pruebas](#ejecutar-las-pruebas)
7. [Interpretación de Resultados](#interpretación-de-resultados)

---

## 🎯 Introducción

Este sistema implementa **técnicas avanzadas de validación y testing** para garantizar la calidad del código y detectar errores antes de que lleguen a producción.

### Técnicas Implementadas:

| Técnica | Herramienta | Propósito |
|---------|------------|-----------|
| **Testing Unitario** | PHPUnit | Validar componentes individuales |
| **Testing de Integración** | PHPUnit | Validar interacción entre componentes |
| **Depuración** | Logger personalizado | Rastrear errores y comportamiento |
| **Análisis Estático** | PHPStan | Detectar bugs sin ejecutar código |
| **Revisión de Código** | PHPStan + Laravel Pint | Mejorar calidad del código |

---

## 🔬 Pruebas Unitarias

### ¿Qué son?
Las pruebas unitarias validan que cada componente (modelo, método, función) funcione correctamente de forma aislada.

### Archivos de Pruebas Unitarias:

#### 1. `tests/Unit/MuestraTest.php`
**Valida el modelo Muestra:**
- ✅ Creación de muestras
- ✅ Campos fillable
- ✅ Campos nullable
- ✅ Actualización de campos personalizados
- ✅ Validación de tipos de agua
- ✅ Unicidad de código de muestra

**Ejemplo de uso:**
```bash
# Ejecutar solo pruebas de Muestra
php artisan test --filter=MuestraTest
```

#### 2. `tests/Unit/UserTest.php`
**Valida el modelo User:**
- ✅ Creación de usuarios
- ✅ Encriptación de contraseñas
- ✅ Unicidad de email
- ✅ Asignación de roles
- ✅ Campos ocultos (password, remember_token)

**Ejemplo de uso:**
```bash
# Ejecutar solo pruebas de User
php artisan test --filter=UserTest
```

### Cómo Crear Nuevas Pruebas Unitarias:

```bash
# Crear nueva prueba unitaria
php artisan make:test NombreTest --unit
```

---

## 🔗 Pruebas de Integración

### ¿Qué son?
Las pruebas de integración validan que diferentes componentes trabajen juntos correctamente (controladores, rutas, base de datos).

### Archivos de Pruebas de Integración:

#### 1. `tests/Feature/MuestraControllerTest.php`
**Valida el MuestraController:**
- ✅ Acceso al dashboard
- ✅ Guardar desviaciones
- ✅ Guardar observaciones
- ✅ Guardar regla de decisión
- ✅ Guardar versión
- ✅ Generar informes PDF
- ✅ Validación de campos requeridos
- ✅ Manejo de errores

**Ejemplo de uso:**
```bash
# Ejecutar pruebas del controlador
php artisan test --filter=MuestraControllerTest
```

#### 2. `tests/Feature/AuthenticationTest.php`
**Valida la autenticación y CAPTCHA:**
- ✅ Login exitoso
- ✅ Login fallido
- ✅ Contador de intentos fallidos
- ✅ Aparición de CAPTCHA
- ✅ Limpieza de contador
- ✅ Logout
- ✅ Protección de rutas

**Ejemplo de uso:**
```bash
# Ejecutar pruebas de autenticación
php artisan test --filter=AuthenticationTest
```

---

## 📊 Sistema de Logging

### Logger Personalizado: `app/Helpers/Logger.php`

Facilita el registro de eventos específicos del sistema.

### Métodos Disponibles:

#### 1. **Logger::auth($message, $context)**
Registra eventos de autenticación.

```php
use App\Helpers\Logger;

Logger::auth('Usuario intentó iniciar sesión', [
    'email' => $email,
    'success' => true
]);
```

**Archivo de log:** `storage/logs/auth.log`

#### 2. **Logger::muestra($action, $muestraId, $context)**
Registra operaciones con muestras.

```php
Logger::muestra('created', $muestra->id, [
    'codigo_muestra' => $muestra->codigo_muestra
]);
```

**Archivo de log:** `storage/logs/muestras.log`

#### 3. **Logger::critical($message, $exception, $context)**
Registra errores críticos.

```php
try {
    // código
} catch (\Exception $e) {
    Logger::critical('Error crítico en proceso', $e);
}
```

**Archivo de log:** `storage/logs/critical.log`

#### 4. **Logger::api($endpoint, $method, $responseTime, $status)**
Registra llamadas API.

```php
Logger::api('/api/muestras', 'POST', 150, 200);
```

**Archivo de log:** `storage/logs/api.log`

#### 5. **Logger::performance($action, $duration, $threshold)**
Registra operaciones lentas.

```php
$start = microtime(true);
// ... código ...
$duration = (microtime(true) - $start) * 1000;
Logger::performance('Generación de PDF', $duration, 1000);
```

**Archivo de log:** `storage/logs/performance.log`

### Ver Logs:

```bash
# Ver últimas 50 líneas del log de autenticación
Get-Content storage/logs/auth.log -Tail 50

# Ver logs de muestras
Get-Content storage/logs/muestras.log -Tail 50

# Ver errores críticos
Get-Content storage/logs/critical.log -Tail 50
```

---

## 🔍 Análisis Estático de Código (PHPStan)

### ¿Qué es?
PHPStan analiza tu código sin ejecutarlo para encontrar:
- ❌ Errores de tipo
- ❌ Variables indefinidas
- ❌ Métodos inexistentes
- ❌ Parámetros incorrectos
- ❌ Código muerto

### Instalación:

```bash
composer require --dev phpstan/phpstan
composer require --dev larastan/larastan
```

### Configuración: `phpstan.neon`

Ya está configurado con nivel 5 (balance entre strictness y practicidad).

### Ejecutar PHPStan:

```bash
# Análisis completo
vendor/bin/phpstan analyse

# Análisis de directorio específico
vendor/bin/phpstan analyse app/Http/Controllers

# Con más memoria (si es necesario)
vendor/bin/phpstan analyse --memory-limit=1G
```

### Interpretar Resultados:

```
------ ----------------------------------------------------
Line   app/Http/Controllers/MuestraController.php
------ ----------------------------------------------------
45     Parameter $id of method show() has invalid type.
------ ----------------------------------------------------
```

**Solución:** Agregar type hints correctos:
```php
// Antes
public function show($id)

// Después
public function show(int $id)
```

---

## ▶️ Ejecutar las Pruebas

### Método 1: Script Automatizado (Recomendado)

```bash
# Ejecutar suite completa
scripts\run_tests.bat
```

Este script ejecuta:
1. ✅ Limpieza de caché
2. ✅ Pruebas unitarias
3. ✅ Pruebas de integración
4. ✅ Análisis estático (PHPStan)
5. ✅ Reporte de cobertura
6. ✅ Resumen de resultados

### Método 2: Comandos Individuales

#### Todas las pruebas:
```bash
php artisan test
```

#### Solo pruebas unitarias:
```bash
php artisan test --testsuite=Unit
```

#### Solo pruebas de integración:
```bash
php artisan test --testsuite=Feature
```

#### Prueba específica:
```bash
php artisan test --filter=test_puede_crear_muestra_con_datos_validos
```

#### Con cobertura de código:
```bash
php artisan test --coverage
```

#### Con reporte detallado:
```bash
php artisan test --coverage --min=80
```

---

## 📈 Interpretación de Resultados

### Salida Exitosa:

```
PASS  Tests\Unit\MuestraTest
✓ puede crear muestra con datos validos                    0.15s
✓ campos fillable estan definidos                          0.01s
✓ campos personalizados son nullable                       0.03s
✓ puede actualizar campos personalizados                   0.04s

Tests:    4 passed (28 assertions)
Duration: 0.47s
```

**✅ Todas las pruebas pasaron**

### Salida con Errores:

```
FAIL  Tests\Unit\MuestraTest
✓ puede crear muestra con datos validos                    0.15s
✗ campos fillable estan definidos                          0.02s
  ↳ Failed asserting that an array contains 'desviaciones_texto'.

Tests:    1 failed, 3 passed (27 assertions)
Duration: 0.45s
```

**❌ Hay un error:** El campo `desviaciones_texto` no está en el array de fillable.

**Solución:** Agregar el campo al modelo:
```php
protected $fillable = [
    // ... otros campos
    'desviaciones_texto',
];
```

---

## 📊 Reporte de Cobertura

### Generar Reporte:

```bash
php artisan test --coverage
```

### Interpretar Cobertura:

```
app/Models/Muestra.php .................. 85.7%
app/Http/Controllers/MuestraController.php .. 72.3%
```

- **> 80%** = ✅ Excelente cobertura
- **60-80%** = ⚠️ Buena cobertura, mejorar
- **< 60%** = ❌ Cobertura insuficiente

---

## 🎯 Mejores Prácticas

### 1. **Ejecutar Pruebas Antes de Commit**
```bash
# Antes de hacer commit
php artisan test
```

### 2. **Escribir Pruebas para Nuevas Funcionalidades**
Cada nueva función debe tener al menos una prueba.

### 3. **Usar Factories para Datos de Prueba**
```php
// En vez de crear manualmente
$muestra = Muestra::factory()->create();
```

### 4. **Limpiar Base de Datos Después de Pruebas**
```php
use RefreshDatabase; // Ya incluido en las pruebas
```

### 5. **Nombrar Pruebas Descriptivamente**
```php
// Mal
public function test_1() { }

// Bien
public function test_puede_guardar_desviaciones_con_datos_validos() { }
```

---

## 🛠️ Debugging de Pruebas

### Ver Salida Detallada:

```bash
php artisan test --verbose
```

### Ver Logs Durante Pruebas:

```php
public function test_ejemplo()
{
    Log::info('Iniciando prueba');
    // ... código de prueba
}
```

### Usar dd() en Pruebas:

```php
public function test_ejemplo()
{
    $muestra = Muestra::factory()->create();
    dd($muestra); // Ver datos generados
}
```

---

## 📝 Checklist de Testing

Antes de cada release, verifica:

- [ ] ✅ Todas las pruebas unitarias pasan
- [ ] ✅ Todas las pruebas de integración pasan
- [ ] ✅ PHPStan no reporta errores críticos
- [ ] ✅ Cobertura de código > 70%
- [ ] ✅ Logs no muestran errores inesperados
- [ ] ✅ Pruebas manuales completadas
- [ ] ✅ Documentación actualizada

---

## 🚀 Próximos Pasos

1. **Instalar PHPStan:**
   ```bash
   composer require --dev phpstan/phpstan
   composer require --dev larastan/larastan
   ```

2. **Ejecutar Primera Suite:**
   ```bash
   scripts\run_tests.bat
   ```

3. **Revisar Logs:**
   ```bash
   Get-Content storage/logs/laravel.log -Tail 100
   ```

4. **Crear Más Pruebas:**
   ```bash
   php artisan make:test MiNuevaPruebaTest
   ```

---

## 📞 Soporte

Si encuentras problemas:
1. Revisa `storage/logs/laravel.log`
2. Ejecuta `php artisan test --verbose`
3. Verifica que las migraciones estén al día
4. Limpia caché: `php artisan cache:clear`

---

**¡Sistema de Testing Completo Implementado!** 🎉

Ahora tienes un sistema robusto de validación automática que te ayudará a mantener la calidad del código y detectar errores tempranamente.

