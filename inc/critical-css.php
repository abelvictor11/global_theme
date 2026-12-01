<?php
/**
 * Critical CSS - Estilos críticos inline para mejorar FCP y LCP
 * 
 * Este archivo contiene los estilos mínimos necesarios para renderizar
 * el contenido above-the-fold sin bloquear el renderizado.
 */

function gp_critical_css() {
    ?>
    <style id="critical-css">
    /* Reset mínimo */
    *,*::before,*::after{box-sizing:border-box}
    body{margin:0;font-family:'Josefin Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;font-size:1rem;line-height:1.5;color:#212529;background:#fff}
    img{max-width:100%;height:auto;vertical-align:middle}
    a{color:#007bff;text-decoration:none}
    
    /* Header crítico */
    #header{background:#fff;position:relative;z-index:1000}
    #header .info{background:#343a40;color:#fff;padding:8px 0;font-size:14px}
    #header .container{max-width:1140px;margin:0 auto;padding:0 15px;display:flex;align-items:center;justify-content:space-between}
    .brand{display:inline-block}
    .brand img{max-height:60px;width:auto}
    .nav-main{display:flex}
    .menu-primary{list-style:none;margin:0;padding:0;display:flex}
    .menu-primary li{margin:0 15px}
    .menu-primary a{color:#343a40;font-weight:600;padding:10px 0;display:block}
    
    /* Carousel crítico */
    #carouselSlides{position:relative;width:100%;overflow:hidden;background:#000}
    .carousel-inner{position:relative}
    .carousel-item{display:none}
    .carousel-item.active{display:block}
    .slide-image{width:100%;height:auto;display:block}
    
    /* Container */
    .container{max-width:1140px;margin:0 auto;padding:0 15px}
    
    /* Ocultar elementos no críticos inicialmente */
    .carousel-indicators,.carousel-control-prev,.carousel-control-next{opacity:0}
    
    /* Skeleton loading para LCP */
    .slide-picture{display:block;background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:200% 100%;animation:skeleton 1.5s infinite}
    @keyframes skeleton{0%{background-position:200% 0}100%{background-position:-200% 0}}
    .slide-picture img{opacity:0;transition:opacity .3s}
    .slide-picture img.loaded{opacity:1}
    
    /* Mobile */
    @media(max-width:767px){
        #header .info p span{display:none}
        #header .info p span:first-child{display:inline}
        .menu-primary{display:none}
        #burger{display:block}
    }
    @media(min-width:768px){
        #burger{display:none}
    }
    </style>
    <?php
}
add_action('wp_head', 'gp_critical_css', 1);

/**
 * Diferir carga de CSS no crítico
 */
function gp_defer_non_critical_css($html, $handle, $href, $media) {
    // CSS que se pueden diferir
    $defer_handles = array('global-fontello', 'woocommerce-general', 'woocommerce-layout');
    
    if (in_array($handle, $defer_handles)) {
        // Cargar de forma asíncrona
        $html = '<link rel="preload" href="' . $href . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';
        $html .= '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>';
    }
    
    return $html;
}
// Desactivado por ahora - puede causar FOUC
// add_filter('style_loader_tag', 'gp_defer_non_critical_css', 10, 4);

/**
 * Optimizar carga de imágenes - marcar como loaded cuando cargan
 */
function gp_image_loaded_script() {
    if (!is_front_page()) return;
    ?>
    <script>
    document.addEventListener('DOMContentLoaded',function(){
        var imgs=document.querySelectorAll('.slide-picture img');
        imgs.forEach(function(img){
            if(img.complete){img.classList.add('loaded')}
            else{img.onload=function(){this.classList.add('loaded')}}
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'gp_image_loaded_script', 5);

/**
 * Precargar fuentes críticas
 */
function gp_preload_fonts() {
    // Preload de la fuente principal
    echo '<link rel="preload" href="https://fonts.gstatic.com/s/josefinsans/v25/Qw3PZQNVED7rKGKxtqIqX5E-AVSJrOCfjY46_DjQXME.woff2" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action('wp_head', 'gp_preload_fonts', 2);
