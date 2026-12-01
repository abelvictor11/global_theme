# 📧 Guía de Emails y Configuración
## Sistema de Garantías y Devoluciones - Global Pacific S.A.S.

---

## 📋 Índice Rápido

1. [Ver Plantillas de Email](#-plantillas-de-email)
2. [Configurar Email de Notificaciones](#-configurar-email-de-notificaciones)
3. [Personalizar Plantillas](#-personalizar-plantillas-de-email)
4. [Probar Emails](#-probar-emails)
5. [Troubleshooting](#-troubleshooting)

---

## 📧 Plantillas de Email

El sistema envía **3 tipos de emails** automáticamente:

### 1. Email de Confirmación al Cliente ✅

**Cuándo se envía:** Inmediatamente cuando el cliente envía una solicitud

**Destinatario:** Cliente (email que ingresó en el formulario)

**Contenido:**
- ✅ Saludo personalizado con nombre del cliente
- ✅ Número de consecutivo destacado (ej: GP-20251018-0001)
- ✅ Información del producto (referencia y nombre)
- ✅ Pasos siguientes (qué esperar)
- ✅ Tiempo estimado de respuesta (48 horas)
- ✅ Recordatorio de guardar el consecutivo

**Asunto:** `[Global Pacific] Confirmación de Garantía - GP-20251018-0001`

**Colores:** Azul (#0073aa) - Tema profesional

---

### 2. Email de Notificación al Administrador 🔔

**Cuándo se envía:** Inmediatamente cuando el cliente envía una solicitud

**Destinatario:** Administrador (email configurado en WordPress)

**Contenido:**
- ⚠️ Alerta de nueva solicitud
- ✅ Consecutivo
- ✅ Información completa del cliente (nombre, email, teléfono)
- ✅ Información del producto
- ✅ Motivo de la solicitud
- ✅ Botón directo para ver la solicitud en el admin

**Asunto:** `[Nueva Solicitud] Garantía - GP-20251018-0001`

**Colores:** Rojo (#d9534f) - Alerta/Urgente

**Funciones especiales:**
- Botón "Ver Solicitud Completa" que abre directamente el admin
- Reply-To configurado al email del cliente (puedes responder directamente)

---

### 3. Email de Respuesta al Cliente 💬

**Cuándo se envía:** Cuando el administrador responde desde el admin y marca "Enviar notificación"

**Destinatario:** Cliente

**Contenido:**
- ✅ Saludo personalizado
- ✅ Consecutivo de referencia
- ✅ Estado actualizado (Aprobada, Rechazada, etc.)
- ✅ Respuesta completa del administrador
- ✅ Información de contacto

**Asunto:** `[Global Pacific] Respuesta a tu Garantía - GP-20251018-0001`

**Colores:** Verde (#5cb85c) - Positivo/Respuesta

---

## 📍 Ubicación de las Plantillas

**Archivo:** `/inc/warranty-returns-emails.php`

Las plantillas están en las funciones:
- **Líneas 20-83:** Email de confirmación al cliente
- **Líneas 121-194:** Email de notificación al administrador
- **Líneas 220-272:** Email de respuesta al cliente

---

## ⚙️ Configurar Email de Notificaciones

### Opción 1: Configuración del Tema (Recomendado)

El sistema busca el email en las opciones del tema:

1. **Ir a:** WordPress Admin
2. **Buscar:** La página de configuración de tu tema
   - Puede estar en: `Apariencia > Opciones del Tema`
   - O en: `Configuración > Opciones del Tema`
   - O en: Un menú personalizado del tema

3. **Buscar el campo:** "Email" o "Email del Administrador"

4. **Ingresar:** El email donde quieres recibir las notificaciones
   - Ejemplo: `garantias@globalpacific.com`
   - O: `soporte@globalpacific.com`

5. **Guardar cambios**

---

### Opción 2: Email de WordPress (Fallback)

Si no encuentras la configuración del tema, el sistema usa el email de WordPress:

1. **Ir a:** `Ajustes > Generales`
2. **Campo:** "Correo electrónico de la administración"
3. **Cambiar** al email deseado
4. **Guardar cambios**

---

### Opción 3: Configuración Manual (Avanzado)

Si necesitas configurar un email específico diferente:

**Editar:** `/inc/warranty-returns-emails.php`

**Buscar línea 115:**
```php
$admin_email = isset($OPTIONS['email']) ? $OPTIONS['email'] : get_option('admin_email');
```

**Cambiar a:**
```php
$admin_email = 'tuemailaqui@globalpacific.com'; // Email fijo
```

⚠️ **Nota:** Esta opción no es recomendada porque el email queda hardcodeado.

---

## 🎨 Personalizar Plantillas de Email

### Cambiar Colores

**Archivo:** `/inc/warranty-returns-emails.php`

#### Email de Confirmación (Azul)
**Buscar línea 28:**
```php
.header { background: #0073aa; color: white; padding: 20px; text-align: center; }
```

**Cambiar `#0073aa` por tu color corporativo:**
```php
.header { background: #FF6600; color: white; padding: 20px; text-align: center; }
```

#### Email de Notificación Admin (Rojo)
**Buscar línea 129:**
```php
.header { background: #d9534f; color: white; padding: 20px; text-align: center; }
```

#### Email de Respuesta (Verde)
**Buscar línea 228:**
```php
.header { background: #5cb85c; color: white; padding: 20px; text-align: center; }
```

---

### Cambiar Textos

#### Modificar Saludo

**Buscar línea 44:**
```php
<p>Estimado/a <strong>' . esc_html($customer_name) . '</strong>,</p>
```

**Cambiar a:**
```php
<p>Hola <strong>' . esc_html($customer_name) . '</strong>,</p>
```

#### Modificar Tiempo de Respuesta

**Buscar línea 62:**
```php
<li>Nuestro equipo revisará tu solicitud en un plazo máximo de 48 horas hábiles.</li>
```

**Cambiar a:**
```php
<li>Nuestro equipo revisará tu solicitud en un plazo máximo de 24 horas.</li>
```

---

### Agregar Logo de la Empresa

**Buscar línea 39:**
```php
<h1>Global Pacific S.A.S.</h1>
```

**Reemplazar con:**
```php
<img src="https://tudominio.com/wp-content/uploads/logo.png" alt="Global Pacific" style="max-width: 200px;">
<h1>Global Pacific S.A.S.</h1>
```

⚠️ **Importante:** Subir el logo a WordPress Media Library y usar la URL completa.

---

### Cambiar Información de Contacto

**Buscar línea 72:**
```php
<p>Atentamente,<br>
<strong>Equipo de Global Pacific S.A.S.</strong></p>
```

**Cambiar a:**
```php
<p>Atentamente,<br>
<strong>Equipo de Global Pacific S.A.S.</strong><br>
📞 Tel: +57 123 456 7890<br>
📧 Email: soporte@globalpacific.com<br>
🌐 Web: www.globalpacific.com</p>
```

---

## 🧪 Probar Emails

### Método 1: Enviar Solicitud de Prueba

1. Ir a la página de Garantías (frontend)
2. Completar el formulario con **tu email personal**
3. Enviar
4. Verificar:
   - ✅ Recibes email de confirmación (cliente)
   - ✅ Recibes email de notificación (admin)

### Método 2: Responder desde el Admin

1. Ir a: `Garantías y Devoluciones > Todas las Solicitudes`
2. Abrir una solicitud
3. Escribir respuesta
4. ☑️ Marcar "Enviar notificación al cliente"
5. Actualizar
6. Verificar que llegue el email de respuesta

---

## 👁️ Ver Plantillas Visualmente

### Opción 1: Crear Archivo HTML de Prueba

1. Copiar el código HTML de una plantilla (líneas 20-83 por ejemplo)
2. Crear archivo: `email-preview.html`
3. Pegar el código
4. Reemplazar las variables PHP con datos de ejemplo:
   - `' . esc_html($customer_name) . '` → `Juan Pérez`
   - `' . esc_html($consecutive) . '` → `GP-20251018-0001`
5. Abrir en navegador

### Opción 2: Plugin de WordPress

Instalar plugin: **"Email Log"** o **"WP Mail Logging"**
- Captura todos los emails enviados
- Permite ver el HTML completo
- Útil para debugging

---

## 📝 Estructura de las Plantillas

Todas las plantillas siguen esta estructura:

```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        /* Estilos CSS inline */
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1>Global Pacific S.A.S.</h1>
            <p>Título del email</p>
        </div>
        
        <!-- CONTENIDO -->
        <div class="content">
            <p>Saludo</p>
            
            <div class="info-box">
                <!-- Información destacada -->
            </div>
            
            <p>Mensaje principal</p>
            
            <p>Despedida</p>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <p>Email automático</p>
            <p>© 2025 Global Pacific</p>
        </div>
    </div>
</body>
</html>
```

---

## 🎨 Clases CSS Disponibles

Puedes usar estas clases en las plantillas:

| Clase | Uso | Ejemplo |
|-------|-----|---------|
| `.container` | Contenedor principal | Ancho máximo 600px |
| `.header` | Encabezado con color | Fondo de color, texto blanco |
| `.content` | Contenido principal | Fondo gris claro |
| `.info-box` | Caja de información | Fondo blanco, borde izquierdo |
| `.footer` | Pie de página | Texto pequeño, centrado |
| `.button` | Botón de acción | Fondo de color, texto blanco |
| `.consecutive` | Número destacado | Grande, centrado, fondo azul claro |
| `.status-badge` | Etiqueta de estado | Pequeño, fondo de color |
| `.response-box` | Caja de respuesta | Borde grueso, destacado |

---

## 🔧 Troubleshooting

### Problema 1: No llegan los emails

**Causas posibles:**

1. **Email no configurado**
   - Verificar: `Ajustes > Generales > Correo electrónico de la administración`
   - Debe ser un email válido

2. **Servidor no envía emails**
   - Solución: Instalar plugin **"WP Mail SMTP"**
   - Configurar con Gmail, SendGrid, o tu proveedor SMTP

3. **Emails van a spam**
   - Solución: Configurar SPF, DKIM, DMARC en tu dominio
   - O usar servicio SMTP profesional

4. **Plugin de caché interfiere**
   - Desactivar temporalmente plugins de caché
   - Probar envío

### Problema 2: Emails llegan sin formato

**Causa:** El cliente de email no soporta HTML

**Solución:** Agregar versión de texto plano (avanzado)

### Problema 3: Emails llegan al email incorrecto

**Verificar:**
1. `Ajustes > Generales` - Email correcto
2. Opciones del tema - Email correcto
3. Limpiar caché de WordPress

### Problema 4: Los estilos no se ven

**Causa:** Algunos clientes de email bloquean CSS

**Solución:** Los estilos ya están inline (dentro del HTML), deberían funcionar en todos los clientes

---

## 📊 Variables Disponibles en las Plantillas

Puedes usar estas variables en las plantillas:

### Email de Confirmación
```php
$customer_name          // Nombre del cliente
$consecutive            // Número de consecutivo
$request_type_name      // "Garantía" o "Devolución"
$product_reference      // SKU del producto
$product_name           // Nombre del producto
$customer_email         // Email del cliente
```

### Email de Notificación Admin
```php
$consecutive            // Número de consecutivo
$customer_name          // Nombre del cliente
$customer_email         // Email del cliente
$customer_phone         // Teléfono del cliente
$request_type_name      // "Garantía" o "Devolución"
$product_reference      // SKU del producto
$product_name           // Nombre del producto
$reason                 // Motivo de la solicitud
$edit_link              // URL para editar en admin
```

### Email de Respuesta
```php
$consecutive            // Número de consecutivo
$customer_name          // Nombre del cliente
$admin_response         // Respuesta del administrador
$request_type_name      // "Garantía" o "Devolución"
$status_name            // Estado actual
$product_reference      // SKU del producto
$product_name           // Nombre del producto
```

---

## 🎯 Ejemplos de Personalización

### Ejemplo 1: Agregar Redes Sociales al Footer

**Buscar línea 77:**
```php
<div class="footer">
    <p>Este es un email automático, por favor no respondas a este mensaje.</p>
    <p>&copy; ' . date('Y') . ' Global Pacific S.A.S. Todos los derechos reservados.</p>
</div>
```

**Cambiar a:**
```php
<div class="footer">
    <p>Síguenos en redes sociales:</p>
    <p>
        <a href="https://facebook.com/globalpacific">Facebook</a> | 
        <a href="https://instagram.com/globalpacific">Instagram</a> | 
        <a href="https://twitter.com/globalpacific">Twitter</a>
    </p>
    <p>Este es un email automático, por favor no respondas a este mensaje.</p>
    <p>&copy; ' . date('Y') . ' Global Pacific S.A.S. Todos los derechos reservados.</p>
</div>
```

### Ejemplo 2: Agregar Horario de Atención

**Buscar línea 70:**
```php
<p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
```

**Cambiar a:**
```php
<p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
<p><strong>Horario de atención:</strong><br>
Lunes a Viernes: 8:00 AM - 6:00 PM<br>
Sábados: 9:00 AM - 1:00 PM</p>
```

### Ejemplo 3: Email de Confirmación más Corto

Si prefieres un email más breve, puedes eliminar secciones:

**Eliminar líneas 59-66** (sección "¿Qué sigue?")

---

## 📞 Información de Contacto en Emails

### Dónde Configurar

**Opción 1: Hardcodear en la plantilla**
- Editar `/inc/warranty-returns-emails.php`
- Agregar información en líneas 72-73

**Opción 2: Usar opciones del tema**
- Agregar campos en la configuración del tema
- Leer valores con `$OPTIONS['telefono']`, etc.

---

## ✅ Checklist de Configuración de Emails

- [ ] ✅ Email del administrador configurado
- [ ] ✅ Probar email de confirmación (enviar solicitud)
- [ ] ✅ Verificar email de notificación admin
- [ ] ✅ Probar email de respuesta
- [ ] ✅ Verificar que no van a spam
- [ ] ✅ Personalizar colores (opcional)
- [ ] ✅ Agregar logo (opcional)
- [ ] ✅ Agregar información de contacto (opcional)
- [ ] ✅ Configurar SMTP si es necesario

---

## 🎓 Mejores Prácticas

1. **Usar email corporativo:** `garantias@tudominio.com` en lugar de Gmail
2. **Configurar SMTP:** Para mejor deliverability
3. **Probar en múltiples clientes:** Gmail, Outlook, Apple Mail
4. **Mantener diseño simple:** Mejor compatibilidad
5. **Usar texto alternativo:** Para imágenes
6. **No usar JavaScript:** No funciona en emails
7. **Estilos inline:** Ya implementado en las plantillas

---

**¡Listo! Ahora sabes cómo ver, configurar y personalizar todos los emails del sistema.**

Para más información, consulta: `GARANTIAS-DEVOLUCIONES-README.md`
