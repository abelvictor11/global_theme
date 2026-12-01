# 🛠️ Comandos Útiles - Black Friday

## Scripts de Verificación

### Verificar Sistema Completo
```bash
./verificar-black-friday.sh
```
Este script verifica:
- Archivos del sistema
- Configuración
- Imágenes de banners
- Video hero (opcional)
- Permisos

### Crear Estructura de Carpetas
```bash
./setup-black-friday.sh
```
Crea la carpeta `/wp-content/uploads/black-friday/` y el archivo de instrucciones.

---

## Conversión de Imágenes a WebP

### Convertir una imagen
```bash
cwebp -q 80 banner-original.jpg -o banner-1.webp
```

### Convertir todas las imágenes JPG en una carpeta
```bash
for file in *.jpg; do
    cwebp -q 80 "$file" -o "${file%.jpg}.webp"
done
```

### Convertir con nombres específicos
```bash
for i in {1..12}; do
    if [ -f "imagen-$i.jpg" ]; then
        cwebp -q 80 "imagen-$i.jpg" -o "banner-$i.webp"
    fi
done
```

### Redimensionar y convertir (con ImageMagick)
```bash
# Redimensionar a 800x1200px y convertir a webp
convert input.jpg -resize 800x1200^ -gravity center -extent 800x1200 output.webp
```

### Batch con ImageMagick
```bash
for i in {1..12}; do
    convert "imagen-$i.jpg" -resize 800x1200^ -gravity center -extent 800x1200 "banner-$i.webp"
done
```

---

## Optimización de Videos

### Crear video optimizado para hero
```bash
# MP4 optimizado
ffmpeg -i input.mov \
    -c:v libx264 \
    -crf 28 \
    -preset slow \
    -c:a aac \
    -b:a 128k \
    -movflags +faststart \
    hero-video.mp4

# WebM (alternativa)
ffmpeg -i input.mov \
    -c:v libvpx-vp9 \
    -crf 30 \
    -b:v 0 \
    -c:a libopus \
    -b:a 128k \
    hero-video.webm
```

### Crear poster del video
```bash
ffmpeg -i hero-video.mp4 -ss 00:00:01 -vframes 1 video-poster.jpg
```

### Reducir duración del video
```bash
# Tomar primeros 15 segundos
ffmpeg -i input.mp4 -t 15 -c copy output.mp4
```

### Crear loop perfecto
```bash
# Fade in/out para transición suave
ffmpeg -i input.mp4 \
    -vf "fade=t=in:st=0:d=0.5,fade=t=out:st=14.5:d=0.5" \
    -t 15 \
    hero-video-loop.mp4
```

---

## Gestión de Archivos

### Listar banners y sus tamaños
```bash
ls -lh wp-content/uploads/black-friday/banner-*.webp
```

### Verificar tamaño total de imágenes
```bash
du -sh wp-content/uploads/black-friday/
```

### Encontrar imágenes grandes (>200KB)
```bash
find wp-content/uploads/black-friday/ -name "*.webp" -size +200k -exec ls -lh {} \;
```

### Copiar banners a carpeta de producción
```bash
# Desde carpeta local a servidor
scp banner-*.webp usuario@servidor:/ruta/wp-content/uploads/black-friday/
```

---

## WordPress

### Limpiar caché (si usas plugin de caché)

**WP Super Cache:**
```bash
wp cache flush
```

**W3 Total Cache:**
```bash
wp w3-total-cache flush all
```

**Desde wp-cli:**
```bash
wp cache flush
wp transient delete --all
```

### Verificar permalink structure
```bash
wp rewrite flush
```

### Listar páginas
```bash
wp post list --post_type=page
```

---

## Git (Control de Versiones)

### Crear backup antes de cambios
```bash
# Crear rama de backup
git checkout -b backup-antes-black-friday

# Commit de estado actual
git add .
git commit -m "Backup antes de implementar Black Friday"

# Volver a rama principal
git checkout main
```

### Implementar Black Friday
```bash
# Crear rama para Black Friday
git checkout -b black-friday-2024

# Agregar cambios
git add front-page.php template/black-friday-banners.php
git commit -m "Implementar sistema de Black Friday"
```

### Revertir cambios si algo sale mal
```bash
# Ver últimos commits
git log --oneline

# Revertir a commit específico
git revert <commit-hash>

# O resetear completamente (¡cuidado!)
git reset --hard HEAD~1
```

---

## Testing y Debugging

### Ver errores de PHP
```bash
tail -f /var/log/apache2/error.log
# o
tail -f /var/log/nginx/error.log
```

### Verificar sintaxis de PHP
```bash
php -l front-page.php
php -l template/black-friday-banners.php
```

### Test de carga de imágenes
```bash
# Tiempo de respuesta de una imagen
curl -o /dev/null -s -w '%{time_total}\n' https://tusitio.com/wp-content/uploads/black-friday/banner-1.webp
```

### Test de velocidad de página
```bash
# Con curl
curl -o /dev/null -s -w 'Total: %{time_total}s\n' https://tusitio.com/

# O usar herramientas online:
# https://pagespeed.web.dev/
# https://gtmetrix.com/
```

---

## Servidor Web

### Reiniciar Apache
```bash
sudo service apache2 restart
# o
sudo systemctl restart apache2
```

### Reiniciar Nginx
```bash
sudo service nginx restart
# o
sudo systemctl restart nginx
```

### Ver logs de acceso
```bash
tail -f /var/log/apache2/access.log | grep "black-friday"
```

---

## Búsqueda y Reemplazo

### Buscar texto en archivos
```bash
grep -r "BLACK_FRIDAY_MODE" .
```

### Buscar y reemplazar en archivo
```bash
# En macOS
sed -i '' 's/BLACK_FRIDAY_MODE = false/BLACK_FRIDAY_MODE = true/' front-page.php

# En Linux
sed -i 's/BLACK_FRIDAY_MODE = false/BLACK_FRIDAY_MODE = true/' front-page.php
```

### Buscar archivos modificados recientemente
```bash
find . -type f -mtime -1
```

---

## Base de Datos (MySQL/MariaDB)

### Backup de base de datos
```bash
wp db export backup-antes-black-friday.sql
```

### Buscar opciones de WordPress
```bash
wp option get BLACK_FRIDAY_MODE
```

### Actualizar opción (si usas opciones de WP)
```bash
wp option update BLACK_FRIDAY_MODE true
```

---

## Monitoreo en Tiempo Real

### Ver cambios en archivos
```bash
watch -n 2 ls -lh wp-content/uploads/black-friday/
```

### Monitor de uso de disco
```bash
df -h
```

### Monitor de memoria
```bash
free -h
```

---

## Activación Rápida

### Script para activar Black Friday
```bash
#!/bin/bash
# activar-black-friday.sh

# Backup
cp front-page.php front-page.php.backup

# Activar
sed -i 's/BLACK_FRIDAY_MODE = false/BLACK_FRIDAY_MODE = true/' front-page.php

# Limpiar caché
wp cache flush

echo "✅ Black Friday activado!"
```

### Script para desactivar
```bash
#!/bin/bash
# desactivar-black-friday.sh

# Desactivar
sed -i 's/BLACK_FRIDAY_MODE = true/BLACK_FRIDAY_MODE = false/' front-page.php

# Limpiar caché
wp cache flush

echo "✅ Black Friday desactivado - Homepage normal restaurado"
```

---

## Seguridad

### Verificar permisos de archivos
```bash
# Archivos deben ser 644
find . -type f -exec chmod 644 {} \;

# Directorios deben ser 755
find . -type d -exec chmod 755 {} \;

# PHP files
chmod 644 front-page.php template/*.php
```

### Backup completo antes de cambios
```bash
# Crear archivo tar.gz
tar -czf backup-$(date +%Y%m%d).tar.gz \
    front-page.php \
    template/black-friday-banners.php \
    wp-content/uploads/black-friday/
```

---

## Troubleshooting Rápido

### Problema: Imágenes no cargan

```bash
# Verificar que existan
ls -la wp-content/uploads/black-friday/

# Verificar permisos
chmod 644 wp-content/uploads/black-friday/*.webp

# Verificar ownership
sudo chown www-data:www-data wp-content/uploads/black-friday/*.webp
```

### Problema: Cambios no se ven

```bash
# Limpiar todo el caché
wp cache flush
wp transient delete --all

# Reiniciar servidor
sudo service apache2 restart
```

### Problema: Error 500

```bash
# Ver últimos errores
tail -50 /var/log/apache2/error.log

# Verificar sintaxis PHP
php -l front-page.php
```

---

## Comandos de Desarrollo

### Servidor local de desarrollo
```bash
# PHP built-in server
php -S localhost:8000

# Con watch para auto-reload
npm run dev
```

### Compilar CSS (si usas preprocessadores)
```bash
# Si usas Sass
sass --watch scss:css

# Si usas Less
lessc styles.less styles.css
```

---

## Utilidades

### Crear lista de banners automáticamente
```bash
#!/bin/bash
for i in {1..12}; do
    echo "array("
    echo "    'image' => '/wp-content/uploads/black-friday/banner-$i.webp',"
    echo "    'alt' => 'Descuento Black Friday $i',"
    echo "    'link' => '/productos/',"
    echo "),"
done
```

### Verificar URLs rotas
```bash
# Instalar broken-link-checker (npm)
npm install -g broken-link-checker

# Verificar sitio
blc https://tusitio.com -ro
```

---

## Documentación Rápida

### Ver resumen de sistema
```bash
cat RESUMEN-BLACK-FRIDAY.md
```

### Buscar en documentación
```bash
grep -i "video" *.md
```

---

**Tip:** Guarda estos comandos en un archivo y tenlos a mano durante la implementación de Black Friday.

Para más información detallada, consulta:
- `BLACK-FRIDAY-README.md`
- `RESUMEN-BLACK-FRIDAY.md`
- `AGREGAR-HERO-VIDEO.md`
