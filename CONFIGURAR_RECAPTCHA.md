# Configuración de Google reCAPTCHA v2

## 📋 Resumen
Se ha implementado protección contra bots usando Google reCAPTCHA v2. El sistema bloqueará intentos de login después de **3 fallos consecutivos** con el mismo usuario.

---

## 🔐 Funcionamiento

### **Flujos de Seguridad:**

1. **Primeros 2 intentos fallidos:**
   - Se muestra un mensaje de advertencia: "Intentos fallidos: X/3"
   - NO se requiere CAPTCHA aún

2. **A partir del 3er intento fallido:**
   - Se muestra el CAPTCHA de Google
   - El usuario DEBE completar el CAPTCHA para continuar
   - Los intentos se almacenan por 30 minutos

3. **Login exitoso:**
   - Se limpian todos los intentos fallidos
   - Se regenera la sesión normalmente

---

## 🚀 Pasos para Activar reCAPTCHA (OPCIONAL)

### **Opción 1: Usar Claves de Prueba (Ya Configuradas)**

El sistema ya tiene claves de prueba de Google que funcionan en localhost:
- **Site Key:** `6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI`
- **Secret Key:** `6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe`

**✅ NO NECESITAS HACER NADA - Ya está funcionando con las claves de prueba.**

---

### **Opción 2: Usar Claves Reales (Para Producción)**

Si quieres usar claves reales de Google reCAPTCHA:

#### **1. Obtener Claves de Google:**

1. Ve a: https://www.google.com/recaptcha/admin/create
2. Inicia sesión con tu cuenta de Google
3. Completa el formulario:
   - **Etiqueta:** `LAAB Sistema Login`
   - **Tipo de reCAPTCHA:** `reCAPTCHA v2` > `Casilla "No soy un robot"`
   - **Dominios:** 
     - `localhost` (para desarrollo)
     - `127.0.0.1` (para desarrollo)
     - Tu dominio de producción (ej: `tudominio.com`)
   - Acepta los términos
4. Haz clic en **"Enviar"**
5. Copia las claves:
   - **Clave del sitio (Site Key)**
   - **Clave secreta (Secret Key)**

#### **2. Configurar las Claves en Laravel:**

##### **Método A: Archivo .env (Recomendado)**

Si tienes un archivo `.env` en la raíz del proyecto:

```env
# Agregar al final del archivo .env
NOCAPTCHA_SITEKEY=tu_site_key_aqui
NOCAPTCHA_SECRET=tu_secret_key_aqui
```

##### **Método B: Archivo config/captcha.php (Alternativa)**

Si NO tienes archivo `.env`, edita `config/captcha.php`:

```php
<?php

return [
    'secret' => 'tu_secret_key_aqui',
    'sitekey' => 'tu_site_key_aqui',
    'options' => [
        'timeout' => 30,
    ],
];
```

#### **3. Reiniciar el Servidor:**

```bash
# Detener el servidor (Ctrl+C)
# Volver a iniciar:
php artisan serve --host=127.0.0.1 --port=8000
```

---

## 🧪 Cómo Probar la Protección

### **Prueba 1: Intentos Fallidos**
1. Ve a `http://127.0.0.1:8000/login`
2. Ingresa un email válido pero contraseña INCORRECTA
3. Envía el formulario **3 veces**
4. En el 3er intento deberías ver:
   - ✅ El CAPTCHA de Google aparece
   - ✅ Un mensaje: "Por seguridad, completa la verificación"

### **Prueba 2: CAPTCHA Obligatorio**
1. Después del 3er intento fallido
2. Intenta enviar el formulario SIN completar el CAPTCHA
3. Deberías ver un error: "Por favor, completa el CAPTCHA correctamente."

### **Prueba 3: Login Exitoso Limpia Intentos**
1. Completa el CAPTCHA correctamente
2. Ingresa las credenciales CORRECTAS
3. Deberías poder iniciar sesión
4. Los intentos fallidos se limpian automáticamente

---

## 📝 Archivos Modificados

### **1. LoginController**
- **Ubicación:** `app/Http/Controllers/Auth/LoginController.php`
- **Cambios:**
  - Cuenta intentos fallidos usando Cache
  - Valida reCAPTCHA después de 3 fallos
  - Limpia intentos en login exitoso

### **2. Vista de Login**
- **Ubicación:** `resources/views/auth/login.blade.php`
- **Cambios:**
  - Muestra contador de intentos fallidos
  - Muestra CAPTCHA después de 3 intentos
  - Incluye estilos CSS para CAPTCHA

### **3. Configuración**
- **Ubicación:** `config/captcha.php`
- **Nuevo archivo:** Configuración de reCAPTCHA

---

## 🔧 Configuración Avanzada

### **Cambiar el Número de Intentos Antes del CAPTCHA:**

Edita `app/Http/Controllers/Auth/LoginController.php`, línea ~65:

```php
// Cambiar de 3 a X intentos:
if ($attempts >= 3) {  // <-- Cambiar este número
```

### **Cambiar el Tiempo de Expiración de Intentos:**

Edita `app/Http/Controllers/Auth/LoginController.php`, línea ~99:

```php
// Cambiar de 30 minutos a X minutos:
Cache::put($attemptKey, $attempts, now()->addMinutes(30)); // <-- Cambiar este número
```

---

## ❓ Preguntas Frecuentes

### **¿Funciona en localhost sin configurar nada?**
✅ Sí, ya tiene claves de prueba de Google configuradas.

### **¿Necesito cuenta de Google?**
Solo si quieres usar claves reales para producción.

### **¿Qué pasa si no configuro claves reales?**
El sistema funcionará perfectamente en localhost con las claves de prueba.

### **¿El CAPTCHA aparece en el primer intento?**
No, solo aparece después del 3er intento fallido.

### **¿Se puede desactivar el CAPTCHA?**
Sí, simplemente comenta las líneas 64-75 en `LoginController.php`.

---

## 📞 Soporte

Si tienes problemas, revisa:
1. Que el servidor Laravel esté corriendo
2. Que no haya errores en `storage/logs/laravel.log`
3. Que el navegador tenga acceso a internet (para cargar el CAPTCHA de Google)

---

## 🎯 Resumen de Seguridad Implementada

✅ **Contador de intentos fallidos por usuario**
✅ **CAPTCHA obligatorio después de 3 fallos**
✅ **Almacenamiento temporal (30 minutos)**
✅ **Limpieza automática en login exitoso**
✅ **Validación server-side del CAPTCHA**
✅ **Mensajes informativos al usuario**
✅ **Funciona con claves de prueba en localhost**

---

**¡Tu sistema ahora está protegido contra ataques de fuerza bruta y bots!** 🛡️

