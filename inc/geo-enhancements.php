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
            'a' => 'Sí. Cuenta con un área de soporte técnico que acompaña la selección, instalación y uso de sus productos y equipos.'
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
                'text' => $f['a'],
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
    <section id="preguntas-frecuentes" class="py-5">
        <div class="container">
            <header class="text-center mb-4"><h2 class="h2">Preguntas frecuentes</h2></header>
            <div class="gp-faq">
                <?php foreach ($faqs as $i => $f): ?>
                    <details class="gp-faq-item"<?php echo $i === 0 ? ' open' : ''; ?>>
                        <summary class="gp-faq-q"><?php echo esc_html($f['q']); ?></summary>
                        <div class="gp-faq-a"><p><?php echo esc_html($f['a']); ?></p></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <style>
    #preguntas-frecuentes .gp-faq{max-width:840px;margin:0 auto;}
    #preguntas-frecuentes .gp-faq-item{border:1px solid #e3e8ee;border-radius:8px;margin-bottom:10px;padding:14px 18px;background:#fff;}
    #preguntas-frecuentes .gp-faq-q{font-weight:600;cursor:pointer;list-style:none;color:#0b3d5c;}
    #preguntas-frecuentes .gp-faq-q::-webkit-details-marker{display:none;}
    #preguntas-frecuentes .gp-faq-q::after{content:"+";float:right;color:#0b3d5c;font-weight:700;font-size:1.2em;line-height:1;}
    #preguntas-frecuentes details[open] .gp-faq-q::after{content:"\2013";}
    #preguntas-frecuentes .gp-faq-a{margin-top:10px;color:#333;line-height:1.6;}
    </style>
    <?php
}
