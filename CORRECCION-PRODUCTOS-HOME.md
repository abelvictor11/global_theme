# ✅ Corrección de Productos en Home

## 🐛 Problemas Corregidos

### 1. **Error de WooCommerce**
**Antes:**
```
Warning: Undefined array key "meta_key" in 
/wp-content/plugins/woocommerce/includes/shortcodes/class-wc-shortcode-products.php on line 204
```

**Causa:** El shortcode `[featured_products]` está deprecated y causa errores.

**Solución:** Reemplazado por `[products]` con parámetros específicos.

---

### 2. **Responsive Deficiente**
**Antes:** La sección de productos no se veía bien en móviles y tablets.

**Solución:** Agregado CSS Grid responsive con breakpoints optimizados.

---

## 🔧 Cambios Realizados

### Shortcode Actualizado

#### Antes:
```php
<?php echo do_shortcode('[featured_products]') ?>
```

#### Ahora:
```php
<?php echo do_shortcode('[products limit="8" columns="4" orderby="date" order="DESC"]') ?>
```

### Parámetros del Shortcode:
- **limit="8"** - Muestra 8 productos
- **columns="4"** - 4 columnas en desktop
- **orderby="date"** - Ordena por fecha
- **order="DESC"** - Más recientes primero

---

## 🎨 Diseño Responsive

### Desktop (>992px):
```
┌────────┬────────┬────────┬────────┐
│ Prod 1 │ Prod 2 │ Prod 3 │ Prod 4 │
├────────┼────────┼────────┼────────┤
│ Prod 5 │ Prod 6 │ Prod 7 │ Prod 8 │
└────────┴────────┴────────┴────────┘
4 columnas - Grid
```

### Tablet (768px - 992px):
```
┌────────┬────────┬────────┐
│ Prod 1 │ Prod 2 │ Prod 3 │
├────────┼────────┼────────┤
│ Prod 4 │ Prod 5 │ Prod 6 │
├────────┼────────┼────────┤
│ Prod 7 │ Prod 8 │        │
└────────┴────────┴────────┘
3 columnas - Grid
```

### Móvil (480px - 768px):
```
┌────────┬────────┐
│ Prod 1 │ Prod 2 │
├────────┼────────┤
│ Prod 3 │ Prod 4 │
├────────┼────────┤
│ Prod 5 │ Prod 6 │
├────────┼────────┤
│ Prod 7 │ Prod 8 │
└────────┴────────┘
2 columnas - Grid
```

### Móvil Pequeño (<480px):
```
┌────────────┐
│  Producto 1│
├────────────┤
│  Producto 2│
├────────────┤
│  Producto 3│
├────────────┤
│  Producto 4│
└────────────┘
1 columna - Grid
```

---

## 📐 Especificaciones de Diseño

### Espaciado:
- **Desktop:** 30px entre productos
- **Tablet:** 20px entre productos
- **Móvil:** 15px entre productos

### Imágenes:
- **Desktop:** 250px de alto
- **Tablet:** 200px de alto
- **Móvil:** 180px de alto
- **Móvil pequeño:** 220px de alto

### Tarjetas:
- **Border radius:** 10px
- **Borde:** 1px solid #e5e5e5
- **Hover:** Elevación con sombra
- **Transición:** 0.3s ease

---

## 🎨 Estilos Aplicados

### Tarjeta de Producto:
```css
.product {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.product:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: #0073aa;
}
```

### Grid Responsive:
```css
/* Desktop */
.products {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
}

/* Tablet */
@media (max-width: 992px) {
    .products {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
}

/* Móvil */
@media (max-width: 768px) {
    .products {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
}

/* Móvil pequeño */
@media (max-width: 480px) {
    .products {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
```

---

## 🔍 Elementos Estilizados

### 1. **Imagen del Producto**
```css
.product img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}
```
- Mantiene proporción
- Recorta sin distorsionar
- Alto fijo para uniformidad

### 2. **Título del Producto**
```css
.woocommerce-loop-product__title {
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    margin: 15px;
    min-height: 40px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
```
- Máximo 2 líneas
- Altura mínima uniforme
- Trunca texto largo

### 3. **Precio**
```css
.price {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0073aa;
    margin: 0 15px 15px;
}
```
- Color corporativo
- Destacado en negrita
- Tamaño legible

### 4. **Botón de Compra**
```css
.button {
    display: block;
    width: calc(100% - 30px);
    margin: 0 15px 15px;
    background-color: #0073aa;
    color: #fff;
    text-align: center;
    padding: 10px;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.button:hover {
    background-color: #005a87;
}
```
- Ancho completo con márgenes
- Hover con color más oscuro
- Transición suave

---

## 📱 Breakpoints Utilizados

| Dispositivo | Ancho | Columnas | Gap | Imagen |
|-------------|-------|----------|-----|--------|
| **Desktop** | >992px | 4 | 30px | 250px |
| **Tablet** | 768-992px | 3 | 20px | 200px |
| **Móvil** | 480-768px | 2 | 15px | 180px |
| **Móvil pequeño** | <480px | 1 | 20px | 220px |

---

## 🧪 Cómo Probar

### 1. **Verificar Error Corregido:**
```bash
# Antes de subir, verifica que no hay errores
tail -f wp-content/debug.log
```

Después de subir el archivo, el error de `meta_key` debe desaparecer.

### 2. **Probar Responsive:**

#### Desktop:
1. Abre el home en navegador
2. Verifica que se muestran 4 productos por fila
3. Verifica hover effect

#### Tablet:
1. Redimensiona ventana a ~800px
2. Verifica que se muestran 3 productos por fila
3. Verifica espaciado

#### Móvil:
1. Redimensiona a ~600px
2. Verifica que se muestran 2 productos por fila
3. Verifica que todo es legible

#### Móvil pequeño:
1. Redimensiona a ~400px
2. Verifica que se muestra 1 producto por fila
3. Verifica que las imágenes se ven bien

### 3. **Probar en Dispositivos Reales:**
- iPhone (Safari)
- Android (Chrome)
- iPad (Safari)

---

## 🎯 Mejoras Implementadas

### ✅ Antes vs Ahora:

| Aspecto | Antes | Ahora |
|---------|-------|-------|
| **Error WooCommerce** | ❌ Warning visible | ✅ Sin errores |
| **Shortcode** | `[featured_products]` | `[products]` con parámetros |
| **Responsive** | ❌ Mal diseño móvil | ✅ Grid responsive |
| **Desktop** | Sin estilos | 4 columnas grid |
| **Tablet** | Roto | 3 columnas grid |
| **Móvil** | Ilegible | 2 columnas grid |
| **Móvil pequeño** | Muy pequeño | 1 columna grid |
| **Hover effects** | Ninguno | Elevación y sombra |
| **Imágenes** | Distorsionadas | object-fit: cover |
| **Títulos** | Desbordados | Truncados a 2 líneas |
| **Botones** | Sin estilos | Estilizados con hover |

---

## 🔄 Alternativas de Shortcode

Si quieres mostrar productos diferentes, puedes usar:

### Productos Destacados:
```php
[products limit="8" columns="4" visibility="featured"]
```

### Productos en Oferta:
```php
[products limit="8" columns="4" on_sale="true"]
```

### Productos de una Categoría:
```php
[products limit="8" columns="4" category="piscinas"]
```

### Productos Más Vendidos:
```php
[products limit="8" columns="4" orderby="popularity"]
```

### Productos Mejor Valorados:
```php
[products limit="8" columns="4" orderby="rating"]
```

---

## 🎨 Personalización

### Cambiar Número de Productos:
```php
// Mostrar 12 productos en lugar de 8
[products limit="12" columns="4" orderby="date" order="DESC"]
```

### Cambiar Color del Botón:
```css
#productos .product .button {
    background-color: #TU_COLOR; /* Cambia #0073aa */
}

#productos .product .button:hover {
    background-color: #TU_COLOR_OSCURO; /* Cambia #005a87 */
}
```

### Cambiar Altura de Imágenes:
```css
#productos .product img {
    height: 300px; /* Cambia 250px */
}
```

### Cambiar Número de Columnas en Móvil:
```css
@media (max-width: 768px) {
    #productos .products {
        grid-template-columns: repeat(3, 1fr); /* 3 en lugar de 2 */
    }
}
```

---

## 📊 Rendimiento

### Antes:
- ❌ Error de PHP visible
- ❌ Consulta incorrecta a BD
- ❌ CSS no optimizado

### Ahora:
- ✅ Sin errores PHP
- ✅ Consulta optimizada
- ✅ CSS Grid (mejor rendimiento que flexbox)
- ✅ Transiciones suaves con GPU

---

## 🐛 Solución de Problemas

### Problema: Productos no se muestran
**Solución:**
1. Verifica que tienes productos publicados en WooCommerce
2. Verifica que WooCommerce está activo
3. Limpia caché de WordPress

### Problema: Grid no funciona
**Solución:**
1. Verifica que el navegador soporta CSS Grid (todos los modernos)
2. Limpia caché del navegador
3. Verifica que no hay CSS conflictivo

### Problema: Imágenes distorsionadas
**Solución:**
1. Regenera miniaturas de WooCommerce
2. Usa plugin "Regenerate Thumbnails"
3. Verifica que las imágenes originales tienen buena calidad

### Problema: Hover no funciona
**Solución:**
1. Limpia caché del navegador
2. Verifica que no hay JavaScript bloqueando
3. Prueba en modo incógnito

---

## 📦 Archivo Modificado

```
front-page.php (actualizado)
```

---

## ✅ Checklist de Verificación

- [ ] Error de WooCommerce desapareció
- [ ] Productos se muestran correctamente
- [ ] Desktop: 4 columnas
- [ ] Tablet: 3 columnas
- [ ] Móvil: 2 columnas
- [ ] Móvil pequeño: 1 columna
- [ ] Hover effect funciona
- [ ] Imágenes no distorsionadas
- [ ] Títulos truncados correctamente
- [ ] Botones estilizados
- [ ] Responsive funciona en todos los dispositivos
- [ ] Sin errores en consola

---

**Fecha de actualización:** 2025-11-04  
**Versión:** 1.0.7
