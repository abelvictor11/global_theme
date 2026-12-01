<?php
/**
 * PDP enhancements (GEO/SEO + UX)
 * - Tabla visible de "Especificaciones técnicas" en el resumen del producto.
 *   Lee peso, dimensiones y atributos nativos de WooCommerce (los mismos que
 *   alimentan el schema Product → additionalProperty/weight/dimensions).
 * - Convierte "Productos relacionados" en un carousel (Slick).
 * Añadido 2026-12.
 */
if (!defined('ABSPATH')) exit;

/**
 * Especificaciones técnicas visibles (resumen del producto, bajo el botón de ficha).
 */
function gp_pdp_tech_specs() {
    if (!function_exists('is_product') || !is_product()) return;
    global $product;
    if (!is_object($product)) return;

    $rows = array();

    if ($product->has_weight()) {
        $rows['Peso'] = esc_html($product->get_weight()) . ' ' . esc_html(get_option('woocommerce_weight_unit'));
    }
    if ($product->has_dimensions()) {
        $u = esc_html(get_option('woocommerce_dimension_unit'));
        $rows['Dimensiones (alto × largo × ancho)'] =
            esc_html($product->get_height()) . ' × ' . esc_html($product->get_length()) . ' × ' . esc_html($product->get_width()) . ' ' . $u;
    }
    foreach ($product->get_attributes() as $attr) {
        if (!is_object($attr)) continue;
        $label = wc_attribute_label($attr->get_name());
        if ($attr->is_taxonomy()) {
            $terms = wc_get_product_terms($product->get_id(), $attr->get_name(), array('fields' => 'names'));
            $value = is_array($terms) ? implode(', ', $terms) : '';
        } else {
            $opts = $attr->get_options();
            $value = is_array($opts) ? implode(', ', $opts) : (string) $opts;
        }
        if ($value !== '') { $rows[$label] = esc_html($value); }
    }

    if (empty($rows)) return;
    ?>
    <div class="gp-tech-specs">
        <h2 class="gp-tech-specs__title">Especificaciones técnicas</h2>
        <table class="gp-tech-specs__table"><tbody>
            <?php foreach ($rows as $k => $v): ?>
            <tr><th scope="row"><?php echo esc_html($k); ?></th><td><?php echo $v; ?></td></tr>
            <?php endforeach; ?>
        </tbody></table>
    </div>
    <style>
    .gp-tech-specs{margin:16px 0 10px;}
    .gp-tech-specs__title{font-size:1.05rem;color:#0b3d5c;margin:0 0 8px;font-weight:700;}
    .gp-tech-specs__table{width:100%;border-collapse:collapse;font-size:.95rem;}
    .gp-tech-specs__table th,.gp-tech-specs__table td{text-align:left;padding:8px 10px;border-bottom:1px solid #e9eef3;vertical-align:top;}
    .gp-tech-specs__table th{color:#54657a;font-weight:600;width:44%;}
    .gp-tech-specs__table td{color:#1a2b3c;}
    .gp-tech-specs__table tr:nth-child(even) th,.gp-tech-specs__table tr:nth-child(even) td{background:#f7f9fb;}
    </style>
    <?php
}
add_action('woocommerce_single_product_summary', 'gp_pdp_tech_specs', 36);

// Evitar tabla de especificaciones DUPLICADA: el tema ya registra gp_product_specifications
// más abajo; usamos gp_pdp_tech_specs (mejor ubicada, en el resumen) como única.
remove_action('woocommerce_after_single_product_summary', 'gp_product_specifications', 25);

/**
 * Mostrar más productos relacionados para alimentar el carousel.
 */
add_filter('woocommerce_output_related_products_args', function ($args) {
    $args['posts_per_page'] = 10;
    $args['columns'] = 4;
    return $args;
});

/**
 * Cargar Slick solo en páginas de producto e inicializar el carousel de relacionados.
 * El init se adjunta AL script de Slick (wp_add_inline_script) para garantizar el orden.
 */
add_action('wp_enqueue_scripts', function () {
    if (!function_exists('is_product') || !is_product()) return;

    wp_enqueue_style('gp-slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1');
    wp_enqueue_style('gp-slick-theme', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css', array(), '1.8.1');
    wp_enqueue_script('gp-slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true);

    // Init resiliente: espera a que Slick esté disponible (async-javascript puede diferir su carga).
    $js = <<<JS
(function(){
  var tries = 0;
  function gpInitRelated(){
    if (!(window.jQuery && window.jQuery.fn && window.jQuery.fn.slick)) {
      if (tries++ < 100) { return setTimeout(gpInitRelated, 100); } return;
    }
    var \$ = window.jQuery;
    var \$rel = \$('.related.products ul.products, section.related ul.products').first();
    if (!\$rel.length) { if (tries++ < 100) { return setTimeout(gpInitRelated, 100); } return; }
    if (\$rel.hasClass('slick-initialized')) return;
    if (\$rel.children('li').length < 2) return;
    \$rel.slick({
      infinite:true, slidesToShow:4, slidesToScroll:1,
      arrows:true, dots:true, autoplay:true, autoplaySpeed:3500, pauseOnHover:true,
      responsive:[
        {breakpoint:1200,settings:{slidesToShow:3}},
        {breakpoint:992,settings:{slidesToShow:3}},
        {breakpoint:768,settings:{slidesToShow:2}},
        {breakpoint:480,settings:{slidesToShow:1}}
      ]
    });
    // Recalcular altura/posición cuando las imágenes terminen de cargar.
    function gpRefresh(){ try { \$rel.slick('setPosition'); } catch(e){} }
    \$(window).on('load', gpRefresh);
    \$rel.find('img').each(function(){ if(this.complete){ gpRefresh(); } else { \$(this).on('load', gpRefresh); } });
    setTimeout(gpRefresh, 600); setTimeout(gpRefresh, 1500); setTimeout(gpRefresh, 3000);
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', gpInitRelated); }
  else { gpInitRelated(); }
})();
JS;
    wp_add_inline_script('gp-slick-js', $js);

    // Dejar que Slick controle float y width de los slides. Solo quitar el margen de grid
    // de WooCommerce, añadir separación interna y limitar la imagen al ancho del slide.
    // Track flex: fila horizontal garantizada (evita el apilado por floats de la grilla WooCommerce).
    $css = <<<CSS
.related.products ul.products.slick-slider{display:block;margin:0;}
.related.products ul.products .slick-list{overflow:hidden;}
.related.products ul.products .slick-track{display:flex!important;align-items:stretch;}
.related.products ul.products li.product{margin:0!important;box-sizing:border-box;padding:0 10px;height:auto;}
.related.products ul.products li.product img{width:100%!important;height:auto!important;}
.related.products .slick-prev,.related.products .slick-next{z-index:3;width:36px;height:36px;}
.related.products .slick-prev{left:-6px;} .related.products .slick-next{right:-6px;}
.related.products .slick-prev:before,.related.products .slick-next:before{color:#0b3d5c;font-size:30px;opacity:.85;}
.related.products .slick-dots li button:before{color:#0b3d5c;font-size:9px;}
CSS;
    wp_add_inline_style('gp-slick-theme', $css);
}, 20);
