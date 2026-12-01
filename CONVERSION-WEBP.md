# 🖼️ Guía de Conversión de Imágenes a WebP

## Por qué WebP?
- **Menor tamaño:** 25-35% más pequeño que JPEG/PNG
- **Mejor calidad:** Misma calidad visual con menos bytes
- **Soporte amplio:** Compatible con todos los navegadores modernos
- **Optimizado para web:** Ideal para sitios de e-commerce

## 📏 Especificaciones para Banners de Black Friday

### Dimensiones Recomendadas
- **Proporción:** 2:3 (portrait)
- **Tamaño óptimo:** 800x1200px
- **Tamaño mínimo:** 600x900px
- **Tamaño máximo:** 1000x1500px

### Calidad
- **Recomendada:** 75-80%
- **Mínima aceptable:** 60%
- **Alta calidad:** 85%

## 🛠️ Métodos de Conversión

### Opción 1: Online (Más Fácil)
Usa servicios web gratuitos:

1. **Squoosh.app** (Recomendado)
   - URL: https://squoosh.app/
   - Ventajas: Control total de calidad, preview en tiempo real
   - Pasos:
     1. Abre https://squoosh.app/
     2. Arrastra tu imagen
     3. Selecciona "WebP" en el panel derecho
     4. Ajusta calidad a 75-80%
     5. Descarga

2. **CloudConvert**
   - URL: https://cloudconvert.com/jpg-to-webp
   - Ventajas: Conversión en lote
   - Acepta: JPG, PNG, GIF

3. **Online-Convert**
   - URL: https://image.online-convert.com/convert-to-webp
   - Ventajas: Opciones avanzadas de compresión

### Opción 2: Photoshop/GIMP

#### Photoshop (CS6+)
1. Instalar plugin WebP: https://github.com/webmproject/WebPShop
2. Abrir imagen
3. File → Export → Save for Web
4. Seleccionar formato WebP
5. Ajustar calidad al 75-80%
6. Guardar

#### GIMP (Gratuito)
1. Descargar GIMP: https://www.gimp.org/
2. Abrir imagen
3. File → Export As
4. Cambiar extensión a .webp
5. En opciones, seleccionar calidad 75-80%
6. Export

### Opción 3: Línea de Comandos (Avanzado)

#### Instalar herramientas
```bash
# macOS (con Homebrew)
brew install webp

# Ubuntu/Debian
sudo apt-get install webp

# Windows (con Chocolatey)
choco install webp
```

#### Convertir una imagen
```bash
cwebp -q 80 input.jpg -o output.webp
```

#### Convertir múltiples imágenes
```bash
# Convertir todos los JPG en la carpeta
for file in *.jpg; do
    cwebp -q 80 "$file" -o "${file%.jpg}.webp"
done
```

#### Script completo para 12 banners
```bash
#!/bin/bash

# Crear carpeta de salida
mkdir -p webp-output

# Convertir con nombres específicos
for i in {1..12}; do
    if [ -f "banner-$i.jpg" ]; then
        cwebp -q 80 "banner-$i.jpg" -o "webp-output/banner-$i.webp"
        echo "✓ Convertido: banner-$i.webp"
    elif [ -f "banner-$i.png" ]; then
        cwebp -q 80 "banner-$i.png" -o "webp-output/banner-$i.webp"
        echo "✓ Convertido: banner-$i.webp"
    fi
done

echo "Conversión completada!"
```

### Opción 4: Herramientas Dedicadas

#### XnConvert (Gratuito, Multiplataforma)
1. Descargar: https://www.xnview.com/en/xnconvert/
2. Agregar imágenes
3. Seleccionar "Output" tab
4. Formato: WebP
5. Calidad: 80
6. Convert

## 📐 Redimensionar Imágenes

### Antes de convertir, asegúrate de:
1. **Recortar** al aspecto ratio 2:3
2. **Redimensionar** a 800x1200px
3. **Optimizar** colores si es necesario

### Herramientas para redimensionar:
- **Online:** iloveimg.com/resize-image
- **Mac:** Preview (Tools → Adjust Size)
- **Windows:** Paint, IrfanView
- **Línea de comandos:** ImageMagick

#### ImageMagick (Redimensionar y convertir)
```bash
# Instalar ImageMagick
brew install imagemagick  # macOS
sudo apt-get install imagemagick  # Linux

# Redimensionar y convertir en un paso
convert input.jpg -resize 800x1200^ -gravity center -extent 800x1200 output.webp
```

## ✅ Checklist de Calidad

Antes de subir tus banners, verifica:

- [ ] Formato: .webp
- [ ] Proporción: 2:3 (portrait)
- [ ] Dimensiones: 800x1200px (o proporcional)
- [ ] Calidad: 75-80%
- [ ] Tamaño archivo: < 150KB por imagen
- [ ] Nombres: banner-1.webp hasta banner-12.webp
- [ ] Preview: Verificar que se vean bien en diferentes dispositivos

## 📊 Comparación de Tamaños

Ejemplo con una imagen de 800x1200px:

| Formato | Tamaño Típico | Reducción |
|---------|--------------|-----------|
| JPG (alta calidad) | 250 KB | - |
| PNG-24 | 800 KB | - |
| **WebP (80%)** | **~120 KB** | 52% vs JPG |
| WebP (60%) | ~80 KB | 68% vs JPG |

## 🎯 Recomendaciones Finales

### Para mejores resultados:
1. Usa imágenes originales de alta resolución
2. No conviertas de JPG comprimido a WebP
3. Mantén el texto legible en los banners
4. Prueba diferentes niveles de calidad (75-85%)
5. Verifica en móvil antes de publicar

### Nombres de archivo correctos:
```
✓ banner-1.webp
✓ banner-2.webp
✓ descuento-piscinas.webp

✗ Banner 1.webp (espacio)
✗ banner_1.jpg (formato incorrecto)
✗ BANNER-1.WEBP (mayúsculas)
```

## 🔍 Verificación

### Comprobar calidad del WebP:
```bash
# Ver información de la imagen
webpinfo banner-1.webp

# Ver tamaño
ls -lh banner-1.webp
```

### Test visual:
Abre la imagen en Chrome o Firefox y verifica:
- Nitidez del texto
- Calidad de gradientes
- Colores precisos
- Sin artefactos de compresión

---

**¿Necesitas ayuda?** Consulta BLACK-FRIDAY-README.md para más información sobre el sistema de Black Friday.
