# ☁️ Guía de Configuración de Cloudflare CDN
## Sistema de Garantías y Devoluciones - Global Pacific S.A.S.

---

## 📋 ¿Qué es Cloudflare CDN?

Cloudflare CDN permite almacenar y entregar los archivos adjuntos (fotos, facturas, documentos) de las solicitudes de garantías y devoluciones de forma más rápida y eficiente.

### Beneficios:
- 🚀 **Velocidad:** Entrega ultra-rápida desde servidores globales
- 💾 **Almacenamiento:** Libera espacio en tu servidor
- 🔒 **Seguridad:** Protección adicional de Cloudflare
- 📈 **Escalabilidad:** Soporta cualquier volumen de archivos
- 💰 **Costo:** Plan gratuito disponible con 10GB de almacenamiento

---

## ⚠️ Importante

**La configuración de Cloudflare es OPCIONAL.** Si no la configuras, los archivos se guardarán normalmente en tu servidor de WordPress y el sistema funcionará perfectamente.

---

## 🚀 Paso 1: Crear Cuenta en Cloudflare (5 minutos)

### 1.1 Registrarse

1. Ir a: **https://cloudflare.com**
2. Click en **"Sign Up"** (Registrarse)
3. Completar:
   - Email
   - Contraseña
4. Verificar email
5. Iniciar sesión

### 1.2 Plan Gratuito

- Cloudflare ofrece un plan gratuito que incluye:
  - ✅ 10GB de almacenamiento R2
  - ✅ 100,000 imágenes en Cloudflare Images (opcional)
  - ✅ Ancho de banda ilimitado

---

## 📦 Paso 2: Configurar Cloudflare R2 (10 minutos)

R2 es el servicio de almacenamiento de objetos de Cloudflare (similar a Amazon S3).

### 2.1 Activar R2

1. En el dashboard de Cloudflare, ir al menú lateral
2. Click en **"R2"**
3. Si es la primera vez, click en **"Get Started"** o **"Comenzar"**
4. Aceptar los términos de servicio

### 2.2 Crear un Bucket

1. Click en **"Create bucket"** (Crear bucket)
2. **Nombre del bucket:** `global-pacific-garantias` (o el nombre que prefieras)
   - Solo letras minúsculas, números y guiones
   - Debe ser único
3. **Región:** Seleccionar la más cercana a tu ubicación
   - Recomendado: `WNAM` (Western North America) para América
4. Click en **"Create bucket"**

### 2.3 Configurar Acceso Público

1. Click en el bucket que acabas de crear
2. Ir a la pestaña **"Settings"** (Configuración)
3. En la sección **"Public access"**:
   - Click en **"Allow Access"** o **"Permitir acceso"**
   - Confirmar
4. **Copiar la URL pública** que aparece (algo como: `https://pub-xxxxxxxxxxxxx.r2.dev`)
   - ⚠️ **IMPORTANTE:** Guarda esta URL, la necesitarás después

### 2.4 Obtener Credenciales de API

1. En el menú lateral, ir a **"R2"**
2. Click en **"Manage R2 API Tokens"** (Gestionar tokens de API)
3. Click en **"Create API Token"** (Crear token de API)
4. Configurar el token:
   - **Token name:** `WordPress Garantias`
   - **Permissions:** Seleccionar **"Object Read & Write"**
   - **TTL:** Dejar en blanco (sin expiración)
   - **Bucket:** Seleccionar el bucket que creaste
5. Click en **"Create API Token"**
6. **⚠️ IMPORTANTE:** Copiar y guardar:
   - **Access Key ID** (Account ID)
   - **Secret Access Key** (API Token)
   - **Endpoint URL**
   
   ⚠️ **Solo se muestran una vez. Guárdalos en un lugar seguro.**

---

## 🔑 Paso 3: Obtener Account ID (2 minutos)

### 3.1 Ubicar Account ID

1. En el dashboard de Cloudflare
2. En el menú lateral, click en tu nombre de usuario (arriba a la derecha)
3. O ir directamente a la página de **R2**
4. En el lado derecho verás: **"Account ID"**
5. Click en el icono de copiar
6. **Guardar este ID**

---

## ⚙️ Paso 4: Configurar en WordPress (3 minutos)

### 4.1 Acceder a la Configuración

**Opción A: Si tu tema tiene página de configuración**
1. En WordPress admin, ir a: **Apariencia > Opciones del Tema** (o similar)
2. Buscar la sección: **"Configuración de Cloudflare CDN"**

**Opción B: Si no encuentras la sección**
Necesitarás agregar los campos manualmente (ver sección de Troubleshooting al final)

### 4.2 Completar los Campos

En la sección de Cloudflare CDN, completar:

1. **☑️ Habilitar Cloudflare**
   - Marcar la casilla

2. **Account ID**
   - Pegar el Account ID que copiaste en el Paso 3
   - Ejemplo: `a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6`

3. **API Token**
   - Pegar el Secret Access Key que copiaste en el Paso 2.4
   - Ejemplo: `abcdef1234567890abcdef1234567890`

4. **Bucket Name (R2)**
   - Escribir el nombre del bucket que creaste
   - Ejemplo: `global-pacific-garantias`

5. **Public URL**
   - Pegar la URL pública del bucket que copiaste en el Paso 2.3
   - Ejemplo: `https://pub-xxxxxxxxxxxxx.r2.dev`

### 4.3 Guardar Configuración

1. Scroll hasta abajo
2. Click en **"Guardar cambios"** o **"Save Changes"**
3. Verificar que aparezca mensaje de confirmación

---

## ✅ Paso 5: Probar la Configuración (5 minutos)

### 5.1 Enviar Solicitud de Prueba

1. Ir a la página de Garantías en el frontend
2. Completar el formulario
3. **Adjuntar un archivo de prueba** (foto o PDF)
4. Enviar la solicitud

### 5.2 Verificar en WordPress

1. Ir a: **Garantías y Devoluciones > Todas las Solicitudes**
2. Abrir la solicitud de prueba
3. En la sección de **"Archivos Adjuntos"**:
   - Deberías ver el archivo
   - Click en el enlace del archivo
   - Debería abrir desde Cloudflare (URL comenzará con `https://pub-...`)

### 5.3 Verificar en Cloudflare

1. Ir al dashboard de Cloudflare
2. Ir a **R2 > Tu bucket**
3. Deberías ver el archivo subido
4. El nombre del archivo tendrá un ID único al inicio

### 5.4 ¿Funcionó?

**✅ SI:** Los archivos se están guardando en Cloudflare correctamente

**❌ NO:** Ver sección de Troubleshooting abajo

---

## 🔍 Verificar que Cloudflare está Activo

### Método 1: Inspeccionar URL del Archivo

1. Abrir una solicitud en el admin
2. Click derecho en un archivo adjunto
3. Seleccionar "Copiar dirección del enlace"
4. Pegar en un editor de texto
5. **Si comienza con `https://pub-...`** → Cloudflare está activo ✅
6. **Si comienza con tu dominio** → Está usando almacenamiento local ⚠️

### Método 2: Ver en el Dashboard de R2

1. Ir a Cloudflare Dashboard
2. R2 > Tu bucket
3. Deberías ver los archivos listados
4. Si hay archivos → Cloudflare está activo ✅

---

## 📊 Monitorear Uso de Cloudflare

### Ver Estadísticas

1. En Cloudflare Dashboard
2. Ir a **R2**
3. Click en tu bucket
4. Ver:
   - **Storage:** Espacio usado
   - **Requests:** Número de peticiones
   - **Bandwidth:** Ancho de banda usado

### Límites del Plan Gratuito

- **Almacenamiento:** 10 GB/mes
- **Operaciones Clase A:** 1 millón/mes (escritura)
- **Operaciones Clase B:** 10 millones/mes (lectura)

**Nota:** Para un negocio típico, estos límites son más que suficientes.

---

## 🔧 Troubleshooting

### Problema 1: No encuentro la sección de Cloudflare en WordPress

**Solución:** Los campos se agregan automáticamente si tu tema tiene una página de configuración. Si no aparecen:

1. Verificar que el archivo `warranty-returns-cloudflare.php` esté en `/inc/`
2. Verificar que esté incluido en `functions.php`
3. Limpiar caché de WordPress
4. Recargar la página de configuración

### Problema 2: Los archivos no se suben a Cloudflare

**Causas posibles:**

1. **Credenciales incorrectas**
   - Verificar Account ID
   - Verificar API Token
   - Verificar Bucket Name

2. **Bucket no público**
   - Ir a Cloudflare > R2 > Tu bucket > Settings
   - Verificar que "Public access" esté habilitado

3. **URL pública incorrecta**
   - Debe ser la URL del bucket, no del dashboard
   - Formato: `https://pub-xxxxx.r2.dev`

4. **Permisos del API Token**
   - El token debe tener permisos de "Object Read & Write"
   - Recrear el token si es necesario

### Problema 3: Error "cURL not available"

**Solución:**
- Tu servidor necesita tener cURL habilitado
- Contactar a tu proveedor de hosting para habilitarlo

### Problema 4: Los archivos se suben pero no se ven

**Solución:**
1. Verificar que la URL pública del bucket sea correcta
2. Verificar que el bucket tenga acceso público habilitado
3. Probar abrir la URL directamente en el navegador

### Problema 5: "Bucket not found"

**Solución:**
- Verificar que el nombre del bucket esté escrito correctamente
- El nombre es case-sensitive (distingue mayúsculas/minúsculas)
- No incluir espacios ni caracteres especiales

---

## 🔐 Seguridad

### Mejores Prácticas

1. **API Token:**
   - Nunca compartir el API Token
   - Crear un token específico para WordPress
   - Dar solo los permisos necesarios

2. **Bucket:**
   - Usar un bucket dedicado solo para garantías
   - No mezclar con otros archivos

3. **Backup:**
   - Los archivos también se guardan en WordPress como respaldo
   - Puedes eliminarlos localmente si quieres ahorrar espacio

---

## 💰 Costos

### Plan Gratuito (Suficiente para mayoría de negocios)

- **Almacenamiento:** 10 GB/mes - GRATIS
- **Operaciones:** Millones de operaciones - GRATIS
- **Ancho de banda:** Ilimitado - GRATIS

### Si excedes el plan gratuito

- **Almacenamiento adicional:** $0.015 por GB/mes
- **Operaciones Clase A:** $4.50 por millón
- **Operaciones Clase B:** $0.36 por millón

**Ejemplo:** 
- 1,000 solicitudes/mes con 3 archivos cada una = 3,000 archivos
- Promedio 2MB por archivo = 6GB de almacenamiento
- **Costo:** $0 (dentro del plan gratuito)

---

## 🎯 Resumen de Configuración

### Información que Necesitas:

| Campo | Dónde Obtenerlo | Ejemplo |
|-------|----------------|---------|
| **Account ID** | Cloudflare Dashboard > R2 | `a1b2c3d4e5f6...` |
| **API Token** | R2 > Manage API Tokens > Create | `abcdef123456...` |
| **Bucket Name** | R2 > Create Bucket | `global-pacific-garantias` |
| **Public URL** | R2 > Tu Bucket > Settings | `https://pub-xxxxx.r2.dev` |

### Dónde Configurar en WordPress:

```
WordPress Admin
└── Apariencia (o Configuración del Tema)
    └── Opciones del Tema
        └── Configuración de Cloudflare CDN
            ├── ☑️ Habilitar Cloudflare
            ├── Account ID: [pegar aquí]
            ├── API Token: [pegar aquí]
            ├── Bucket Name: [pegar aquí]
            └── Public URL: [pegar aquí]
```

---

## 📝 Checklist de Configuración

Marca cada paso cuando lo completes:

- [ ] ✅ Crear cuenta en Cloudflare
- [ ] ✅ Activar R2
- [ ] ✅ Crear bucket
- [ ] ✅ Habilitar acceso público del bucket
- [ ] ✅ Copiar URL pública del bucket
- [ ] ✅ Crear API Token
- [ ] ✅ Copiar Account ID
- [ ] ✅ Copiar API Token (Secret Key)
- [ ] ✅ Configurar en WordPress
- [ ] ✅ Guardar cambios
- [ ] ✅ Enviar solicitud de prueba con archivo
- [ ] ✅ Verificar que el archivo se subió a Cloudflare
- [ ] ✅ Verificar que el archivo se puede descargar

---

## 🔄 Desactivar Cloudflare

Si en algún momento quieres dejar de usar Cloudflare:

1. Ir a la configuración en WordPress
2. **Desmarcar:** ☐ Habilitar Cloudflare
3. Guardar cambios
4. Los nuevos archivos se guardarán localmente
5. Los archivos antiguos en Cloudflare seguirán funcionando

---

## 📞 Soporte

### Documentación Oficial de Cloudflare

- **R2 Documentation:** https://developers.cloudflare.com/r2/
- **API Reference:** https://developers.cloudflare.com/r2/api/
- **Community Forum:** https://community.cloudflare.com/

### Soporte de Cloudflare

- **Email:** support@cloudflare.com
- **Chat:** Disponible en el dashboard (plan Pro+)

---

## 🎓 Preguntas Frecuentes

### ¿Es necesario configurar Cloudflare?

**No.** Es completamente opcional. Sin Cloudflare, los archivos se guardan en tu servidor de WordPress y funcionan perfectamente.

### ¿Cuánto cuesta?

El plan gratuito es suficiente para la mayoría de negocios. Solo pagarías si subes más de 10GB de archivos por mes.

### ¿Qué pasa si se acaba el espacio gratuito?

Cloudflare te notificará. Puedes actualizar al plan de pago o desactivar Cloudflare y usar almacenamiento local.

### ¿Los archivos antiguos se migran a Cloudflare?

No. Solo los archivos nuevos (después de configurar) se suben a Cloudflare. Los archivos antiguos permanecen en WordPress.

### ¿Puedo usar solo para imágenes?

Sí. El sistema detecta automáticamente si es una imagen y usa Cloudflare Images (si está configurado) o R2 para otros archivos.

### ¿Se guardan copias locales?

Sí. Por defecto, los archivos se guardan tanto en Cloudflare como en WordPress Media Library como respaldo.

### ¿Puedo eliminar los archivos locales?

Sí, pero no es recomendado. Si eliminas los archivos locales y luego desactivas Cloudflare, perderás acceso a esos archivos.

---

## ✨ Beneficios de Usar Cloudflare

### Para tu Negocio:
- ⚡ Clientes descargan archivos más rápido
- 💾 Liberas espacio en tu servidor
- 📈 Soporta crecimiento sin problemas
- 💰 Plan gratuito generoso

### Para tus Clientes:
- 🚀 Carga rápida de archivos adjuntos
- 🌍 Velocidad consistente desde cualquier ubicación
- 🔒 Archivos seguros y protegidos

---

**¡Listo! Con esta guía puedes configurar Cloudflare CDN en 20 minutos.**

Si tienes algún problema, consulta la sección de Troubleshooting o contacta al equipo de soporte.
