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

<main id="main" class="gp-home">
    <section class="gp-home-intro">
        <div class="container gp-home-hero">
            <div class="gp-home-hero__copy">
                <h1><?php esc_html_e('Equipos para piscinas, spa e hidráulica', 'global'); ?></h1>
                <p><?php esc_html_e('Importamos y distribuimos en Colombia equipos de bombeo, filtración y tratamiento de agua, además de soluciones para sauna y baño turco.', 'global'); ?></p>
                <div class="gp-home-hero__actions">
                    <a class="btn btn-primary" href="<?php echo esc_url(home_url('/productos/')); ?>"><?php esc_html_e('Explorar productos', 'global'); ?></a>
                    <a class="gp-home-hero__support" href="<?php echo esc_url(home_url('/soporte-tecnico/')); ?>"><?php esc_html_e('Soporte técnico', 'global'); ?></a>
                </div>
            </div>
            <img src="<?php echo esc_url(get_theme_file_uri('/img/piscinas-spas.jpg')); ?>" width="525" height="525" alt="" fetchpriority="high" class="gp-home-hero__image">
        </div>
    </section>

<!-- BLACK FRIDAY: Grid de banners de descuentos -->
<?php if ($BLACK_FRIDAY_MODE): ?>
    <?php get_template_part('template/black-friday-banners'); ?>
<?php endif; ?>

<!-- SECCIÓN DE CATEGORÍAS PISCINA Y SPA, INDUSTRIAL, RESIDENCIAL -->
<?php if (!$BLACK_FRIDAY_MODE): ?>
<section id="categorias-principales">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="h2">Soluciones por aplicación</h2>
            </div>
        </div>
        <div class="row">
            <!-- Categoría Piscina y Spa -->
            <div class="col-md-4 gp-category-column">
                <div class="card categoria-card h-100">
                    <div class="categoria-image">
                        <img src="<?php echo esc_url(get_theme_file_uri('/img/slide-1.jpg')); ?>" width="1920" height="600" alt="" class="card-img-top" loading="lazy" decoding="async">
                    </div>
                    <div class="card-body">
                        <h3 class="h4">Piscina y Spa</h3>
                        <p class="card-text">Productos especializados para el mantenimiento y disfrute de piscinas y spas.</p>
                    </div>
                </div>
            </div>
            
            <!-- Categoría Industrial -->
            <div class="col-md-4 gp-category-column">
                <div class="card categoria-card h-100">
                    <div class="categoria-image">
                        <img src="<?php echo esc_url(get_theme_file_uri('/img/industrial.jpg')); ?>" width="525" height="525" alt="Industrial" class="card-img-top" loading="lazy" decoding="async">
                    </div>
                    <div class="card-body">
                        <h3 class="h4">Industrial</h3>
                        <p class="card-text">Soluciones profesionales para aplicaciones industriales y comerciales.</p>
                    </div>
                </div>
            </div>
            
            <!-- Categoría Residencial -->
            <div class="col-md-4 gp-category-column">
                <div class="card categoria-card h-100">
                    <div class="categoria-image">
                        <img src="<?php echo esc_url(get_theme_file_uri('/img/residencial.jpg')); ?>" width="525" height="525" alt="Residencial" class="card-img-top" loading="lazy" decoding="async">
                    </div>
                    <div class="card-body">
                        <h3 class="h4">Residencial</h3>
                        <p class="card-text">Productos para el hogar y aplicaciones residenciales de calidad.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

<?php if ( is_active_sidebar( 'home_right_1' ) && !$BLACK_FRIDAY_MODE ) : ?>
    <section id="categorias">
        <div class="container">
            <header><h2 class="h2"><?php _e('Categorías del catálogo', 'global') ?></h2></header>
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
            <img loading="lazy" decoding="async" src="<?php echo esc_url($img[0]); ?>" class="d-block w-100" alt="<?php echo esc_attr($img[4] ?? ''); ?>">
        </div>
        <?php endforeach ?>
    </div>
</aside>
<?php endif; ?>

<div class="gp-home-campaigns">
    <?php global_render_slides_carousel(); ?>
</div>

<?php if (function_exists('wc_get_product')) : ?>
<section id="productos" aria-labelledby="gp-new-products-title">
    <div class="container">
        <header class="productos-header">
            <h2 id="gp-new-products-title" class="h2">Nuevos productos</h2>
        </header>
        <?php
        // Consulta directa de productos sin usar shortcode problemático
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 12,
            'orderby' => 'date',
            'order' => 'DESC',
            'post_status' => 'publish',
            'no_found_rows' => true,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_visibility',
                    'field' => 'name',
                    'terms' => 'exclude-from-catalog',
                    'operator' => 'NOT IN',
                ),
            ),
        );
        
        $products_query = new WP_Query($args);
        
        if ($products_query->have_posts()) :
        ?>
            <div class="gp-product-carousel" data-product-carousel>
                <div class="gp-product-carousel__controls" hidden>
                    <button class="gp-disclosure" type="button" data-previous aria-controls="gp-new-products" aria-label="<?php esc_attr_e('Productos anteriores', 'global'); ?>"><span aria-hidden="true">←</span></button>
                    <button class="gp-disclosure" type="button" data-next aria-controls="gp-new-products" aria-label="<?php esc_attr_e('Siguientes productos', 'global'); ?>"><span aria-hidden="true">→</span></button>
                </div>
                <div class="gp-product-grid" id="gp-new-products" tabindex="0" role="region" aria-labelledby="gp-new-products-title">
                    <?php while ($products_query->have_posts()) : $products_query->the_post(); ?>
                        <?php
                        $card_product = wc_get_product(get_the_ID());
                        if (!$card_product || !$card_product->is_visible()) {
                            continue;
                        }
                        ?>
                        <div class="producto-item">
                            <div class="producto-card">
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="producto-link">
                                    <div class="producto-image">
                                        <?php echo $card_product->get_image('woocommerce_thumbnail', array('alt' => '')); ?>
                                        <?php if ($card_product->is_on_sale()) : ?>
                                            <span class="producto-badge sale-badge">¡Oferta!</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="producto-info">
                                        <h3 class="producto-title"><?php echo esc_html(get_the_title()); ?></h3>
                                        <?php if ($price_html = $card_product->get_price_html()) : ?>
                                            <div class="producto-price"><?php echo $price_html; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </a>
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

<?php endif; ?>

<!-- Tercer carousel -->
<?php if(isset($block_galleries[2]) && !empty($block_galleries[2])): ?>
<aside id="carouselHome3" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <?php foreach ($block_galleries[2] as $gi => $img): ?>
        <div class="carousel-item <?php echo !$gi ? 'active' : '' ?>">
            <img loading="lazy" decoding="async" src="<?php echo esc_url($img[0]); ?>" class="d-block w-100" alt="<?php echo esc_attr($img[4] ?? ''); ?>">
        </div>
        <?php endforeach ?>
    </div>
</aside>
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
                    <li><img loading="lazy" decoding="async" src="<?php echo esc_url($img[0]); ?>" alt="<?php echo esc_attr($img[4] ?? ''); ?>"></li>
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
            <div class="col-lg-4"><a href="<?php echo esc_url(home_url('/soporte-tecnico/')); ?>"><img src="https://globalpacificsas.com/wp-content/uploads/LOGO-SO.png" class="img-fluid rounded-start" alt="Soporte Técnico"></a></div>
            <div class="col-lg-8">
                <ul class="soporte">
                    <li>Asesoría</li>
                    <li>Soluciones de inquietudes</li>
                    <li>Reparación de equipos</li>
                    <li>Cursos personalizados para tu empresa</li>
                </ul>
                <a class="btn btn-outline-primary" href="<?php echo esc_url(home_url('/soporte-tecnico/')); ?>"><?php esc_html_e('Consultar soporte técnico', 'global'); ?></a>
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

<?php if (function_exists('gp_geo_render_faq')) gp_geo_render_faq(); ?>

<?php 
// Restablecer post data
wp_reset_postdata();
?>
</main>
<?php get_footer(); ?>