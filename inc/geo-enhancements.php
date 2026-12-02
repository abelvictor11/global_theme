<?php
/**
 * GEO (Generative Engine Optimization) enhancements
 * - Preguntas frecuentes visibles + schema FAQPage (solo portada)
 * Añadido 2026-12. Las preguntas/respuestas son editables vía el filtro 'gp_geo_faqs'.
 */
if (!defined('ABSPATH')) exit;

/**
 * Datos de preguntas frecuentes de la portada.
 * REVISAR/AJUSTAR el texto según la información oficial de la empresa.
 */
function gp_geo_faqs() {
    $faqs = array(
        array(
            'q' => '¿Qué es Global Pacific S.A.S?',
            'a' => 'Global Pacific S.A.S es una empresa colombiana importadora y comercializadora de productos y equipos afines al agua, con líneas para piscinas, spas e hidráulica.'
        ),
        array(
            'q' => '¿Qué productos ofrece Global Pacific?',
            'a' => 'Ofrece equipos y accesorios para piscinas y spas, generadores de calor y de vapor para baño sauna y baño turco, motobombas, sistemas y accesorios hidráulicos, y consumibles, entre otras líneas.'
        ),
        array(
            'q' => '¿Global Pacific vende a distribuidores y puntos de venta?',
            'a' => 'Sí. Global Pacific respalda a negocios, distribuidores y puntos de venta del sector con su portafolio de productos y equipos.'
        ),
        array(
            'q' => '¿Global Pacific ofrece soporte técnico?',
            'a' => 'Sí. El equipo de soporte técnico puede orientarte sobre la selección, instalación y uso de los equipos. Escríbenos por WhatsApp al',
            'link' => array(
                'text' => '314 889 3678',
                'url' => 'https://wa.me/573148893678',
            ),
        ),
        array(
            'q' => '¿En qué zona opera Global Pacific?',
            'a' => 'Global Pacific opera en Colombia, atendiendo clientes y puntos de venta en el territorio nacional.'
        ),
        array(
            'q' => '¿Cómo puedo cotizar o contactar a Global Pacific?',
            'a' => 'Puede contactar a Global Pacific y solicitar cotizaciones a través de WhatsApp y los canales de contacto disponibles en el sitio web.'
        ),
    );
    return apply_filters('gp_geo_faqs', $faqs);
}

/**
 * Schema FAQPage en JSON-LD (solo en la portada).
 */
function gp_geo_faq_schema() {
    if (!is_front_page()) return;
    $faqs = gp_geo_faqs();
    if (empty($faqs)) return;

    $items = array();
    foreach ($faqs as $f) {
        $items[] = array(
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text' => $f['a'] . (isset($f['link']['text']) ? ' ' . $f['link']['text'] . '.' : ''),
            ),
        );
    }
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $items,
    );
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'gp_geo_faq_schema', 5);

/**
 * Sección visible de preguntas frecuentes. Se invoca desde front-page.php.
 * El texto visible coincide exactamente con el schema (requisito de Google).
 */
function gp_geo_render_faq() {
    $faqs = gp_geo_faqs();
    if (empty($faqs)) return;
    ?>
    <section id="preguntas-frecuentes" aria-labelledby="gp-faq-title">
        <div class="container gp-faq-layout">
            <div class="gp-faq-intro">
                <h2 id="gp-faq-title" class="h2"><?php esc_html_e('Preguntas frecuentes', 'global'); ?></h2>
                <p><?php esc_html_e('Conoce nuestras líneas de productos, cómo trabajamos con distribuidores y cómo solicitar una cotización.', 'global'); ?></p>
                <a class="gp-faq-contact" href="<?php echo esc_url(home_url('/contacto/')); ?>"><?php esc_html_e('Habla con nuestro equipo', 'global'); ?></a>
            </div>
            <div class="gp-faq">
                <?php foreach ($faqs as $i => $f): ?>
                    <details class="gp-faq-item"<?php echo $i === 0 ? ' open' : ''; ?>>
                        <summary class="gp-faq-q"><?php echo esc_html($f['q']); ?></summary>
                        <div class="gp-faq-a">
                            <p><?php echo esc_html($f['a']); ?><?php if (!empty($f['link']['url']) && isset($f['link']['text'])): ?>
                                <a href="<?php echo esc_url($f['link']['url']); ?>"><?php echo esc_html($f['link']['text']); ?></a>.<?php endif; ?></p>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}
