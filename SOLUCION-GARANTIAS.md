# Solución: Sistema de Garantías y Devoluciones

## 🔍 Problemas Identificados y Corregidos

### 1. **Falta de Verificación de Nonce (CRÍTICO)**
**Problema:** Los handlers AJAX no verificaban el nonce de seguridad, causando que WordPress bloqueara las peticiones.

**Solución Aplicada:**
- ✅ Agregada verificación de nonce en `gp_submit_warranty_ajax()`
- ✅ Agregada verificación de nonce en `gp_submit_return_ajax()`
- ✅ El JavaScript ahora envía el nonce en cada petición AJAX

### 2. **Error Tipográfico en Validación de URL**
**Problema:** En `functions.php` línea 254, había un error: `FILTER_VALITATE_URL` (incorrecto)

**Solución Aplicada:**
- ✅ Corregido a `FILTER_VALIDATE_URL`

### 3. **Falta de Manejo de Errores**
**Problema:** No había logs ni mensajes de error detallados cuando fallaba la creación de posts o el envío de emails.

**Solución Aplicada:**
- ✅ Agregados logs detallados con `error_log()` en todos los puntos críticos
- ✅ Mensajes de error específicos para el usuario
- ✅ Verificación de que `wp_insert_post()` no retorne 0 o error

### 4. **Sin Herramientas de Depuración**
**Problema:** No había forma de probar el sistema sin enviar formularios completos.

**Solución Aplicada:**
- ✅ Creado archivo `warranty-returns-debug.php` con herramientas de prueba
- ✅ Panel de depuración con shortcode `[gp_debug_panel]`

---

## 🚀 Cómo Usar el Panel de Depuración

### Paso 1: Crear una Página de Prueba

1. Ve a **Páginas > Añadir nueva**
2. Título: "Debug Garantías" (o cualquier nombre)
3. En el contenido, agrega el shortcode:
   ```
   [gp_debug_panel]
   ```
4. Publica la página
5. Visita la página (solo administradores pueden verla)

### Paso 2: Probar el Sistema

El panel tiene 3 funciones:

#### 🔹 1. Probar Configuración de Email
- Click en **"Enviar Email de Prueba"**
- Verifica que llegue el email a tu bandeja
- Si no llega, revisa los logs (ver abajo)

#### 🔹 2. Crear Solicitud de Prueba
- Click en **"Crear Solicitud de Prueba"**
- Esto crea una solicitud completa con datos ficticios
- Verifica que aparezca en **Garantías y Devoluciones** en el admin
- Verifica que todos los campos se hayan guardado correctamente

#### 🔹 3. Ver Información del Sistema
- Muestra la configuración actual de emails
- Muestra el consecutivo actual
- Muestra versiones de PHP y WordPress

---

## 📋 Cómo Revisar los Logs

### Activar el Modo Debug de WordPress

1. Abre el archivo `wp-config.php` en la raíz de WordPress
2. Busca o agrega estas líneas ANTES de `/* That's all, stop editing! */`:

```php
// Activar modo debug
define('WP_DEBUG', true);

// Guardar logs en archivo
define('WP_DEBUG_LOG', true);

// No mostrar errores en pantalla (recomendado en producción)
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
```

3. Guarda el archivo

### Ver los Logs

Los logs se guardan en: `wp-content/debug.log`

Puedes verlos por:
- **FTP/SFTP:** Descarga el archivo y ábrelo con un editor de texto
- **SSH:** `tail -f wp-content/debug.log` (muestra logs en tiempo real)
- **cPanel:** Administrador de archivos > Ver archivo

### Buscar Logs Específicos

Los logs del sistema de garantías tienen prefijos:
- `GP Warranty:` - Logs de solicitudes de garantía
- `GP Return:` - Logs de solicitudes de devolución
- `GP Email:` - Logs de envío de emails
- `GP Debug:` - Logs del panel de depuración

**Ejemplo de búsqueda:**
```bash
grep "GP Warranty" wp-content/debug.log
```

---

## 🔧 Soluciones a Problemas Comunes

### ❌ Problema: "Error de seguridad. Por favor recarga la página"

**Causa:** El nonce no se está enviando o es inválido.

**Solución:**
1. Limpia la caché del navegador (Ctrl+Shift+Delete)
2. Limpia la caché de WordPress (si usas un plugin de caché)
3. Recarga la página del formulario (Ctrl+F5)
4. Verifica que el archivo `warranty-forms.js` se esté cargando correctamente

### ❌ Problema: Los emails no se envían

**Causas posibles:**

1. **WordPress no está configurado para enviar emails**
   - **Solución:** Instala un plugin SMTP como "WP Mail SMTP" o "Easy WP SMTP"
   - Configura con las credenciales de tu servidor de correo

2. **El servidor bloquea el envío de emails**
   - **Solución:** Contacta a tu proveedor de hosting
   - Pregunta si tienen restricciones en `wp_mail()` o `mail()`

3. **Email del remitente no válido**
   - **Solución:** Ve a **Ajustes > General** en WordPress
   - Verifica que el "Email de administración" sea válido
   - O configura el email en las opciones del tema

### ❌ Problema: Los datos no se guardan

**Causa:** Error en la creación del post o permisos insuficientes.

**Solución:**
1. Revisa los logs (busca `GP Warranty: Error creating post`)
2. Verifica permisos de la base de datos
3. Usa el panel de depuración para crear una solicitud de prueba
4. Si el panel funciona pero el formulario no, el problema está en el JavaScript

### ❌ Problema: "No se encontraron productos" al buscar

**Causa:** No hay productos publicados o la búsqueda AJAX falla.

**Solución:**
1. Verifica que tengas productos publicados en WooCommerce
2. Verifica que los productos tengan SKU asignado
3. Revisa la consola del navegador (F12) para errores JavaScript
4. Verifica que `admin-ajax.php` esté respondiendo

---

## 📊 Verificar que Todo Funciona

### Checklist de Verificación

- [ ] **Panel de depuración cargado:** Página con `[gp_debug_panel]` muestra el panel
- [ ] **Email de prueba enviado:** Click en botón envía email correctamente
- [ ] **Solicitud de prueba creada:** Se crea el post y aparece en el admin
- [ ] **Logs activados:** Archivo `debug.log` se está generando
- [ ] **Formulario carga:** La página de garantías muestra el formulario
- [ ] **Búsqueda de productos funciona:** Al escribir, aparecen resultados
- [ ] **Formulario se envía:** Al completar y enviar, muestra mensaje de éxito
- [ ] **Datos se guardan:** La solicitud aparece en el admin con todos los datos
- [ ] **Emails se envían:** Cliente y admin reciben notificaciones

---

## 🆘 Si Nada Funciona

### Pasos de Diagnóstico Avanzado

1. **Verifica que los archivos se actualizaron correctamente:**
   ```bash
   # Busca la función con logs
   grep "error_log.*GP Warranty" inc/warranty-returns-forms.php
   ```
   Debería mostrar varias líneas con `error_log`

2. **Verifica que no hay errores de sintaxis PHP:**
   ```bash
   php -l inc/warranty-returns-forms.php
   php -l inc/warranty-returns-debug.php
   ```

3. **Verifica permisos del archivo de logs:**
   ```bash
   chmod 644 wp-content/debug.log
   ```

4. **Prueba wp_mail directamente:**
   Crea un archivo `test-email.php` en la raíz:
   ```php
   <?php
   require_once('wp-load.php');
   $result = wp_mail('tu-email@example.com', 'Test', 'Test message');
   echo $result ? 'Email enviado' : 'Email falló';
   ```
   Visita: `https://tu-sitio.com/test-email.php`

5. **Revisa la consola del navegador:**
   - Abre el formulario
   - Presiona F12
   - Ve a la pestaña "Console"
   - Busca errores en rojo

---

## 📞 Información de Contacto para Soporte

Si después de seguir todos estos pasos el problema persiste, recopila la siguiente información:

1. Contenido del archivo `wp-content/debug.log` (últimas 100 líneas)
2. Captura de pantalla de la consola del navegador (F12)
3. Versión de WordPress
4. Versión de PHP
5. Plugins activos
6. Proveedor de hosting

---

## ✅ Cambios Realizados en el Código

### Archivos Modificados:

1. **`inc/warranty-returns-forms.php`**
   - Agregada verificación de nonce
   - Mejorado manejo de errores en creación de posts
   - Agregados logs detallados para emails

2. **`inc/warranty-returns-emails.php`**
   - Agregados logs para depuración de envío de emails
   - Mejor manejo de errores en `wp_mail()`

3. **`js/warranty-forms.js`**
   - Agregado envío de nonce en peticiones AJAX

4. **`functions.php`**
   - Corregido error tipográfico en `FILTER_VALIDATE_URL`
   - Incluido archivo de depuración

5. **`inc/warranty-returns-debug.php`** (NUEVO)
   - Panel de depuración completo
   - Funciones de prueba para email y creación de solicitudes
   - Información del sistema

---

## 🎯 Próximos Pasos Recomendados

1. **Configurar SMTP:** Para garantizar entrega de emails
2. **Probar en producción:** Hacer una prueba real con un producto
3. **Monitorear logs:** Durante los primeros días, revisar logs regularmente
4. **Documentar proceso:** Crear guía para usuarios finales
5. **Backup:** Hacer respaldo de la base de datos antes de cualquier cambio

---

**Fecha de actualización:** 2025-01-27
**Versión del sistema:** 1.0.1
