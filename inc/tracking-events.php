<?php
/**
 * Eventos de tracking para GA4 / GTM.
 * - whatsapp_click: clic en cualquier botón/enlace de WhatsApp (botón flotante o enlaces inline).
 *   Incluye contexto de página y, en el PDP, nombre/SKU/categoría del producto.
 * Añadido 2026-12.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_footer', function () {

    // Contexto de la página para enriquecer el evento
    $ctx = array('page_type' => 'other');

    if (function_exists('is_product') && is_product()) {
        $ctx['page_type'] = 'product';
        global $product;
        if (is_object($product)) {
            $ctx['item_name'] = $product->get_name();
            $ctx['item_id']   = $product->get_sku();
            $terms = get_the_terms($product->get_id(), 'product_cat');
            if ($terms && !is_wp_error($terms) && !empty($terms)) {
                $ctx['item_category'] = $terms[0]->name;
            }
        }
    } elseif (is_front_page()) {
        $ctx['page_type'] = 'home';
    } elseif (function_exists('is_product_category') && is_product_category()) {
        $ctx['page_type'] = 'category';
        $term = get_queried_object();
        if ($term && !is_wp_error($term)) { $ctx['item_category'] = $term->name; }
    } elseif (function_exists('is_shop') && is_shop()) {
        $ctx['page_type'] = 'shop';
    }

    $ctx_json = wp_json_encode($ctx, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    ?>
    <script>
    /* GA4/GTM — evento whatsapp_click */
    (function () {
        var ctx = <?php echo $ctx_json; ?>;
        function gpSendWhatsApp(href) {
            var params = {
                page_type: ctx.page_type,
                link_url: href || '',
                transport_type: 'beacon'
            };
            if (ctx.item_name)     { params.item_name = ctx.item_name; }
            if (ctx.item_id)       { params.item_id = ctx.item_id; }
            if (ctx.item_category) { params.item_category = ctx.item_category; }
            try {
                window.dataLayer = window.dataLayer || [];
                var dl = { event: 'whatsapp_click' };
                for (var k in params) { dl[k] = params[k]; }
                window.dataLayer.push(dl);
            } catch (e) {}
            try {
                if (typeof window.gtag === 'function') { window.gtag('event', 'whatsapp_click', params); }
            } catch (e) {}
        }
        document.addEventListener('click', function (ev) {
            var t = ev.target;
            var a = t && t.closest ? t.closest('a[href*="wa.me"], a[href*="api.whatsapp.com"], a[href*="web.whatsapp.com"], #whatsapp') : null;
            if (!a) return;
            gpSendWhatsApp(a.getAttribute('href'));
        }, true);
    })();
    </script>
    <?php
}, 100);
