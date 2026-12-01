# 🎥 Cómo Agregar Hero Video a Black Friday

## Opción 1: Reemplazar el Carousel por Video

### Paso 1: Preparar el Video

#### Especificaciones del Video
- **Duración:** 10-30 segundos (loop)
- **Proporción:** 16:9 (landscape) - Por ejemplo: 1920x1080px
- **Formatos necesarios:** MP4 y WebM (para compatibilidad)
- **Tamaño:** < 10 MB para carga rápida
- **Audio:** Opcional (el video inicia muteado)

#### Crear Video Optimizado

**Con FFmpeg (Línea de comandos):**

```bash
# Convertir a MP4 optimizado
ffmpeg -i input.mov -c:v libx264 -crf 28 -preset slow -c:a aac -b:a 128k -movflags +faststart hero-video.mp4

# Convertir a WebM
ffmpeg -i input.mov -c:v libvpx-vp9 -crf 30 -b:v 0 -c:a libopus -b:a 128k hero-video.webm

# Crear poster (imagen de preview)
ffmpeg -i input.mov -ss 00:00:01 -vframes 1 video-poster.jpg
```

**Servicios Online:**
- CloudConvert: https://cloudconvert.com/
- Online-Convert: https://video.online-convert.com/

### Paso 2: Subir Archivos

Subir a `/wp-content/uploads/black-friday/`:
- `hero-video.mp4`
- `hero-video.webm`
- `video-poster.jpg` (imagen de fallback)

### Paso 3: Integrar en Front-Page

Editar `front-page.php`, encontrar la línea 50 (aproximadamente):

```php
<!-- Primer carousel - Solo mostrar si hay galerías de bloques -->
<?php if(isset($block_galleries[0]) && !empty($block_galleries[0])): ?>
```

**Reemplazar por:**

```php
<!-- Hero Video o Carousel según modo Black Friday -->
<?php if ($BLACK_FRIDAY_MODE): ?>
    <?php get_template_part('template/hero-video-black-friday'); ?>
<?php elseif(isset($block_galleries[0]) && !empty($block_galleries[0])): ?>
```

### Paso 4: Configurar Fecha del Countdown

Editar `template/hero-video-black-friday.php`, línea ~310:

```javascript
// Cambiar la fecha según tu campaña
const endDate = new Date('November 29, 2024 23:59:59').getTime();
```

---

## Opción 2: Mantener Carousel + Agregar Video Adicional

Si prefieres mantener el carousel Y agregar un video en otra sección:

### En Front-Page.php

Después de la línea 99 (después del grid de banners):

```php
<!-- BLACK FRIDAY: Grid de banners de descuentos -->
<?php if ($BLACK_FRIDAY_MODE): ?>
    <?php get_template_part('template/black-friday-banners'); ?>
    
    <!-- Video promocional adicional -->
    <?php get_template_part('template/hero-video-black-friday'); ?>
<?php endif; ?>
```

---

## Opción 3: Video de Fondo en el Grid de Banners

Para un efecto más dramático, puedes agregar un video de fondo en la sección de banners:

### Editar template/black-friday-banners.php

Después de la línea 87 (antes del `<div class="container">`):

```php
<section id="black-friday-banners" class="py-5">
    <!-- Video de fondo -->
    <video class="background-video" autoplay muted loop playsinline>
        <source src="/wp-content/uploads/black-friday/background.mp4" type="video/mp4">
    </video>
    
    <div class="container">
```

### Agregar CSS:

```css
#black-friday-banners {
    position: relative;
    overflow: hidden;
}

.background-video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.15; /* Semi-transparente */
    z-index: 0;
}

#black-friday-banners .container {
    position: relative;
    z-index: 1;
}
```

---

## 🎬 Tips para Video Hero

### Contenido del Video
- ✅ Mostrar productos en acción
- ✅ Destacar descuentos y ofertas
- ✅ Incluir branding sutil
- ✅ Crear sensación de urgencia
- ❌ Evitar texto pequeño (no legible en móvil)
- ❌ No saturar con información

### Optimización
- **Compresión:** Usar CRF 28-30 (balance calidad/tamaño)
- **Keyframes:** Cada 2-3 segundos para mejor streaming
- **Duración:** 15-20 segundos ideal
- **Loop:** Asegurar transición suave al reiniciar

### Accesibilidad
- Incluir subtítulos (opcional pero recomendado)
- Agregar poster image para carga previa
- Proporcionar controles de audio
- Incluir fallback de imagen

---

## 📱 Consideraciones Móviles

### Video en Móvil
- **Autoplay:** Funciona solo si está muteado
- **Datos:** Usuarios pueden tener datos limitados
- **Performance:** Considerar imagen estática en conexiones lentas

### Detección de Conexión (Opcional)

```javascript
// Desactivar video en conexiones lentas
if (navigator.connection) {
    const connection = navigator.connection.effectiveType;
    if (connection === 'slow-2g' || connection === '2g') {
        document.querySelector('.hero-video').style.display = 'none';
        // Mostrar poster en su lugar
    }
}
```

---

## 🎨 Personalización del Hero Video

### Cambiar Títulos

```php
<!-- En template/hero-video-black-friday.php -->
<h1 class="hero-title">
    🔥 BLACK FRIDAY 2024
</h1>
<p class="hero-subtitle">
    Descuentos de hasta <span class="highlight">50%</span>
</p>
```

### Modificar Botones

```php
<a href="/productos/?on_sale=1" class="btn btn-primary btn-lg">
    Ver Todas las Ofertas
</a>
<a href="#black-friday-banners" class="btn btn-outline btn-lg">
    Explorar Categorías
</a>
```

### Ajustar Colores

```css
/* Color del overlay */
.video-overlay {
    background: linear-gradient(
        to bottom,
        rgba(0, 0, 0, 0.6) 0%,
        rgba(0, 0, 0, 0.4) 50%,
        rgba(0, 0, 0, 0.7) 100%
    );
}

/* Color del botón principal */
.btn-primary {
    background: linear-gradient(135deg, #ffc107, #ff9800);
}
```

---

## ✅ Checklist de Video Hero

### Pre-producción
- [ ] Video grabado/diseñado (15-20 seg)
- [ ] Video optimizado para web (< 10 MB)
- [ ] Formato MP4 creado
- [ ] Formato WebM creado (opcional pero recomendado)
- [ ] Poster image creada

### Integración
- [ ] Archivos subidos a `/wp-content/uploads/black-friday/`
- [ ] Template `hero-video-black-friday.php` creado
- [ ] `front-page.php` modificado
- [ ] Fecha del countdown configurada
- [ ] Enlaces de botones personalizados

### Testing
- [ ] Video carga correctamente
- [ ] Autoplay funciona
- [ ] Loop funciona sin interrupciones
- [ ] Contador funciona correctamente
- [ ] Responsive en móvil
- [ ] Performance aceptable (< 3 seg de carga)

### Accesibilidad
- [ ] Poster image carga como fallback
- [ ] Toggle de audio funciona (si tiene audio)
- [ ] Texto legible sobre el video
- [ ] Contraste adecuado en todos los elementos

---

## 🚀 Ejemplo Completo de Integración

### Estructura Final en front-page.php:

```php
<?php 
get_header();

// Control de Black Friday
$BLACK_FRIDAY_MODE = true;

// ... código existente ...
?>

<!-- Hero Video (Black Friday) o Carousel (Normal) -->
<?php if ($BLACK_FRIDAY_MODE): ?>
    <?php get_template_part('template/hero-video-black-friday'); ?>
<?php elseif(isset($block_galleries[0]) && !empty($block_galleries[0])): ?>
    <!-- Carousel normal -->
    <aside id="carouselHome" class="carousel slide" data-ride="carousel">
        <!-- ... código del carousel ... -->
    </aside>
<?php endif; ?>

<!-- Grid de Banners Black Friday -->
<?php if ($BLACK_FRIDAY_MODE): ?>
    <?php get_template_part('template/black-friday-banners'); ?>
<?php endif; ?>

<!-- Productos destacados (siempre visible) -->
<section id="productos">
    <!-- ... código de productos ... -->
</section>

<?php get_footer(); ?>
```

---

## 📊 Comparación: Video vs Carousel

| Aspecto | Video Hero | Carousel |
|---------|-----------|----------|
| Impacto visual | ⭐⭐⭐⭐⭐ | ⭐⭐⭐ |
| Tamaño de carga | ~5-10 MB | ~1-2 MB |
| Tiempo de carga | 2-4 seg | 1-2 seg |
| Engagement | +40% | Base |
| Producción | Alta | Media |
| Mantenimiento | Bajo | Bajo |

---

## 💡 Recomendaciones Finales

### Usar Hero Video si:
- ✅ Tienes un video de calidad profesional
- ✅ Tu audiencia tiene buena conexión a internet
- ✅ Quieres máximo impacto visual
- ✅ Tienes productos que se ven mejor en movimiento

### Mantener Carousel si:
- ✅ Quieres carga más rápida
- ✅ Tienes múltiples mensajes/productos a destacar
- ✅ Audiencia mayormente móvil con datos limitados
- ✅ Prefieres simplicidad de mantenimiento

### Lo Mejor de Ambos:
- ✅ Hero video + Grid de banners
- ✅ Video corto (10-15 seg) para impacto inicial
- ✅ Grid de banners para detalles de ofertas
- ✅ Carousel de productos para conversión

---

**¿Necesitas ayuda?** Consulta:
- `BLACK-FRIDAY-README.md` - Guía principal
- `RESUMEN-BLACK-FRIDAY.md` - Resumen ejecutivo
- `CONVERSION-WEBP.md` - Optimización de imágenes
