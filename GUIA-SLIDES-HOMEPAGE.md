# Guía: Sistema de Slides del Homepage

Sistema completo para gestionar los slides del homepage principal con soporte para imágenes responsive (desktop/mobile) y videos.

## 📋 Características

- ✅ Gestión desde el admin de WordPress (sin editar código)
- ✅ Soporte para **imágenes** y **videos**
- ✅ **Imágenes responsive**: diferentes para desktop y mobile
- ✅ **Videos responsive**: diferentes para desktop y mobile
- ✅ Enlaces opcionales (clickeable)
- ✅ Sistema de ordenamiento
- ✅ Activar/desactivar slides sin eliminarlos
- ✅ Preview en la lista de slides
- ✅ Interfaz intuitiva con media uploader

## 🚀 Cómo Usar

### 1. Acceder al Gestor de Slides

1. Inicia sesión en el admin de WordPress
2. En el menú lateral, busca **"Slides Homepage"** (icono de imágenes)
3. Haz clic para ver todos los slides

### 2. Crear un Nuevo Slide

1. Click en **"Agregar Nuevo"**
2. Ingresa un **título** (solo para referencia interna, no se muestra públicamente)
3. Configura los campos:

#### **Estado del Slide**
- ☑️ **Slide Activo**: Marca para que aparezca en el homepage
- Campo **Orden**: Número para ordenar (0 = primero, 1 = segundo, etc.)

#### **Tipo de Slide**
Selecciona entre:
- **Imagen**: Para slides estáticos
- **Video**: Para slides con video en autoplay

---

### 3. Configurar Slide de Imagen

Si seleccionaste "Imagen":

#### **Imagen Desktop** (obligatorio)
- Click en "Subir Imagen"
- Selecciona o sube una imagen de tu biblioteca
- **Recomendado**: 1920x800px
- Esta imagen se mostrará en pantallas grandes

#### **Imagen Mobile** (opcional)
- Click en "Subir Imagen"
- Selecciona una imagen optimizada para móviles
- **Recomendado**: 768x1024px (vertical)
- Si no subes imagen mobile, se usará la de desktop

**💡 Tip**: Usa imágenes mobile verticales para mejor visualización en celulares.

---

### 4. Configurar Slide de Video

Si seleccionaste "Video":

#### **Video Desktop** (obligatorio)
- Click en "Subir Video"
- Sube un video MP4 a la biblioteca de medios
- Pega la URL del video
- El video se reproducirá en loop y muted (sin sonido)

#### **Video Mobile** (opcional)
- Sube un video optimizado para móviles (más liviano)
- Si no subes video mobile, se usará el de desktop

#### **Imagen Poster** (recomendado)
- Imagen que se muestra mientras carga el video
- Mejora la experiencia de usuario
- Usa la misma proporción que el video

**⚠️ Importante**: Los videos deben ser formato **MP4** y no muy pesados (máx 10-15MB).

---

### 5. Configurar Enlaces (Opcional)

Si quieres que el slide sea clickeable:

#### **Enlace del Slide**
- Pega la URL completa (ej: `https://globalpacificsas.com/productos/`)
- Deja vacío si no quieres que sea clickeable

#### **Abrir enlace en**
- **Misma ventana**: Abre en la pestaña actual
- **Nueva ventana**: Abre en nueva pestaña

---

### 6. Publicar el Slide

1. Verifica que **"Slide Activo"** esté marcado
2. Click en **"Publicar"**
3. El slide aparecerá automáticamente en el homepage

---

## 📊 Gestionar Slides Existentes

En la lista de "Todos los Slides" verás columnas útiles:

| Columna | Descripción |
|---------|-------------|
| **Tipo** | Icono de imagen 🖼️ o video 🎥 |
| **Orden** | Número de posición (editable) |
| **Estado** | ● Activo (verde) / ● Inactivo (rojo) |
| **Preview** | Miniatura del slide |

### Acciones Rápidas
- **Editar**: Modificar cualquier campo del slide
- **Papelera**: Eliminar el slide (reversible)
- **Click en columna Orden/Estado**: Ordenar la lista

---

## 🎯 Mejores Prácticas

### Imágenes
- **Formato**: WebP o JPG (optimizados)
- **Peso**: Máximo 500KB por imagen
- **Desktop**: 1920x800px (horizontal)
- **Mobile**: 768x1024px (vertical)
- Usa [TinyPNG](https://tinypng.com/) para comprimir

### Videos
- **Formato**: MP4 (H.264)
- **Peso**: Máximo 10-15MB
- **Duración**: 10-30 segundos ideales
- Considera video mobile más corto/liviano
- Siempre agrega imagen poster

### Orden de Slides
- Usa números con espacios (0, 10, 20, 30...)
- Facilita insertar slides entre otros
- Ejemplo: Para insertar entre 10 y 20, usa 15

### Performance
- **No subas más de 5-6 slides** (afecta velocidad)
- Desactiva slides temporales en vez de eliminarlos
- Usa lazy loading (automático en imágenes)

---

## 🔧 Solución de Problemas

### El slide no aparece en el homepage
1. Verifica que **"Slide Activo"** esté marcado ☑️
2. Verifica que el slide esté **Publicado**
3. Verifica que tenga imagen desktop o video desktop
4. Limpia la caché del sitio (Cloudflare, plugins de caché)

### La imagen mobile no se muestra
- Si dejaste vacía "Imagen Mobile", se usa la desktop (esto es normal)
- Verifica la URL de la imagen mobile

### El video no se reproduce
1. Verifica que sea formato **MP4**
2. Sube el video a WordPress (no uses enlaces externos de YouTube/Vimeo)
3. Los videos en móviles pueden no reproducirse por restricciones del navegador
4. Asegúrate de tener imagen poster como respaldo

### Los slides no están en el orden correcto
- Edita cada slide y ajusta el campo "Orden"
- Menor número = aparece primero
- Click en la columna "Orden" en la lista para ordenar

### Error de memoria (memoria agotada)
- Este fue el problema con Google Listings & Ads
- El sistema de slides es ligero y no debería causar problemas
- Si ocurre, reduce el tamaño de imágenes/videos

---

## 📁 Archivos del Sistema

Si necesitas soporte técnico, estos son los archivos involucrados:

```
/inc/post-types/slide.php          → Custom Post Type
/inc/slide-meta.php                → Metaboxes del admin
/inc/slide-render.php              → Renderizado en frontend
/front-page.php (líneas 50-55)    → Donde se muestran los slides
```

---

## 🎨 Personalización CSS

Los estilos están en `/inc/slide-render.php`. Para personalizarlos:

```css
/* Modificar altura mínima */
@media (min-width: 768px) {
    #carouselSlides .carousel-item {
        min-height: 500px; /* Cambiar de 400px a 500px */
    }
}

/* Cambiar velocidad de transición */
#carouselSlides .carousel-item {
    transition: opacity 0.8s ease-in-out; /* De 0.6s a 0.8s */
}

/* Cambiar color de indicadores */
#carouselSlides .carousel-indicators li.active {
    background-color: #0073aa; /* Color de tu marca */
}
```

---

## 🔄 Migración desde Sistema Anterior

El sistema anterior usaba galerías de bloques de WordPress. Ahora tienes dos opciones:

### Opción A: Mantener ambos sistemas
El código tiene fallback automático. Si no hay slides del nuevo sistema, muestra el carousel antiguo.

### Opción B: Migrar completamente
1. Crea slides nuevos para cada imagen del carousel antiguo
2. Sube las mismas imágenes que tenías
3. Una vez listos, los nuevos slides reemplazarán automáticamente al carousel antiguo

---

## ⚡ Changelog de Funcionalidades

- ✅ Custom Post Type "Slides"
- ✅ Metaboxes con media uploader
- ✅ Soporte para imágenes desktop/mobile
- ✅ Soporte para videos desktop/mobile
- ✅ Enlaces opcionales con target configurable
- ✅ Sistema de orden personalizable
- ✅ Activar/desactivar slides
- ✅ Columnas personalizadas en lista
- ✅ Preview de imágenes en lista
- ✅ Carousel responsive con Bootstrap
- ✅ Fallback automático a carousel antiguo
- ✅ CSS optimizado para performance
- ✅ Lazy loading en imágenes
- ✅ GPU acceleration para videos

---

## 📞 Soporte

Si tienes problemas o preguntas:
1. Revisa esta guía completa
2. Verifica la sección "Solución de Problemas"
3. Contacta al desarrollador con detalles específicos del error

---

**Versión**: 1.0  
**Fecha**: Diciembre 2024  
**Compatibilidad**: WordPress 5.0+ / WooCommerce 3.0+
