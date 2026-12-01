# 📋 Guía de Administración - Sistema de Garantías

## 🎯 Cómo Cambiar el Estado de una Solicitud

### Método 1: Edición Rápida (Más Rápido)

1. Ve a **Garantías y Devoluciones** en el menú lateral
2. Busca la solicitud que quieres actualizar
3. **Pasa el mouse** sobre el título de la solicitud
4. Aparecerán opciones debajo: "Editar | Edición rápida | Papelera | Ver"
5. Click en **"Edición rápida"**
6. Se abrirá un formulario inline
7. Busca el campo **"Estado de Solicitud"**
8. Selecciona el nuevo estado
9. Click en **"Actualizar"**

### Método 2: Edición Completa (Más Opciones)

1. Ve a **Garantías y Devoluciones**
2. Click en el **título de la solicitud**
3. Se abrirá la página de edición completa
4. En el **lado derecho** verás varios metaboxes:
   - **Estado de Solicitud** (taxonomía)
   - **Tipo de Solicitud** (garantía/devolución)
   - **Respuesta del Administrador** (abajo)

#### Para Cambiar el Estado:
- Busca el metabox **"Estado de Solicitud"** en el lado derecho
- Marca el checkbox del nuevo estado
- Click en **"Actualizar"** (botón azul arriba a la derecha)

#### Para Agregar una Respuesta:
- Baja hasta el metabox **"Respuesta del Administrador"** (abajo a la derecha)
- Escribe tu respuesta en el textarea
- Marca **"Enviar notificación al cliente"** si quieres que le llegue un email
- Click en **"Actualizar"**

---

## 🎨 Estados Disponibles

Los estados se muestran con colores en la lista:

| Estado | Color | Significado |
|--------|-------|-------------|
| 🟡 **Pendiente** | Naranja | Solicitud recién recibida, sin revisar |
| 🔵 **En Revisión** | Azul | Solicitud siendo evaluada por el equipo |
| 🟢 **Aprobada** | Verde | Garantía/devolución aprobada |
| 🔴 **Rechazada** | Rojo | Solicitud rechazada |
| ✅ **Completada** | Verde oscuro | Proceso finalizado exitosamente |
| ⚫ **Cancelada** | Gris | Solicitud cancelada |

---

## 📊 Columnas en la Lista

La lista de solicitudes muestra:

1. **Consecutivo** - Número único de la solicitud (ej: GAR-00001)
2. **Cliente** - Nombre del cliente (título del post)
3. **Tipo** - Garantía o Devolución
4. **Producto** - Referencia y nombre del producto
5. **Estado** - Estado actual con color
6. **Fecha** - Fecha de creación

---

## 🔍 Filtrar Solicitudes

En la parte superior de la lista hay filtros:

### Filtro por Tipo:
- Todas
- Garantía
- Devolución

### Filtro por Estado:
- Todos
- Pendiente
- En Revisión
- Aprobada
- Rechazada
- Completada
- Cancelada

**Uso:**
1. Selecciona el filtro deseado
2. Click en **"Filtrar"**

---

## 📧 Enviar Respuesta al Cliente

Cuando editas una solicitud:

1. Baja hasta **"Respuesta del Administrador"**
2. Escribe tu mensaje
3. **Marca** el checkbox "Enviar notificación al cliente"
4. Click en **"Actualizar"**

El cliente recibirá un email con:
- Tu respuesta
- Número de consecutivo
- Estado actual de la solicitud
- Enlace para ver más detalles (si aplica)

---

## 📋 Información Disponible en Cada Solicitud

Cuando abres una solicitud, verás:

### Detalles de la Solicitud:
- Consecutivo
- Tipo (Garantía/Devolución)
- Estado
- Fecha de solicitud

### Información del Cliente:
- Nombre completo
- Email
- Teléfono
- Número de identificación
- Dirección
- Ciudad

### Información del Producto:
- Referencia
- Nombre
- Fecha de compra
- Número de factura

### Archivos Adjuntos:
- Fotos del producto
- Copia de factura
- Otros documentos

### Motivo de la Solicitud:
- Descripción detallada del problema

---

## 🔔 Notificaciones Automáticas

El sistema envía emails automáticamente:

### Al Cliente:
- ✅ Cuando crea una solicitud (confirmación)
- ✅ Cuando el admin responde (si marcas el checkbox)
- ✅ Cuando cambia el estado (opcional)

### Al Administrador:
- ✅ Cuando se crea una nueva solicitud

---

## 🛠️ Acciones Rápidas

### Desde la Lista:

**Pasa el mouse sobre una solicitud:**
- **Editar** - Abrir edición completa
- **Edición rápida** - Cambiar estado rápidamente
- **Papelera** - Eliminar (se puede recuperar)
- **Ver** - Ver en el frontend (si está público)

### Acciones en Lote:

1. Marca los checkboxes de varias solicitudes
2. Selecciona una acción en el dropdown "Acciones en lote"
3. Click en **"Aplicar"**

Acciones disponibles:
- Mover a la papelera
- Editar (cambiar estado de varias a la vez)

---

## 📈 Dashboard Widget

En el **Dashboard principal** de WordPress verás un widget con:

- Total de solicitudes
- Pendientes
- En revisión
- Aprobadas
- Este mes
- Solicitudes recientes (últimas 5)

---

## 🔍 Buscar Solicitudes

Usa la **barra de búsqueda** en la parte superior para buscar por:
- Nombre del cliente
- Email
- Consecutivo
- Referencia del producto
- Contenido de la solicitud

---

## ⚙️ Consejos y Mejores Prácticas

### 1. Responde Rápido
- Cambia el estado a "En Revisión" cuando empieces a evaluar
- Responde en menos de 24 horas

### 2. Usa los Estados Correctamente
- **Pendiente** → Recién llegó, no la has visto
- **En Revisión** → La estás evaluando
- **Aprobada/Rechazada** → Ya tomaste una decisión
- **Completada** → Todo el proceso terminó

### 3. Documenta Todo
- Usa el campo "Respuesta del Administrador" para dejar notas
- Aunque no envíes email, deja registro de lo que hiciste

### 4. Archiva las Completadas
- Usa el filtro para ver solo pendientes/en revisión
- Las completadas quedan como historial

### 5. Revisa los Archivos Adjuntos
- Siempre revisa las fotos antes de aprobar/rechazar
- Verifica que la factura sea legible

---

## 🆘 Problemas Comunes

### No puedo cambiar el estado
**Solución:** Asegúrate de hacer click en "Actualizar" después de seleccionar el nuevo estado.

### El email no se envía
**Solución:** 
1. Verifica que marcaste el checkbox "Enviar notificación"
2. Revisa la configuración de email de WordPress
3. Considera instalar un plugin SMTP

### No veo el menú "Garantías y Devoluciones"
**Solución:**
1. Ve a Ajustes > Enlaces permanentes
2. Click en "Guardar cambios"
3. Refresca la página del admin

### Las solicitudes no se guardan
**Solución:**
1. Verifica que WP_DEBUG esté activado
2. Revisa wp-content/debug.log
3. Busca errores que digan "GP Warranty:"

---

## 📞 Flujo de Trabajo Recomendado

```
1. Cliente envía solicitud
   ↓
2. Admin recibe email de notificación
   ↓
3. Admin revisa solicitud → Cambia estado a "En Revisión"
   ↓
4. Admin evalúa (revisa fotos, factura, etc.)
   ↓
5. Admin toma decisión:
   - Aprobar → Estado: "Aprobada" + Respuesta con instrucciones
   - Rechazar → Estado: "Rechazada" + Respuesta con motivo
   ↓
6. Cliente recibe email con la decisión
   ↓
7. Se procesa la garantía/devolución
   ↓
8. Admin cambia estado a "Completada"
```

---

## 🎯 Atajos de Teclado (WordPress)

Cuando estás editando una solicitud:

- **Ctrl + S** (Cmd + S en Mac) - Guardar/Actualizar
- **Ctrl + Alt + P** - Publicar
- **Ctrl + Alt + Z** - Deshacer

---

## 📊 Reportes y Estadísticas

Para ver estadísticas:

1. Ve a **Garantías y Devoluciones**
2. Usa los filtros para ver por estado o tipo
3. El contador arriba muestra el total

**Ejemplo:**
- "Todas (45)" - Total de solicitudes
- Filtra por "Pendiente" para ver cuántas faltan por revisar

---

**Última actualización:** 2025-01-27
**Versión del sistema:** 1.0.2
