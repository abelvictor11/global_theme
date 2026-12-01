#!/bin/bash

# Script de Verificación de Black Friday
# Verifica que todos los archivos y configuraciones estén listos

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Contadores
PASS=0
FAIL=0
WARN=0

# Banner
echo ""
echo "╔══════════════════════════════════════════════════════════╗"
echo "║                                                          ║"
echo "║     🔥 BLACK FRIDAY - SCRIPT DE VERIFICACIÓN 🔥          ║"
echo "║                                                          ║"
echo "╚══════════════════════════════════════════════════════════╝"
echo ""

# Directorio base
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
WP_UPLOADS="../../../uploads/black-friday"

# Función para verificar archivos
check_file() {
    if [ -f "$1" ]; then
        echo -e "${GREEN}✓${NC} $2"
        ((PASS++))
        return 0
    else
        echo -e "${RED}✗${NC} $2 - ${RED}NO ENCONTRADO${NC}"
        ((FAIL++))
        return 1
    fi
}

# Función para verificar directorios
check_dir() {
    if [ -d "$1" ]; then
        echo -e "${GREEN}✓${NC} $2"
        ((PASS++))
        return 0
    else
        echo -e "${YELLOW}⚠${NC} $2 - ${YELLOW}NO ENCONTRADO${NC}"
        ((WARN++))
        return 1
    fi
}

# Función para verificar contenido de archivo
check_content() {
    if grep -q "$2" "$1" 2>/dev/null; then
        echo -e "${GREEN}✓${NC} $3"
        ((PASS++))
        return 0
    else
        echo -e "${RED}✗${NC} $3 - ${RED}NO ENCONTRADO${NC}"
        ((FAIL++))
        return 1
    fi
}

echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo "${BLUE}1. VERIFICANDO ARCHIVOS DEL SISTEMA${NC}"
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo ""

# Verificar archivos principales
check_file "$SCRIPT_DIR/front-page.php" "front-page.php (archivo principal)"
check_file "$SCRIPT_DIR/template/black-friday-banners.php" "template/black-friday-banners.php"
check_file "$SCRIPT_DIR/template/hero-video-black-friday.php" "template/hero-video-black-friday.php (opcional)"

echo ""
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo "${BLUE}2. VERIFICANDO ARCHIVOS DE DOCUMENTACIÓN${NC}"
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo ""

check_file "$SCRIPT_DIR/BLACK-FRIDAY-README.md" "BLACK-FRIDAY-README.md"
check_file "$SCRIPT_DIR/RESUMEN-BLACK-FRIDAY.md" "RESUMEN-BLACK-FRIDAY.md"
check_file "$SCRIPT_DIR/CONVERSION-WEBP.md" "CONVERSION-WEBP.md"
check_file "$SCRIPT_DIR/AGREGAR-HERO-VIDEO.md" "AGREGAR-HERO-VIDEO.md"
check_file "$SCRIPT_DIR/EJEMPLO-CONFIGURACION-BANNERS.php" "EJEMPLO-CONFIGURACION-BANNERS.php"

echo ""
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo "${BLUE}3. VERIFICANDO CONFIGURACIÓN${NC}"
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo ""

# Verificar variable de control
if check_content "$SCRIPT_DIR/front-page.php" "BLACK_FRIDAY_MODE" "Variable \$BLACK_FRIDAY_MODE definida"; then
    # Verificar si está activada
    if grep -q "BLACK_FRIDAY_MODE = true" "$SCRIPT_DIR/front-page.php" 2>/dev/null; then
        echo -e "  ${YELLOW}⚠${NC} Modo Black Friday: ${YELLOW}ACTIVADO${NC}"
        echo -e "    ${YELLOW}El sitio está en modo Black Friday${NC}"
        ((WARN++))
    else
        echo -e "  ${GREEN}✓${NC} Modo Black Friday: ${GREEN}DESACTIVADO${NC}"
        echo -e "    ${GREEN}Listo para activar cuando lo necesites${NC}"
        ((PASS++))
    fi
fi

# Verificar inclusión del template
check_content "$SCRIPT_DIR/front-page.php" "get_template_part('template/black-friday-banners')" "Template de banners incluido en front-page.php"

echo ""
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo "${BLUE}4. VERIFICANDO CARPETA DE IMÁGENES${NC}"
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo ""

# Verificar carpeta de uploads
if check_dir "$SCRIPT_DIR/$WP_UPLOADS" "Carpeta black-friday en uploads"; then
    # Contar banners
    BANNER_COUNT=$(ls -1 "$SCRIPT_DIR/$WP_UPLOADS"/banner-*.webp 2>/dev/null | wc -l | tr -d ' ')
    
    if [ "$BANNER_COUNT" -eq 12 ]; then
        echo -e "${GREEN}✓${NC} 12 banners encontrados (completo)"
        ((PASS++))
    elif [ "$BANNER_COUNT" -gt 0 ]; then
        echo -e "${YELLOW}⚠${NC} Solo $BANNER_COUNT banners encontrados (se necesitan 12)"
        echo -e "  ${YELLOW}Faltan $(( 12 - BANNER_COUNT )) banners${NC}"
        ((WARN++))
    else
        echo -e "${RED}✗${NC} No se encontraron banners"
        echo -e "  ${RED}Sube 12 archivos: banner-1.webp hasta banner-12.webp${NC}"
        ((FAIL++))
    fi
    
    # Listar banners encontrados
    if [ "$BANNER_COUNT" -gt 0 ]; then
        echo ""
        echo "  Banners encontrados:"
        for i in {1..12}; do
            if [ -f "$SCRIPT_DIR/$WP_UPLOADS/banner-$i.webp" ]; then
                SIZE=$(du -h "$SCRIPT_DIR/$WP_UPLOADS/banner-$i.webp" | cut -f1)
                echo -e "    ${GREEN}✓${NC} banner-$i.webp ($SIZE)"
            else
                echo -e "    ${RED}✗${NC} banner-$i.webp - FALTANTE"
            fi
        done
    fi
else
    echo -e "  ${YELLOW}Crear carpeta con:${NC}"
    echo -e "  ${YELLOW}./setup-black-friday.sh${NC}"
fi

echo ""
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo "${BLUE}5. VERIFICANDO VIDEO HERO (OPCIONAL)${NC}"
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo ""

# Verificar video hero (opcional)
if [ -f "$SCRIPT_DIR/$WP_UPLOADS/hero-video.mp4" ]; then
    SIZE=$(du -h "$SCRIPT_DIR/$WP_UPLOADS/hero-video.mp4" | cut -f1)
    echo -e "${GREEN}✓${NC} hero-video.mp4 encontrado ($SIZE)"
    ((PASS++))
else
    echo -e "${YELLOW}⚠${NC} hero-video.mp4 no encontrado (opcional)"
    echo -e "  ${YELLOW}El hero video es opcional, pero recomendado para más impacto${NC}"
    ((WARN++))
fi

if [ -f "$SCRIPT_DIR/$WP_UPLOADS/video-poster.jpg" ]; then
    echo -e "${GREEN}✓${NC} video-poster.jpg encontrado (poster del video)"
    ((PASS++))
else
    if [ -f "$SCRIPT_DIR/$WP_UPLOADS/hero-video.mp4" ]; then
        echo -e "${YELLOW}⚠${NC} video-poster.jpg no encontrado"
        echo -e "  ${YELLOW}Se recomienda tener un poster para el video${NC}"
        ((WARN++))
    fi
fi

echo ""
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo "${BLUE}6. VERIFICANDO PERMISOS${NC}"
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo ""

# Verificar permisos de archivos críticos
if [ -r "$SCRIPT_DIR/front-page.php" ] && [ -w "$SCRIPT_DIR/front-page.php" ]; then
    echo -e "${GREEN}✓${NC} front-page.php tiene permisos de lectura/escritura"
    ((PASS++))
else
    echo -e "${RED}✗${NC} front-page.php no tiene permisos adecuados"
    ((FAIL++))
fi

if [ -r "$SCRIPT_DIR/template/black-friday-banners.php" ]; then
    echo -e "${GREEN}✓${NC} black-friday-banners.php es legible"
    ((PASS++))
else
    echo -e "${RED}✗${NC} black-friday-banners.php no es legible"
    ((FAIL++))
fi

# Resumen final
echo ""
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo "${BLUE}RESUMEN DE VERIFICACIÓN${NC}"
echo "${BLUE}━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━${NC}"
echo ""
echo -e "  ${GREEN}✓ Exitosos:${NC}   $PASS"
echo -e "  ${YELLOW}⚠ Advertencias:${NC} $WARN"
echo -e "  ${RED}✗ Errores:${NC}     $FAIL"
echo ""

# Conclusión
if [ $FAIL -eq 0 ] && [ $WARN -le 2 ]; then
    echo -e "${GREEN}╔══════════════════════════════════════════════════════════╗${NC}"
    echo -e "${GREEN}║                                                          ║${NC}"
    echo -e "${GREEN}║   ✅ SISTEMA LISTO PARA BLACK FRIDAY                     ║${NC}"
    echo -e "${GREEN}║                                                          ║${NC}"
    echo -e "${GREEN}╚══════════════════════════════════════════════════════════╝${NC}"
    echo ""
    echo "Próximos pasos:"
    echo "1. Revisar BLACK-FRIDAY-README.md para instrucciones finales"
    echo "2. Activar con: \$BLACK_FRIDAY_MODE = true en front-page.php"
    echo "3. Limpiar caché del sitio"
    echo "4. Verificar en el navegador"
elif [ $FAIL -eq 0 ]; then
    echo -e "${YELLOW}╔══════════════════════════════════════════════════════════╗${NC}"
    echo -e "${YELLOW}║                                                          ║${NC}"
    echo -e "${YELLOW}║   ⚠️  SISTEMA CASI LISTO - REVISAR ADVERTENCIAS          ║${NC}"
    echo -e "${YELLOW}║                                                          ║${NC}"
    echo -e "${YELLOW}╚══════════════════════════════════════════════════════════╝${NC}"
    echo ""
    echo "Correcciones sugeridas:"
    if [ "$BANNER_COUNT" -lt 12 ]; then
        echo "- Subir los banners faltantes (actualmente: $BANNER_COUNT/12)"
    fi
else
    echo -e "${RED}╔══════════════════════════════════════════════════════════╗${NC}"
    echo -e "${RED}║                                                          ║${NC}"
    echo -e "${RED}║   ❌ SE ENCONTRARON ERRORES - REVISAR                     ║${NC}"
    echo -e "${RED}║                                                          ║${NC}"
    echo -e "${RED}╚══════════════════════════════════════════════════════════╝${NC}"
    echo ""
    echo "Revisa los errores marcados arriba y corrígelos antes de continuar."
fi

echo ""
echo "Para más información, consulta:"
echo "  - BLACK-FRIDAY-README.md"
echo "  - RESUMEN-BLACK-FRIDAY.md"
echo ""

exit 0
