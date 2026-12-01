<?php
/**
 * SEO Advanced - Mejoras avanzadas de SEO
 * 
 * Incluye:
 * - Schema LocalBusiness mejorado
 * - Schema de Reviews de Google
 * - Atributos de producto mejorados
 * - FAQ Schema
 * - Precios estructurados
 * - Información de la tienda
 * 
 * @package Global
 * @since 1.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// ============================================================================
// 1. CONFIGURACIÓN ADICIONAL EN SETTINGS
// ============================================================================

/**
 * Agregar campos SEO avanzados al schema de settings
 */
function gp_add_seo_settings_schema($schema) {
    $seo_fields = array(
        // Información de la empresa
        "company_name" => array(
            "label" => "Nombre de la Empresa",
            "type" => "text"
        ),
        "company_description" => array(
            "label" => "Descripción de la Empresa (SEO)",
            "type" => "textarea"
        ),
        "company_logo" => array(
            "label" => "URL del Logo (para Schema)",
            "type" => "text"
        ),
        // Ubicación
        "street_address" => array(
            "label" => "Dirección (Calle y número)",
            "type" => "text"
        ),
        "city" => array(
            "label" => "Ciudad",
            "type" => "text"
        ),
        "state" => array(
            "label" => "Departamento/Estado",
            "type" => "text"
        ),
        "postal_code" => array(
            "label" => "Código Postal",
            "type" => "text"
        ),
        "country" => array(
            "label" => "País (código ISO, ej: CO)",
            "type" => "text"
        ),
        // Coordenadas
        "latitude" => array(
            "label" => "Latitud (Google Maps)",
            "type" => "text"
        ),
        "longitude" => array(
            "label" => "Longitud (Google Maps)",
            "type" => "text"
        ),
        // Horarios
        "opening_hours" => array(
            "label" => "Horario de atención (ej: Mo-Fr 08:00-18:00, Sa 09:00-13:00)",
            "type" => "text"
        ),
        // Redes sociales
        "facebook_url" => array(
            "label" => "URL de Facebook",
            "type" => "text"
        ),
        "instagram_url" => array(
            "label" => "URL de Instagram",
            "type" => "text"
        ),
        "youtube_url" => array(
            "label" => "URL de YouTube",
            "type" => "text"
        ),
        "linkedin_url" => array(
            "label" => "URL de LinkedIn",
            "type" => "text"
        ),
        // Google Reviews
        "google_place_id" => array(
            "label" => "Google Place ID (para reviews)",
            "type" => "text"
        ),
        "google_reviews_rating" => array(
            "label" => "Calificación promedio Google (ej: 4.8)",
            "type" => "text"
        ),
        "google_reviews_count" => array(
            "label" => "Número de reseñas en Google",
            "type" => "text"
        ),
        // Precio de productos
        "show_prices_schema" => array(
            "label" => "Mostrar precios en Schema (SEO)",
            "type" => "checkbox"
        ),
        "currency_code" => array(
            "label" => "Código de moneda (ej: COP)",
            "type" => "text"
        ),
    );
    
    return array_merge($schema, $seo_fields);
}
add_filter('gp_settings_schema', 'gp_add_seo_settings_schema');

// ============================================================================
// 2. SCHEMA LOCAL BUSINESS MEJORADO
// ============================================================================

/**
 * Generar Schema LocalBusiness completo
 */
function gp_schema_local_business() {
    global $OPTIONS;
    
    if (!is_front_page()) {
        return;
    }
    
    $site_url = home_url('/');
    $site_name = get_bloginfo('name');
    
    // Obtener valores de configuración
    $company_name = isset($OPTIONS['company_name']) ? $OPTIONS['company_name'] : $site_name;
    $description = isset($OPTIONS['company_description']) ? $OPTIONS['company_description'] : get_bloginfo('description');
    $logo = isset($OPTIONS['company_logo']) ? $OPTIONS['company_logo'] : get_template_directory_uri() . '/img/logo.png';
    $phone = isset($OPTIONS['phone']) ? $OPTIONS['phone'] : '';
    $email = isset($OPTIONS['email']) ? $OPTIONS['email'] : '';
    
    // Dirección
    $street = isset($OPTIONS['street_address']) ? $OPTIONS['street_address'] : '';
    $city = isset($OPTIONS['city']) ? $OPTIONS['city'] : 'Bogotá';
    $state = isset($OPTIONS['state']) ? $OPTIONS['state'] : 'Cundinamarca';
    $postal = isset($OPTIONS['postal_code']) ? $OPTIONS['postal_code'] : '';
    $country = isset($OPTIONS['country']) ? $OPTIONS['country'] : 'CO';
    
    // Coordenadas
    $lat = isset($OPTIONS['latitude']) ? $OPTIONS['latitude'] : '';
    $lng = isset($OPTIONS['longitude']) ? $OPTIONS['longitude'] : '';
    
    // Horarios
    $hours = isset($OPTIONS['opening_hours']) ? $OPTIONS['opening_hours'] : 'Mo-Fr 08:00-18:00';
    
    // Redes sociales
    $social = array();
    if (!empty($OPTIONS['facebook_url'])) $social[] = $OPTIONS['facebook_url'];
    if (!empty($OPTIONS['instagram_url'])) $social[] = $OPTIONS['instagram_url'];
    if (!empty($OPTIONS['youtube_url'])) $social[] = $OPTIONS['youtube_url'];
    if (!empty($OPTIONS['linkedin_url'])) $social[] = $OPTIONS['linkedin_url'];
    
    // Reviews de Google
    $rating = isset($OPTIONS['google_reviews_rating']) ? floatval($OPTIONS['google_reviews_rating']) : 0;
    $review_count = isset($OPTIONS['google_reviews_count']) ? intval($OPTIONS['google_reviews_count']) : 0;
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        '@id' => $site_url . '#localbusiness',
        'name' => $company_name,
        'description' => $description,
        'url' => $site_url,
        'logo' => $logo,
        'image' => $logo,
        'telephone' => $phone,
        'email' => $email,
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => $street,
            'addressLocality' => $city,
            'addressRegion' => $state,
            'postalCode' => $postal,
            'addressCountry' => $country
        ),
        'priceRange' => '$$',
        'currenciesAccepted' => 'COP',
        'paymentAccepted' => 'Cash, Credit Card, Bank Transfer',
        'openingHours' => $hours,
    );
    
    // Agregar coordenadas si existen
    if ($lat && $lng) {
        $schema['geo'] = array(
            '@type' => 'GeoCoordinates',
            'latitude' => $lat,
            'longitude' => $lng
        );
        $schema['hasMap'] = 'https://www.google.com/maps?q=' . $lat . ',' . $lng;
    }
    
    // Agregar redes sociales
    if (!empty($social)) {
        $schema['sameAs'] = $social;
    }

    // GEO: enriquecimiento de entidad (área de servicio y temas de especialidad)
    $schema['areaServed'] = array('@type' => 'Country', 'name' => 'Colombia');
    $schema['knowsAbout'] = array(
        'Piscinas', 'Spas', 'Baños sauna', 'Baños turcos',
        'Motobombas', 'Sistemas hidráulicos', 'Equipos para tratamiento de agua',
        'Generadores de calor', 'Generadores de vapor',
    );
    
    // Agregar reviews de Google si existen
    if ($rating > 0 && $review_count > 0) {
        $schema['aggregateRating'] = array(
            '@type' => 'AggregateRating',
            'ratingValue' => $rating,
            'bestRating' => '5',
            'worstRating' => '1',
            'ratingCount' => $review_count,
            'reviewCount' => $review_count
        );
    }
    
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'gp_schema_local_business', 3);

// ============================================================================
// 3. SCHEMA DE PRODUCTO MEJORADO CON ATRIBUTOS
// ============================================================================

/**
 * Mejorar Schema de producto con atributos, reviews y más detalles
 */
function gp_enhanced_product_schema() {
    if (!is_singular('product') || !function_exists('wc_get_product')) {
        return;
    }
    
    global $product, $OPTIONS;
    
    // Asegurar que $product sea un objeto
    if (!is_object($product) || !is_a($product, 'WC_Product')) {
        $product = wc_get_product(get_the_ID());
    }
    
    if (!$product) {
        return;
    }
    
    $site_name = get_bloginfo('name');
    $site_url = home_url('/');
    $currency = isset($OPTIONS['currency_code']) ? $OPTIONS['currency_code'] : 'COP';
    $show_prices = isset($OPTIONS['show_prices_schema']) ? $OPTIONS['show_prices_schema'] : true;
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        '@id' => get_permalink() . '#product',
        'name' => $product->get_name(),
        'description' => wp_strip_all_tags($product->get_description() ?: $product->get_short_description()),
        'url' => get_permalink(),
        'sku' => $product->get_sku() ?: 'GP-' . $product->get_id(),
        'mpn' => $product->get_sku() ?: 'GP-' . $product->get_id(),
        'brand' => array(
            '@type' => 'Brand',
            'name' => $site_name
        ),
        'manufacturer' => array(
            '@type' => 'Organization',
            'name' => $site_name
        ),
    );
    
    // Imagen principal
    if (has_post_thumbnail()) {
        $schema['image'] = array(
            '@type' => 'ImageObject',
            'url' => get_the_post_thumbnail_url(get_the_ID(), 'large'),
            'width' => 800,
            'height' => 800
        );
    }
    
    // Galería de imágenes
    $gallery_ids = $product->get_gallery_image_ids();
    if (!empty($gallery_ids)) {
        $images = array();
        if (has_post_thumbnail()) {
            $images[] = get_the_post_thumbnail_url(get_the_ID(), 'large');
        }
        foreach ($gallery_ids as $img_id) {
            $images[] = wp_get_attachment_url($img_id);
        }
        $schema['image'] = $images;
    }
    
    // Categoría
    $categories = get_the_terms($product->get_id(), 'product_cat');
    if ($categories && !is_wp_error($categories)) {
        $schema['category'] = $categories[0]->name;
    }
    
    // Atributos del producto (ACF o atributos de WooCommerce)
    $attributes = $product->get_attributes();
    if (!empty($attributes)) {
        $additional_properties = array();
        foreach ($attributes as $attr_name => $attr) {
            if (is_object($attr)) {
                $attr_label = wc_attribute_label($attr->get_name());
                $attr_values = $attr->get_options();
                if (!empty($attr_values)) {
                    $value = is_array($attr_values) ? implode(', ', $attr_values) : $attr_values;
                    $additional_properties[] = array(
                        '@type' => 'PropertyValue',
                        'name' => $attr_label,
                        'value' => $value
                    );
                }
            }
        }
        if (!empty($additional_properties)) {
            $schema['additionalProperty'] = $additional_properties;
        }
    }
    
    // Peso y dimensiones
    if ($product->has_weight()) {
        $schema['weight'] = array(
            '@type' => 'QuantitativeValue',
            'value' => $product->get_weight(),
            'unitCode' => 'KGM'
        );
    }
    
    if ($product->has_dimensions()) {
        $schema['depth'] = array(
            '@type' => 'QuantitativeValue',
            'value' => $product->get_length(),
            'unitCode' => 'CMT'
        );
        $schema['width'] = array(
            '@type' => 'QuantitativeValue',
            'value' => $product->get_width(),
            'unitCode' => 'CMT'
        );
        $schema['height'] = array(
            '@type' => 'QuantitativeValue',
            'value' => $product->get_height(),
            'unitCode' => 'CMT'
        );
    }
    
    // Oferta/Precio
    if ($show_prices) {
        $offer = array(
            '@type' => 'Offer',
            'url' => get_permalink(),
            'priceCurrency' => $currency,
            'price' => $product->get_price() ?: '0',
            'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => array(
                '@type' => 'Organization',
                'name' => $site_name,
                'url' => $site_url
            ),
            'priceValidUntil' => date('Y-m-d', strtotime('+1 year')),
        );
        
        // Precio de oferta
        if ($product->is_on_sale()) {
            $offer['price'] = $product->get_sale_price();
            $offer['priceSpecification'] = array(
                '@type' => 'PriceSpecification',
                'price' => $product->get_sale_price(),
                'priceCurrency' => $currency,
                'valueAddedTaxIncluded' => true
            );
        }
        
        // Rango de precios para productos variables
        if ($product->is_type('variable')) {
            $min_price = $product->get_variation_price('min');
            $max_price = $product->get_variation_price('max');
            if ($min_price !== $max_price) {
                $offer['priceSpecification'] = array(
                    '@type' => 'PriceSpecification',
                    'minPrice' => $min_price,
                    'maxPrice' => $max_price,
                    'priceCurrency' => $currency
                );
                $offer['price'] = $min_price;
            }
        }
        
        $schema['offers'] = $offer;
    }
    
    // Reviews del producto
    $reviews = get_comments(array(
        'post_id' => $product->get_id(),
        'status' => 'approve',
        'type' => 'review',
        'number' => 10
    ));
    
    if (!empty($reviews)) {
        $review_schemas = array();
        $total_rating = 0;
        
        foreach ($reviews as $review) {
            $rating = get_comment_meta($review->comment_ID, 'rating', true);
            if ($rating) {
                $total_rating += intval($rating);
                $review_schemas[] = array(
                    '@type' => 'Review',
                    'author' => array(
                        '@type' => 'Person',
                        'name' => $review->comment_author
                    ),
                    'datePublished' => $review->comment_date,
                    'reviewBody' => $review->comment_content,
                    'reviewRating' => array(
                        '@type' => 'Rating',
                        'ratingValue' => $rating,
                        'bestRating' => '5',
                        'worstRating' => '1'
                    )
                );
            }
        }
        
        if (!empty($review_schemas)) {
            $schema['review'] = $review_schemas;
            $schema['aggregateRating'] = array(
                '@type' => 'AggregateRating',
                'ratingValue' => round($total_rating / count($review_schemas), 1),
                'reviewCount' => count($review_schemas),
                'bestRating' => '5',
                'worstRating' => '1'
            );
        }
    }
    
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
}
add_action('wp_head', 'gp_enhanced_product_schema', 4);

// ============================================================================
// 4. FAQ SCHEMA PARA PÁGINAS CON PREGUNTAS FRECUENTES
// ============================================================================

/**
 * Shortcode para agregar FAQ con Schema
 * Uso: [gp_faq question="¿Pregunta?" answer="Respuesta..."]
 */
function gp_faq_shortcode($atts) {
    $atts = shortcode_atts(array(
        'question' => '',
        'answer' => '',
    ), $atts);
    
    if (empty($atts['question']) || empty($atts['answer'])) {
        return '';
    }
    
    // Almacenar FAQs para el schema
    global $gp_faqs;
    if (!isset($gp_faqs)) {
        $gp_faqs = array();
    }
    
    $gp_faqs[] = array(
        'question' => $atts['question'],
        'answer' => $atts['answer']
    );
    
    // HTML de la FAQ
    $html = '<div class="gp-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">';
    $html .= '<h3 class="gp-faq-question" itemprop="name">' . esc_html($atts['question']) . '</h3>';
    $html .= '<div class="gp-faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">';
    $html .= '<div itemprop="text">' . wp_kses_post($atts['answer']) . '</div>';
    $html .= '</div></div>';
    
    return $html;
}
add_shortcode('gp_faq', 'gp_faq_shortcode');

/**
 * Generar Schema FAQPage si hay FAQs en la página
 */
function gp_faq_schema() {
    global $gp_faqs;
    
    if (empty($gp_faqs)) {
        return;
    }
    
    $faq_items = array();
    foreach ($gp_faqs as $faq) {
        $faq_items[] = array(
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text' => $faq['answer']
            )
        );
    }
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faq_items
    );
    
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_footer', 'gp_faq_schema');

// ============================================================================
// 5. MOSTRAR REVIEWS DE GOOGLE EN EL FOOTER
// ============================================================================

/**
 * Widget de Google Reviews para el footer
 */
function gp_google_reviews_widget() {
    global $OPTIONS;
    
    $rating = isset($OPTIONS['google_reviews_rating']) ? floatval($OPTIONS['google_reviews_rating']) : 0;
    $count = isset($OPTIONS['google_reviews_count']) ? intval($OPTIONS['google_reviews_count']) : 0;
    $place_id = isset($OPTIONS['google_place_id']) ? $OPTIONS['google_place_id'] : '';
    
    if ($rating <= 0) {
        return '';
    }
    
    // Generar estrellas
    $full_stars = floor($rating);
    $half_star = ($rating - $full_stars) >= 0.5;
    $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
    
    $stars_html = str_repeat('★', $full_stars);
    if ($half_star) $stars_html .= '½';
    $stars_html .= str_repeat('☆', $empty_stars);
    
    $review_url = $place_id ? 'https://search.google.com/local/reviews?placeid=' . $place_id : '#';
    
    $html = '<div class="gp-google-reviews" itemscope itemtype="https://schema.org/AggregateRating">';
    $html .= '<a href="' . esc_url($review_url) . '" target="_blank" rel="noopener" class="gp-reviews-link">';
    $html .= '<span class="gp-reviews-icon"><img src="https://www.google.com/favicon.ico" alt="Google" width="16" height="16"></span>';
    $html .= '<span class="gp-reviews-stars">' . $stars_html . '</span>';
    $html .= '<span class="gp-reviews-rating" itemprop="ratingValue">' . number_format($rating, 1) . '</span>';
    $html .= '<span class="gp-reviews-count">(<span itemprop="reviewCount">' . $count . '</span> reseñas)</span>';
    $html .= '<meta itemprop="bestRating" content="5">';
    $html .= '<meta itemprop="worstRating" content="1">';
    $html .= '</a></div>';
    
    return $html;
}

/**
 * Shortcode para mostrar reviews de Google
 * Uso: [gp_google_reviews]
 */
add_shortcode('gp_google_reviews', 'gp_google_reviews_widget');

// ============================================================================
// 6. MEJORAR FOOTER CON INFORMACIÓN ESTRUCTURADA
// ============================================================================

/**
 * Agregar información estructurada al footer
 */
function gp_structured_footer_info() {
    global $OPTIONS;
    
    $phone = isset($OPTIONS['phone']) ? $OPTIONS['phone'] : '';
    $email = isset($OPTIONS['email']) ? $OPTIONS['email'] : '';
    $address = isset($OPTIONS['address']) ? $OPTIONS['address'] : '';
    $hours = isset($OPTIONS['opening_hours']) ? $OPTIONS['opening_hours'] : '';
    
    ?>
    <div class="gp-footer-info" itemscope itemtype="https://schema.org/LocalBusiness">
        <meta itemprop="name" content="<?php bloginfo('name'); ?>">
        
        <?php if ($phone): ?>
        <div class="gp-footer-item">
            <i class="icon-phone"></i>
            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone); ?>" itemprop="telephone">
                <?php echo esc_html($phone); ?>
            </a>
        </div>
        <?php endif; ?>
        
        <?php if ($email): ?>
        <div class="gp-footer-item">
            <i class="icon-mail"></i>
            <a href="mailto:<?php echo esc_attr($email); ?>" itemprop="email">
                <?php echo esc_html($email); ?>
            </a>
        </div>
        <?php endif; ?>
        
        <?php if ($address): ?>
        <div class="gp-footer-item" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
            <i class="icon-location"></i>
            <span itemprop="streetAddress"><?php echo esc_html($address); ?></span>
        </div>
        <?php endif; ?>
        
        <?php if ($hours): ?>
        <div class="gp-footer-item">
            <i class="icon-clock"></i>
            <span><?php echo esc_html($hours); ?></span>
            <meta itemprop="openingHours" content="<?php echo esc_attr($hours); ?>">
        </div>
        <?php endif; ?>
        
        <?php echo gp_google_reviews_widget(); ?>
    </div>
    <?php
}

// ============================================================================
// 7. TABLA DE ESPECIFICACIONES PARA PRODUCTOS
// ============================================================================

/**
 * Mostrar tabla de especificaciones/atributos del producto
 */
function gp_product_specifications() {
    global $product;
    
    if (!$product || !is_object($product)) {
        return;
    }
    
    $attributes = $product->get_attributes();
    
    if (empty($attributes)) {
        return;
    }
    
    echo '<div class="gp-product-specs">';
    echo '<h3>' . __('Especificaciones', 'global') . '</h3>';
    echo '<table class="gp-specs-table" itemscope itemtype="https://schema.org/Product">';
    echo '<tbody>';
    
    foreach ($attributes as $attr) {
        if (is_object($attr) && $attr->get_visible()) {
            $label = wc_attribute_label($attr->get_name());
            $values = $attr->get_options();
            
            if (is_array($values)) {
                // Para atributos de taxonomía
                $value_names = array();
                foreach ($values as $value) {
                    if (is_numeric($value)) {
                        $term = get_term($value);
                        if ($term && !is_wp_error($term)) {
                            $value_names[] = $term->name;
                        }
                    } else {
                        $value_names[] = $value;
                    }
                }
                $value = implode(', ', $value_names);
            } else {
                $value = $values;
            }
            
            if ($value) {
                echo '<tr itemprop="additionalProperty" itemscope itemtype="https://schema.org/PropertyValue">';
                echo '<th itemprop="name">' . esc_html($label) . '</th>';
                echo '<td itemprop="value">' . esc_html($value) . '</td>';
                echo '</tr>';
            }
        }
    }
    
    // Agregar peso si existe
    if ($product->has_weight()) {
        echo '<tr>';
        echo '<th>' . __('Peso', 'global') . '</th>';
        echo '<td>' . wc_format_weight($product->get_weight()) . '</td>';
        echo '</tr>';
    }
    
    // Agregar dimensiones si existen
    if ($product->has_dimensions()) {
        echo '<tr>';
        echo '<th>' . __('Dimensiones', 'global') . '</th>';
        echo '<td>' . wc_format_dimensions($product->get_dimensions(false)) . '</td>';
        echo '</tr>';
    }
    
    echo '</tbody></table>';
    echo '</div>';
}

// Hook para mostrar especificaciones después del resumen del producto
add_action('woocommerce_after_single_product_summary', 'gp_product_specifications', 25);

// ============================================================================
// 8. CSS PARA LOS NUEVOS ELEMENTOS
// ============================================================================

/**
 * Agregar estilos para elementos SEO
 */
function gp_seo_advanced_styles() {
    ?>
    <style>
    /* FAQ Styles */
    .gp-faq-item {
        margin-bottom: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
    }
    .gp-faq-question {
        background: #f5f5f5;
        padding: 15px 20px;
        margin: 0;
        font-size: 16px;
        cursor: pointer;
    }
    .gp-faq-answer {
        padding: 15px 20px;
    }
    
    /* Google Reviews */
    .gp-google-reviews {
        margin: 15px 0;
    }
    .gp-reviews-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: inherit;
        text-decoration: none;
    }
    .gp-reviews-stars {
        color: #fbbc04;
        font-size: 18px;
    }
    .gp-reviews-rating {
        font-weight: bold;
    }
    .gp-reviews-count {
        color: #666;
        font-size: 14px;
    }
    
    /* Product Specifications */
    .gp-product-specs {
        margin: 30px 0;
    }
    .gp-specs-table {
        width: 100%;
        border-collapse: collapse;
    }
    .gp-specs-table th,
    .gp-specs-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e0e0e0;
        text-align: left;
    }
    .gp-specs-table th {
        background: #f9f9f9;
        font-weight: 600;
        width: 40%;
    }
    .gp-specs-table tr:hover {
        background: #f5f5f5;
    }
    
    /* Footer Info */
    .gp-footer-info {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin: 20px 0;
    }
    .gp-footer-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .gp-footer-item a {
        color: inherit;
    }
    </style>
    <?php
}
add_action('wp_head', 'gp_seo_advanced_styles', 99);
