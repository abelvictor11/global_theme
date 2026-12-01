<?php
/**
 * EJEMPLO DE CONFIGURACIÓN DE BANNERS PARA BLACK FRIDAY
 * 
 * Copia este código y pégalo en template/black-friday-banners.php
 * Línea 9-84 aproximadamente (reemplazar el array $banners)
 */

// EJEMPLO 1: Configuración básica con enlaces a productos
$banners = array(
    array(
        'image' => '/wp-content/uploads/descuento_1.webp',
        'alt' => 'Descuento 50% en Bombas para Piscina',
        'link' => '/categoria/bombas-piscina/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_2.webp',
        'alt' => 'Descuento 40% en Filtros de Agua',
        'link' => '/categoria/filtros/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_3.webp',
        'alt' => 'Descuento 35% en Productos de Limpieza',
        'link' => '/categoria/limpieza/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_4.webp',
        'alt' => 'Descuento 45% en Accesorios para Spa',
        'link' => '/categoria/spa/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_5.webp',
        'alt' => 'Descuento 30% en Calentadores',
        'link' => '/categoria/calentadores/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_6.webp',
        'alt' => 'Descuento 25% en Luces LED',
        'link' => '/categoria/iluminacion/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_7.webp',
        'alt' => 'Descuento 50% en Químicos para Piscina',
        'link' => '/categoria/quimicos/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_8.webp',
        'alt' => 'Descuento 40% en Robots Limpiadores',
        'link' => '/categoria/robots-limpiadores/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_9.webp',
        'alt' => 'Descuento 35% en Cubiertas para Piscina',
        'link' => '/categoria/cubiertas/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_10.webp',
        'alt' => 'Descuento 45% en Sistemas de Filtración',
        'link' => '/categoria/filtracion/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_11.webp',
        'alt' => 'Descuento 30% en Escaleras y Barandas',
        'link' => '/categoria/escaleras/', // Enlace a categoría
    ),
    array(
        'image' => '/wp-content/uploads/descuento_12.webp',
        'alt' => 'Descuento 50% en Paquetes Completos',
        'link' => '/productos/?on_sale=1', // Enlace a productos en oferta
    ),
);

// =============================================================================

// EJEMPLO 2: Configuración con enlaces a productos específicos
$banners_productos_especificos = array(
    array(
        'image' => '/wp-content/uploads/black-friday/banner-1.webp',
        'alt' => 'Bomba Pentair SuperFlo - 50% OFF',
        'link' => '/producto/bomba-pentair-superflo/', // Enlace directo al producto
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-2.webp',
        'alt' => 'Filtro Hayward Pro Series - 40% OFF',
        'link' => '/producto/filtro-hayward-pro/', // Enlace directo al producto
    ),
    // ... más productos específicos
);

// =============================================================================

// EJEMPLO 3: Configuración con enlaces externos (promociones especiales)
$banners_con_landing = array(
    array(
        'image' => '/wp-content/uploads/black-friday/banner-1.webp',
        'alt' => 'Mega Oferta Black Friday',
        'link' => '/promociones/black-friday-2024/', // Página de landing especial
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-2.webp',
        'alt' => 'Paquete Premium Piscina',
        'link' => '/paquetes/piscina-premium/', // Página de paquete especial
    ),
    // ... más landing pages
);

// =============================================================================

// EJEMPLO 4: Configuración mixta (categorías + productos + landing)
$banners_mixto = array(
    // Banners a categorías
    array(
        'image' => '/wp-content/uploads/black-friday/banner-1.webp',
        'alt' => 'Categoría Piscinas - Hasta 50% OFF',
        'link' => '/categoria/piscinas/',
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-2.webp',
        'alt' => 'Categoría Spa - Hasta 40% OFF',
        'link' => '/categoria/spa/',
    ),
    
    // Banners a productos específicos
    array(
        'image' => '/wp-content/uploads/black-friday/banner-3.webp',
        'alt' => 'Bomba Premium - Oferta Especial',
        'link' => '/producto/bomba-premium-black-friday/',
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-4.webp',
        'alt' => 'Kit Mantenimiento - 35% OFF',
        'link' => '/producto/kit-mantenimiento-completo/',
    ),
    
    // Banners a landing pages
    array(
        'image' => '/wp-content/uploads/black-friday/banner-5.webp',
        'alt' => 'Paquetes Black Friday',
        'link' => '/promociones/paquetes-black-friday/',
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-6.webp',
        'alt' => 'Últimas Unidades - No te quedes sin el tuyo',
        'link' => '/promociones/ultimas-unidades/',
    ),
    
    // Más banners a categorías
    array(
        'image' => '/wp-content/uploads/black-friday/banner-7.webp',
        'alt' => 'Categoría Química - Hasta 50% OFF',
        'link' => '/categoria/quimicos/',
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-8.webp',
        'alt' => 'Categoría Iluminación - Hasta 30% OFF',
        'link' => '/categoria/iluminacion/',
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-9.webp',
        'alt' => 'Categoría Limpieza - Hasta 40% OFF',
        'link' => '/categoria/limpieza/',
    ),
    
    // Banner especial de cierre
    array(
        'image' => '/wp-content/uploads/black-friday/banner-10.webp',
        'alt' => 'Financiación Especial Black Friday',
        'link' => '/financiacion/',
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-11.webp',
        'alt' => 'Envío Gratis en Compras > $500.000',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/black-friday/banner-12.webp',
        'alt' => 'Ver Todas las Ofertas',
        'link' => '/productos/?on_sale=1',
    ),
);

// =============================================================================
// TIPS PARA ENLACES EFECTIVOS
// =============================================================================

/*
CATEGORÍAS DE WOOCOMMERCE:
- /categoria/nombre-categoria/

PRODUCTOS INDIVIDUALES:
- /producto/nombre-producto/

PRODUCTOS EN OFERTA:
- /productos/?on_sale=1

BÚSQUEDA POR MARCA:
- /marca/nombre-marca/

PÁGINAS PERSONALIZADAS:
- /promociones/black-friday/
- /paquetes/especiales/

FILTROS COMBINADOS:
- /categoria/piscinas/?on_sale=1
- /categoria/spa/?orderby=price
*/

// =============================================================================
// CÓMO USAR ESTE EJEMPLO
// =============================================================================

/*
1. Copia el array que más te convenga ($banners, $banners_productos_especificos, etc.)

2. Pégalo en template/black-friday-banners.php en la línea 9

3. Reemplaza las URLs de ejemplo con tus URLs reales

4. Personaliza los textos 'alt' para SEO

5. Verifica que todas las rutas de imágenes sean correctas

6. Guarda el archivo

7. Activa Black Friday en front-page.php ($BLACK_FRIDAY_MODE = true)

8. Prueba en el navegador
*/
?>
