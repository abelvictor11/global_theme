# 🚀 Guía SEO Completa - Global Pacific

**Versión:** 1.2.0  
**Fecha:** Junio 2026  
**Desarrollado por:** Optimus 3D

---

## 📋 Índice

1. [Resumen Ejecutivo](#resumen-ejecutivo)
2. [Implementaciones Realizadas](#implementaciones-realizadas)
3. [Configuración Requerida](#configuración-requerida)
4. [Guía de Uso](#guía-de-uso)
5. [Recomendaciones para el Cliente](#recomendaciones-para-el-cliente)
6. [Checklist de Verificación](#checklist-de-verificación)
7. [Herramientas de Monitoreo](#herramientas-de-monitoreo)

---

## 📊 Resumen Ejecutivo

Se ha implementado un sistema completo de SEO técnico para el sitio web de Global Pacific, eliminando la dependencia de plugins como Yoast SEO y optimizando el rendimiento del sitio.

### Beneficios Principales:
- ✅ Mejor posicionamiento en Google
- ✅ Rich Snippets en resultados de búsqueda (estrellas, precios, disponibilidad)
- ✅ Mejor experiencia de usuario
- ✅ Carga más rápida del sitio
- ✅ Información estructurada para Google Maps y Google Business

---

## ✅ Implementaciones Realizadas

### 1. Meta Tags Dinámicos

| Funcionalidad | Descripción | Archivo |
|---------------|-------------|---------|
| Meta Description | Descripción automática para cada página | `seo-functions.php` |
| Open Graph | Compartir en Facebook/LinkedIn con imagen y descripción | `seo-functions.php` |
| Twitter Cards | Compartir en Twitter con imagen grande | `seo-functions.php` |
| Canonical URL | Evita contenido duplicado | `seo-functions.php` |

**Resultado:** Cuando compartes un producto o página en redes sociales, aparece con imagen, título y descripción correctos.

---

### 2. Schema.org / Datos Estructurados

#### 2.1 Schema Organization
```json
{
  "@type": "Organization",
  "name": "Global Pacific",
  "url": "https://globalpacificsas.com",
  "logo": "...",
  "contactPoint": {...}
}
```
**Beneficio:** Google muestra información de la empresa en el panel de conocimiento.

#### 2.2 Schema LocalBusiness
```json
{
  "@type": "LocalBusiness",
  "name": "Global Pacific",
  "address": {...},
  "geo": {"latitude": "...", "longitude": "..."},
  "openingHours": "Lu-Vi 08:00-18:00",
  "aggregateRating": {"ratingValue": "4.8", "reviewCount": "150"}
}
```
**Beneficio:** Aparece en Google Maps con horarios, dirección y calificación.

#### 2.3 Schema Product (Mejorado)
```json
{
  "@type": "Product",
  "name": "Bomba para Piscina XYZ",
  "description": "...",
  "sku": "GP-12345",
  "brand": {"name": "Global Pacific"},
  "offers": {
    "price": "1500000",
    "priceCurrency": "COP",
    "availability": "InStock"
  },
  "aggregateRating": {...},
  "additionalProperty": [
    {"name": "Potencia", "value": "1.5 HP"},
    {"name": "Voltaje", "value": "110V"}
  ]
}
```
**Beneficio:** Los productos aparecen en Google con precio, disponibilidad, estrellas y atributos.

#### 2.4 Schema Article (Blog)
**Beneficio:** Los artículos del blog aparecen con fecha, autor e imagen destacada.

#### 2.5 Schema BreadcrumbList
**Beneficio:** Google muestra la ruta de navegación en los resultados de búsqueda.

#### 2.6 Schema FAQPage
**Beneficio:** Las preguntas frecuentes aparecen expandidas en Google.

---

### 3. Sitemap XML Nativo

| URL | Contenido |
|-----|-----------|
| `/sitemap.xml` | Índice principal |
| `/sitemap-posts.xml` | Artículos del blog |
| `/sitemap-pages.xml` | Páginas estáticas |
| `/sitemap-products.xml` | Productos de WooCommerce |
| `/sitemap-categories.xml` | Categorías de productos |

**Acción requerida:** Enviar sitemap a Google Search Console.

---

### 4. Robots.txt Optimizado

```
User-agent: *
Allow: /
Disallow: /wp-admin/
Disallow: /cart/
Disallow: /checkout/
Disallow: /mi-cuenta/

Sitemap: https://globalpacificsas.com/sitemap.xml
```

---

### 5. Optimización de Rendimiento (Core Web Vitals)

| Optimización | Descripción |
|--------------|-------------|
| Critical CSS | Estilos críticos inline para carga rápida |
| Preload LCP | Precarga de imagen principal del slider |
| Preconnect | Conexión anticipada a Google Fonts y GTM |
| Lazy Loading | Carga diferida de imágenes |
| Defer Scripts | Scripts no bloqueantes |
| Fetchpriority | Prioridad alta para imagen LCP |

---

### 6. Breadcrumbs (Migas de Pan)

Implementados en:
- ✅ Páginas de producto
- ✅ Artículos del blog
- ✅ Páginas estáticas

Con Schema.org BreadcrumbList para Google.

---

### 7. Footer Estructurado

- Teléfono clicable (`tel:`)
- Email clicable (`mailto:`)
- Dirección con Schema PostalAddress
- Horarios de atención
- Widget de Google Reviews
- Redes sociales

---

### 8. Noindex Automático

Páginas excluidas de indexación:
- `/cart/` - Carrito
- `/checkout/` - Pago
- `/mi-cuenta/` - Cuenta de usuario
- `/facturas/` - Facturas
- `/garantias/` - Formulario de garantías
- `/devoluciones/` - Formulario de devoluciones
- Páginas de búsqueda
- Páginas 404

---

## ⚙️ Configuración Requerida

### Paso 1: Acceder a la Configuración

1. Ir a **WordPress Admin → GLOBAL**
2. Completar todos los campos de SEO

### Paso 2: Campos a Completar

#### Información de la Empresa
| Campo | Valor Sugerido |
|-------|----------------|
| Nombre de la Empresa | Global Pacific S.A.S |
| Descripción SEO | Equipos, accesorios y consumibles para piscinas, spas e industria. Bombas, filtros, químicos y más. Envíos a toda Colombia. |
| URL del Logo | https://globalpacificsas.com/wp-content/themes/global/img/logo.png |

#### Ubicación
| Campo | Valor |
|-------|-------|
| Calle y número | (Dirección exacta) |
| Ciudad | Bogotá |
| Departamento | Cundinamarca |
| Código Postal | (Si aplica) |
| País | CO |
| Latitud | (Obtener de Google Maps) |
| Longitud | (Obtener de Google Maps) |

**Cómo obtener coordenadas:**
1. Abrir Google Maps
2. Clic derecho en la ubicación
3. Copiar las coordenadas (ej: 4.6097, -74.0817)

#### Horarios
| Campo | Formato |
|-------|---------|
| Horario | Lu-Vi 08:00-18:00, Sa 09:00-13:00 |

#### Redes Sociales
| Campo | Ejemplo |
|-------|---------|
| Facebook | https://www.facebook.com/GlobalPacificSAS |
| Instagram | https://www.instagram.com/globalpacific |
| YouTube | https://www.youtube.com/channel/... |

#### Google Reviews
| Campo | Cómo Obtener |
|-------|--------------|
| Google Place ID | Buscar en [Place ID Finder](https://developers.google.com/maps/documentation/places/web-service/place-id) |
| Calificación | Ver en Google Maps (ej: 4.8) |
| Número de reseñas | Ver en Google Maps (ej: 150) |

#### Productos
| Campo | Valor |
|-------|-------|
| Mostrar precios en Schema | ✅ Activado |
| Código de moneda | COP |

---

## 📖 Guía de Uso

### Shortcode: Google Reviews
Mostrar el widget de Google Reviews en cualquier página:
```
[gp_google_reviews]
```

### Shortcode: Preguntas Frecuentes (FAQ)
Agregar preguntas con Schema automático:
```
[gp_faq question="¿Hacen envíos a todo el país?" answer="Sí, realizamos envíos a toda Colombia a través de transportadoras certificadas."]

[gp_faq question="¿Cuál es el tiempo de garantía?" answer="Todos nuestros productos tienen garantía de 1 año por defectos de fabricación."]

[gp_faq question="¿Aceptan pagos con tarjeta?" answer="Sí, aceptamos todas las tarjetas de crédito y débito, además de transferencias bancarias."]
```

### Atributos de Producto
Para que los atributos aparezcan en el Schema:
1. Ir a **Productos → Atributos**
2. Crear atributos como: Potencia, Voltaje, Capacidad, Material, etc.
3. Asignar atributos a cada producto
4. Marcar "Visible en la página del producto"

---

## 💡 Recomendaciones para el Cliente

### Alta Prioridad

#### 1. Optimizar Imágenes del Slider
**Problema:** Las imágenes grandes causan LCP lento (8.3s actual).

**Solución:**
- Redimensionar a máximo **1920x800px**
- Convertir a formato **WebP**
- Comprimir a **< 150KB** por imagen
- Herramienta recomendada: [Squoosh](https://squoosh.app/)

#### 2. Completar Descripciones de Productos
**Problema:** Muchos productos sin descripción afectan el SEO.

**Solución:**
- Cada producto debe tener descripción corta (1-2 oraciones)
- Descripción larga con características y beneficios
- Incluir palabras clave relevantes

#### 3. Agregar Atributos a Productos
**Beneficio:** Aparecen en Google como especificaciones.

**Atributos sugeridos:**
- Marca
- Potencia (HP, W)
- Voltaje (110V, 220V)
- Capacidad (litros, m³)
- Material
- Dimensiones
- Peso
- Color
- Garantía

#### 4. Solicitar Reseñas en Google
**Beneficio:** Las estrellas en Google aumentan clics.

**Acciones:**
- Enviar enlace de reseña a clientes satisfechos
- Responder a todas las reseñas (positivas y negativas)
- Meta: 50+ reseñas con 4.5+ estrellas

---

### Media Prioridad

#### 5. Crear Contenido de Blog
**Beneficio:** Atrae tráfico orgánico y posiciona palabras clave.

**Temas sugeridos:**
- "Cómo mantener tu piscina en verano"
- "Guía de químicos para piscinas"
- "Diferencias entre bombas de 1HP y 1.5HP"
- "Cómo elegir el filtro correcto para tu piscina"
- "Mantenimiento preventivo de equipos de piscina"

**Frecuencia recomendada:** 2-4 artículos por mes.

#### 6. Crear Páginas de FAQ
**Beneficio:** Aparecen expandidas en Google.

**Páginas sugeridas:**
- `/preguntas-frecuentes/` - General
- `/garantias-faq/` - Sobre garantías
- `/envios-faq/` - Sobre envíos

#### 7. Optimizar Categorías
**Acciones:**
- Agregar descripción a cada categoría
- Usar imágenes de categoría optimizadas
- Crear jerarquía lógica (Piscinas > Bombas > Bombas 1HP)

---

### Baja Prioridad (Mejora Continua)

#### 8. Enlaces Internos
- Enlazar productos relacionados
- Enlazar desde blog a productos
- Crear páginas de "Guías de compra"

#### 9. Velocidad del Servidor
- Activar caché de WP Fastest Cache
- Usar CDN de Cloudflare
- Optimizar base de datos

#### 10. Google Search Console
- Verificar propiedad
- Enviar sitemap
- Monitorear errores de rastreo
- Revisar Core Web Vitals

---

## ✅ Checklist de Verificación

### Después de Subir los Archivos

- [ ] Limpiar caché de WP Fastest Cache
- [ ] Limpiar caché de Cloudflare (si aplica)
- [ ] Ir a **Ajustes → Enlaces permanentes** y guardar (flush rewrite rules)
- [ ] Completar todos los campos en **GLOBAL → Settings**

### Verificar Funcionamiento

- [ ] Abrir código fuente y buscar `<!-- SEO Meta Tags - Global Pacific`
- [ ] Verificar que NO aparezca `noindex` en páginas importantes
- [ ] Probar compartir un producto en Facebook (debe mostrar imagen)
- [ ] Verificar Schema en [Rich Results Test](https://search.google.com/test/rich-results)

### Google Search Console

- [ ] Verificar propiedad del sitio
- [ ] Enviar sitemap: `https://globalpacificsas.com/sitemap.xml`
- [ ] Solicitar indexación de páginas principales
- [ ] Revisar errores de cobertura

---

## 🔧 Herramientas de Monitoreo

### Gratuitas

| Herramienta | URL | Uso |
|-------------|-----|-----|
| Google Search Console | [search.google.com/search-console](https://search.google.com/search-console) | Monitoreo de indexación |
| Google PageSpeed | [pagespeed.web.dev](https://pagespeed.web.dev) | Velocidad y Core Web Vitals |
| Rich Results Test | [search.google.com/test/rich-results](https://search.google.com/test/rich-results) | Verificar Schema |
| Schema Validator | [validator.schema.org](https://validator.schema.org) | Validar datos estructurados |
| Mobile-Friendly Test | [search.google.com/test/mobile-friendly](https://search.google.com/test/mobile-friendly) | Compatibilidad móvil |

### De Pago (Opcionales)

| Herramienta | Uso |
|-------------|-----|
| Ahrefs | Análisis de backlinks y keywords |
| SEMrush | Auditoría SEO completa |
| Screaming Frog | Rastreo técnico del sitio |

---

## 📁 Archivos del Sistema SEO

| Archivo | Descripción |
|---------|-------------|
| `inc/seo-functions.php` | Meta tags, Schema básico, Sitemap, Robots.txt |
| `inc/seo-advanced.php` | LocalBusiness, Reviews, FAQ, Atributos |
| `inc/critical-css.php` | CSS crítico para Core Web Vitals |
| `header.php` | Preload LCP, Preconnect |
| `footer.php` | Información estructurada |
| `single.php` | Breadcrumbs en posts |
| `woocommerce/content-single-product.php` | Breadcrumbs en productos |
| `css/style.css` | Estilos de breadcrumbs y FAQ |

---

## 📞 Soporte

Para dudas o problemas con el sistema SEO, contactar al equipo de desarrollo.

**Desarrollado por Optimus 3D**  
[optimus3d.com](http://optimus3d.com)

---

*Última actualización: Junio 2026*
