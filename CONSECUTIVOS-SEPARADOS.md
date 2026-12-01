# ✅ Consecutivos Separados - Garantías y Devoluciones

## 🎯 Cambio Implementado

Ahora el sistema genera **consecutivos independientes** para garantías y devoluciones.

---

## 📋 Formato de Consecutivos

### Antes (Todos iguales):
```
GP-20250127-0001
GP-20250127-0002
GP-20250127-0003
```

### Ahora (Separados):

#### Garantías:
```
GAR-20250127-0001
GAR-20250127-0002
GAR-20250127-0003
```

#### Devoluciones:
```
DEV-20250127-0001
DEV-20250127-0002
DEV-20250127-0003
```

---

## 🔧 Estructura del Consecutivo

```
[PREFIJO]-[FECHA]-[NÚMERO]
```

| Parte | Descripción | Ejemplo |
|-------|-------------|---------|
| **PREFIJO** | GAR (Garantía) o DEV (Devolución) | `GAR` o `DEV` |
| **FECHA** | Formato YYYYMMDD | `20250127` |
| **NÚMERO** | Consecutivo de 4 dígitos | `0001` |

---

## 💾 Almacenamiento en Base de Datos

El sistema usa **2 opciones diferentes** en WordPress:

| Tipo | Opción en BD | Ejemplo |
|------|--------------|---------|
| **Garantías** | `gp_warranty_consecutive` | Valor: 15 |
| **Devoluciones** | `gp_return_consecutive` | Valor: 8 |

Esto significa que:
- Las garantías tienen su propio contador independiente
- Las devoluciones tienen su propio contador independiente
- Ambos empiezan desde 1 y aumentan por separado

---

## 📊 Ejemplos de Uso

### Escenario 1: Solo Garantías
```
1. Cliente envía garantía    → GAR-20250127-0001
2. Cliente envía garantía    → GAR-20250127-0002
3. Cliente envía garantía    → GAR-20250127-0003
```

### Escenario 2: Solo Devoluciones
```
1. Cliente envía devolución  → DEV-20250127-0001
2. Cliente envía devolución  → DEV-20250127-0002
3. Cliente envía devolución  → DEV-20250127-0003
```

### Escenario 3: Mixto
```
1. Cliente envía garantía    → GAR-20250127-0001
2. Cliente envía devolución  → DEV-20250127-0001
3. Cliente envía garantía    → GAR-20250127-0002
4. Cliente envía devolución  → DEV-20250127-0002
5. Cliente envía garantía    → GAR-20250127-0003
```

---

## 🔍 Cómo Funciona Técnicamente

### Función Actualizada:

```php
function gp_generate_consecutive_number($type = 'garantia') {
    // Determinar el prefijo y la opción según el tipo
    if ($type === 'devolucion') {
        $prefix = 'DEV';
        $option_name = 'gp_return_consecutive';
    } else {
        $prefix = 'GAR';
        $option_name = 'gp_warranty_consecutive';
    }
    
    // Obtener el consecutivo actual para este tipo
    $current = get_option($option_name, 0);
    $next = intval($current) + 1;
    update_option($option_name, $next);
    
    // Formato: GAR-YYYYMMDD-XXXX o DEV-YYYYMMDD-XXXX
    $consecutive = $prefix . '-' . date('Ymd') . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    
    return $consecutive;
}
```

### Llamadas en el Código:

**Formulario de Garantías:**
```php
$consecutive = gp_generate_consecutive_number('garantia');
// Resultado: GAR-20250127-0001
```

**Formulario de Devoluciones:**
```php
$consecutive = gp_generate_consecutive_number('devolucion');
// Resultado: DEV-20250127-0001
```

---

## 📁 Archivos Modificados

### 1. `inc/warranty-returns.php`
- **Línea 195-214:** Función `gp_generate_consecutive_number()` actualizada
- Ahora acepta parámetro `$type`
- Genera prefijos diferentes según el tipo

### 2. `inc/warranty-returns-forms.php`
- **Línea 50:** Garantías usan `gp_generate_consecutive_number('garantia')`
- **Línea 176:** Devoluciones usan `gp_generate_consecutive_number('devolucion')`

### 3. `inc/warranty-returns-debug.php`
- **Línea 53:** Panel de debug usa tipo 'garantia'

---

## 🎨 Visualización en el Admin

### Lista de Solicitudes:

```
┌─────────────────────┬──────────────┬──────────┐
│ Consecutivo         │ Cliente      │ Tipo     │
├─────────────────────┼──────────────┼──────────┤
│ GAR-20250127-0001   │ Juan Pérez   │ Garantía │
│ DEV-20250127-0001   │ María López  │ Devoluc. │
│ GAR-20250127-0002   │ Pedro Gómez  │ Garantía │
│ DEV-20250127-0002   │ Ana Torres   │ Devoluc. │
│ GAR-20250127-0003   │ Luis Ramírez │ Garantía │
└─────────────────────┴──────────────┴──────────┘
```

---

## 📧 En los Emails

### Email de Garantía:
```
Asunto: Solicitud de Garantía Recibida - GAR-20250127-0001

Estimado cliente,

Hemos recibido su solicitud de garantía.

Número de consecutivo: GAR-20250127-0001
Tipo: Garantía
...
```

### Email de Devolución:
```
Asunto: Solicitud de Devolución Recibida - DEV-20250127-0001

Estimado cliente,

Hemos recibido su solicitud de devolución.

Número de consecutivo: DEV-20250127-0001
Tipo: Devolución
...
```

---

## 🔄 Migración de Datos Existentes

### ⚠️ Importante:

Las solicitudes **existentes** que tienen el formato antiguo (`GP-...`) **NO se cambiarán automáticamente**.

- Las solicitudes viejas mantendrán su consecutivo `GP-...`
- Las nuevas solicitudes usarán `GAR-...` o `DEV-...`
- Ambos formatos convivirán sin problemas

### Si Quieres Actualizar las Existentes:

Puedes ejecutar este script una sola vez (crear archivo temporal):

```php
<?php
// actualizar-consecutivos.php
require_once('wp-load.php');

if (!current_user_can('manage_options')) {
    die('Solo administradores');
}

$requests = get_posts(array(
    'post_type' => 'gp_warranty_return',
    'posts_per_page' => -1,
    'post_status' => 'any'
));

foreach ($requests as $request) {
    $old_consecutive = get_post_meta($request->ID, '_gp_consecutive', true);
    
    // Solo actualizar si tiene formato antiguo GP-
    if (strpos($old_consecutive, 'GP-') === 0) {
        $terms = wp_get_post_terms($request->ID, 'gp_request_type');
        
        if (!empty($terms)) {
            $type = $terms[0]->slug;
            $new_prefix = ($type === 'devolucion') ? 'DEV' : 'GAR';
            $new_consecutive = str_replace('GP-', $new_prefix . '-', $old_consecutive);
            
            update_post_meta($request->ID, '_gp_consecutive', $new_consecutive);
            echo "Actualizado: $old_consecutive → $new_consecutive<br>";
        }
    }
}

echo "<br>✅ Actualización completada";
```

**Nota:** Esto es opcional. No es necesario para que el sistema funcione.

---

## 📊 Estadísticas y Reportes

Ahora puedes generar reportes separados:

### Total de Garantías:
```sql
SELECT COUNT(*) FROM wp_postmeta 
WHERE meta_key = '_gp_consecutive' 
AND meta_value LIKE 'GAR-%'
```

### Total de Devoluciones:
```sql
SELECT COUNT(*) FROM wp_postmeta 
WHERE meta_key = '_gp_consecutive' 
AND meta_value LIKE 'DEV-%'
```

---

## 🧪 Cómo Probar

### 1. Prueba de Garantía:
1. Ve a la página de garantías
2. Llena y envía el formulario
3. Verifica que el consecutivo sea: `GAR-YYYYMMDD-XXXX`

### 2. Prueba de Devolución:
1. Ve a la página de devoluciones
2. Llena y envía el formulario
3. Verifica que el consecutivo sea: `DEV-YYYYMMDD-XXXX`

### 3. Verifica Independencia:
1. Envía 3 garantías → GAR-...-0001, GAR-...-0002, GAR-...-0003
2. Envía 2 devoluciones → DEV-...-0001, DEV-...-0002
3. Envía 1 garantía más → GAR-...-0004 (no 0006)

---

## 🔍 Verificar en Base de Datos

Puedes ver los consecutivos actuales en phpMyAdmin:

```sql
-- Ver consecutivo de garantías
SELECT option_value FROM wp_options 
WHERE option_name = 'gp_warranty_consecutive';

-- Ver consecutivo de devoluciones
SELECT option_value FROM wp_options 
WHERE option_name = 'gp_return_consecutive';
```

---

## 📝 Logs del Sistema

En `wp-content/debug.log` verás:

### Garantía:
```
[27-Oct-2025 XX:XX:XX UTC] GP Warranty: Generated consecutive: GAR-20250127-0001
```

### Devolución:
```
[27-Oct-2025 XX:XX:XX UTC] GP Return: Generated consecutive: DEV-20250127-0001
```

---

## ✅ Beneficios del Cambio

1. **Identificación rápida** - Solo con ver el consecutivo sabes si es garantía o devolución
2. **Contadores independientes** - Cada tipo tiene su propia secuencia
3. **Mejor organización** - Facilita reportes y estadísticas
4. **Profesional** - Más claro para clientes y administradores
5. **Escalable** - Fácil agregar más tipos en el futuro

---

## 🔮 Futuras Mejoras Posibles

Si en el futuro necesitas más tipos, es fácil agregar:

```php
// Ejemplo: Agregar tipo "Cambio"
if ($type === 'cambio') {
    $prefix = 'CAM';
    $option_name = 'gp_change_consecutive';
}
```

---

**Fecha de actualización:** 2025-01-27  
**Versión:** 1.0.4
