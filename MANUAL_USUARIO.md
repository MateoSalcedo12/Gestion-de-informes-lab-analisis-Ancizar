# Manual de Usuario - Sistema de Gestión de Muestras (LAAB)

## 1. Introducción
Este manual guía a usuarios y administradores en el uso del sistema LAAB para la gestión de muestras de laboratorio. Incluye acceso, funcionalidades principales, gestión de datos y solución de problemas comunes.

## 2. Requisitos
- Computadora con Windows, macOS o Linux
- Navegador web actualizado (Chrome, Edge, Firefox)
- Para ejecutar localmente (solo administradores técnicos): PHP 8.2+, Composer

## 3. Acceso al Sistema
- URL local: `http://localhost:8000`
- Dashboard administrativo: `http://localhost:8000/admin/dashboard`

### 3.1 Credenciales
- Usuario administrador de demostración: `admin@laab.com` / `admin123`.
- Usuarios demo adicionales: `director@example.com` y `profesor@example.com` (contraseña `password123`).
- Se recomienda cambiar las credenciales inmediatamente después del primer acceso.
- Las contraseñas se almacenan de forma encriptada.

## 4. Roles y Permisos
- Administrador: Acceso total (usuarios, muestras, configuraciones, reportes).
- Director: Acceso a reportes e indicadores.
- Profesor: Acceso limitado a consulta y registro básico.
- Usuario: Acceso básico a consulta/registro según permisos.

## 5. Dashboard (Administrador)
El dashboard del administrador concentra indicadores, atajos y filtros avanzados.

### 5.1 Métricas y tarjetas
- Análisis Totales, Cumplimiento, Estados (Pendiente/En Proceso/Completado/Rechazado).
- Tarjetas con iconos, totales y variaciones.

### 5.2 Gráficos y distribución
- Gráficos de distribución por estado, tipo de muestra, empresa solicitante y periodos.
- Ayuda para identificar cargas de trabajo y cuellos de botella.

### 5.3 Filtros
- Por código de muestra, código de informe, lugar de toma, aspecto, tipo de agua.
- Por estado y por rango de fechas de colección.

### 5.4 Acciones rápidas
- Atajos a “Crear muestra”, “Importar Excel”, “Exportar CSV/PDF”, “Ver reportes”.

## 6. Gestión de Muestras
### 6.1 Crear Muestra
- Ir a Muestras > Crear.
- Completar datos de Cliente, Toma, Recepción, Servicio, Análisis y Reporte.
- Guardar. La muestra aparecerá en la lista y en estadísticas.

### 6.2 Editar Muestra
- En la lista, clic en Editar.
- Actualizar campos y Guardar.

### 6.3 Eliminar Muestra
- En la lista, clic en Eliminar y confirmar.

### 6.4 Estados y Seguimiento
- Cambiar estado (Pendiente/En Proceso/Completado/Rechazado).
- Ver tiempos (asignación, análisis, reporte) y cumplimiento.

### 6.5 Resultados de Laboratorio
- Desde el detalle: agregar/editar resultados y Guardar.

### 6.6 Observaciones, Desviaciones y Regla de Decisión
- Registrar observaciones personalizadas.
- Guardar desviaciones cuando aplique.
- Definir/consultar regla de decisión.

### 6.7 Versionado
- Registrar notas de versión por cambios relevantes.

## 7. Importación y Exportación
### 7.1 Importar desde Excel
Ruta: Muestras > Importar (`/muestras/importar`).
- Seleccionar archivo `.xlsx` y confirmar.
- El sistema valida formato, columnas y tipos. Muestra errores si hay inconsistencias.
- Tras importar, ver totales actualizados en el dashboard.

Requisitos (solo en entorno local): tener activada la extensión ZIP en PHP si se usa `.xlsx`.

### 7.2 Importar por API (si está habilitado)
- Endpoint interno para carga programática de datos (consultar administrador).

### 7.3 Exportar Datos
- Desde Muestras o Reportes: Exportar a CSV/Excel.
- Para informes por muestra: “Generar PDF” desde el detalle.

## 8. Reportes e Informes PDF
### 8.1 Informe por muestra
- En la vista de detalle: “Ver Informe” o “Descargar PDF”.
- El PDF incluye datos del cliente, condiciones de toma, resultados y conclusiones.

### 8.2 Reportes generales
- Indicadores agregados y listados filtrados.
- Exportables a CSV/Excel para análisis externo.

## 9. Usuarios y Roles (Administrador)
### 9.1 Crear Usuario
- Ir a Administración de Usuarios > Crear.
- Ingresar nombre, email, contraseña temporal y asignar rol.
- Guardar. El usuario puede cambiar su contraseña al ingresar.

### 9.2 Editar Usuario
- Buscar usuario > Editar.
- Actualizar datos o cambiar rol.

### 9.3 Eliminar Usuario
- Buscar usuario > Eliminar > Confirmar.

### 9.4 Cambiar Rol
- En Editar usuario, seleccionar el nuevo rol y Guardar.

## 10. Perfil de Usuario y Cambio de Contraseña
### 10.1 Editar Perfil
Ruta: `http://localhost:8000/usuario/profile`.
- Actualizar nombre, email u otros datos permitidos.

### 10.2 Cambiar Contraseña
- Desde el perfil, opción “Cambiar contraseña”.
- Ingresar contraseña actual y nueva contraseña.
- Guardar cambios.

### 10.3 Recuperar Contraseña (Olvidé mi contraseña)
- En la pantalla de login, seleccionar “¿Olvidó su contraseña?”.
- Ingresar email para recibir enlace de restablecimiento.

## 11. Respaldos y Ubicación de Datos
- Base de datos: `database/database.sqlite` (contiene muestras y usuarios).
- Archivos importados: `storage/app/private/`.
- Recomendación: respaldos periódicos de `database.sqlite` y la carpeta `storage/app/private/`.

## 12. Solución de Problemas
- No carga el sistema: verificar servidor (`php artisan serve`).
- Dependencias: ejecutar `composer install`.
- Puerto 8000 en uso: `php artisan serve --port=8001` (u otro libre; no use 8080 si Apache ya lo ocupa).
- Datos no actualizan: limpiar caché (`php artisan cache:clear`, `php artisan config:clear`, `php artisan view:clear`).
- Fallo al importar `.xlsx` (ZipArchive): habilitar ZIP en PHP.

## 13. Preguntas Frecuentes
- ¿Dónde están los datos? En `database/database.sqlite`.
- ¿Puedo usar MySQL? Sí, para producción o equipos multiusuario.
- ¿Cómo comparto el proyecto? Comparta toda la carpeta del proyecto.

## 14. Configuración de Correo para Recuperación de Contraseña (Mailtrap)
Para probar el flujo “Olvidé mi contraseña” sin enviar correos reales, use Mailtrap.

### 14.1 Crear cuenta en Mailtrap
- Ir a `https://mailtrap.io` y crear una cuenta gratuita.
- Crear una Inbox (bandeja) nueva y copiar las credenciales SMTP.

### 14.2 Configurar variables en `.env`
Ejemplo (reemplace con sus datos de Mailtrap):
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
Luego ejecutar:
```
php artisan config:clear
```

### 14.3 Probar el flujo
- Ir a `http://localhost:8000/password/reset`.
- Ingresar el correo de un usuario existente.
- Verificar que el correo llegue a su Inbox en Mailtrap con el enlace de restablecimiento.

## 15. Contacto y Soporte
- Consulte `README.md` para comandos útiles.
- Contacte al administrador para credenciales, roles adicionales o endpoints.
