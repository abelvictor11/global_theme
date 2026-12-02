<?php
/**
 * PDP enhancements (GEO/SEO + UX)
 * - Tabla visible de especificaciones técnicas después del resumen del producto.
 *   Lee peso, dimensiones y atributos nativos de WooCommerce (los mismos que
 *   alimentan el schema Product → additionalProperty/weight/dimensions).
 * Añadido 2026-12.
 */
if (!defined('ABSPATH')) exit;

function gp_pdp_whatsapp_quote() {
    global $product;
    if (!$product instanceof WC_Product) {
        return;
    }

    $product_name = wp_strip_all_tags($product->get_name());
    $sku = $product->get_sku();
    $reference = $sku ? sprintf(__(' (ref. %s)', 'global'), $sku) : '';
    $message = sprintf(
        __("Hola, quisiera cotizar este producto: %1$s%2$s.\n%3$s", 'global'),
        $product_name,
        $reference,
        $product->get_permalink()
    );
    $url = 'https://wa.me/573162543028?text=' . rawurlencode($message);
    ?>
    <p class="gp-pdp-quote">
        <a class="btn btn-primary" href="<?php echo esc_url($url); ?>"><?php esc_html_e('Cotizar por WhatsApp', 'global'); ?></a>
    </p>
    <?php
}
add_action('woocommerce_single_product_summary', 'gp_pdp_whatsapp_quote', 34);

/**
 * Especificaciones técnicas visibles después del resumen.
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
    <section class="gp-tech-specs" aria-labelledby="gp-tech-specs-title">
        <h2 id="gp-tech-specs-title" class="gp-tech-specs__title">Especificaciones técnicas</h2>
        <table class="gp-tech-specs__table"><tbody>
            <?php foreach ($rows as $k => $v): ?>
            <tr><th scope="row"><?php echo esc_html($k); ?></th><td><?php echo $v; ?></td></tr>
            <?php endforeach; ?>
        </tbody></table>
    </section>
    <?php
}
add_action('woocommerce_after_single_product_summary', 'gp_pdp_tech_specs', 8);

// Evitar tabla de especificaciones DUPLICADA: el tema ya registra gp_product_specifications
// como respaldo; la ficha utiliza gp_pdp_tech_specs.
remove_action('woocommerce_after_single_product_summary', 'gp_product_specifications', 25);

// WooCommerce renderiza enlaces navegables para todos los productos relacionados.
add_filter('woocommerce_output_related_products_args', function ($args) {
    $args['posts_per_page'] = 8;
    $args['columns'] = 4;
    return $args;
});
