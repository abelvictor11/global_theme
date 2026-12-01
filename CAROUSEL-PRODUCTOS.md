# ✅ Carousel de Productos Implementado

## 🎯 Cambios Realizados

He convertido la sección de productos en un **carousel interactivo** con diseño moderno y responsive.

---

## 🎨 Características del Carousel

### ✅ Funcionalidades:
- **Autoplay** - Se desplaza automáticamente cada 3 segundos
- **Flechas de navegación** - Anterior/Siguiente
- **Dots indicadores** - Muestra posición actual
- **Pausa al hover** - Se detiene cuando pasas el mouse
- **Responsive completo** - Se adapta a todos los dispositivos
- **Infinite loop** - Vuelve al inicio automáticamente

### ✅ Diseño:
- Tarjetas con sombras y hover effects
- Badge de "¡Oferta!" en productos rebajados
- Gradientes modernos
- Animaciones suaves
- Imágenes con zoom al hover

---

## 📱 Responsive del Carousel

### Desktop (>1200px):
```
┌────────┬────────┬────────┬────────┐
│ Prod 1 │ Prod 2 │ Prod 3 │ Prod 4 │
└────────┴────────┴────────┴────────┘
4 productos visibles
```

### Tablet Grande (992px - 1200px):
```
┌────────┬────────┬────────┐
│ Prod 1 │ Prod 2 │ Prod 3 │
└────────┴────────┴────────┘
3 productos visibles
```

### Tablet (768px - 992px):
```
┌────────┬────────┬────────┐
│ Prod 1 │ Prod 2 │ Prod 3 │
└────────┴────────┴────────┘
3 productos visibles
```

### Móvil (480px - 768px):
```
┌────────┬────────┐
│ Prod 1 │ Prod 2 │
└────────┴────────┘
2 productos visibles
```

### Móvil Pequeño (<480px):
```
┌────────────┐
│ Producto 1 │
└────────────┘
1 producto visible
```

---

## 🔧 Configuración del Carousel

### Opciones Principales:
```javascript
$('.productos-carousel').slick({
    infinite: true,           // Loop infinito
    slidesToShow: 4,          // 4 productos en desktop
    slidesToScroll: 1,        // Avanza de 1 en 1
    autoplay: true,           // Autoplay activado
    autoplaySpeed: 3000,      // 3 segundos por slide
    arrows: true,             // Flechas visibles
    dots: true,               // Dots visibles
    pauseOnHover: true,       // Pausa al pasar mouse
    pauseOnFocus: true        // Pausa al hacer focus
});
```

### Breakpoints Responsive:
```javascript
responsive: [
    {
        breakpoint: 1200,
        settings: { slidesToShow: 3 }
    },
    {
        breakpoint: 992,
        settings: { slidesToShow: 3 }
    },
    {
        breakpoint: 768,
        settings: { slidesToShow: 2 }
    },
    {
        breakpoint: 480,
        settings: { slidesToShow: 1 }
    }
]
```

---

## 🎨 Elementos de Diseño

### 1. **Header de Sección**
```
┌─────────────────────────────┐
│   PRODUCTOS NOVEDOSOS       │
│   ═══════                   │
│   Descubre nuestros         │
│   últimos productos         │
└─────────────────────────────┘
```
- Título con línea decorativa debajo
- Subtítulo descriptivo
- Centrado y espaciado

### 2. **Tarjeta de Producto**
```
┌─────────────────────┐
│  [Imagen]           │
│  ¡Oferta! (badge)   │
├─────────────────────┤
│  Título del         │
│  Producto           │
│                     │
│  $100.000           │
├─────────────────────┤
│  [AÑADIR AL CARRITO]│
└─────────────────────┘
```

### 3. **Badge de Oferta**
- Aparece solo en productos con descuento
- Esquina superior derecha
- Gradiente rojo/rosa
- Sombra para destacar

### 4. **Flechas de Navegación**
- Círculos blancos con sombra
- Iconos azules (#0073aa)
- Hover: fondo azul, iconos blancos
- Posición: izquierda y derecha

### 5. **Dots Indicadores**
- Debajo del carousel
- Color azul corporativo
- Activo: opacidad 100%
- Inactivo: opacidad 30%

---

## 🎨 Efectos y Animaciones

### Hover en Tarjeta:
```css
/* Normal */
transform: translateY(0);
box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);

/* Hover */
transform: translateY(-10px);
box-shadow: 0 15px 40px rgba(0, 115, 170, 0.15);
```

### Hover en Imagen:
```css
/* Normal */
transform: scale(1);

/* Hover */
transform: scale(1.1);
```

### Hover en Título:
```css
/* Normal */
color: #333;

/* Hover */
color: #0073aa;
```

### Hover en Botón:
```css
/* Normal */
background: linear-gradient(135deg, #0073aa, #00a0d2);

/* Hover */
background: linear-gradient(135deg, #005a87, #0073aa);
transform: translateY(-2px);
box-shadow: 0 6px 20px rgba(0, 115, 170, 0.3);
```

---

## 📐 Medidas y Espaciados

### Contenedor:
- **Padding vertical:** 80px (desktop), 40px (móvil)
- **Background:** Gradiente gris claro a blanco

### Tarjetas:
- **Border radius:** 15px
- **Padding interno:** 20px
- **Gap entre tarjetas:** 30px (15px cada lado)

### Imágenes:
- **Alto Desktop:** 280px
- **Alto Tablet:** 240px
- **Alto Móvil:** 220px
- **Alto Móvil pequeño:** 200px
- **object-fit:** cover (sin distorsión)

### Títulos:
- **Min-height:** 50px (desktop), 40px (móvil)
- **Max líneas:** 2 (truncado con ellipsis)

### Botones:
- **Padding:** 12px 20px
- **Border radius:** 8px
- **Font-size:** 0.95rem

---

## 🔄 Flujo de Funcionamiento

### 1. Carga de Página:
```
Usuario entra al home
↓
Se cargan 12 productos
↓
Slick inicializa el carousel
↓
Muestra 4 productos (desktop)
↓
Autoplay comienza
```

### 2. Autoplay:
```
Cada 3 segundos
↓
Avanza 1 producto
↓
Animación suave
↓
Loop infinito
```

### 3. Interacción Usuario:
```
Usuario pasa mouse sobre carousel
↓
Autoplay se pausa
↓
Usuario puede navegar manualmente
↓
Usuario quita mouse
↓
Autoplay se reanuda
```

### 4. Navegación Manual:
```
Click en flecha derecha
↓
Avanza 1 producto
↓
Animación suave
↓
Autoplay se reinicia
```

---

## 🛠️ Tecnologías Utilizadas

### Slick Carousel:
- **Versión:** 1.8.1
- **CDN:** jsdelivr.net
- **Licencia:** MIT
- **Tamaño:** ~30KB (minificado)

### jQuery:
- **Versión:** 3.6.0
- **Requerido por:** Slick Carousel
- **CDN:** code.jquery.com

### CSS:
- **Flexbox** - Layout de tarjetas
- **CSS Grid** - No usado (Slick maneja layout)
- **Transitions** - Animaciones suaves
- **Gradients** - Fondos y botones

---

## 🎯 Personalización

### Cambiar Velocidad de Autoplay:
```javascript
autoplaySpeed: 5000  // 5 segundos en lugar de 3
```

### Desactivar Autoplay:
```javascript
autoplay: false
```

### Cambiar Número de Productos:
```javascript
slidesToShow: 5  // 5 productos en desktop
```

### Avanzar de 2 en 2:
```javascript
slidesToScroll: 2
```

### Desactivar Loop Infinito:
```javascript
infinite: false
```

### Ocultar Flechas:
```javascript
arrows: false
```

### Ocultar Dots:
```javascript
dots: false
```

### Cambiar Color de Flechas:
```css
.productos-carousel-wrapper .slick-prev:before,
.productos-carousel-wrapper .slick-next:before {
    color: #TU_COLOR;
}
```

### Cambiar Color de Dots:
```css
.productos-carousel-wrapper .slick-dots li button:before {
    color: #TU_COLOR;
}
```

---

## 🧪 Cómo Probar

### 1. **Subir Archivo:**
```bash
# Sube front-page.php al servidor
```

### 2. **Limpiar Caché:**
- Caché de WordPress
- Caché del navegador (Ctrl+Shift+Delete)
- Plugin de caché (si tienes)

### 3. **Verificar Carousel:**
- Abre el home
- Verifica que se muestran 4 productos
- Verifica que se desplaza automáticamente
- Verifica que las flechas funcionan
- Verifica que los dots funcionan

### 4. **Probar Responsive:**
- Redimensiona ventana a diferentes tamaños
- Verifica que cambia el número de productos
- Verifica que las flechas siguen funcionando
- Verifica en móvil real

### 5. **Probar Interacciones:**
- Pasa mouse sobre carousel → debe pausar
- Quita mouse → debe reanudar
- Click en flecha → debe avanzar
- Click en dot → debe ir a ese slide
- Hover en tarjeta → debe elevarse
- Hover en imagen → debe hacer zoom

---

## 📊 Comparación

| Aspecto | Antes | Ahora |
|---------|-------|-------|
| **Tipo** | Grid estático | Carousel dinámico |
| **Productos visibles** | 8 fijos | 4 rotando (12 total) |
| **Navegación** | Scroll | Flechas + Dots |
| **Autoplay** | ❌ No | ✅ Sí (3s) |
| **Animaciones** | Básicas | ✅ Avanzadas |
| **Hover effects** | Simples | ✅ Múltiples |
| **Badge oferta** | ❌ No | ✅ Sí |
| **Responsive** | Grid básico | ✅ Carousel adaptativo |
| **UX** | Estático | ✅ Interactivo |

---

## 🐛 Solución de Problemas

### Problema: Carousel no se inicializa
**Solución:**
1. Abre consola del navegador (F12)
2. Busca errores de JavaScript
3. Verifica que jQuery se cargó
4. Verifica que Slick se cargó

### Problema: Productos se ven apilados
**Solución:**
1. Limpia caché del navegador
2. Verifica que el CSS de Slick se cargó
3. Inspecciona con DevTools (F12)

### Problema: Flechas no aparecen
**Solución:**
1. Verifica que `arrows: true` en config
2. Verifica que el CSS de Slick Theme se cargó
3. Revisa z-index en CSS

### Problema: Autoplay no funciona
**Solución:**
1. Verifica que `autoplay: true`
2. Verifica que `autoplaySpeed` tiene valor
3. Quita el mouse del carousel

### Problema: Responsive no funciona
**Solución:**
1. Verifica los breakpoints en config
2. Limpia caché
3. Prueba en modo incógnito

### Problema: Imágenes no cargan
**Solución:**
1. Verifica que los productos tienen imagen destacada
2. Regenera miniaturas de WordPress
3. Verifica permisos de archivos

---

## 📝 Notas Importantes

### ⚠️ jQuery:
- Slick requiere jQuery
- Se carga desde CDN
- Si ya tienes jQuery, comenta la línea 829

### ⚠️ Orden de Carga:
```
1. jQuery (primero)
2. Slick CSS
3. Slick JS
4. Inicialización
```

### ⚠️ Conflictos:
- Si tienes otro carousel, puede haber conflictos
- Usa clases específicas (`.productos-carousel`)
- No uses selectores genéricos

### ⚠️ Rendimiento:
- Slick es ligero (~30KB)
- CDN es rápido
- Considera cargar local en producción

---

## 🔗 Referencias

### Documentación Slick:
- [Sitio oficial](https://kenwheeler.github.io/slick/)
- [GitHub](https://github.com/kenwheeler/slick)
- [Ejemplos](https://kenwheeler.github.io/slick/#demos)

### CDN:
- [jsDelivr](https://www.jsdelivr.com/package/npm/slick-carousel)

---

## 📦 Archivo Modificado

```
front-page.php (actualizado con carousel)
```

---

## ✅ Checklist de Verificación

- [ ] Archivo front-page.php subido
- [ ] Caché limpiada
- [ ] Carousel se inicializa
- [ ] Muestra 4 productos en desktop
- [ ] Autoplay funciona (3 segundos)
- [ ] Flechas funcionan
- [ ] Dots funcionan
- [ ] Pausa al hover
- [ ] Responsive funciona
- [ ] Móvil: 2 productos
- [ ] Móvil pequeño: 1 producto
- [ ] Hover effects funcionan
- [ ] Badge de oferta aparece
- [ ] Botón añadir al carrito funciona
- [ ] Sin errores en consola

---

**Fecha de actualización:** 2025-11-04  
**Versión:** 1.0.9  
**Estado:** ✅ Carousel Implementado
