<?php
/**
 * Template: Black Friday Banners Grid
 * Grid de 12 banners para promociones de Black Friday
 * Proporción 2/3 (portrait), formato webp
 */

// Configurar los banners (puedes cambiar estas rutas por las URLs reales)
$banners = array(
    array(
        'image' => '/wp-content/uploads/descuento_1.webp',
        'alt' => 'Descuento Black Friday 1',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_2.webp',
        'alt' => 'Descuento Black Friday 2',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_3.webp',
        'alt' => 'Descuento Black Friday 3',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_4.webp',
        'alt' => 'Descuento Black Friday 4',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_5.webp',
        'alt' => 'Descuento Black Friday 5',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_6.webp',
        'alt' => 'Descuento Black Friday 6',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_7.webp',
        'alt' => 'Descuento Black Friday 7',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_8.webp',
        'alt' => 'Descuento Black Friday 8',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_9.webp',
        'alt' => 'Descuento Black Friday 9',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_10.webp',
        'alt' => 'Descuento Black Friday 10',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_11.webp',
        'alt' => 'Descuento Black Friday 11',
        'link' => '/productos/',
    ),
    array(
        'image' => '/wp-content/uploads/descuento_12.webp',
        'alt' => 'Descuento Black Friday 12',
        'link' => '/productos/',
    ),
);
?>

<section id="black-friday-banners" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="black-friday-title">🔥 BLACK FRIDAY - OFERTAS EXCLUSIVAS 🔥</h2>
                <p class="black-friday-subtitle">Aprovecha descuentos increíbles en todos nuestros productos</p>
            </div>
        </div>
        
        <div class="black-friday-grid">
            <?php foreach ($banners as $index => $banner): ?>
                <div class="bf-banner-item" data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 100; ?>">
                    <a href="<?php echo esc_url($banner['link']); ?>" class="bf-banner-link">
                        <div class="bf-banner-wrapper">
                            <img 
                                src="<?php echo esc_url($banner['image']); ?>" 
                                alt="<?php echo esc_attr($banner['alt']); ?>"
                                loading="lazy"
                                class="bf-banner-image"
                            >
                            <div class="bf-banner-overlay">
                                <span class="bf-banner-cta">Ver Oferta</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
/* ======================================================================
   BLACK FRIDAY BANNERS - GRID DE 12 ITEMS
   ====================================================================== */

#black-friday-banners {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    padding: 60px 0 80px 0;
    position: relative;
    overflow: hidden;
}

#black-friday-banners::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        repeating-linear-gradient(
            45deg,
            transparent,
            transparent 10px,
            rgba(255,255,255,.02) 10px,
            rgba(255,255,255,.02) 20px
        );
    pointer-events: none;
}

/* Título principal */
.black-friday-title {
    font-size: 3rem;
    font-weight: 900;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 15px;
    text-shadow: 0 0 20px rgba(255, 193, 7, 0.5);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        text-shadow: 0 0 20px rgba(255, 193, 7, 0.5);
    }
    50% {
        text-shadow: 0 0 30px rgba(255, 193, 7, 0.8), 0 0 40px rgba(255, 193, 7, 0.6);
    }
}

.black-friday-subtitle {
    font-size: 1.3rem;
    color: #ffc107;
    font-weight: 600;
}

/* Grid de banners - 4 columnas en desktop */
.black-friday-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: 40px;
    position: relative;
    z-index: 1;
}

/* Item del banner */
.bf-banner-item {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    background: #000;
}

.bf-banner-item:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 40px rgba(255, 193, 7, 0.4);
    z-index: 10;
}

/* Wrapper del banner - Mantiene proporción 2/3 */
.bf-banner-wrapper {
    position: relative;
    width: 100%;
    padding-bottom: 150%; /* Proporción 2/3 (3/2 = 1.5 = 150%) */
    overflow: hidden;
}

/* Imagen del banner */
.bf-banner-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.bf-banner-item:hover .bf-banner-image {
    transform: scale(1.1);
}

/* Overlay del banner */
.bf-banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
        to bottom,
        rgba(0, 0, 0, 0) 0%,
        rgba(0, 0, 0, 0.3) 50%,
        rgba(0, 0, 0, 0.8) 100%
    );
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.4s ease;
}

.bf-banner-item:hover .bf-banner-overlay {
    opacity: 1;
}

/* CTA del banner */
.bf-banner-cta {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: #1a1a1a;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 700;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
    transform: translateY(20px);
    transition: all 0.4s ease;
}

.bf-banner-item:hover .bf-banner-cta {
    transform: translateY(0);
    box-shadow: 0 6px 20px rgba(255, 193, 7, 0.6);
}

/* Link sin decoración */
.bf-banner-link {
    text-decoration: none;
    display: block;
}

/* ======================================================================
   RESPONSIVE - TABLET Y MÓVIL
   ====================================================================== */

/* Tablets (768px - 1024px) - 3 columnas */
@media (max-width: 1024px) {
    .black-friday-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }
    
    .black-friday-title {
        font-size: 2.5rem;
    }
    
    .black-friday-subtitle {
        font-size: 1.1rem;
    }
}

/* Tablets pequeñas (600px - 768px) - 2 columnas */
@media (max-width: 768px) {
    .black-friday-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .black-friday-title {
        font-size: 2rem;
    }
    
    .black-friday-subtitle {
        font-size: 1rem;
    }
    
    #black-friday-banners {
        padding: 40px 0 60px 0;
    }
}

/* Móviles (menos de 600px) - 2 columnas compactas */
@media (max-width: 600px) {
    .black-friday-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    
    .black-friday-title {
        font-size: 1.5rem;
        letter-spacing: 1px;
    }
    
    .black-friday-subtitle {
        font-size: 0.9rem;
    }
    
    .bf-banner-cta {
        padding: 8px 20px;
        font-size: 0.85rem;
    }
    
    #black-friday-banners {
        padding: 30px 0 50px 0;
    }
}

/* Móviles muy pequeños (menos de 400px) */
@media (max-width: 400px) {
    .black-friday-title {
        font-size: 1.3rem;
    }
    
    .bf-banner-item {
        border-radius: 8px;
    }
    
    .black-friday-grid {
        gap: 8px;
    }
}

/* ======================================================================
   ANIMACIONES AOS (opcional - requiere AOS library)
   ====================================================================== */
[data-aos="fade-up"] {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

[data-aos="fade-up"].aos-animate {
    opacity: 1;
    transform: translateY(0);
}
</style>

<!-- AOS Library para animaciones (opcional) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    }
</script>
