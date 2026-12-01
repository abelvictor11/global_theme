<?php
/**
 * Funciones para renderizar slides en el frontend
 */

/**
 * Obtener slides activos ordenados
 */
function global_get_active_slides() {
    $args = array(
        'post_type' => 'slide',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => '_slide_active',
                'value' => '1',
                'compare' => '='
            )
        ),
        'meta_key' => '_slide_order',
        'orderby' => 'meta_value_num',
        'order' => 'ASC'
    );
    
    return new WP_Query($args);
}

/**
 * Renderizar el carousel de slides
 */
function global_render_slides_carousel() {
    $slides_query = global_get_active_slides();
    
    if (!$slides_query->have_posts()) {
        // Si no hay slides, mostrar carousel de respaldo
        global_render_fallback_carousel();
        return;
    }
    
    $slides = array();
    while ($slides_query->have_posts()) {
        $slides_query->the_post();
        $post_id = get_the_ID();
        
        $slides[] = array(
            'id' => $post_id,
            'title' => get_the_title(),
            'type' => get_post_meta($post_id, '_slide_type', true),
            'img_desktop' => get_post_meta($post_id, '_slide_image_desktop', true),
            'img_mobile' => get_post_meta($post_id, '_slide_image_mobile', true),
            'video_desktop' => get_post_meta($post_id, '_slide_video_desktop', true),
            'video_mobile' => get_post_meta($post_id, '_slide_video_mobile', true),
            'video_poster' => get_post_meta($post_id, '_slide_video_poster', true),
            'link' => get_post_meta($post_id, '_slide_link', true),
            'link_target' => get_post_meta($post_id, '_slide_link_target', true),
        );
    }
    wp_reset_postdata();
    
    if (empty($slides)) {
        global_render_fallback_carousel();
        return;
    }
    
    ?>
    <div id="carouselSlides" class="carousel slide carousel-fade" data-ride="carousel" data-interval="5000">
        <!-- Indicadores -->
        <ol class="carousel-indicators">
            <?php foreach ($slides as $index => $slide): ?>
                <li data-target="#carouselSlides" data-slide-to="<?php echo $index; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>"></li>
            <?php endforeach; ?>
        </ol>
        
        <!-- Slides -->
        <div class="carousel-inner">
            <?php foreach ($slides as $index => $slide): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>" data-slide-id="<?php echo $slide['id']; ?>">
                    <?php if ($slide['link']): ?>
                        <a href="<?php echo esc_url($slide['link']); ?>" 
                           target="<?php echo esc_attr($slide['link_target'] ?: '_self'); ?>" 
                           class="slide-link">
                    <?php endif; ?>
                    
                    <?php if ($slide['type'] === 'video'): ?>
                        <!-- Slide de Video -->
                        <div class="slide-video-wrapper">
                            <video class="slide-video d-block w-100" 
                                   autoplay 
                                   muted 
                                   loop 
                                   playsinline
                                   <?php if ($slide['video_poster']): ?>poster="<?php echo esc_url($slide['video_poster']); ?>"<?php endif; ?>>
                                <!-- Video Desktop -->
                                <?php if ($slide['video_desktop']): ?>
                                    <source src="<?php echo esc_url($slide['video_desktop']); ?>" 
                                            type="video/mp4" 
                                            media="(min-width: 768px)">
                                <?php endif; ?>
                                
                                <!-- Video Mobile -->
                                <?php if ($slide['video_mobile']): ?>
                                    <source src="<?php echo esc_url($slide['video_mobile']); ?>" 
                                            type="video/mp4" 
                                            media="(max-width: 767px)">
                                <?php elseif ($slide['video_desktop']): ?>
                                    <!-- Fallback al video desktop si no hay mobile -->
                                    <source src="<?php echo esc_url($slide['video_desktop']); ?>" 
                                            type="video/mp4">
                                <?php endif; ?>
                                
                                <?php _e('Tu navegador no soporta videos HTML5.', 'global'); ?>
                            </video>
                        </div>
                    <?php else: ?>
                        <!-- Slide de Imagen -->
                        <picture class="slide-picture">
                            <?php if ($slide['img_mobile']): ?>
                                <!-- Imagen optimizada para móviles -->
                                <source media="(max-width: 767px)" 
                                        srcset="<?php echo esc_url($slide['img_mobile']); ?>">
                            <?php endif; ?>
                            
                            <!-- Imagen desktop (fallback) -->
                            <img src="<?php echo esc_url($slide['img_desktop']); ?>" 
                                 class="d-block w-100 slide-image" 
                                 alt="<?php echo esc_attr($slide['title']); ?>"
                                 loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>"
                                 fetchpriority="<?php echo $index === 0 ? 'high' : 'low'; ?>"
                                 decoding="<?php echo $index === 0 ? 'sync' : 'async'; ?>">
                        </picture>
                    <?php endif; ?>
                    
                    <?php if ($slide['link']): ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Controles -->
        <?php if (count($slides) > 1): ?>
            <button class="carousel-control-prev" type="button" data-target="#carouselSlides" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only"><?php _e('Anterior', 'global'); ?></span>
            </button>
            <button class="carousel-control-next" type="button" data-target="#carouselSlides" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only"><?php _e('Siguiente', 'global'); ?></span>
            </button>
        <?php endif; ?>
    </div>
    
    <style>
    /* Estilos del carousel de slides */
    #carouselSlides {
        position: relative;
        width: 100%;
        overflow: hidden;
        background: #000;
    }
    
    #carouselSlides .carousel-inner {
        position: relative;
    }
    
    #carouselSlides .carousel-item {
        position: relative;
        display: none;
        transition: transform 0.6s ease-in-out;
    }
    
    #carouselSlides .carousel-item.active {
        display: block;
    }
    
    /* Slide link wrapper */
    .slide-link {
        display: block;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }
    
    .slide-link:hover {
        opacity: 0.95;
    }
    
    /* Imágenes responsive */
    .slide-picture,
    .slide-image {
        width: 100%;
        height: auto;
        display: block;
    }
    
    /* Videos */
    .slide-video-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
    }
    
    .slide-video {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
    }
    
    /* Altura mínima para evitar saltos */
    @media (min-width: 768px) {
        #carouselSlides .carousel-item {
            min-height: 400px;
        }
        
        .slide-video {
            min-height: 400px;
        }
    }
    
    @media (max-width: 767px) {
        #carouselSlides .carousel-item {
            min-height: 300px;
        }
        
        .slide-video {
            min-height: 300px;
        }
    }
    
    /* Indicadores */
    #carouselSlides .carousel-indicators {
        bottom: 20px;
        z-index: 15;
    }
    
    #carouselSlides .carousel-indicators li {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.5);
        border: 2px solid rgba(255, 255, 255, 0.8);
        margin: 0 5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    #carouselSlides .carousel-indicators li.active {
        background-color: #fff;
        transform: scale(1.2);
    }
    
    /* Controles */
    #carouselSlides .carousel-control-prev,
    #carouselSlides .carousel-control-next {
        width: 50px;
        height: 50px;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        opacity: 0.7;
        transition: all 0.3s ease;
    }
    
    #carouselSlides .carousel-control-prev:hover,
    #carouselSlides .carousel-control-next:hover {
        opacity: 1;
        background-color: rgba(0, 0, 0, 0.8);
    }
    
    #carouselSlides .carousel-control-prev {
        left: 20px;
    }
    
    #carouselSlides .carousel-control-next {
        right: 20px;
    }
    
    #carouselSlides .carousel-control-prev-icon,
    #carouselSlides .carousel-control-next-icon {
        width: 20px;
        height: 20px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        #carouselSlides .carousel-control-prev,
        #carouselSlides .carousel-control-next {
            width: 40px;
            height: 40px;
        }
        
        #carouselSlides .carousel-control-prev {
            left: 10px;
        }
        
        #carouselSlides .carousel-control-next {
            right: 10px;
        }
        
        #carouselSlides .carousel-indicators {
            bottom: 10px;
        }
        
        #carouselSlides .carousel-indicators li {
            width: 10px;
            height: 10px;
            margin: 0 3px;
        }
    }
    
    /* Animación fade */
    #carouselSlides.carousel-fade .carousel-item {
        opacity: 0;
        transition: opacity 0.6s ease-in-out;
    }
    
    #carouselSlides.carousel-fade .carousel-item.active {
        opacity: 1;
    }
    
    /* Performance: GPU acceleration */
    .slide-video,
    .slide-image {
        transform: translateZ(0);
        -webkit-transform: translateZ(0);
        will-change: transform;
    }
    </style>
    <?php
}

/**
 * Carousel de respaldo si no hay slides configurados
 */
function global_render_fallback_carousel() {
    ?>
    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="/wp-content/uploads/1-1.webp" class="d-block w-100" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img src="/wp-content/uploads/2-1.webp" class="d-block w-100" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="/wp-content/uploads/3-1.webp" class="d-block w-100" alt="Slide 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-target="#carouselExampleIndicators" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-target="#carouselExampleIndicators" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </button>
    </div>
    <?php
}
