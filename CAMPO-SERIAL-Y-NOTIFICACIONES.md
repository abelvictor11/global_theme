# ✅ Campo Serial del Equipo y Notificaciones Múltiples

## 🎯 Cambios Implementados

### 1. **Nuevo Campo: Serial del Equipo**
- Agregado a formulario de garantías
- Agregado a formulario de devoluciones
- Se guarda en la base de datos
- Se muestra en el admin de WordPress

### 2. **Notificaciones a Múltiples Administradores**
- Emails enviados a 3 direcciones simultáneamente
- Incluye información del serial en el email
- Logs detallados del envío

---

## 📋 Campo "Serial del Equipo"

### Ubicación en los Formularios:
```
📎 Archivos Adjuntos
   └─ [Adjuntar archivos]
   
🔢 Serial del Equipo (NUEVO)
   └─ [Campo de texto]
   └─ "Ingresa el número de serial del equipo si está disponible"
```

### Características:
- **Opcional:** No es requerido
- **Placeholder:** "Ej: SN123456789"
- **Ubicación:** Después de archivos adjuntos
- **Guardado:** Como `_gp_equipment_serial` en post meta

---

## 📧 Notificaciones a Administradores

### Destinatarios (3 emails):
1. ✅ `garantias@globalpacificsas.com`
2. ✅ `gerencia@globalpacificsas.com`
3. ✅ `serviciotecnico@globalpacificsas.com`

### Contenido del Email:

```
┌─────────────────────────────────────────┐
│  ⚠️ Nueva Solicitud Recibida            │
│  Garantía - GAR-20250127-0001           │
├─────────────────────────────────────────┤
│                                         │
│  📋 Información del Cliente             │
│  • Nombre: Juan Pérez                   │
│  • Email: juan@example.com              │
│  • Teléfono: 3001234567                 │
│                                         │
│  📦 Información del Producto            │
│  • Referencia: REF-001                  │
│  • Producto: Laptop HP                  │
│  • Serial del Equipo: SN123456789 ⭐    │
│                                         │
│  📝 Motivo de la Solicitud              │
│  El equipo no enciende...               │
│                                         │
│  [ Ver Solicitud Completa ]             │
│                                         │
│  Consecutivo: GAR-20250127-0001         │
└─────────────────────────────────────────┘
```

---

## 🗄️ Almacenamiento en Base de Datos

### Post Meta:
```
_gp_equipment_serial → "SN123456789"
```

### Visualización en Admin:

```
┌─────────────────────────────────────┐
│ Información del Producto            │
├─────────────────────────────────────┤
│ Referencia del Producto:            │
│ REF-001                             │
│                                     │
│ Nombre del Producto:                │
│ Laptop HP                           │
│                                     │
│ Fecha de Compra:                    │
│ 27 de enero de 2025                 │
│                                     │
│ Número de Factura:                  │
│ FAC-001                             │
│                                     │
│ Serial del Equipo: ⭐               │
│ SN123456789                         │
│                                     │
│ Motivo de la Solicitud:             │
│ El equipo no enciende...            │
└─────────────────────────────────────┘
```

---

## 📁 Archivos Modificados

### 1. **Formularios (Templates)**

#### `template/warranty-form.php`
```php
// Línea 123-129: Nuevo campo de serial
<div class="gp-form-row">
    <div class="gp-form-group gp-col-12">
        <label for="equipment_serial">Serial del Equipo</label>
        <input type="text" id="equipment_serial" name="equipment_serial" 
               class="gp-form-control" placeholder="Ej: SN123456789">
        <small>Ingresa el número de serial del equipo si está disponible</small>
    </div>
</div>
```

#### `template/return-form.php`
```php
// Línea 123-129: Mismo campo agregado
```

---

### 2. **Procesamiento (Backend)**

#### `inc/warranty-returns-forms.php`

**Garantías (Línea 94):**
```php
update_post_meta($post_id, '_gp_equipment_serial', 
    sanitize_text_field($_POST['equipment_serial']));
```

**Devoluciones (Línea 221):**
```php
update_post_meta($post_id, '_gp_equipment_serial', 
    sanitize_text_field($_POST['equipment_serial']));
```

---

### 3. **Visualización en Admin**

#### `inc/warranty-returns.php`

**Obtener el serial (Línea 363):**
```php
$equipment_serial = get_post_meta($post->ID, '_gp_equipment_serial', true);
```

**Mostrar en metabox (Línea 389-392):**
```php
<tr>
    <th><label>Serial del Equipo:</label></th>
    <td><?php echo $equipment_serial ? 
        '<strong>' . esc_html($equipment_serial) . '</strong>' : 
        '<em>No proporcionado</em>'; ?></td>
</tr>
```

---

### 4. **Notificaciones por Email**

#### `inc/warranty-returns-emails.php`

**Múltiples destinatarios (Línea 124-129):**
```php
$admin_emails = array(
    'garantias@globalpacificsas.com',
    'gerencia@globalpacificsas.com',
    'serviciotecnico@globalpacificsas.com'
);
```

**Obtener serial (Línea 121):**
```php
$equipment_serial = get_post_meta($post_id, '_gp_equipment_serial', true);
```

**Incluir en email (Línea 191-194):**
```php
' . ($equipment_serial ? '<tr>
    <td>Serial del Equipo:</td>
    <td><strong>' . esc_html($equipment_serial) . '</strong></td>
</tr>' : '') . '
```

**Enviar a múltiples (Línea 222):**
```php
$result = wp_mail($admin_emails, $subject, $message, $headers);
```

---

## 🧪 Cómo Probar

### Test 1: Campo Serial en Formulario
1. Ve a la página de garantías
2. Llena el formulario
3. **Verifica** que aparece el campo "Serial del Equipo"
4. Ingresa un serial: `SN123456789`
5. Envía el formulario

### Test 2: Guardado en Base de Datos
1. Ve al admin de WordPress
2. Abre la solicitud que acabas de crear
3. **Verifica** que el serial aparece en "Información del Producto"
4. Debe mostrar: **SN123456789**

### Test 3: Email a Administradores
1. Envía una solicitud con serial
2. **Verifica** que llegaron 3 emails:
   - garantias@globalpacificsas.com
   - gerencia@globalpacificsas.com
   - serviciotecnico@globalpacificsas.com
3. Abre uno de los emails
4. **Verifica** que muestra el serial del equipo

### Test 4: Serial Opcional
1. Envía una solicitud SIN llenar el serial
2. **Verifica** que el formulario se envía correctamente
3. En el admin debe mostrar: *"No proporcionado"*
4. En el email NO debe aparecer la fila del serial

---

## 📊 Logs del Sistema

### En `wp-content/debug.log` verás:

**Al enviar garantía:**
```
[04-Nov-2025 XX:XX:XX UTC] GP Warranty: Processing traditional form submission
[04-Nov-2025 XX:XX:XX UTC] GP Warranty: Generated consecutive: GAR-20250127-0001
[04-Nov-2025 XX:XX:XX UTC] GP Warranty: Post created successfully - ID: 123
[04-Nov-2025 XX:XX:XX UTC] GP Warranty: All meta data saved
[04-Nov-2025 XX:XX:XX UTC] GP Email: Attempting to send admin notification to multiple recipients
[04-Nov-2025 XX:XX:XX UTC] GP Email: Recipients: garantias@globalpacificsas.com, gerencia@globalpacificsas.com, serviciotecnico@globalpacificsas.com
[04-Nov-2025 XX:XX:XX UTC] GP Email: Admin notification sent successfully to 3 recipients
```

**Al enviar devolución:**
```
[04-Nov-2025 XX:XX:XX UTC] GP Return: Processing traditional form submission
[04-Nov-2025 XX:XX:XX UTC] GP Return: Generated consecutive: DEV-20250127-0001
[04-Nov-2025 XX:XX:XX UTC] GP Return: Post created successfully - ID: 124
[04-Nov-2025 XX:XX:XX UTC] GP Return: All meta data saved
[04-Nov-2025 XX:XX:XX UTC] GP Email: Admin notification sent successfully to 3 recipients
```

---

## 🎨 Diseño del Campo

### Estilos CSS (ya incluidos):
```css
.gp-form-group small {
    color: #666;
    font-size: 13px;
    display: block;
    margin-top: 5px;
}

.gp-form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
}
```

---

## 📧 Configuración de Emails

### Si los emails no llegan:

#### Opción 1: Verificar Servidor SMTP
Los emails se envían usando `wp_mail()` de WordPress. Si no llegan:

1. Instala un plugin SMTP como **WP Mail SMTP**
2. Configura con las credenciales de tu servidor
3. Prueba el envío

#### Opción 2: Verificar Spam
Los emails pueden estar llegando a spam:

1. Revisa la carpeta de spam de los 3 emails
2. Marca como "No es spam"
3. Agrega el dominio a la lista blanca

#### Opción 3: Verificar Logs
```bash
# Ver logs de email
tail -f wp-content/debug.log | grep "GP Email"
```

---

## 🔄 Flujo Completo

```
1. Cliente llena formulario
   ├─ Nombre, email, teléfono, etc.
   ├─ Producto y referencia
   ├─ Serial del equipo (opcional) ⭐
   └─ Archivos adjuntos

2. Cliente hace clic en "Enviar"
   └─ Loading aparece

3. Servidor procesa
   ├─ Valida campos
   ├─ Genera consecutivo (GAR-XXX o DEV-XXX)
   ├─ Crea post en WordPress
   ├─ Guarda todos los datos (incluido serial) ⭐
   └─ Procesa archivos

4. Envío de emails
   ├─ Email al cliente (confirmación)
   └─ Email a 3 administradores ⭐
       ├─ garantias@globalpacificsas.com
       ├─ gerencia@globalpacificsas.com
       └─ serviciotecnico@globalpacificsas.com

5. Redirección
   └─ Página con mensaje de éxito
```

---

## 📋 Checklist de Verificación

- [ ] Campo "Serial del Equipo" aparece en formulario de garantías
- [ ] Campo "Serial del Equipo" aparece en formulario de devoluciones
- [ ] Campo es opcional (no requerido)
- [ ] Serial se guarda en la base de datos
- [ ] Serial aparece en el admin de WordPress
- [ ] Serial aparece en email a administradores (si se llenó)
- [ ] Email llega a garantias@globalpacificsas.com
- [ ] Email llega a gerencia@globalpacificsas.com
- [ ] Email llega a serviciotecnico@globalpacificsas.com
- [ ] Logs muestran envío exitoso
- [ ] Formulario funciona sin llenar el serial

---

## 🆘 Solución de Problemas

### Problema: Campo no aparece en formulario
**Solución:**
1. Limpia caché del navegador (Ctrl+Shift+Delete)
2. Limpia caché de WordPress (si tienes plugin de caché)
3. Verifica que subiste los archivos correctos

### Problema: Serial no se guarda
**Solución:**
1. Revisa `wp-content/debug.log`
2. Busca: `GP Warranty: All meta data saved`
3. Verifica que no hay errores PHP

### Problema: Emails no llegan
**Solución:**
1. Revisa spam en los 3 emails
2. Verifica logs: `GP Email: Admin notification sent successfully`
3. Instala plugin SMTP si es necesario
4. Prueba con un solo email primero

### Problema: Email llega solo a uno
**Solución:**
1. Verifica que los 3 emails estén correctos
2. Algunos servidores limitan emails simultáneos
3. Considera enviar uno por uno si persiste

---

## 🔧 Personalización

### Cambiar Emails de Administradores:

En `inc/warranty-returns-emails.php` línea 124:
```php
$admin_emails = array(
    'email1@tudominio.com',
    'email2@tudominio.com',
    'email3@tudominio.com'
);
```

### Hacer el Serial Requerido:

En los templates, cambia:
```php
<input type="text" id="equipment_serial" name="equipment_serial" 
       class="gp-form-control" placeholder="Ej: SN123456789" required>
```

Y en el procesamiento, agrega a validación:
```php
$required_fields = array(
    // ... otros campos
    'equipment_serial' => 'Serial del equipo'
);
```

### Cambiar Texto del Campo:

En los templates:
```php
<label for="equipment_serial">Tu Texto Aquí</label>
<small>Tu descripción aquí</small>
```

---

## 📦 Archivos para Subir

```
template/warranty-form.php (actualizado)
template/return-form.php (actualizado)
inc/warranty-returns-forms.php (actualizado)
inc/warranty-returns.php (actualizado)
inc/warranty-returns-emails.php (actualizado)
```

---

## ✅ Resumen de Cambios

| Aspecto | Antes | Ahora |
|---------|-------|-------|
| **Campo Serial** | ❌ No existía | ✅ Campo opcional agregado |
| **Guardado** | ❌ No se guardaba | ✅ Se guarda en post meta |
| **Admin** | ❌ No se mostraba | ✅ Se muestra en metabox |
| **Email Admin** | 📧 1 destinatario | 📧 3 destinatarios |
| **Serial en Email** | ❌ No incluido | ✅ Incluido si existe |

---

**Fecha de actualización:** 2025-11-04  
**Versión:** 1.0.6
