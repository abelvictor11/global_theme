# 🚀 Guía Rápida de Inicio
## Sistema de Garantías y Devoluciones - Global Pacific S.A.S.

---

## ✅ Pasos para Activar el Sistema (5 minutos)

### 1️⃣ Crear Página de Garantías

1. En WordPress, ir a: **Páginas > Añadir nueva**
2. **Título:** Garantías
3. **Plantilla de página:** Seleccionar "Garantías" (en el panel derecho)
4. **Contenido (opcional):** Agregar texto introductorio sobre las garantías
5. Click en **Publicar**
6. **Copiar la URL** de la página para agregarla al menú

### 2️⃣ Crear Página de Devoluciones

1. En WordPress, ir a: **Páginas > Añadir nueva**
2. **Título:** Devoluciones
3. **Plantilla de página:** Seleccionar "Devoluciones" (en el panel derecho)
4. **Contenido (opcional):** Agregar texto introductorio sobre las devoluciones
5. Click en **Publicar**
6. **Copiar la URL** de la página para agregarla al menú

### 3️⃣ Agregar al Menú (Opcional)

1. Ir a: **Apariencia > Menús**
2. Seleccionar el menú principal
3. Agregar las páginas de Garantías y Devoluciones
4. Guardar el menú

### 4️⃣ Configurar Email del Administrador

El sistema ya está configurado para usar el email de las opciones del tema.

**Para verificar/cambiar:**
1. Ir a la configuración de opciones del tema
2. Buscar el campo de email del administrador
3. Este email recibirá las notificaciones de nuevas solicitudes

---

## 📋 Uso Diario del Sistema

### Para Revisar Solicitudes

1. En el admin de WordPress, ir a: **Garantías y Devoluciones**
2. Verás todas las solicitudes en una lista
3. Usa los filtros para ver por tipo o estado

### Para Responder a una Solicitud

1. Click en la solicitud que deseas revisar
2. Verás toda la información del cliente y producto
3. Cambiar el estado usando la taxonomía "Estados" (panel derecho)
4. Escribir respuesta en el campo "Respuesta del Administrador"
5. ✅ Marcar "Enviar notificación al cliente"
6. Click en **Actualizar**
7. El cliente recibirá un email automáticamente

### Estados Disponibles

- **Pendiente:** Recién recibida, sin revisar
- **En Revisión:** Estás revisando la solicitud
- **Aprobada:** Garantía/devolución aprobada
- **Rechazada:** Solicitud rechazada
- **Completada:** Proceso completado
- **Cancelada:** Cliente canceló la solicitud

---

## 🎯 Funciones Principales

### Dashboard Widget
En el dashboard principal verás:
- Número de solicitudes pendientes
- Solicitudes en revisión
- Solicitudes aprobadas
- Total del mes
- Últimas 5 solicitudes

### Filtros
Puedes filtrar solicitudes por:
- **Tipo:** Garantía o Devolución
- **Estado:** Cualquiera de los 6 estados disponibles

### Exportar a CSV
1. Ir a la lista de solicitudes
2. Click en el botón **"Exportar a CSV"** (arriba de la tabla)
3. Se descargará un archivo Excel con todas las solicitudes

### Notificaciones en Admin Bar
En la barra superior del admin verás:
- Icono de Garantías con número de pendientes
- Click para acceso rápido

---

## 📧 Emails Automáticos

### El cliente recibe 2 emails:

1. **Confirmación inmediata** al enviar la solicitud
   - Incluye número de consecutivo
   - Información del producto
   - Pasos siguientes

2. **Respuesta del administrador** cuando respondes
   - Tu respuesta completa
   - Estado actualizado
   - Información de contacto

### Tú recibes 1 email:

1. **Notificación de nueva solicitud**
   - Datos completos del cliente
   - Información del producto
   - Enlace directo a la solicitud

---

## 🔍 Búsqueda de Productos (Para Clientes)

El formulario incluye búsqueda inteligente:
- El cliente escribe referencia o nombre
- El sistema busca en la base de datos de WooCommerce
- Solo puede seleccionar productos válidos
- Esto evita errores y solicitudes incorrectas

---

## 📎 Archivos Adjuntos

Los clientes pueden adjuntar:
- Fotos del producto
- Copia de factura
- Otros documentos

**Límites:**
- Máximo 5 archivos
- 5MB por archivo
- Formatos: Imágenes, PDF, Word

Los archivos se guardan en WordPress Media Library y puedes verlos en cada solicitud.

---

## ⚙️ Configuración Opcional de Cloudflare

Si quieres usar Cloudflare CDN para archivos (opcional):

1. Crear cuenta en Cloudflare
2. Configurar R2 Bucket
3. Obtener credenciales (Account ID, API Token)
4. Ir a configuración del tema
5. Completar campos de Cloudflare
6. Activar la opción

**Beneficio:** Los archivos se almacenan en Cloudflare y se entregan más rápido.

**Si no configuras Cloudflare:** Los archivos se guardan normalmente en WordPress (funciona perfectamente).

---

## 🆘 Problemas Comunes

### No recibo emails
**Solución:** Instalar plugin "WP Mail SMTP" y configurar SMTP

### Los clientes no pueden subir archivos
**Solución:** Verificar límites de PHP en el servidor (upload_max_filesize)

### No aparecen productos en la búsqueda
**Solución:** Verificar que los productos estén publicados en WooCommerce

---

## 📊 Información Útil

### Consecutivos
Formato: **GP-20251016-0001**
- GP: Global Pacific
- 20251016: Fecha (YYYYMMDD)
- 0001: Número secuencial

### Datos que se Capturan
**Del Cliente:**
- Nombre completo
- Email
- Teléfono
- Número de identificación
- Dirección y ciudad

**Del Producto:**
- Referencia (SKU)
- Nombre
- Fecha de compra
- Número de factura
- Motivo detallado

**Del Sistema:**
- Fecha y hora de solicitud
- Consecutivo único
- Archivos adjuntos
- Historial de cambios

---

## 🎓 Tips de Uso

1. **Responde rápido:** Los clientes aprecian respuestas en menos de 24 horas

2. **Usa plantillas:** Crea respuestas comunes para casos similares

3. **Cambia el estado:** Siempre actualiza el estado para mantener organización

4. **Revisa el dashboard:** Cada mañana revisa las pendientes

5. **Exporta reportes:** Al final del mes exporta a CSV para análisis

---

## 📱 Acceso desde Móvil

El sistema es completamente responsive:
- Los clientes pueden enviar solicitudes desde móvil
- Tú puedes revisar y responder desde móvil
- Los emails se ven bien en cualquier dispositivo

---

## 🔐 Seguridad

El sistema incluye:
- ✅ Validación de todos los campos
- ✅ Protección anti-spam
- ✅ Sanitización de datos
- ✅ Verificación de archivos
- ✅ Permisos de usuario

---

## 📞 URLs Importantes

**Frontend (Clientes):**
- Garantías: `tudominio.com/garantias/`
- Devoluciones: `tudominio.com/devoluciones/`

**Backend (Admin):**
- Lista de solicitudes: `tudominio.com/wp-admin/edit.php?post_type=gp_warranty_return`
- Dashboard: `tudominio.com/wp-admin/`

---

## ✨ Próximos Pasos

1. ✅ Crear las dos páginas (Garantías y Devoluciones)
2. ✅ Agregar al menú
3. ✅ Probar enviando una solicitud de prueba
4. ✅ Verificar que lleguen los emails
5. ✅ Practicar respondiendo a la solicitud de prueba

---

**¡Listo! El sistema está funcionando y listo para usar.**

Para más detalles, consulta el archivo: `GARANTIAS-DEVOLUCIONES-README.md`
