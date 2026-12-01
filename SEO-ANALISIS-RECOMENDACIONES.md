# Análisis SEO Técnico - Global Pacific

## 🆕 Nuevas Funcionalidades SEO Avanzadas (v1.2)

### Archivos Agregados:
- `inc/seo-advanced.php` - Funcionalidades SEO avanzadas

### Nuevos Campos en GLOBAL → Settings:

| Campo | Descripción |
|-------|-------------|
| **Información Empresa** | |
| Nombre de la Empresa | Para Schema LocalBusiness |
| Descripción SEO | Meta description de la empresa |
| URL del Logo | Para Schema |
| **Ubicación** | |
| Calle y número | Dirección estructurada |
| Ciudad | Para Schema |
| Departamento | Para Schema |
| Código Postal | Para Schema |
| País (CO) | Código ISO |
| Latitud/Longitud | Coordenadas Google Maps |
| **Horarios** | |
| Horario de atención | Formato: Lu-Vi 08:00-18:00 |
| **Redes Sociales** | |
| Facebook, Instagram, YouTube, LinkedIn | URLs completas |
| **Google Reviews** | |
| Google Place ID | Para enlace a reseñas |
| Calificación promedio | Ej: 4.8 |
| Número de reseñas | Total de reseñas |
| **Productos** | |
| Mostrar precios en Schema | Checkbox |
| Código de moneda | COP |

### Cómo obtener el Google Place ID:
1. Ve a [Google Place ID Finder](https://developers.google.com/maps/documentation/places/web-service/place-id)
2. Busca tu negocio
3. Copia el Place ID

### Shortcodes Disponibles:

```php
// Mostrar Google Reviews
[gp_google_reviews]

// Agregar FAQ con Schema
[gp_faq question="¿Pregunta?" answer="Respuesta..."]
```

---

## 📊 Resumen del Análisis

### Estado Actual

| Aspecto | Estado | Prioridad |
|---------|--------|-----------|
| Meta Description | ❌ Faltante | Alta |
| Open Graph | ❌ Faltante | Alta |
| Twitter Cards | ❌ Faltante | Alta |
| Schema.org/JSON-LD | ❌ Faltante | Alta |
| Canonical URLs | ❌ Faltante | Alta |
| Sitemap XML | ⚠️ Depende de plugin | Media |
| Robots.txt | ⚠️ Básico | Media |
| Breadcrumbs | ❌ Faltante | Media |
| Lazy Loading | ⚠️ Parcial | Media |
| Preconnect/Preload | ❌ Faltante | Media |
| Estructura HTML5 | ✅ Correcto | - |
| Title Tag | ✅ Funcional | - |
| Viewport | ✅ Correcto | - |

---

## 🔧 Implementaciones Realizadas

Se creó el archivo `inc/seo-functions.php` con las siguientes funcionalidades:

### 1. Meta Tags Dinámicos
- Meta description automática según tipo de contenido
- Open Graph completo (Facebook, LinkedIn)
- Twitter Cards
- Canonical URLs automáticas

### 2. Schema.org / JSON-LD
- Organization schema
- WebSite schema con SearchAction
- Product schema para WooCommerce
- Article schema para posts
- BreadcrumbList schema
- WebPage schema

### 3. Sitemap XML Nativo
- `/sitemap.xml` - Índice principal
- `/sitemap-posts.xml` - Artículos
- `/sitemap-pages.xml` - Páginas
- `/sitemap-products.xml` - Productos
- `/sitemap-categories.xml` - Categorías

### 4. Optimizaciones de Rendimiento
- Preconnect a Google Fonts y GTM
- Preload de recursos críticos
- Lazy loading automático de imágenes
- Async/defer en scripts
- Eliminación de query strings en assets

### 5. Robots.txt Optimizado
- Bloqueo de áreas sensibles
- Inclusión de sitemap

### 6. Noindex Automático
- Páginas de carrito/checkout
- Páginas de cuenta
- Resultados de búsqueda
- Páginas 404
- Paginación (página 2+)

---

## 📝 Pasos para Activar

### 1. Incluir el archivo SEO en functions.php

Agrega esta línea en `functions.php`:

```php
// SEO Functions
include('inc/seo-functions.php');
```

### 2. Crear imagen OG por defecto

Crea una imagen de 1200x630px y guárdala como:
```
/img/og-default.jpg
```

### 3. Flush Rewrite Rules

Ve a **Ajustes → Enlaces permanentes** y haz clic en "Guardar cambios" para activar las reglas del sitemap.

### 4. Verificar en Google Search Console

1. Envía el sitemap: `https://tudominio.com/sitemap.xml`
2. Verifica que no haya errores de cobertura

---

## 📋 Recomendaciones Adicionales de Contenido

### Estructura de URLs

| Tipo | Estructura Recomendada |
|------|------------------------|
| Productos | `/productos/nombre-producto/` |
| Categorías | `/categoria/nombre-categoria/` |
| Blog | `/blog/titulo-articulo/` |
| Páginas | `/nombre-pagina/` |

### Jerarquía de Encabezados

```
<h1> - Solo uno por página (título principal)
  <h2> - Secciones principales
    <h3> - Subsecciones
      <h4> - Detalles
```

### Contenido Recomendado por Página

#### Página de Inicio
- H1: Nombre del negocio + propuesta de valor
- Secciones con H2: Categorías, Productos destacados, Testimonios
- CTA claros hacia productos/contacto

#### Páginas de Categoría
- H1: Nombre de la categoría
- Descripción única de 150-300 palabras
- Filtros y ordenamiento
- Productos con imágenes optimizadas

#### Páginas de Producto
- H1: Nombre del producto
- Descripción única y detallada (300+ palabras)
- Especificaciones técnicas
- Imágenes con alt descriptivo
- Reviews/valoraciones
- Productos relacionados

#### Blog
- Artículos de 800-1500 palabras
- Imágenes con alt
- Enlaces internos a productos
- Categorías y etiquetas

---

## 🖼️ Optimización de Imágenes

### Formatos Recomendados
- **WebP** para navegadores modernos
- **JPEG** para fotos (calidad 80-85%)
- **PNG** solo para logos/transparencias
- **SVG** para iconos

### Tamaños Recomendados
| Uso | Tamaño |
|-----|--------|
| Producto principal | 800x800px |
| Thumbnail | 300x300px |
| Banner | 1920x600px |
| OG Image | 1200x630px |
| Logo | 200x60px |

### Nombres de Archivo
```
❌ IMG_20240101.jpg
✅ bomba-piscina-hayward-1hp.jpg
```

### Alt Text
```
❌ alt=""
❌ alt="imagen"
✅ alt="Bomba para piscina Hayward 1HP - Vista frontal"
```

---

## 🔗 Estrategia de Enlaces Internos

### Estructura de Silos

```
Inicio
├── Piscina y Spa
│   ├── Bombas
│   │   ├── Producto 1
│   │   └── Producto 2
│   ├── Filtros
│   └── Químicos
├── Industrial
│   ├── Equipos
│   └── Accesorios
├── Residencial
└── Blog
    ├── Mantenimiento de piscinas
    └── Guías de compra
```

### Enlaces Recomendados
- Cada producto → Categoría padre
- Cada producto → Productos relacionados
- Blog → Productos mencionados
- Categorías → Subcategorías

---

## 📱 Core Web Vitals

### Métricas Actuales (diib.com)
| Métrica | Actual | Objetivo | Estado |
|---------|--------|----------|--------|
| TBT | 170ms | < 200ms | ✅ Good |
| LCP | 8.3s | < 2.5s | ❌ Poor |
| CLS | 0.002 | < 0.1 | ✅ Good |
| FCP | 2.5s | < 1.8s | ⚠️ Needs Improvement |
| Speed Index | 4.4s | < 3.4s | ⚠️ Needs Improvement |
| TTI | 8.4s | < 3.8s | ❌ Poor |

### Optimizaciones Implementadas

1. **LCP (Largest Contentful Paint) - 8.3s → objetivo < 2.5s**
   - ✅ Preload de imagen del primer slide (`header.php`)
   - ✅ `fetchpriority="high"` en imagen LCP
   - ✅ `decoding="sync"` para primer slide
   - ⏳ **PENDIENTE**: Optimizar tamaño de imágenes del slider (WebP, compresión)
   - ⏳ **PENDIENTE**: Usar CDN de Cloudflare para imágenes

2. **FCP (First Contentful Paint) - 2.5s → objetivo < 1.8s**
   - ✅ Critical CSS inline (`inc/critical-css.php`)
   - ✅ Preconnect a Google Fonts y GTM
   - ✅ Preload de fuente principal
   - ⏳ **PENDIENTE**: Minificar CSS principal

3. **TTI (Time to Interactive) - 8.4s → objetivo < 3.8s**
   - ✅ Scripts con `defer` attribute
   - ✅ jQuery cargado en footer
   - ⏳ **PENDIENTE**: Revisar plugins que agregan JS
   - ⏳ **PENDIENTE**: Lazy load de scripts no críticos

4. **CLS (Cumulative Layout Shift) - 0.002 ✅**
   - ✅ Dimensiones en logo (`width="200" height="60"`)
   - ✅ Reserva de espacio para carousel

### Acciones Pendientes (Manual)

#### Alta Prioridad - Imágenes del Slider
```
1. Redimensionar imágenes del slider a máximo 1920x800px
2. Convertir a formato WebP
3. Comprimir con calidad 80-85%
4. Peso objetivo: < 150KB por imagen
```

#### Media Prioridad - Servidor
```
1. Activar compresión GZIP/Brotli en servidor
2. Configurar cache headers (1 año para assets estáticos)
3. Usar HTTP/2 o HTTP/3
4. Activar Cloudflare APO si disponible
```

#### Plugins a Revisar
```
- WP Fastest Cache: Verificar minificación CSS/JS
- Wordfence: Puede agregar JS bloqueante
- WooCommerce: Desactivar scripts en páginas que no los necesitan
```

---

## 🛠️ Herramientas de Verificación

### Gratuitas
- [Google Search Console](https://search.google.com/search-console)
- [Google PageSpeed Insights](https://pagespeed.web.dev/)
- [Schema Markup Validator](https://validator.schema.org/)
- [Rich Results Test](https://search.google.com/test/rich-results)
- [Mobile-Friendly Test](https://search.google.com/test/mobile-friendly)

### Para Monitoreo
- Google Analytics 4
- Google Search Console (rendimiento)

---

## ✅ Checklist de Implementación

### Inmediato (Semana 1)
- [ ] Incluir `seo-functions.php` en `functions.php`
- [ ] Crear imagen OG default
- [ ] Flush rewrite rules
- [ ] Enviar sitemap a Google Search Console
- [ ] Verificar Schema con Rich Results Test

### Corto Plazo (Mes 1)
- [ ] Optimizar imágenes existentes (WebP)
- [ ] Agregar alt text a todas las imágenes
- [ ] Revisar y mejorar meta descriptions de productos
- [ ] Implementar breadcrumbs visibles en el tema

### Mediano Plazo (Mes 2-3)
- [ ] Crear contenido para categorías vacías
- [ ] Escribir descripciones únicas de productos
- [ ] Iniciar estrategia de blog
- [ ] Mejorar Core Web Vitals

### Largo Plazo (Mes 4+)
- [ ] Link building
- [ ] Contenido evergreen
- [ ] Optimización continua basada en datos

---

## 📞 Soporte

Para dudas sobre la implementación, revisar:
- Archivo: `/inc/seo-functions.php`
- Documentación de Schema.org: https://schema.org/
- Guías de Google: https://developers.google.com/search/docs
