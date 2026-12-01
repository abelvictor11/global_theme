# 🚀 Instrucciones de Instalación
## Sistema de Garantías y Devoluciones - Global Pacific S.A.S.

---

## ✅ Estado: INSTALADO Y LISTO

El sistema ya está **completamente instalado** en tu tema de WordPress. Solo necesitas **activarlo** siguiendo estos pasos.

---

## 📋 Checklist de Activación (10 minutos)

### ✅ Paso 1: Verificar la Instalación (2 minutos)

1. Accede al admin de WordPress
2. En el menú lateral, busca: **"Garantías y Devoluciones"**
3. Click en **"Verificación del Sistema"**
4. Verifica que todos los componentes tengan ✓ verde

**Si ves algún ✗ rojo:** Contacta al equipo de desarrollo

---

### ✅ Paso 2: Crear Página de Garantías (2 minutos)

1. Ir a: **Páginas > Añadir nueva**

2. **Configurar la página:**
   - **Título:** `Garantías`
   - **URL sugerida:** `/garantias/`
   - **Plantilla:** Seleccionar **"Garantías"** (en el panel derecho, bajo "Atributos de página")

3. **Contenido (opcional):** Puedes agregar texto introductorio, por ejemplo:

```
Bienvenido al sistema de garantías de Global Pacific S.A.S.

En Global Pacific respaldamos la calidad de nuestros productos. Si tu producto presenta algún defecto de fabricación dentro del período de garantía, completa el siguiente formulario y nuestro equipo te contactará en un plazo máximo de 48 horas hábiles.

Para solicitar una garantía necesitarás:
• Información de contacto completa
• Referencia del producto
• Fecha de compra
• Descripción del problema
• Fotos del producto (opcional)
• Copia de factura (opcional)
```

4. Click en **"Publicar"**

5. **Copiar la URL** de la página (la necesitarás para el menú)

---

### ✅ Paso 3: Crear Página de Devoluciones (2 minutos)

1. Ir a: **Páginas > Añadir nueva**

2. **Configurar la página:**
   - **Título:** `Devoluciones`
   - **URL sugerida:** `/devoluciones/`
   - **Plantilla:** Seleccionar **"Devoluciones"** (en el panel derecho)

3. **Contenido (opcional):**

```
Política de Devoluciones - Global Pacific S.A.S.

Si no estás completamente satisfecho con tu compra, puedes solicitar una devolución dentro de los primeros 30 días desde la fecha de compra.

Requisitos para devoluciones:
• El producto debe estar en su empaque original
• No debe tener señales de uso
• Incluir todos los accesorios
• Presentar factura de compra

Completa el siguiente formulario y te indicaremos los pasos a seguir.
```

4. Click en **"Publicar"**

5. **Copiar la URL** de la página

---

### ✅ Paso 4: Agregar al Menú Principal (2 minutos)

1. Ir a: **Apariencia > Menús**

2. Seleccionar tu **menú principal** (generalmente "Primary" o "Principal")

3. En la columna izquierda, buscar **"Páginas"**

4. Marcar las casillas:
   - ☑️ Garantías
   - ☑️ Devoluciones

5. Click en **"Añadir al menú"**

6. **Organizar el menú:**
   - Arrastra las páginas a la posición deseada
   - Sugerencia: Colocarlas en la sección de "Servicio al Cliente" o "Soporte"

7. Click en **"Guardar menú"**

---

### ✅ Paso 5: Verificar Configuración de Email (1 minuto)

1. Ir a la configuración de opciones del tema

2. Buscar el campo **"Email del Administrador"**

3. Verificar que contenga un email válido

4. Este email recibirá las notificaciones de nuevas solicitudes

**Nota:** Si no encuentras este campo, el sistema usará el email configurado en **Ajustes > Generales > Correo electrónico de la administración**

---

### ✅ Paso 6: Probar el Sistema (3 minutos)

#### Prueba desde el Frontend:

1. **Abrir en una ventana de incógnito** (para simular un cliente)

2. Navegar a: `tudominio.com/garantias/`

3. **Completar el formulario:**
   - Nombre: Tu nombre
   - Email: Tu email personal
   - Teléfono: Cualquier número
   - Identificación: 123456789
   - Dirección: Dirección de prueba
   - Ciudad: Medellín

4. **Buscar un producto:**
   - Escribir el nombre o referencia de un producto real
   - Seleccionarlo de la lista

5. **Completar detalles:**
   - Fecha de compra: Cualquier fecha
   - Motivo: "Prueba del sistema"

6. **Enviar el formulario**

7. **Verificar:**
   - ✅ Aparece mensaje de éxito con consecutivo
   - ✅ Recibes email de confirmación en tu bandeja
   - ✅ Recibes email de notificación al admin

#### Prueba desde el Backend:

1. Ir a: **Garantías y Devoluciones > Todas las Solicitudes**

2. Deberías ver la solicitud de prueba

3. **Click en la solicitud** para abrirla

4. **Verificar que se muestre:**
   - ✅ Consecutivo
   - ✅ Información del cliente
   - ✅ Información del producto
   - ✅ Todos los campos completos

5. **Cambiar el estado** a "En Revisión"

6. **Escribir una respuesta** en el campo correspondiente

7. **Marcar:** ☑️ "Enviar notificación al cliente"

8. Click en **"Actualizar"**

9. **Verificar:** Recibes email con la respuesta

---

## 🎉 ¡Sistema Activado!

Si completaste todos los pasos y las pruebas funcionaron correctamente, el sistema está **100% operativo**.

---

## 📱 URLs Importantes

### Frontend (Para Clientes)
```
Garantías:    https://tudominio.com/garantias/
Devoluciones: https://tudominio.com/devoluciones/
```

### Backend (Para Administradores)
```
Dashboard:              /wp-admin/
Lista de Solicitudes:   /wp-admin/edit.php?post_type=gp_warranty_return
Verificación Sistema:   /wp-admin/edit.php?post_type=gp_warranty_return&page=gp-system-check
Tipos de Solicitud:     /wp-admin/edit-tags.php?taxonomy=gp_request_type&post_type=gp_warranty_return
Estados:                /wp-admin/edit-tags.php?taxonomy=gp_request_status&post_type=gp_warranty_return
```

---

## 🔧 Configuración Opcional

### Cloudflare CDN (Para archivos más rápidos)

Si deseas usar Cloudflare para almacenar y entregar archivos:

1. **Crear cuenta en Cloudflare**
   - Ir a: https://cloudflare.com
   - Registrarse

2. **Configurar R2 Storage**
   - En Cloudflare Dashboard > R2
   - Crear un bucket
   - Obtener credenciales

3. **Configurar en WordPress**
   - Ir a configuración del tema
   - Buscar "Cloudflare CDN"
   - Completar:
     - ☑️ Habilitar Cloudflare
     - Account ID
     - API Token
     - Bucket Name
     - Public URL

4. **Guardar cambios**

**Nota:** Esto es completamente opcional. Si no lo configuras, los archivos se guardan localmente en WordPress (funciona perfectamente).

---

## 📊 Uso Diario

### Para Revisar Solicitudes Nuevas:

1. Ir a: **Garantías y Devoluciones**
2. Verás el número de pendientes en el menú
3. También en el Dashboard principal hay un widget con estadísticas

### Para Responder a un Cliente:

1. Abrir la solicitud
2. Cambiar estado (si es necesario)
3. Escribir respuesta
4. ☑️ Marcar "Enviar notificación"
5. Actualizar

### Para Exportar Datos:

1. Ir a lista de solicitudes
2. Click en **"Exportar a CSV"**
3. Se descarga un archivo Excel

---

## 🆘 Solución de Problemas

### No recibo emails

**Causa:** Configuración de email del servidor

**Solución:**
1. Instalar plugin: **"WP Mail SMTP"**
2. Configurar con Gmail, SendGrid, o tu proveedor SMTP
3. Probar envío de email

### Los clientes no pueden subir archivos

**Causa:** Límites de PHP muy bajos

**Solución:**
1. Contactar a tu proveedor de hosting
2. Solicitar aumentar:
   - `upload_max_filesize = 10M`
   - `post_max_size = 10M`
   - `max_execution_time = 300`

### No aparecen productos en la búsqueda

**Causa:** No hay productos publicados o sin SKU

**Solución:**
1. Verificar que haya productos publicados en WooCommerce
2. Asignar SKU a los productos
3. Limpiar caché si usas plugin de caché

### El formulario no se envía

**Causa:** Conflicto con otro plugin

**Solución:**
1. Desactivar plugins uno por uno
2. Probar después de cada desactivación
3. Identificar el plugin conflictivo
4. Contactar al equipo de desarrollo

---

## 📚 Documentación Completa

Para más información detallada, consulta:

1. **📖 README Completo**
   - Archivo: `GARANTIAS-DEVOLUCIONES-README.md`
   - Documentación técnica completa

2. **🚀 Guía Rápida**
   - Archivo: `GUIA-RAPIDA-GARANTIAS.md`
   - Uso diario del sistema

3. **📋 Resumen de Implementación**
   - Archivo: `RESUMEN-IMPLEMENTACION.md`
   - Detalles técnicos de la implementación

---

## 📞 Soporte

Si necesitas ayuda adicional:

1. **Verificación del Sistema:**
   - Ir a: Garantías y Devoluciones > Verificación del Sistema
   - Revisar qué componente tiene error

2. **Logs de Error:**
   - Revisar: `/wp-content/debug.log` (si está habilitado)

3. **Contacto:**
   - Equipo de desarrollo

---

## ✅ Checklist Final

Marca cada item cuando lo completes:

- [ ] ✅ Sistema verificado (todos los componentes en verde)
- [ ] ✅ Página de Garantías creada y publicada
- [ ] ✅ Página de Devoluciones creada y publicada
- [ ] ✅ Páginas agregadas al menú principal
- [ ] ✅ Email del administrador configurado
- [ ] ✅ Prueba de garantía enviada exitosamente
- [ ] ✅ Email de confirmación recibido
- [ ] ✅ Solicitud visible en el admin
- [ ] ✅ Respuesta de prueba enviada
- [ ] ✅ Email de respuesta recibido
- [ ] ✅ Cloudflare configurado (opcional)

---

## 🎓 Capacitación del Equipo

**Recomendación:** Capacitar a tu equipo sobre:

1. Cómo revisar solicitudes nuevas
2. Cómo cambiar estados
3. Cómo responder a clientes
4. Cómo exportar reportes
5. Qué hacer en caso de problemas

**Tiempo estimado:** 15-20 minutos por persona

---

**¡Felicitaciones! El sistema está listo para producción.**

---

**Versión:** 1.0.0  
**Fecha de Instalación:** Octubre 2025  
**Desarrollado para:** Global Pacific S.A.S.
