<?php
/**
 * SEO Functions - Global Pacific
 * Implementación de SEO técnico sin dependencia de plugins
 * 
 * @package Global
 * @since 1.0.0
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// ============================================================================
// 1. META TAGS DINÁMICOS (Open Graph, Twitter Cards, Meta Description)
// ============================================================================

/**
 * Generar meta tags SEO dinámicos
 */
function gp_seo_meta_tags() {
    if (defined('WPSEO_VERSION')) {
        return;
    }

    global $post, $OPTIONS;
    
    // Variables por defecto
    $site_name = get_bloginfo('name');
    $site_description = get_bloginfo('description');
    $site_url = home_url('/');
    $default_image = get_template_directory_uri() . '/img/og.jpg';
    
    // Variables dinámicas según contexto
    $title = '';
    $description = '';
    $image = $default_image;
    $url = '';
    $type = 'website';
    
    if (is_front_page() || is_home()) {
        $title = $site_name . ' - ' . $site_description;
        $description = $site_description;
        $url = is_front_page() ? $site_url : get_permalink((int) get_option('page_for_posts'));
        
    } elseif (is_singular('product') && function_exists('wc_get_product')) {
        // Producto WooCommerce
        global $product;
        
        // Asegurar que $product sea un objeto WC_Product
        if (!is_object($product) || !is_a($product, 'WC_Product')) {
            $product = wc_get_product(get_the_ID());
        }
        
        $title = get_the_title() . ' | ' . $site_name;
        $short_desc = ($product && is_object($product)) ? $product->get_short_description() : '';
        $description = wp_strip_all_tags(get_the_excerpt() ?: $short_desc);
        $description = substr($description, 0, 160);
        $url = get_permalink();
        $type = 'product';
        
        if (has_post_thumbnail()) {
            $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        }
        
    } elseif (is_singular('post')) {
        // Artículo de blog
        $title = get_the_title() . ' | ' . $site_name;
        $description = wp_strip_all_tags(get_the_excerpt());
        $description = substr($description, 0, 160);
        $url = get_permalink();
        $type = 'article';
        
        if (has_post_thumbnail()) {
            $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        }
        
    } elseif (is_page()) {
        $title = get_the_title() . ' | ' . $site_name;
        $description = wp_strip_all_tags(get_the_excerpt() ?: get_the_content());
        $description = substr($description, 0, 160);
        $url = get_permalink();
        
        if (has_post_thumbnail()) {
            $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        }
        
    } elseif (is_tax('product_cat')) {
        $term = get_queried_object();
        $title = $term->name . ' | ' . $site_name;
        $description = wp_strip_all_tags($term->description) ?: 'Productos de ' . $term->name;
        $description = substr($description, 0, 160);
        $url = get_term_link($term);
        
        // Imagen de categoría si existe
        $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
        if ($thumbnail_id) {
            $image = wp_get_attachment_url($thumbnail_id);
        }
        
    } elseif (is_search()) {
        $title = 'Resultados de búsqueda: ' . get_search_query() . ' | ' . $site_name;
        $description = 'Resultados de búsqueda para: ' . get_search_query();
        $url = get_search_link();
        
    } elseif (is_archive()) {
        $title = get_the_archive_title() . ' | ' . $site_name;
        $description = get_the_archive_description() ?: $site_description;
        $url = get_pagenum_link(max(1, get_query_var('paged')), false);
        
    } else {
        $title = wp_title('|', false, 'right') . $site_name;
        $description = $site_description;
        $url = home_url($_SERVER['REQUEST_URI']);
    }
    
    // Limpiar y escapar
    $title = esc_attr(strip_tags($title));
    $description = esc_attr(wp_strip_all_tags($description ?: $site_description));
    $url = is_wp_error($url) || !$url ? $site_url : $url;
    
    ?>
    <!-- SEO Meta Tags - Global Pacific v1.1 -->
    <meta name="description" content="<?php echo $description; ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?php echo $type; ?>">
    <meta property="og:url" content="<?php echo esc_url($url); ?>">
    <meta property="og:title" content="<?php echo $title; ?>">
    <meta property="og:description" content="<?php echo $description; ?>">
    <meta property="og:image" content="<?php echo esc_url($image); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
    <meta property="og:locale" content="es_CO">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo esc_url($url); ?>">
    <meta name="twitter:title" content="<?php echo $title; ?>">
    <meta name="twitter:description" content="<?php echo $description; ?>">
    <meta name="twitter:image" content="<?php echo esc_url($image); ?>">
    
    <?php
}
add_action('wp_head', 'gp_seo_meta_tags', 1);

// ============================================================================
// 2. SCHEMA.ORG / JSON-LD STRUCTURED DATA
// ============================================================================

/**
 * Generar Schema.org JSON-LD
 */
function gp_schema_json_ld() {
    if (defined('WPSEO_VERSION')) {
        return;
    }

    global $post, $OPTIONS;
    
    $site_name = get_bloginfo('name');
    $site_url = home_url('/');
    $logo_url = get_template_directory_uri() . '/img/logo.png';
    
    $schemas = array();
    
    // Schema de Organización (siempre presente)
    $organization = array(
        '@type' => 'Organization',
        '@id' => $site_url . '#organization',
        'name' => $site_name,
        'url' => $site_url,
        'logo' => array(
            '@type' => 'ImageObject',
            'url' => $logo_url
        ),
        'contactPoint' => array(
            '@type' => 'ContactPoint',
            'telephone' => isset($OPTIONS['phone']) ? $OPTIONS['phone'] : '',
            'contactType' => 'customer service',
            'availableLanguage' => 'Spanish'
        ),
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => isset($OPTIONS['address']) ? $OPTIONS['address'] : '',
            'addressCountry' => 'CO'
        ),
        'sameAs' => array(
            // Agregar URLs de redes sociales aquí
        )
    );
    
    // Schema de WebSite con SearchAction
    $website = array(
        '@type' => 'WebSite',
        '@id' => $site_url . '#website',
        'url' => $site_url,
        'name' => $site_name,
        'publisher' => array('@id' => $site_url . '#organization'),
        'potentialAction' => array(
            '@type' => 'SearchAction',
            'target' => array(
                '@type' => 'EntryPoint',
                'urlTemplate' => $site_url . '?s={search_term_string}'
            ),
            'query-input' => 'required name=search_term_string'
        )
    );
    
    $schemas[] = $organization;
    $schemas[] = $website;
    
    // Schema específico según tipo de página
    if (is_front_page()) {
        // WebPage para home
        $schemas[] = array(
            '@type' => 'WebPage',
            '@id' => $site_url . '#webpage',
            'url' => $site_url,
            'name' => $site_name,
            'isPartOf' => array('@id' => $site_url . '#website'),
            'about' => array('@id' => $site_url . '#organization'),
            'description' => get_bloginfo('description')
        );
        
    } elseif (is_singular('post')) {
        // Schema de Artículo
        $article_schema = array(
            '@type' => 'Article',
            '@id' => get_permalink() . '#article',
            'headline' => get_the_title(),
            'description' => wp_strip_all_tags(get_the_excerpt()),
            'url' => get_permalink(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author()
            ),
            'publisher' => array('@id' => $site_url . '#organization'),
            'isPartOf' => array('@id' => $site_url . '#website'),
            'mainEntityOfPage' => array(
                '@type' => 'WebPage',
                '@id' => get_permalink()
            )
        );
        
        if (has_post_thumbnail()) {
            $article_schema['image'] = get_the_post_thumbnail_url(get_the_ID(), 'large');
        }
        
        $schemas[] = $article_schema;
        
    } elseif (is_page()) {
        // Schema de WebPage
        $schemas[] = array(
            '@type' => 'WebPage',
            '@id' => get_permalink() . '#webpage',
            'url' => get_permalink(),
            'name' => get_the_title(),
            'isPartOf' => array('@id' => $site_url . '#website'),
            'description' => wp_strip_all_tags(get_the_excerpt())
        );
    }
    
    // BreadcrumbList
    $breadcrumbs = gp_get_breadcrumb_schema();
    if ($breadcrumbs) {
        $schemas[] = $breadcrumbs;
    }
    
    // Generar JSON-LD
    $json_ld = array(
        '@context' => 'https://schema.org',
        '@graph' => $schemas
    );
    
    echo '<script type="application/ld+json">' . wp_json_encode($json_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
}
add_action('wp_head', 'gp_schema_json_ld', 2);

/**
 * Schema Product para PDP — independiente de Yoast.
 *
 * Yoast (sin el addon WooCommerce SEO) no emite schema de producto, y
 * gp_schema_json_ld() se desactiva cuando Yoast está presente. Esta función
 * agrega SIEMPRE un nodo Product con marca, SKU, imagen, descripción,
 * additionalProperty (desde los atributos visibles del producto) y, cuando
 * hay precio, la Offer con disponibilidad. No duplica Organization/WebSite:
 * emite solo el nodo Product, complementando el grafo de Yoast.
 */
function gp_product_schema() {
    if (!function_exists('wc_get_product') || !is_singular('product')) {
        return;
    }
    $product = wc_get_product(get_the_ID());
    if (!$product) {
        return;
    }

    $url = get_permalink();
    $schema = array(
        '@context'         => 'https://schema.org',
        '@type'            => 'Product',
        '@id'              => $url . '#product',
        'name'             => $product->get_name(),
        'url'              => $url,
        'mainEntityOfPage' => $url,
    );

    // Descripción: corta si existe, si no la larga; sin HTML y recortada.
    $desc = $product->get_short_description();
    if (!$desc) {
        $desc = $product->get_description();
    }
    $desc = trim(wp_strip_all_tags($desc));
    if ($desc !== '') {
        $schema['description'] = mb_substr($desc, 0, 500);
    }

    if ($product->get_sku()) {
        $schema['sku'] = $product->get_sku();
    }

    $img = wp_get_attachment_url($product->get_image_id());
    if ($img) {
        $schema['image'] = $img;
    }

    // Marca (taxonomía product_brand)
    $brands = wp_get_post_terms(get_the_ID(), 'product_brand', array('fields' => 'names'));
    if (!is_wp_error($brands) && !empty($brands)) {
        $schema['brand'] = array('@type' => 'Brand', 'name' => $brands[0]);
    }

    // additionalProperty desde atributos visibles del producto
    $props = array();
    foreach ($product->get_attributes() as $attr) {
        if (!is_object($attr) || !method_exists($attr, 'get_visible')) {
            continue;
        }
        if (!$attr->get_visible()) {
            continue;
        }
        $label = wc_attribute_label($attr->get_name(), $product);
        if ($attr->is_taxonomy()) {
            $terms = wc_get_product_terms(get_the_ID(), $attr->get_name(), array('fields' => 'names'));
            $value = is_array($terms) ? implode(', ', $terms) : '';
        } else {
            $value = implode(', ', (array) $attr->get_options());
        }
        // Quitar solo etiquetas HTML bien formadas; wp_strip_all_tags trata "<60"
        // como inicio de etiqueta y borraría valores como "<60 dB(A)".
        $value = trim(preg_replace('/<[a-z!\/][^>]*>/i', '', (string) $value));
        if ($value !== '') {
            $props[] = array(
                '@type' => 'PropertyValue',
                'name'  => $label,
                'value' => $value,
            );
        }
    }
    if (!empty($props)) {
        $schema['additionalProperty'] = $props;
    }

    // Offer: solo cuando hay precio (catálogo con cotización por WhatsApp
    // deja muchos productos sin precio).
    $price = $product->get_price();
    if ($price !== '' && $price !== null) {
        $schema['offers'] = array(
            '@type'         => 'Offer',
            'url'           => $url,
            'priceCurrency' => get_woocommerce_currency(),
            'price'         => wc_format_decimal($price, wc_get_price_decimals()),
            'availability'  => $product->is_in_stock()
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
            'seller'        => array('@type' => 'Organization', 'name' => get_bloginfo('name')),
        );
    }

    // aggregateRating solo si hay reseñas reales
    if ($product->get_review_count() > 0 && (float) $product->get_average_rating() > 0) {
        $schema['aggregateRating'] = array(
            '@type'       => 'AggregateRating',
            'ratingValue' => $product->get_average_rating(),
            'reviewCount' => $product->get_review_count(),
        );
    }

    echo '<script type="application/ld+json">'
        . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        . '</script>' . "\n";
}
add_action('wp_head', 'gp_product_schema', 3);

/**
 * Generar schema de breadcrumbs
 */
function gp_get_breadcrumb_schema() {
    if (is_front_page()) {
        return null;
    }
    
    $items = array();
    $position = 1;
    
    // Home
    $items[] = array(
        '@type' => 'ListItem',
        'position' => $position++,
        'name' => 'Inicio',
        'item' => home_url('/')
    );
    
    if (is_singular('product')) {
        // Categoría del producto
        $terms = get_the_terms(get_the_ID(), 'product_cat');
        if ($terms && !is_wp_error($terms)) {
            $term = $terms[0];
            $items[] = array(
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $term->name,
                'item' => get_term_link($term)
            );
        }
        // Producto actual
        $items[] = array(
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => get_the_title()
        );
        
    } elseif (is_product_category()) {
        $term = get_queried_object();
        // Categoría padre si existe
        if ($term->parent) {
            $parent = get_term($term->parent, 'product_cat');
            $items[] = array(
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $parent->name,
                'item' => get_term_link($parent)
            );
        }
        // Categoría actual
        $items[] = array(
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => $term->name
        );
        
    } elseif (is_singular('post')) {
        // Blog
        $items[] = array(
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => 'Blog',
            'item' => get_permalink(get_option('page_for_posts'))
        );
        // Post actual
        $items[] = array(
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => get_the_title()
        );
        
    } elseif (is_page()) {
        // Página padre si existe
        global $post;
        if ($post->post_parent) {
            $parent = get_post($post->post_parent);
            $items[] = array(
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $parent->post_title,
                'item' => get_permalink($parent)
            );
        }
        // Página actual
        $items[] = array(
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => get_the_title()
        );
    }
    
    if (count($items) <= 1) {
        return null;
    }
    
    return array(
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items
    );
}

// ============================================================================
// 3. OPTIMIZACIÓN DE TÍTULOS
// ============================================================================

/**
 * Personalizar separador de título
 */
function gp_title_separator($sep) {
    return '|';
}
add_filter('document_title_separator', 'gp_title_separator');

/**
 * Personalizar partes del título
 */
function gp_document_title_parts($title) {
    // Remover "Archivo:" de títulos de archivo
    if (isset($title['title'])) {
        $title['title'] = str_replace(array('Archivo: ', 'Archivos: '), '', $title['title']);
    }
    
    return $title;
}
add_filter('document_title_parts', 'gp_document_title_parts');

// ============================================================================
// 4. OPTIMIZACIÓN DE IMÁGENES
// ============================================================================

/**
 * Agregar atributos loading="lazy" y decoding="async" a imágenes
 */
function gp_lazy_load_images($content) {
    if (is_admin() || is_feed()) {
        return $content;
    }
    
    // Agregar loading="lazy" si no existe
    $content = preg_replace('/<img((?!loading=)[^>]*)>/i', '<img$1 loading="lazy">', $content);
    
    // Agregar decoding="async" si no existe
    $content = preg_replace('/<img((?!decoding=)[^>]*)>/i', '<img$1 decoding="async">', $content);
    
    return $content;
}
add_filter('the_content', 'gp_lazy_load_images');
add_filter('post_thumbnail_html', 'gp_lazy_load_images');
add_filter('woocommerce_product_get_image', 'gp_lazy_load_images');

/**
 * Asegurar que todas las imágenes tengan alt
 */
function gp_ensure_image_alt($content) {
    // Buscar imágenes sin alt o con alt vacío
    $content = preg_replace_callback('/<img([^>]*)alt=""([^>]*)>/i', function($matches) {
        // Intentar obtener el nombre del archivo como alt
        preg_match('/src="([^"]+)"/i', $matches[0], $src_match);
        if ($src_match) {
            $filename = pathinfo($src_match[1], PATHINFO_FILENAME);
            $alt = ucwords(str_replace(array('-', '_'), ' ', $filename));
            return '<img' . $matches[1] . 'alt="' . esc_attr($alt) . '"' . $matches[2] . '>';
        }
        return $matches[0];
    }, $content);
    
    return $content;
}
add_filter('the_content', 'gp_ensure_image_alt', 20);

// ============================================================================
// 5. SITEMAP XML BÁSICO (sin plugin)
// ============================================================================

/**
 * Registrar endpoint para sitemap
 */
function gp_sitemap_rewrite_rules() {
    add_rewrite_rule('^sitemap\.xml$', 'index.php?gp_sitemap=1', 'top');
    add_rewrite_rule('^sitemap-posts\.xml$', 'index.php?gp_sitemap=posts', 'top');
    add_rewrite_rule('^sitemap-pages\.xml$', 'index.php?gp_sitemap=pages', 'top');
    add_rewrite_rule('^sitemap-products\.xml$', 'index.php?gp_sitemap=products', 'top');
    add_rewrite_rule('^sitemap-categories\.xml$', 'index.php?gp_sitemap=categories', 'top');
}
add_action('init', 'gp_sitemap_rewrite_rules');

function gp_sitemap_query_vars($vars) {
    $vars[] = 'gp_sitemap';
    return $vars;
}
add_filter('query_vars', 'gp_sitemap_query_vars');

function gp_sitemap_template() {
    $sitemap_type = get_query_var('gp_sitemap');
    
    if (!$sitemap_type) {
        return;
    }
    
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    
    if ($sitemap_type === '1') {
        // Sitemap index
        echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        $sitemaps = array('posts', 'pages', 'products', 'categories');
        foreach ($sitemaps as $type) {
            echo '<sitemap><loc>' . home_url('/sitemap-' . $type . '.xml') . '</loc></sitemap>' . "\n";
        }
        
        echo '</sitemapindex>';
        
    } else {
        // Sitemap específico
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        switch ($sitemap_type) {
            case 'posts':
                $posts = get_posts(array('post_type' => 'post', 'posts_per_page' => -1, 'post_status' => 'publish'));
                foreach ($posts as $post) {
                    gp_sitemap_url_entry(get_permalink($post), get_the_modified_date('c', $post), 'weekly', '0.6');
                }
                break;
                
            case 'pages':
                $pages = get_posts(array('post_type' => 'page', 'posts_per_page' => -1, 'post_status' => 'publish'));
                foreach ($pages as $page) {
                    $priority = ($page->ID == get_option('page_on_front')) ? '1.0' : '0.8';
                    gp_sitemap_url_entry(get_permalink($page), get_the_modified_date('c', $page), 'weekly', $priority);
                }
                break;
                
            case 'products':
                if (class_exists('WooCommerce')) {
                    $products = get_posts(array('post_type' => 'product', 'posts_per_page' => -1, 'post_status' => 'publish'));
                    foreach ($products as $product) {
                        gp_sitemap_url_entry(get_permalink($product), get_the_modified_date('c', $product), 'weekly', '0.8');
                    }
                }
                break;
                
            case 'categories':
                if (class_exists('WooCommerce')) {
                    $categories = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true));
                    foreach ($categories as $cat) {
                        gp_sitemap_url_entry(get_term_link($cat), '', 'weekly', '0.7');
                    }
                }
                break;
        }
        
        echo '</urlset>';
    }
    
    exit;
}
add_action('template_redirect', 'gp_sitemap_template');

function gp_sitemap_url_entry($loc, $lastmod = '', $changefreq = 'weekly', $priority = '0.5') {
    echo '<url>' . "\n";
    echo '  <loc>' . esc_url($loc) . '</loc>' . "\n";
    if ($lastmod) {
        echo '  <lastmod>' . $lastmod . '</lastmod>' . "\n";
    }
    echo '  <changefreq>' . $changefreq . '</changefreq>' . "\n";
    echo '  <priority>' . $priority . '</priority>' . "\n";
    echo '</url>' . "\n";
}

// ============================================================================
// 6. ROBOTS.TXT DINÁMICO
// ============================================================================

/**
 * Personalizar robots.txt
 */
function gp_robots_txt($output, $public) {
    if (!$public) {
        return $output;
    }
    
    $site_url = home_url('/');
    
    $output = "User-agent: *\n";
    $output .= "Allow: /\n";
    $output .= "Disallow: /wp-admin/\n";
    $output .= "Allow: /wp-admin/admin-ajax.php\n";
    $output .= "Disallow: /cart/\n";
    $output .= "Disallow: /checkout/\n";
    $output .= "Disallow: /mi-cuenta/\n";
    $output .= "Disallow: /*?add-to-cart=*\n";
    $output .= "Disallow: /*?orderby=*\n";
    $output .= "Disallow: /*?filter*\n";
    $output .= "\n";
    $output .= "# Sitemap\n";
    $output .= "Sitemap: " . $site_url . "sitemap.xml\n";
    
    return $output;
}
add_filter('robots_txt', 'gp_robots_txt', 10, 2);

// ============================================================================
// 7. OPTIMIZACIÓN DE RENDIMIENTO PARA SEO
// ============================================================================

/**
 * Obtener imagen del primer slide para preload LCP
 */
function gp_get_first_slide_image() {
    $args = array(
        'post_type' => 'slide',
        'post_status' => 'publish',
        'posts_per_page' => 1,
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
    
    $query = new WP_Query($args);
    
    if ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();
        $slide_type = get_post_meta($post_id, '_slide_type', true);
        
        if ($slide_type === 'video') {
            // Para video, usar el poster
            $image = get_post_meta($post_id, '_slide_video_poster', true);
        } else {
            // Para imagen, usar desktop
            $image = get_post_meta($post_id, '_slide_image_desktop', true);
        }
        
        wp_reset_postdata();
        return $image;
    }
    
    return false;
}

/**
 * Preconnect a recursos externos
 */
function gp_resource_hints($hints, $relation_type) {
    if ('preconnect' === $relation_type) {
        $hints[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin' => 'anonymous'
        );
        $hints[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous'
        );
        $hints[] = array(
            'href' => 'https://www.googletagmanager.com',
            'crossorigin' => 'anonymous'
        );
    }
    
    return $hints;
}
add_filter('wp_resource_hints', 'gp_resource_hints', 10, 2);

/**
 * Agregar preload para recursos críticos
 */
function gp_preload_resources() {
    // Preload del logo
    echo '<link rel="preload" href="' . get_template_directory_uri() . '/img/logo.png" as="image">' . "\n";
}
add_action('wp_head', 'gp_preload_resources', 0);

// ============================================================================
// 8. LIMPIEZA DE HTML PARA SEO
// ============================================================================

/**
 * Remover query strings de assets estáticos
 */
function gp_remove_script_version($src) {
    // Conservar la versión en assets del propio tema para permitir cache-busting
    // (p. ej. gp-tokens.css versionado con filemtime). Solo limpiar el resto.
    if (strpos($src, '/wp-content/themes/') !== false) {
        return $src;
    }
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('script_loader_src', 'gp_remove_script_version', 15, 1);
add_filter('style_loader_src', 'gp_remove_script_version', 15, 1);

/**
 * Agregar atributos async/defer a scripts
 */
function gp_async_defer_scripts($tag, $handle, $src) {
    // Scripts que deben ser async
    $async_scripts = array('google-analytics', 'gtag');
    
    // Scripts que deben ser defer
    $defer_scripts = array('global-libs', 'global-main', 'custom-categories-script');
    
    if (in_array($handle, $async_scripts)) {
        return str_replace(' src', ' async src', $tag);
    }
    
    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }
    
    return $tag;
}
add_filter('script_loader_tag', 'gp_async_defer_scripts', 10, 3);

// ============================================================================
// 9. BREADCRUMBS HTML
// ============================================================================

/**
 * Mostrar breadcrumbs HTML
 */
function gp_breadcrumbs() {
    if (is_front_page()) {
        return;
    }
    
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    echo '<ol itemscope itemtype="https://schema.org/BreadcrumbList">';
    
    $position = 1;
    
    // Home
    echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
    echo '<a itemprop="item" href="' . home_url('/') . '"><span itemprop="name">Inicio</span></a>';
    echo '<meta itemprop="position" content="' . $position++ . '">';
    echo '</li>';
    
    if (is_singular('product')) {
        $terms = get_the_terms(get_the_ID(), 'product_cat');
        if ($terms && !is_wp_error($terms)) {
            $term = $terms[0];
            echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<a itemprop="item" href="' . get_term_link($term) . '"><span itemprop="name">' . esc_html($term->name) . '</span></a>';
            echo '<meta itemprop="position" content="' . $position++ . '">';
            echo '</li>';
        }
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name">' . get_the_title() . '</span>';
        echo '<meta itemprop="position" content="' . $position++ . '">';
        echo '</li>';
        
    } elseif (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {
        $shop_id = wc_get_page_id('shop');
        $shop_title = $shop_id > 0 ? get_the_title($shop_id) : __('Productos', 'global');
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        if (is_shop()) {
            echo '<span itemprop="name" aria-current="page">' . esc_html($shop_title) . '</span>';
        } else {
            echo '<a itemprop="item" href="' . esc_url(wc_get_page_permalink('shop')) . '"><span itemprop="name">' . esc_html($shop_title) . '</span></a>';
        }
        echo '<meta itemprop="position" content="' . $position++ . '">';
        echo '</li>';

        if (is_product_taxonomy()) {
            $term = get_queried_object();
            foreach (array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy')) as $ancestor_id) {
                $ancestor = get_term($ancestor_id, $term->taxonomy);
                if (!$ancestor || is_wp_error($ancestor)) {
                    continue;
                }
                $link = get_term_link($ancestor);
                if (is_wp_error($link)) {
                    continue;
                }
                echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
                echo '<a itemprop="item" href="' . esc_url($link) . '"><span itemprop="name">' . esc_html($ancestor->name) . '</span></a>';
                echo '<meta itemprop="position" content="' . $position++ . '">';
                echo '</li>';
            }
            echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<span itemprop="name" aria-current="page">' . esc_html($term->name) . '</span>';
            echo '<meta itemprop="position" content="' . $position++ . '">';
            echo '</li>';
        }

    } elseif (is_singular('post')) {
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<a itemprop="item" href="' . get_permalink(get_option('page_for_posts')) . '"><span itemprop="name">Blog</span></a>';
        echo '<meta itemprop="position" content="' . $position++ . '">';
        echo '</li>';
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name">' . get_the_title() . '</span>';
        echo '<meta itemprop="position" content="' . $position++ . '">';
        echo '</li>';
        
    } elseif (is_page()) {
        global $post;
        if ($post->post_parent) {
            $parent = get_post($post->post_parent);
            echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<a itemprop="item" href="' . get_permalink($parent) . '"><span itemprop="name">' . esc_html($parent->post_title) . '</span></a>';
            echo '<meta itemprop="position" content="' . $position++ . '">';
            echo '</li>';
        }
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name">' . get_the_title() . '</span>';
        echo '<meta itemprop="position" content="' . $position++ . '">';
        echo '</li>';
        
    } elseif (is_search()) {
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name">Búsqueda: ' . get_search_query() . '</span>';
        echo '<meta itemprop="position" content="' . $position++ . '">';
        echo '</li>';
    }
    
    echo '</ol>';
    echo '</nav>';
}

// ============================================================================
// 10. NOINDEX PARA PÁGINAS QUE NO DEBEN INDEXARSE
// ============================================================================

/**
 * Agregar noindex a páginas específicas
 * IMPORTANTE: Solo aplica a páginas específicas, NUNCA a home o productos
 */
function gp_is_noindex_page() {
    return is_page(array('cart', 'checkout', 'mi-cuenta', 'facturas', 'garantias', 'devoluciones'));
}

function gp_noindex_pages($robots) {
    if (gp_is_noindex_page()) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
    }
    return $robots;
}
add_filter('wp_robots', 'gp_noindex_pages');

function gp_yoast_noindex_pages($robots) {
    if (gp_is_noindex_page()) {
        $robots['index'] = 'noindex';
        $robots['follow'] = 'nofollow';
    }
    return $robots;
}
add_filter('wpseo_robots_array', 'gp_yoast_noindex_pages');

// ============================================================================
// FLUSH REWRITE RULES AL ACTIVAR (ejecutar una vez)
// ============================================================================

/**
 * Flush rewrite rules - ejecutar manualmente una vez
 * Ir a Ajustes > Enlaces permanentes y guardar
 */
