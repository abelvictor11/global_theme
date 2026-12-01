# 🔥 Black Friday - Guía de Implementación

## Resumen
Sistema de homepage especial para Black Friday con un grid de 12 banners promocionales en formato webp con proporción 2/3 (portrait).

## ⚙️ Activación del Modo Black Friday

### Paso 1: Activar el Modo
Abre el archivo `front-page.php` y cambia la variable de control:

```php
// Línea 8 en front-page.php
$BLACK_FRIDAY_MODE = true; // Cambiar a true para activar Black Friday
```

### Paso 2: Preparar las Imágenes
Sube 12 imágenes en formato `.webp` con proporción **2:3 (portrait)** directamente a:
```
/wp-content/uploads/
```

**Nombres requeridos:**
- `descuento_1.webp`
- `descuento_2.webp`
- `descuento_3.webp`
- ... hasta `descuento_12.webp`

**Especificaciones de imagen:**
- **Formato:** WebP
- **Proporción:** 2:3 (portrait) - Por ejemplo: 600x900px, 800x1200px
- **Tamaño recomendado:** 800x1200px para balance entre calidad y rendimiento
- **Optimización:** Comprimir para web (60-80% calidad)

### Paso 3: Configurar Enlaces (Opcional)
Edita el archivo `template/black-friday-banners.php` para personalizar los enlaces de cada banner:

```php
// Línea 9-84 aproximadamente
$banners = array(
    array(
        'image' => '/wp-content/uploads/black-friday/banner-1.webp',
        'alt' => 'Descuento Piscinas 50%',
        'link' => '/categoria/piscinas/', // Personaliza este enlace
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-2.webp',
        'alt' => 'Descuento Spa 40%',
        'link' => '/categoria/spa/', // Personaliza este enlace
    ),
    // ... continuar con los 12 banners
);
```

## 📱 Comportamiento Responsive

El grid se adapta automáticamente:
- **Desktop (>1024px):** 4 columnas
- **Tablet (768px - 1024px):** 3 columnas
- **Tablet pequeña (600px - 768px):** 2 columnas
- **Móvil (<600px):** 2 columnas compactas

## 🎨 Características del Diseño

### Efectos Visuales
- ✨ Animaciones al hacer hover
- 🎯 Efecto zoom en las imágenes
- 💫 Overlay con botón "Ver Oferta"
- 🌊 Animaciones de entrada con AOS (Animate On Scroll)

### Elementos Incluidos en Modo Black Friday
✅ Hero carousel/video (mantiene el carousel principal)
✅ Grid de 12 banners de Black Friday
✅ Carousel de productos destacados
✅ Tercer carousel
✅ Sección de marcas
✅ Sección de soporte técnico
✅ Blog de interés

### Elementos Ocultos en Modo Black Friday
❌ Sección de categorías principales (Piscina y Spa, Industrial, Residencial)
❌ Sidebar de categorías dinámicas

## 🛠️ Personalización Avanzada

### Cambiar Título y Subtítulo
Edita en `template/black-friday-banners.php`:

```php
<h2 class="black-friday-title">🔥 BLACK FRIDAY - OFERTAS EXCLUSIVAS 🔥</h2>
<p class="black-friday-subtitle">Aprovecha descuentos increíbles en todos nuestros productos</p>
```

### Modificar Colores
Los colores principales están en las variables CSS del archivo `template/black-friday-banners.php`:

```css
/* Fondo principal */
background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);

/* Color acento (botones y detalles) */
background: linear-gradient(135deg, #ffc107, #ff9800);
```

### Ajustar Gap entre Banners
Modifica el espaciado en el CSS:

```css
.black-friday-grid {
    gap: 20px; /* Cambiar este valor */
}
```

## 📂 Estructura de Archivos

```
/global/
├── front-page.php (modificado - control de Black Friday)
├── template/
│   └── black-friday-banners.php (nuevo - grid de banners)
├── BLACK-FRIDAY-README.md (este archivo)
└── wp-content/uploads/ (subir imágenes directamente aquí)
    ├── descuento_1.webp
    ├── descuento_2.webp
    └── ... hasta descuento_12.webp
```

## 🚀 Proceso de Activación Rápida

1. **Subir imágenes** → Cargar 12 banners webp en `/wp-content/uploads/` con nombres `descuento_1.webp` hasta `descuento_12.webp`
2. **Activar modo** → Cambiar `$BLACK_FRIDAY_MODE = true;` en `front-page.php`
3. **Verificar** → Visitar la página principal y confirmar que se muestra el grid
4. **Personalizar** (opcional) → Editar enlaces y textos según necesidad

## 🔄 Desactivación

Para volver al homepage normal después de Black Friday:

```php
// En front-page.php línea 8
$BLACK_FRIDAY_MODE = false;
```

Esto restaurará automáticamente todas las secciones normales del homepage.

## ⚠️ Notas Importantes

1. **Backup:** Haz un backup de `front-page.php` antes de activar
2. **Caché:** Limpia la caché del sitio y navegador después de activar
3. **Imágenes:** Verifica que todas las rutas de imágenes sean correctas
4. **Testing:** Prueba en diferentes dispositivos antes de lanzar
5. **Performance:** Optimiza las imágenes webp para carga rápida

## 📞 Soporte

Si tienes problemas:
1. Verifica que la variable `$BLACK_FRIDAY_MODE` esté en `true`
2. Confirma que las imágenes existan en la ruta correcta
3. Limpia la caché de WordPress y del navegador
4. Revisa la consola del navegador para errores JavaScript

---

**Creado para Global Pacific SAS** - Sistema de Black Friday 2024
