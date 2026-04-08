# 🧪 Sistema de Gestión de Muestras de Laboratorio

## 📋 Descripción
Sistema completo de gestión de muestras de laboratorio desarrollado en Laravel con 2,298 muestras registradas y funcionalidades completas de importación/exportación.

## 🚀 Instalación Rápida

### Requisitos Previos
- **PHP 8.2 o superior**
- **Composer**
- **Visual Studio Code** (recomendado)

### Pasos de Instalación

#### 1. Instalar PHP
1. Descargar PHP desde [php.net](https://php.net)
2. Instalar siguiendo las instrucciones del instalador
3. Verificar instalación: `php --version`

#### 2. Instalar Composer
1. Descargar Composer desde [getcomposer.org](https://getcomposer.org)
2. Instalar siguiendo las instrucciones del instalador
3. Verificar instalación: `composer --version`

#### 3. Configurar el Proyecto
1. Abrir **Visual Studio Code**
2. Abrir la carpeta del proyecto: `File > Open Folder`
3. Abrir terminal en VS Code: `Ctrl + `` (backtick)

#### 4. Instalar Dependencias
```bash
composer install
```

#### 5. Iniciar el Servidor
```bash
php artisan serve
```

#### 6. Acceder al Sistema
Abrir navegador y ir a: `http://localhost:8000`

## 📊 Datos del Sistema

### Base de Datos
- **Tipo:** SQLite
- **Archivo:** `database/database.sqlite`
- **Muestras registradas:** 2,298
- **Usuarios:** Administrador configurado

### Credenciales de Acceso
- **Usuario:** admin@laab.com
- **Contraseña:** admin123
- **URL Dashboard:** `http://localhost:8000/admin/dashboard`
- **Usuarios demo adicionales:** `director@example.com` y `profesor@example.com` (contraseña `password123`)

## 🛠️ Funcionalidades

### ✅ Gestión de Muestras
- Ver lista de muestras (2,298 registradas)
- Crear nuevas muestras
- Editar muestras existentes
- Eliminar muestras
- Filtros avanzados

### ✅ Importación/Exportación
- Importar desde archivos Excel
- Exportar a CSV
- Procesamiento de datos masivos

### ✅ Dashboard Administrativo
- Estadísticas en tiempo real
- Gráficos interactivos
- Métricas de cumplimiento
- Reportes detallados

### ✅ Sistema de Roles
- Administrador (acceso completo)
- Director (acceso a reportes)
- Profesor (acceso limitado)
- Usuario (acceso básico)

## 🔧 Comandos Útiles

### Verificar Estado del Sistema
```bash
php scripts/verificar_datos.php
```

### Limpiar Caché
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Ver Rutas del Sistema
```bash
php artisan route:list
```

### Recargar Datos de Ejemplo
```bash
php artisan datos:ejemplo
```

## ✉️ Recuperación de Contraseña con Mailtrap (Pruebas)
1. Crear cuenta en `https://mailtrap.io` y obtener credenciales SMTP.
2. Configurar en `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=xxxxxxxxxxxxxx
MAIL_PASSWORD=xxxxxxxxxxxxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=notificaciones@laab.local
MAIL_FROM_NAME="LAAB"
```
3. Ejecutar: `php artisan config:clear`.
4. Probar en: `http://localhost:8000/password/reset`.

## 📁 Estructura del Proyecto

```
proyecto_roles/
├── app/                    # Lógica de la aplicación
├── database/              # Base de datos SQLite
├── resources/views/       # Vistas del sistema
├── routes/               # Definición de rutas
├── storage/              # Archivos de almacenamiento
└── public/               # Archivos públicos
```

## 🐛 Solución de Problemas

### Error: "composer: comando no encontrado"
**Solución:** Instalar Composer desde [getcomposer.org](https://getcomposer.org)

### Error: "php: comando no encontrado"
**Solución:** Instalar PHP desde [php.net](https://php.net)

### Puerto 8000 ya en uso
**Solución:** Usar otro puerto (por ejemplo `8001`; evite `8080` si Apache u otro servicio ya lo usa)
```bash
php artisan serve --port=8001
```

### Error de permisos
**Solución:** Ejecutar como administrador o cambiar permisos de la carpeta

## 📞 Soporte

Si tienes problemas con la instalación:
1. Verificar que PHP y Composer estén instalados correctamente
2. Verificar que estés en la carpeta correcta del proyecto
3. Ejecutar `composer install` antes de `php artisan serve`

## 📝 Notas Importantes

- **Base de datos:** Los datos están en `database/database.sqlite`
- **Archivos Excel:** Se encuentran en `storage/app/private/`
- **Configuración:** El sistema está configurado para desarrollo local
- **Seguridad:** Para producción, cambiar `APP_DEBUG=false` en `.env`

---

**Desarrollado por:** [Tu Nombre]  
**Fecha:** 2024  
**Versión:** 1.0