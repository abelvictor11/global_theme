<?php 
get_header();

// ============================================
// ACTIVAR/DESACTIVAR BLACK FRIDAY
// Cambia a true para activar el modo Black Friday
// ============================================
$BLACK_FRIDAY_MODE = false; // Cambiar a true para activar Black Friday

// Obtener el post actual si existe
global $post;
$post_content = '';
if (isset($post) && is_object($post)) {
    $post_content = $post->post_content;
}

$blog = new WP_Query(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 3
));

$blocks = array();
$block_galleries = array();

// Solo procesar blocks si hay contenido
if (!empty($post_content)) {
    $blocks = parse_blocks($post_content);
    
    if($blocks){
        foreach ($blocks as $bi => $a_block) {
            if($a_block['blockName'] == 'core/gallery' && isset($a_block['attrs']['ids'])){
                $gallery = array();
                foreach ($a_block['attrs']['ids'] as $ai => $att_id) {
                    $img = wp_get_attachment_image_src($att_id, 'full');
                    if ($img) {
                        $img[] = get_the_title($att_id);
                        $gallery[] = $img;
                    }
                }
                if($gallery){
                    $block_galleries[] = $gallery;
                }
            }
        }
    }
}
?>

<!-- Carousel principal de slides gestionado desde admin -->
<?php 
// Renderizar slides configurados en el admin de WordPress
// Para gestionar slides: Admin > Slides Homepage
global_render_slides_carousel(); 
?>

<!-- GEO: H1 principal + descripción de entidad de la portada -->
<section id="intro-seo" class="py-4">
    <div class="container">
        <h1 class="gp-home-h1">Global Pacific S.A.S — Equipos y productos para piscinas, spas e hidráulica en Colombia</h1>
        <p class="gp-home-sub">Importadora y comercializadora de productos y equipos afines al agua: equipos y accesorios para piscinas y spas, generadores de calor y de vapor para baño sauna y turco, motobombas y sistemas hidráulicos, con soporte técnico y respaldo para distribuidores y puntos de venta en Colombia.</p>
    </div>
</section>
<style>
#intro-seo .gp-home-h1{font-size:1.6rem;line-height:1.25;color:#0b3d5c;margin:0 0 8px;}
#intro-seo .gp-home-sub{color:#444;max-width:960px;margin:0;}
@media(max-width:768px){#intro-seo .gp-home-h1{font-size:1.25rem;}}
</style>

<!-- BLACK FRIDAY: Grid de banners de descuentos -->
<?php if ($BLACK_FRIDAY_MODE): ?>
    <?php get_template_part('template/black-friday-banners'); ?>
<?php endif; ?>

<!-- SECCIÓN DE CATEGORÍAS PISCINA Y SPA, INDUSTRIAL, RESIDENCIAL -->
<?php if (!$BLACK_FRIDAY_MODE): ?>
<section id="categorias-principales" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-4">
                <h2 class="h2">Nuestras Categorías Principales</h2>
                <p class="lead">Descubre nuestros productos para cada necesidad</p>
            </div>
        </div>
        <div class="row">
            <!-- Categoría Piscina y Spa -->
            <div class="col-md-4 mb-4">
                <div class="card categoria-card h-100 text-center">
                    <div class="categoria-image">
                        <img src="/wp-content/uploads/piscinas-spas.jpg" alt="Piscina y Spa" class="card-img-top">
                        <div class="categoria-overlay"></div>
                    </div>
                    <div class="card-body">
                        <h3 class="h4">Piscina y Spa</h3>
                        <p class="card-text">Productos especializados para el mantenimiento y disfrute de piscinas y spas.</p>
                        <a href="/productos/" class="btn btn-primary">Ver Productos</a>
                    </div>
                </div>
            </div>
            
            <!-- Categoría Industrial -->
            <div class="col-md-4 mb-4">
                <div class="card categoria-card h-100 text-center">
                    <div class="categoria-image">
                        <img src="/wp-content/uploads/industrial.jpg" alt="Industrial" class="card-img-top">
                        <div class="categoria-overlay"></div>
                    </div>
                    <div class="card-body">
                        <h3 class="h4">Industrial</h3>
                        <p class="card-text">Soluciones profesionales para aplicaciones industriales y comerciales.</p>
                        <a href="/productos/" class="btn btn-primary">Ver Productos</a>
                    </div>
                </div>
            </div>
            
            <!-- Categoría Residencial -->
            <div class="col-md-4 mb-4">
                <div class="card categoria-card h-100 text-center">
                    <div class="categoria-image">
                        <img src="/wp-content/uploads/residencial.jpg" alt="Residencial" class="card-img-top">
                        <div class="categoria-overlay"></div>
                    </div>
                    <div class="card-body">
                        <h3 class="h4">Residencial</h3>
                        <p class="card-text">Productos para el hogar y aplicaciones residenciales de calidad.</p>
                        <a href="/productos/" class="btn btn-primary">Ver Productos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
#categorias-principales {
    background-color: #f8f9fa;
}

.categoria-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.categoria-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.categoria-image {
    position: relative;
    overflow: hidden;
    height: 200px;
}

.categoria-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.categoria-card:hover .categoria-image img {
    transform: scale(1.05);
}

.categoria-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.3) 100%);
    opacity: 0.7;
}

.card-body {
    padding: 1.5rem;
}

.categoria-card h3 {
    color: #333;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.categoria-card .card-text {
    color: #666;
    margin-bottom: 1.5rem;
}

.categoria-card .btn-primary {
    background-color: #0073aa;
    border-color: #0073aa;
    border-radius: 25px;
    padding: 8px 25px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
}

.categoria-card .btn-primary:hover {
    background-color: #005a87;
    border-color: #005a87;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .categoria-image {
        height: 160px;
    }
    
    .card-body {
        padding: 1rem;
    }
}
#productos .slick-track{
		padding-bottom: 50px;
	}
</style>
<?php endif; ?>

<?php if ( is_active_sidebar( 'home_right_1' ) && !$BLACK_FRIDAY_MODE ) : ?>
    <section id="categorias">
        <div class="container">
            <header><h2 class="h2"><?php _e('Categorías Principales', 'global') ?></h2></header>
            <ul class="categories">
                <?php dynamic_sidebar( 'home_right_1' ); ?>
            </ul>
        </div>
    </section>
<?php endif; ?>

<!-- Segundo carousel -->
<?php if(isset($block_galleries[1]) && !empty($block_galleries[1])): ?>
<aside id="carouselHome2" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <?php foreach ($block_galleries[1] as $gi => $img): ?>
        <div class="carousel-item <?php echo !$gi ? 'active' : '' ?>">
            <img src="<?php echo $img[0] ?>" class="d-block w-100" alt="<?php echo isset($img[4]) ? $img[4] : '' ?>">
        </div>
        <?php endforeach ?>
    </div>
</aside>
<?php else: ?>
<!-- Carousel de respaldo -->
<div id="carouselExampleControls1" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="/wp-content/uploads/slide-sep-1.jpg" class="d-block w-100" alt="Slide separador 1">
        </div>
    </div>
</div>
<?php endif; ?>

<section id="productos">
    <div class="container">
        <header class="productos-header">
            <h2 class="h2">Productos Novedosos</h2>
            <p class="productos-subtitle">Descubre nuestros últimos productos</p>
        </header>
        <?php
        // Consulta directa de productos sin usar shortcode problemático
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 12,
            'orderby' => 'date',
            'order' => 'DESC',
            'post_status' => 'publish'
        );
        
        $products_query = new WP_Query($args);
        
        if ($products_query->have_posts()) :
        ?>
            <div class="productos-carousel-wrapper">
                <div class="productos-carousel">
                    <?php while ($products_query->have_posts()) : $products_query->the_post(); ?>
                        <?php
                        global $product;
                        ?>
                        <div class="producto-item">
                            <div class="producto-card">
                                <a href="<?php echo get_permalink(); ?>" class="producto-link">
                                    <div class="producto-image">
                                        <?php echo woocommerce_get_product_thumbnail('woocommerce_thumbnail'); ?>
                                        <?php if ($product->is_on_sale()) : ?>
                                            <span class="producto-badge sale-badge">¡Oferta!</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="producto-info">
                                        <h3 class="producto-title"><?php echo get_the_title(); ?></h3>
                                        <?php if ($price_html = $product->get_price_html()) : ?>
                                            <div class="producto-price"><?php echo $price_html; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </a>
                                <div class="producto-actions" style="display:none">
                                    <?php woocommerce_template_loop_add_to_cart(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php
            wp_reset_postdata();
        else :
            echo '<p class="no-productos">No hay productos disponibles en este momento.</p>';
        endif;
        ?>
    </div>
</section>

<style>
/* ======================================================================
   SECCIÓN DE PRODUCTOS - CAROUSEL
   ====================================================================== */

/* Contenedor principal */
#productos {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    position: relative;
    overflow: hidden;
}

/* Header de la sección */
.productos-header {
    text-align: center;
    margin-bottom: 50px;
}

.productos-header .h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 10px;
    position: relative;
    display: inline-block;
}

.productos-header .h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #0073aa, #00a0d2);
    border-radius: 2px;
}

.productos-subtitle {
    font-size: 1.1rem;
    color: #666;
    margin-top: 20px;
}

/* Wrapper del carousel */
.productos-carousel-wrapper {
    position: relative;
    padding: 0 50px;
}

/* Carousel de productos */
.productos-carousel {
    margin: 0 -15px;
}

/* Item del carousel */
.producto-item {
    padding: 0 15px;
    outline: none;
}

/* Tarjeta de producto */
.producto-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.producto-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 115, 170, 0.15);
}

/* Imagen del producto */
.producto-image {
    position: relative;
    overflow: hidden;
    background: #f8f9fa;
    height: 280px;
}

.producto-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.producto-card:hover .producto-image img {
    transform: scale(1.1);
}

/* Badge de oferta */
.producto-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
    color: #fff;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 10px rgba(238, 90, 111, 0.4);
    z-index: 2;
}

/* Información del producto */
.producto-info {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.producto-link {
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.producto-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin: 0 0 12px 0;
    line-height: 1.4;
    min-height: 50px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.3s ease;
}

.producto-card:hover .producto-title {
    color: #0073aa;
}

.producto-price {
    font-size: 1.4rem;
    font-weight: 700;
    color: #0073aa;
    margin-top: auto;
}

.producto-price del {
    font-size: 1rem;
    color: #999;
    margin-right: 8px;
}

.producto-price ins {
    text-decoration: none;
    color: #ee5a6f;
}

/* Acciones del producto */
.producto-actions {
    padding: 0 20px 20px;
}

.producto-actions .button {
    display: block;
    width: 100%;
    background: linear-gradient(135deg, #0073aa, #00a0d2);
    color: #fff;
    text-align: center;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.producto-actions .button:hover {
    background: linear-gradient(135deg, #005a87, #0073aa);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 115, 170, 0.3);
}

.producto-actions .added_to_cart {
    display: block;
    text-align: center;
    margin-top: 10px;
    color: #0073aa;
    text-decoration: none;
    font-size: 0.9rem;
}

/* Mensaje sin productos */
.no-productos {
    text-align: center;
    font-size: 1.2rem;
    color: #666;
    padding: 40px 0;
}

/* Flechas del carousel (Slick) */
.productos-carousel-wrapper .slick-prev,
.productos-carousel-wrapper .slick-next {
    width: 50px;
    height: 50px;
    background: #fff;
    border-radius: 50%;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    z-index: 10;
    transition: all 0.3s ease;
}

.productos-carousel-wrapper .slick-prev:hover,
.productos-carousel-wrapper .slick-next:hover {
    background: #0073aa;
    box-shadow: 0 6px 20px rgba(0, 115, 170, 0.3);
}

.productos-carousel-wrapper .slick-prev {
    left: 0;
}

.productos-carousel-wrapper .slick-next {
    right: 0;
}

.productos-carousel-wrapper .slick-prev:before,
.productos-carousel-wrapper .slick-next:before {
    font-size: 24px;
    color: #0073aa;
}

.productos-carousel-wrapper .slick-prev:hover:before,
.productos-carousel-wrapper .slick-next:hover:before {
    color: #fff;
}

/* Dots del carousel */
.productos-carousel-wrapper .slick-dots {
    bottom: -45px;
}

.productos-carousel-wrapper .slick-dots li button:before {
    font-size: 12px;
    color: #0073aa;
    opacity: 0.3;
}

.productos-carousel-wrapper .slick-dots li.slick-active button:before {
    opacity: 1;
    color: #0073aa;
}

/* ======================================================================
   RESPONSIVE
   ====================================================================== */

/* Tablets grandes (992px - 1200px) */
@media (max-width: 1200px) {
    .productos-carousel-wrapper {
        padding: 0 40px;
    }
}

/* Tablets (768px - 992px) */
@media (max-width: 992px) {
    #productos {
        padding: 60px 0;
    }
    
    .productos-header .h2 {
        font-size: 2rem;
    }
    
    .productos-subtitle {
        font-size: 1rem;
    }
    
    .producto-image {
        height: 240px;
    }
    
    .producto-title {
        font-size: 1rem;
        min-height: 45px;
    }
    
    .producto-price {
        font-size: 1.2rem;
    }
}

/* Móviles (480px - 768px) */
@media (max-width: 768px) {
    #productos {
        padding: 40px 0;
    }
    
    .productos-header {
        margin-bottom: 30px;
    }
    
    .productos-header .h2 {
        font-size: 1.75rem;
    }
    
    .productos-subtitle {
        font-size: 0.95rem;
    }
    
    .productos-carousel-wrapper {
        padding: 0 30px;
    }
    
    .producto-image {
        height: 220px;
    }
    
    .producto-info {
        padding: 15px;
    }
    
    .producto-title {
        font-size: 0.95rem;
        min-height: 40px;
    }
    
    .producto-price {
        font-size: 1.1rem;
    }
    
    .producto-actions {
        padding: 0 15px 15px;
    }
    
    .producto-actions .button {
        padding: 10px 15px;
        font-size: 0.85rem;
    }
    
    .productos-carousel-wrapper .slick-prev,
    .productos-carousel-wrapper .slick-next {
        width: 40px;
        height: 40px;
    }
    
    .productos-carousel-wrapper .slick-prev:before,
    .productos-carousel-wrapper .slick-next:before {
        font-size: 20px;
    }
}

/* Móviles pequeños (<480px) */
@media (max-width: 480px) {
    .productos-carousel-wrapper {
        padding: 0 20px;
    }
    
    .producto-image {
        height: 200px;
    }
    
    .productos-header .h2 {
        font-size: 1.5rem;
    }
    
    .productos-carousel-wrapper .slick-prev,
    .productos-carousel-wrapper .slick-next {
        width: 35px;
        height: 35px;
    }
    
    .productos-carousel-wrapper .slick-prev {
        left: -5px;
    }
    
    .productos-carousel-wrapper .slick-next {
        right: -5px;
    }
}
</style>

<!-- Tercer carousel -->
<?php if(isset($block_galleries[2]) && !empty($block_galleries[2])): ?>
<aside id="carouselHome3" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <?php foreach ($block_galleries[2] as $gi => $img): ?>
        <div class="carousel-item <?php echo !$gi ? 'active' : '' ?>">
            <img src="<?php echo $img[0] ?>" class="d-block w-100" alt="<?php echo isset($img[4]) ? $img[4] : '' ?>">
        </div>
        <?php endforeach ?>
    </div>
</aside>
<?php else: ?>
<!-- Carousel de respaldo -->
<div id="carouselExampleControls2" class="carousel slide" data-ride="carousel"> 
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="/wp-content/uploads/slide-sep-2.jpg" class="d-block w-100" alt="Slide separador 2">
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Marcas desde bloques -->
<?php if(isset($block_galleries[3]) && !empty($block_galleries[3])): ?>
<section id="marcas">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <header><h2 class="h2">Marcas Exclusivas</h2></header>
            </div>
            <div class="col-lg-9">    
                <ul class="brands count-<?php echo count($block_galleries[3]) ?>">
                    <?php foreach ($block_galleries[3] as $gi => $img): ?>
                    <li><img src="<?php echo $img[0] ?>" alt="<?php echo isset($img[4]) ? $img[4] : '' ?>"></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    </div>
</section>    
<?php else: ?>
<!-- Marcas estáticas de respaldo -->
<section id="marcas">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <header><h2 class="h2">Marcas Exclusivas</h2></header>
            </div>
            <div class="col-lg-9">
                <ul class="row brands count-9">
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxfilter-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxfilter"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxpump-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxpump"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxclean-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxclean"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxclor-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxclor"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxdecor-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxdecor"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxheat-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxheat"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxlights-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxlights"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxsecurity-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxsecurity"></li>
                    <li class="col-lg-2"><img src="/wp-content/uploads/maaaxwellness-productos-importados-para-piscinas-globalpacificsas.jpg" class="rounded mx-auto d-block" alt="maaaxwellness"></li>        
                </ul>
            </div>
        </div>
    </div>
</section>    
<?php endif; ?>

<section id="soporte-tecnico">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <header><h2 class="h2">Soporte Técnico</h2></header>
            </div>
        </div>
        <div class="row" style="align-items: center;">
            <div class="col-lg-4"><a href="/soporte-tecnico/"><img src="https://globalpacificsas.com/wp-content/uploads/LOGO-SO.png" class="img-fluid rounded-start" alt="Soporte Técnico"></a></div>    
            <div class="col-lg-8">
                <ul class="soporte">
                    <li>Asesoría</li>
                    <li>Soluciones de inquietudes</li>
                    <li>Reparación de equipos</li>
                    <li>Cursos personalizados para tu empresa</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php if( $blog->have_posts() ): ?>
<section id="blog">
    <div class="container">
        <header><h2 class="h2">De Interés</h2></header>
        <div class="card-deck">
            <?php while( $blog->have_posts() ): $blog->the_post(); ?>
                <?php get_template_part('template/excerpt', 'post') ?>
            <?php endwhile ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- GEO: Preguntas frecuentes (sección visible + schema FAQPage) -->
<?php if (function_exists('gp_geo_render_faq')) gp_geo_render_faq(); ?>

<!-- Slick Carousel CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

<!-- jQuery (requerido por Slick) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Slick Carousel JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>
jQuery(document).ready(function($) {
    // Inicializar carousel de productos
    $('.productos-carousel').slick({
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        dots: true,
        pauseOnHover: true,
        pauseOnFocus: true,
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    arrows: true,
                    dots: true
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: true,
                    dots: true
                }
            }
        ]
    });
    
    // Pausar autoplay cuando el usuario interactúa
    $('.productos-carousel').on('beforeChange', function(event, slick, currentSlide, nextSlide){
        console.log('Cambiando de slide ' + currentSlide + ' a ' + nextSlide);
    });
});
</script>

<?php 
// Restablecer post data
wp_reset_postdata();
get_footer(); 
?>