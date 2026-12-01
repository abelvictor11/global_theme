#!/bin/bash

# Script de configuración para Black Friday
# Este script crea la estructura de carpetas necesaria

echo "🔥 Configurando estructura para Black Friday..."

# Colores para output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Obtener el directorio del script
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"

# Determinar la ruta de wp-content
# Asumiendo estructura estándar de WordPress
WP_CONTENT_DIR="$SCRIPT_DIR/../../../uploads/black-friday"

echo "${YELLOW}Creando carpeta para banners de Black Friday...${NC}"

# Crear directorio si no existe
mkdir -p "$WP_CONTENT_DIR"

if [ $? -eq 0 ]; then
    echo "${GREEN}✓ Carpeta creada: $WP_CONTENT_DIR${NC}"
else
    echo "❌ Error al crear la carpeta"
    exit 1
fi

# Crear archivo de ejemplo con instrucciones
cat > "$WP_CONTENT_DIR/README.txt" << EOF
Black Friday - Carpeta de Banners
==================================

Sube aquí tus 12 banners en formato .webp

Nombres de archivo sugeridos:
- banner-1.webp
- banner-2.webp
- banner-3.webp
- banner-4.webp
- banner-5.webp
- banner-6.webp
- banner-7.webp
- banner-8.webp
- banner-9.webp
- banner-10.webp
- banner-11.webp
- banner-12.webp

Especificaciones:
- Formato: WebP
- Proporción: 2:3 (portrait)
- Tamaño recomendado: 800x1200px
- Calidad: 60-80% para optimización web

Después de subir los archivos:
1. Abre front-page.php
2. Cambia: \$BLACK_FRIDAY_MODE = true;
3. Guarda y verifica el sitio

EOF

echo "${GREEN}✓ Archivo de instrucciones creado${NC}"

# Crear archivos placeholder para los 12 banners (opcional)
echo ""
echo "${YELLOW}Estructura de carpetas lista!${NC}"
echo ""
echo "📁 Ubicación: $WP_CONTENT_DIR"
echo ""
echo "Próximos pasos:"
echo "1. Sube tus 12 banners .webp a: $WP_CONTENT_DIR"
echo "2. Edita front-page.php y cambia \$BLACK_FRIDAY_MODE = true"
echo "3. Personaliza los enlaces en template/black-friday-banners.php"
echo ""
echo "${GREEN}✓ Configuración completada!${NC}"
