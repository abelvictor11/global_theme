# Sistema de Gestión de Garantías y Devoluciones
## Global Pacific S.A.S.

---

## 📋 Descripción General

Sistema web integral, robusto y automatizado construido sobre WordPress/WooCommerce para la gestión eficiente de solicitudes de garantías y devoluciones. El sistema centraliza el proceso, mejora la experiencia del cliente y optimiza la eficiencia operativa interna.

---

## ✨ Características Principales

### 1. **Formularios Públicos Inteligentes**
- ✅ Formularios dedicados para Garantías y Devoluciones
- ✅ Validación en tiempo real de campos
- ✅ Campos específicos para captura de información necesaria
- ✅ Protección anti-spam con honeypot
- ✅ Interfaz responsive y moderna

### 2. **Buscador/Match de Productos**
- ✅ Búsqueda en tiempo real por referencia o nombre
- ✅ Validación de productos contra la base de datos
- ✅ Solo permite referencias válidas de productos
- ✅ Muestra información del producto (imagen, SKU, nombre)

### 3. **Dashboard de Administración**
- ✅ Panel de control centralizado en WordPress
- ✅ Visualización de todas las solicitudes
- ✅ Filtros por tipo (Garantía/Devolución) y estado
- ✅ Gestión de estados de solicitudes
- ✅ Respuesta directa a clientes desde el admin
- ✅ Columnas personalizadas con información clave

### 4. **Sistema de Consecutivos**
- ✅ Generación automática de número único por solicitud
- ✅ Formato: GP-YYYYMMDD-XXXX
- ✅ Trazabilidad completa del proceso
- ✅ Visible en emails y dashboard

### 5. **Gestión de Archivos**
- ✅ Subida de múltiples archivos (imágenes, PDFs, documentos)
- ✅ Integración opcional con Cloudflare CDN
- ✅ Almacenamiento local en WordPress Media Library
- ✅ Validación de tamaño y tipo de archivo
- ✅ Optimización automática de imágenes

### 6. **Sistema de Notificaciones por Email**
- ✅ **Confirmación al Cliente**: Email automático con consecutivo
- ✅ **Notificación al Administrador**: Alerta de nueva solicitud
- ✅ **Respuesta del Administrador**: Email cuando se responde
- ✅ Plantillas HTML profesionales y responsive
- ✅ Información completa en cada notificación

### 7. **Estados de Solicitud**
- Pendiente
- En Revisión
- Aprobada
- Rechazada
- Completada
- Cancelada

---

## 📁 Estructura de Archivos

```
/inc/
├── warranty-returns.php              # Custom Post Type, taxonomías, metaboxes
├── warranty-returns-forms.php        # Formularios públicos y handlers AJAX
├── warranty-returns-emails.php       # Sistema de notificaciones
└── warranty-returns-cloudflare.php   # Integración con Cloudflare CDN

/template/
├── warranty-form.php                 # Template del formulario de garantías
└── return-form.php                   # Template del formulario de devoluciones

/css/
├── warranty-forms.css                # Estilos para formularios públicos
└── warranty-admin.css                # Estilos para dashboard admin

/js/
└── warranty-forms.js                 # JavaScript para formularios

/page-garantias.php                   # Template de página para garantías
/page-devoluciones.php                # Template de página para devoluciones
```

---

## 🚀 Instalación y Configuración

### Paso 1: Activar el Sistema

El sistema se activa automáticamente al incluir los archivos en `functions.php`. Ya está integrado en tu tema.

### Paso 2: Crear Páginas

1. **Crear Página de Garantías**
   - Ir a: `Páginas > Añadir nueva`
   - Título: "Garantías"
   - Plantilla: Seleccionar "Garantías"
   - Publicar

2. **Crear Página de Devoluciones**
   - Ir a: `Páginas > Añadir nueva`
   - Título: "Devoluciones"
   - Plantilla: Seleccionar "Devoluciones"
   - Publicar

### Paso 3: Configurar Email

1. Ir a: `Apariencia > Opciones del Tema` (o donde esté tu configuración)
2. Configurar el email del administrador para recibir notificaciones
3. El sistema usará este email para enviar notificaciones

### Paso 4: Configurar Cloudflare (Opcional)

Si deseas usar Cloudflare CDN para archivos:

1. Ir a la página de configuración del tema
2. Buscar sección "Configuración de Cloudflare CDN"
3. Completar:
   - ☑️ Habilitar Cloudflare
   - Account ID
   - API Token
   - Bucket Name (R2)
   - Public URL

**Nota:** Si no configuras Cloudflare, los archivos se almacenarán localmente en WordPress.

---

## 📝 Uso del Sistema

### Para Clientes (Frontend)

1. **Acceder al Formulario**
   - Navegar a la página de Garantías o Devoluciones

2. **Completar Información del Cliente**
   - Nombre completo
   - Email
   - Teléfono
   - Número de identificación
   - Dirección y ciudad

3. **Buscar y Seleccionar Producto**
   - Escribir referencia o nombre del producto
   - Seleccionar de la lista de resultados
   - El producto se validará contra la base de datos

4. **Proporcionar Detalles**
   - Fecha de compra
   - Número de factura (opcional)
   - Motivo detallado de la solicitud

5. **Adjuntar Archivos (Opcional)**
   - Fotos del producto
   - Copia de factura
   - Otros documentos relevantes
   - Máximo 5 archivos, 5MB cada uno

6. **Enviar Solicitud**
   - Recibir número de consecutivo
   - Email de confirmación automático

### Para Administradores (Backend)

1. **Ver Solicitudes**
   - Ir a: `Garantías y Devoluciones > Todas las Solicitudes`
   - Ver lista completa con filtros

2. **Filtrar Solicitudes**
   - Por tipo (Garantía/Devolución)
   - Por estado (Pendiente, En Revisión, etc.)

3. **Revisar Solicitud**
   - Click en una solicitud para ver detalles completos
   - Ver información del cliente
   - Ver información del producto
   - Ver archivos adjuntos

4. **Cambiar Estado**
   - Usar taxonomía "Estados" en el sidebar
   - Seleccionar nuevo estado

5. **Responder al Cliente**
   - Escribir respuesta en el metabox "Respuesta del Administrador"
   - Marcar "Enviar notificación al cliente"
   - Guardar/Actualizar
   - El cliente recibirá email automáticamente

---

## 🎨 Shortcodes Disponibles

### Formulario de Garantía
```
[gp_warranty_form]
```

### Formulario de Devolución
```
[gp_return_form]
```

Puedes usar estos shortcodes en cualquier página o entrada.

---

## 📧 Emails Automáticos

### 1. Confirmación al Cliente
**Cuándo:** Inmediatamente después de enviar la solicitud

**Contiene:**
- Número de consecutivo
- Información del producto
- Pasos siguientes
- Tiempo estimado de respuesta

### 2. Notificación al Administrador
**Cuándo:** Inmediatamente después de enviar la solicitud

**Contiene:**
- Datos completos del cliente
- Información del producto
- Motivo de la solicitud
- Enlace directo al dashboard

### 3. Respuesta del Administrador
**Cuándo:** Cuando el admin responde y marca "Enviar notificación"

**Contiene:**
- Consecutivo de la solicitud
- Estado actualizado
- Respuesta del administrador
- Información del producto

---

## 🔧 Personalización

### Modificar Campos del Formulario

Editar archivos:
- `/template/warranty-form.php`
- `/template/return-form.php`

### Modificar Estilos

Editar archivos:
- `/css/warranty-forms.css` (Frontend)
- `/css/warranty-admin.css` (Backend)

### Modificar Plantillas de Email

Editar archivo:
- `/inc/warranty-returns-emails.php`

Funciones principales:
- `gp_send_confirmation_email()`
- `gp_send_admin_notification()`
- `gp_send_admin_response_notification()`

### Agregar Nuevos Estados

Editar función en `/inc/warranty-returns.php`:
```php
function gp_create_default_request_statuses()
```

---

## 🔐 Seguridad

- ✅ Validación de todos los campos en servidor
- ✅ Sanitización de datos
- ✅ Protección anti-spam con honeypot
- ✅ Nonces para formularios AJAX
- ✅ Verificación de permisos en admin
- ✅ Validación de tipos y tamaños de archivo

---

## 📊 Base de Datos

### Custom Post Type
- **Nombre:** `gp_warranty_return`
- **Público:** No (solo admin)
- **Soporta:** Título, contenido, custom fields

### Taxonomías

**1. Tipo de Solicitud** (`gp_request_type`)
- Garantía
- Devolución

**2. Estado** (`gp_request_status`)
- Pendiente
- En Revisión
- Aprobada
- Rechazada
- Completada
- Cancelada

### Meta Fields

**Información del Cliente:**
- `_gp_customer_name`
- `_gp_customer_email`
- `_gp_customer_phone`
- `_gp_customer_id_number`
- `_gp_customer_address`
- `_gp_customer_city`

**Información del Producto:**
- `_gp_product_id`
- `_gp_product_reference`
- `_gp_product_name`
- `_gp_purchase_date`
- `_gp_invoice_number`
- `_gp_reason`

**Sistema:**
- `_gp_consecutive`
- `_gp_request_date`
- `_gp_admin_response`
- `_gp_response_date`
- `_gp_notification_sent`
- `_gp_attachments`

---

## 🌐 Integración con Cloudflare

### Beneficios
- 🚀 Entrega rápida de archivos vía CDN
- 💾 Almacenamiento escalable
- 🔒 Seguridad mejorada
- 📉 Reducción de carga en servidor

### Configuración

1. **Crear cuenta en Cloudflare**
2. **Configurar R2 Bucket** para archivos generales
3. **Configurar Cloudflare Images** para imágenes
4. **Obtener credenciales:**
   - Account ID
   - API Token con permisos R2 y Images
5. **Configurar en WordPress** (ver Paso 4 de Instalación)

---

## 🐛 Troubleshooting

### Los emails no se envían

**Solución:**
1. Verificar configuración SMTP de WordPress
2. Instalar plugin como "WP Mail SMTP"
3. Verificar que el email del admin esté configurado

### Los archivos no se suben

**Solución:**
1. Verificar permisos de carpeta `/wp-content/uploads/`
2. Aumentar límites en `php.ini`:
   ```
   upload_max_filesize = 10M
   post_max_size = 10M
   ```
3. Verificar configuración de Cloudflare si está habilitado

### La búsqueda de productos no funciona

**Solución:**
1. Verificar que haya productos publicados en WooCommerce
2. Verificar que los productos tengan SKU asignado
3. Revisar consola del navegador para errores JavaScript

### Los formularios no se envían

**Solución:**
1. Verificar que jQuery esté cargado
2. Revisar consola del navegador para errores
3. Verificar que AJAX URL esté correcto
4. Desactivar otros plugins que puedan causar conflicto

---

## 📈 Mejoras Futuras Sugeridas

- [ ] Dashboard con estadísticas y gráficos
- [ ] Exportación de solicitudes a Excel/CSV
- [ ] Sistema de tracking para clientes
- [ ] Integración con WhatsApp para notificaciones
- [ ] Firma digital para aprobaciones
- [ ] Historial de cambios de estado
- [ ] Plantillas de respuestas predefinidas
- [ ] Integración con sistema de inventario

---

## 📞 Soporte

Para soporte técnico o consultas sobre el sistema, contactar al equipo de desarrollo.

---

## 📄 Licencia

Sistema desarrollado exclusivamente para Global Pacific S.A.S.

---

**Versión:** 1.0.0  
**Fecha:** Octubre 2025  
**Desarrollado para:** Global Pacific S.A.S.
