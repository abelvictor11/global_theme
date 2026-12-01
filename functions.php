<?php
include('inc/LoremIpsum.php');
global $lipsum;
$lipsum = new joshtronic\LoremIpsum();

// SEO Functions - Meta tags, Schema.org, Sitemap, etc.
include('inc/seo-functions.php');

// SEO Advanced - LocalBusiness, Reviews, Atributos, FAQ
include('inc/seo-advanced.php');

// GEO/PDP - Mejoras para motores generativos y ficha de producto
include('inc/geo-enhancements.php');
include('inc/pdp-enhancements.php');

// Critical CSS - Optimización de Core Web Vitals
include('inc/critical-css.php');

global $OPTIONS;
$options_json = get_option('global_option_name');
$OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
if(!is_array($OPTIONS)){
	$OPTIONS = array();
}

remove_action( 'wp_head', '_wp_render_title_tag', 1 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 ); 
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' ); 
remove_action( 'wp_print_styles', 'print_emoji_styles' ); 
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head',      'rest_output_link_wp_head'              );
remove_action( 'wp_head',      'wp_oembed_add_discovery_links'         );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
remove_action( 'wp_head', 'wp_resource_hints', 2 );
remove_action('wp_head', 'rsd_link'); //removes EditURI/RSD (Really Simple Discovery) link.
remove_action('wp_head', 'wlwmanifest_link'); //removes wlwmanifest (Windows Live Writer) link.
remove_action('wp_head', 'wp_generator'); //removes meta name generator.
remove_action('wp_head', 'wp_shortlink_wp_head'); //removes shortlink.
remove_action( 'wp_head', 'feed_links', 2 ); //removes feed links.
remove_action('wp_head', 'feed_links_extra', 3 );  //removes comments feed. 
function global_deregister_scripts(){
	wp_deregister_script( 'wp-embed' );
}
add_action( 'wp_footer', 'global_deregister_scripts' );

if ( ! function_exists( 'global_setup' ) ) :
function global_setup() {
	load_theme_textdomain( 'global', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_post_type_support( 'page', 'excerpt' );
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary', 'global' ),
		'footer' => esc_html__( 'Footer', 'global' ),
		'social' => esc_html__( 'Social', 'global' )
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );
  add_theme_support( 'woocommerce' );
}
endif;
add_action( 'after_setup_theme', 'global_setup' );
add_filter( 'excerpt_length', function($length) {
		return 24;
} );

function grd_woocommerce_script_cleaner() {
  
  // Remove the generator tag
  remove_action( 'wp_head', array( $GLOBALS['woocommerce'], 'generator' ) );
  // Solo desactivar assets si NO estamos en páginas de WooCommerce/tienda
  $is_woo_context = function_exists('is_woocommerce') && (
    is_woocommerce() || is_cart() || is_checkout() || is_account_page() || is_shop() || is_product_category() || is_product_tag() || is_product()
  );
  if ( ! $is_woo_context ) {
    wp_dequeue_style( 'woocommerce_frontend_styles' );
    wp_dequeue_style( 'woocommerce-general');
    wp_dequeue_style( 'woocommerce-layout' );
    wp_dequeue_style( 'woocommerce_fancybox_styles' );
    wp_dequeue_style( 'woocommerce_chosen_styles' );
    wp_dequeue_style( 'woocommerce_prettyPhoto_css' );
    wp_dequeue_style( 'woocommerce_block_style_css' );
    wp_dequeue_script( 'selectWoo' );
    wp_deregister_script( 'selectWoo' );
    wp_dequeue_script( 'wc-add-payment-method' );
    wp_dequeue_script( 'wc-lost-password' );
    wp_dequeue_script( 'wc-price-slider' );
    wp_dequeue_script( 'wc-single-product' );
    wp_dequeue_script( 'wc-add-to-cart' );
    wp_dequeue_script( 'wc-cart-fragments' );
    wp_dequeue_script( 'wc-credit-card-form' );
    wp_dequeue_script( 'wc-add-to-cart-variation' );
    wp_dequeue_script( 'wc-single-product' );
    wp_dequeue_script( 'wc-cart' );
    wp_dequeue_script( 'wc-chosen' );
    wp_dequeue_script( 'woocommerce' );
    wp_dequeue_script( 'prettyPhoto' );
    wp_dequeue_script( 'prettyPhoto-init' );
    wp_dequeue_script( 'jquery-blockui' );
    wp_dequeue_script( 'jquery-placeholder' );
    wp_dequeue_script( 'jquery-payment' );
    wp_dequeue_script( 'fancybox' );
    wp_dequeue_script( 'jqueryui' );
		wp_dequeue_script('wc-add-to-cart');
		wp_dequeue_script('woocommerce');
		wp_dequeue_script('jquery-cookie');
    if ( ! is_woocommerce() && ! is_cart() && ! is_checkout() ) {
      wp_dequeue_script( 'wc-checkout' );
    }
  }
}
add_action( 'wp_enqueue_scripts', 'grd_woocommerce_script_cleaner', 99 );

function global_scripts() {
    // No desregistrar jQuery en páginas de WooCommerce para evitar romper dependencias
    $is_woo_context = function_exists('is_woocommerce') && (
        is_woocommerce() || is_cart() || is_checkout() || is_account_page() || is_shop() || is_product_category() || is_product_tag() || is_product()
    );
    
    // Verificar si es una página con formularios de garantías/devoluciones
    $needs_jquery = false;
    if (is_page()) {
        $template = get_page_template_slug();
        if ($template === 'page-garantias.php' || $template === 'page-devoluciones.php') {
            $needs_jquery = true;
        }
        // También verificar si la página tiene los shortcodes
        global $post;
        if (is_a($post, 'WP_Post') && (has_shortcode($post->post_content, 'gp_warranty_form') || has_shortcode($post->post_content, 'gp_return_form'))) {
            $needs_jquery = true;
        }
    }
    
    // No desregistrar jQuery - plugins como Wordfence y WP Fastest Cache lo necesitan
    // if ( ! $is_woo_context && ! $needs_jquery ) {
    //     wp_deregister_script('jquery');
    // }
    
    // jQuery siempre disponible para compatibilidad con plugins
    wp_enqueue_script('jquery');
    
    wp_enqueue_style( 'global-style', get_stylesheet_uri() );
    wp_enqueue_style( 'global-fontello', get_template_directory_uri() . '/fontello/css/fontello.css');
    wp_enqueue_style( 'global-bootstrap', get_template_directory_uri() . '/css/bootstrap.css');
    wp_enqueue_style( 'global-style-main', get_template_directory_uri() . '/css/style.css');
    wp_enqueue_style( 'gp-tokens', get_template_directory_uri() . '/css/gp-tokens.css', array('global-style-main'), filemtime( get_template_directory() . '/css/gp-tokens.css' ) );
    $is_min = LOCALHOST ? '' : '.min';
    
	wp_enqueue_script( 'global-libs', get_template_directory_uri() . '/js/libs'.$is_min.'.js', array('jquery'), '20150820', true );
	wp_enqueue_script( 'global-main', get_template_directory_uri() . '/js/global'.$is_min.'.js', array('global-libs'), '20150820', true );
	
	// Cargar scripts para el acordeón de categorías solo en páginas de WooCommerce
	if (is_woocommerce() || is_product_category() || is_product()) {
		wp_enqueue_style('custom-categories-style', get_stylesheet_directory_uri() . '/css/custom-categories.css');
		wp_enqueue_script('custom-categories-script', get_stylesheet_directory_uri() . '/js/custom-categories.js', array('jquery'), null, true);
	}
}
add_action( 'wp_enqueue_scripts', 'global_scripts' );

// unregister all widgets
function unregister_default_widgets() {
		unregister_widget('WP_Widget_Pages');
		unregister_widget('WP_Widget_Calendar');
		unregister_widget('WP_Widget_Archives');
		unregister_widget('WP_Widget_Links');
		unregister_widget('WP_Widget_Meta');
		unregister_widget('WP_Widget_Search');
		unregister_widget('WP_Widget_Text');
		unregister_widget('WP_Widget_Categories');
		unregister_widget('WP_Widget_Recent_Posts');
		unregister_widget('WP_Widget_Recent_Comments');
		unregister_widget('WP_Widget_RSS');
		unregister_widget('WP_Widget_Media_Audio');
		unregister_widget('WP_Widget_Media_Image');
		unregister_widget('WP_Widget_Media_Video');
		unregister_widget('WP_Widget_Media_Gallery');
		unregister_widget('WP_Widget_Custom_HTML');
		unregister_widget('WP_Widget_Tag_Cloud');
		unregister_widget('WP_Nav_Menu_Widget');
		unregister_widget('Twenty_Eleven_Ephemera_Widget');
}
add_action('widgets_init', 'unregister_default_widgets', 11);

function global_admin_head() { 
    global $post;
    // Los assets admin.css y admin.js se cargan vía admin_enqueue_scripts (ver global_enqueue_admin_assets)
    ?>
    <script>
        var ADMIN_URL = '<?php echo get_admin_url() ?>';
        var BLOG_URL = '<?php bloginfo('url') ?>';
        var ALLOWED_BLOCKS = ['core/image',
			'core/gallery',
			'core/heading',
			'core/quote',
			'core/list',
			'core/button',
			'core/table',
			// 'core/audio',
			'core/paragraph',
			'core-embed/youtube',
			'global/form'
		]
	</script>
	    <?php 
    wp_enqueue_media();
} 
add_action('admin_head', 'global_admin_head'); 

// Encolar assets del admin de forma correcta y después de jQuery
function global_enqueue_admin_assets($hook){
    wp_enqueue_style('global-admin-css', get_template_directory_uri() . '/css/admin.css', array(), '20250913');
    wp_enqueue_script('global-admin-js', get_template_directory_uri() . '/js/admin.js', array('jquery'), '20250913', true);
}
add_action('admin_enqueue_scripts', 'global_enqueue_admin_assets');

// Asegurar el cargador de medios en pantallas de producto (para metabox Links)
function global_product_admin_media($hook) {
    if ($hook === 'post.php' || $hook === 'post-new.php') {
        $screen = get_current_screen();
        if ($screen && isset($screen->post_type) && $screen->post_type === 'product') {
            wp_enqueue_media();
        }
    }
}
add_action('admin_enqueue_scripts', 'global_product_admin_media', 10);

// Permitir subir PDFs y videos en caso de que el servidor los bloquee por configuración
function global_allow_additional_uploads($mimes){
    // PDFs
    if (!isset($mimes['pdf'])){
        $mimes['pdf'] = 'application/pdf';
    }
    
    // Formatos de video comunes de celulares y cámaras
    $mimes['mp4'] = 'video/mp4';
    $mimes['m4v'] = 'video/x-m4v';
    $mimes['mov'] = 'video/quicktime';
    $mimes['avi'] = 'video/x-msvideo';
    $mimes['wmv'] = 'video/x-ms-wmv';
    $mimes['mpg'] = 'video/mpeg';
    $mimes['mpeg'] = 'video/mpeg';
    $mimes['ogv'] = 'video/ogg';
    $mimes['webm'] = 'video/webm';
    $mimes['flv'] = 'video/x-flv';
    $mimes['3gp'] = 'video/3gpp';
    $mimes['3g2'] = 'video/3gpp2';
    $mimes['mkv'] = 'video/x-matroska';
    
    // Documentos
    $mimes['doc'] = 'application/msword';
    $mimes['docx'] = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
    
    return $mimes;
}
add_filter('upload_mimes', 'global_allow_additional_uploads');

add_filter( 'jpeg_quality', 'jpeg_quality_callback' );
function jpeg_quality_callback() {
    return 100;
}

function global_remove_menu_pages() {
	remove_menu_page('index.php');
	remove_menu_page('link-manager.php');
	remove_menu_page('edit-comments.php');  
	remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag');   
}

add_action( 'admin_menu', 'global_remove_menu_pages' );

function global_get_thumb($post_id = 0, $thumb_id = 0, $size = 'medium') {
	$thumb = array();
	if(!$post_id){
		$post_id = get_the_ID();
	}
	if(!$thumb_id && $post_id){
		$thumb_id = get_post_thumbnail_id($post_id);
	}
	if($thumb_id){
		$thumb = wp_get_attachment_image_src($thumb_id, $size);
		$thumb['alt'] = get_the_title($thumb_id);
	}
	return $thumb;
}

function uploads_subdir($key)
{
	 $wp_upload_dir = wp_upload_dir();
	 return array(
		$wp_upload_dir['basedir'].'/'.$key,
		$wp_upload_dir['baseurl'].'/'.$key
	 );
}

function global_validate_data($value, $type){
		switch ($type) {
			case 'number':
					return isset($value) ? intval($value) : null;
					break;
			case 'email':
					return  filter_var($value, FILTER_VALIDATE_EMAIL);
					break;        
			case 'url':
					$clean_url = isset($value) ? filter_var($value, FILTER_SANITIZE_URL) : null;
					return filter_var($clean_url, FILTER_VALIDATE_URL) ? $clean_url : null ;
					break;        
			case 'textarea':
					return isset($value) ? strip_tags($value, '<i><em><b><strong><a><br>') : null;
					break;    
			case 'checkbox':
					return isset($value) ? 'on' : null;
					break;
			default:
					return isset($value) ? filter_var( strip_tags($value), FILTER_SANITIZE_STRING, FILTER_FLAG_ENCODE_LOW) : null;
					break;
		}  
}

function my_plugin_allowed_block_types( $allowed_block_types, $post ) {
		$allowed = array(
			'core/image',
			'core/gallery',
			'core/heading',
			'core/quote',
			'core/list',
			'core/button',
			'core/file',
			'core/columns',
			'core/table',
			'core/html',
			// 'core/audio',
			'core/paragraph',
			'core-embed/youtube'
		);
		if($post->post_type == 'page'){
			$allowed[] = 'global/accordion';
			$allowed[] = 'global/collapsible';
		}
	 return $allowed;
}
 
add_filter( 'allowed_block_types', 'my_plugin_allowed_block_types', 10, 2 );

function global_search_pagesize( $query ) {
    if ( !is_admin() && $query->is_main_query() && is_search(  ) ) {
        $query->set( 'posts_per_page', -1 );
        return;
    }
}
add_action( 'pre_get_posts', 'global_search_pagesize', 1 );

function excerptify($richtext, $limit = 30, $permalink = null){
  return limit_text(strip_tags(br2nl($richtext)), $limit, $permalink);
}

function br2nl( $input ) {
 return preg_replace('/<br(\s+)?\/?>/i', "\n", $input);
}

function limit_text($text, $limit, $permalink) {
  if (str_word_count($text, 0) > $limit) {
      $words = str_word_count($text, 2);
      $pos = array_keys($words);
      $text = rtrim(substr($text, 0, $pos[$limit]), ", .. ");
      $text .= ' [...]';
  }
  if($permalink){
    $text .= ' <a href="'.$permalink.'">'.__("Learn more", "liberty").'</a>';
  }
  return $text;
}

include('inc/post-types/slide.php');
include('inc/slide-meta.php');
include('inc/slide-render.php');
include('inc/post-meta.php');
include('inc/_link-meta.php');
include('inc/settings.php');
include('inc/product.php');
include('inc/contact.php');
include('inc/home.php');

// Sistema de Garantías y Devoluciones
include('inc/warranty-returns.php');
include('inc/warranty-returns-cloudflare.php'); // Cargar ANTES de forms para que la función de Cloudflare se use
include('inc/warranty-returns-forms.php');
include('inc/warranty-returns-emails.php');
include('inc/warranty-returns-dashboard.php');
include('inc/warranty-returns-check.php');
include('inc/warranty-returns-debug.php');

// Forzar flush de permalinks al activar (solo una vez)
add_action('admin_init', function() {
    if (get_option('gp_warranty_flush_rewrite') !== 'done') {
        flush_rewrite_rules();
        update_option('gp_warranty_flush_rewrite', 'done');
    }
});

// ======================================================================
// ORDEN PERSONALIZADO DE PRODUCTOS EN CATEGORÍAS (USA ORDEN NATIVO)
// ======================================================================
// 1) Fijar el orden predeterminado del catálogo a "orden personalizado (menu_order)"
add_filter('woocommerce_default_catalog_orderby', function($orderby){
    return 'menu_order';
});

// 1.b) Asegurar que los argumentos generados por WooCommerce usen menu_order por defecto
add_filter('woocommerce_get_catalog_ordering_args', function( $args, $orderby, $order ) {
    // No sobrescribir si el usuario eligió manualmente un orden en el dropdown
    if ( empty( $_GET['orderby'] ) ) {
        $args['orderby'] = 'menu_order';
        $args['order']   = 'ASC';
        // Por si algún otro plugin añade meta_key al default
        if ( isset( $args['meta_key'] ) ) {
            unset( $args['meta_key'] );
        }
    }
    return $args;
}, 20, 3);

// 2) Forzar en el loop principal de tienda y categorías que se respete el menu_order (+ título)
function global_force_menu_order_on_archives( $q ){
    if ( is_admin() || ! $q->is_main_query() ) {
        return;
    }
    if ( function_exists('is_shop') && ( is_shop() || is_product_category() || is_product_tag() ) ) {
        // Solo fijar el orden si no viene uno explícito desde el dropdown (?orderby=...)
        $current_orderby = $q->get( 'orderby' );
        if ( empty( $current_orderby ) ) {
            // Respetar el orden definido en Productos > Ordenar (y si filtras por categoría, orden por categoría)
            $q->set( 'orderby', 'menu_order title' );
            $q->set( 'order', 'ASC' );
        }
    }
}
add_action( 'pre_get_posts', 'global_force_menu_order_on_archives', 20 );

// Nota: Para definir el orden por categoría, ve a:
// Productos > Todos los productos > pestaña "Ordenar".
// Filtra por la categoría deseada y arrastra/arrastra los productos.
// WooCommerce guardará un orden específico para esa categoría.

// 3) Mostrar el campo "Orden" en el editor de producto (para ajustar menu_order manualmente)
add_action('init', function(){
    // Asegura que el CPT 'product' permita definir menu_order desde el admin
    add_post_type_support('product', 'page-attributes');
}, 20);

// ======================================================================
// CAMPO DE LOGO PARA CATEGORÍAS - VERSIÓN CORREGIDA
// ======================================================================

// 1. Agregar campo de imagen para categorías de producto
function add_category_logo_field() {
    ?>
    <div class="form-field">
        <label for="category_logo"><?php _e('Logo de categoría', 'textdomain'); ?></label>
        <input type="hidden" id="category_logo" name="category_logo" class="custom_media_url" value="">
        <div id="category-logo-wrapper"></div>
        <p>
            <input type="button" class="button button-secondary ct_tax_media_button" id="ct_tax_media_button" name="ct_tax_media_button" value="<?php _e('Agregar imagen', 'textdomain'); ?>" />
            <input type="button" class="button button-secondary ct_tax_media_remove" id="ct_tax_media_remove" name="ct_tax_media_remove" value="<?php _e('Eliminar imagen', 'textdomain'); ?>" />
        </p>
    </div>
    <?php
}
add_action('product_cat_add_form_fields', 'add_category_logo_field', 10, 2);

// 2. Editar campo de imagen para categorías existentes
function edit_category_logo_field($term) {
    $logo_id = get_term_meta($term->term_id, 'category_logo_id', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="category_logo"><?php _e('Logo de categoría', 'textdomain'); ?></label></th>
        <td>
            <?php if ($logo_id) : ?>
                <div id="category-logo-wrapper"><?php echo wp_get_attachment_image($logo_id, 'thumbnail'); ?></div>
            <?php else : ?>
                <div id="category-logo-wrapper"></div>
            <?php endif; ?>
            <input type="hidden" id="category_logo" name="category_logo" value="<?php echo $logo_id; ?>">
            <p>
                <input type="button" class="button button-secondary ct_tax_media_button" id="ct_tax_media_button" name="ct_tax_media_button" value="<?php _e('Agregar imagen', 'textdomain'); ?>" />
                <input type="button" class="button button-secondary ct_tax_media_remove" id="ct_tax_media_remove" name="ct_tax_media_remove" value="<?php _e('Eliminar imagen', 'textdomain'); ?>" />
            </p>
        </td>
    </tr>
    <?php
}
add_action('product_cat_edit_form_fields', 'edit_category_logo_field', 10, 2);

// 3. Guardar el campo de imagen
function save_category_logo_field($term_id) {
    if (isset($_POST['category_logo'])) {
        update_term_meta($term_id, 'category_logo_id', absint($_POST['category_logo']));
    }
}
add_action('created_product_cat', 'save_category_logo_field', 10, 2);
add_action('edited_product_cat', 'save_category_logo_field', 10, 2);

// 4. Scripts para el administrador de categorías - VERSIÓN MEJORADA
function category_logo_admin_scripts($hook) {
    // Solo cargar en páginas de categorías de productos
    $screen = get_current_screen();
    if (($hook == 'edit-tags.php' || $hook == 'term.php') && $screen->taxonomy == 'product_cat') {
        wp_enqueue_media();
        
        // JavaScript mejorado para el upload de medios
        wp_add_inline_script('wp-util', '
            jQuery(document).ready(function($) {
                // Función para upload de medios
                function initCategoryMediaUpload() {
                    $(".ct_tax_media_button").off("click").on("click", function(e) {
                        e.preventDefault();
                        var button = $(this);
                        var custom_media = true;
                        var orig_send_attachment = wp.media.editor.send.attachment;
                        
                        wp.media.editor.send.attachment = function(props, attachment) {
                            if (custom_media) {
                                $("#category_logo").val(attachment.id);
                                $("#category-logo-wrapper").html(\'<img class="custom_media_image" src="\' + attachment.url + \'" style="max-height:100px; display:block;" />\');
                            } else {
                                return orig_send_attachment.apply(button, [props, attachment]);
                            }
                        };
                        
                        wp.media.editor.open(button);
                        return false;
                    });
                    
                    $(".ct_tax_media_remove").off("click").on("click", function(){
                        $("#category_logo").val("");
                        $("#category-logo-wrapper").html("");
                    });
                }
                
                initCategoryMediaUpload();
                
                // Re-inicializar después de operaciones AJAX
                $(document).ajaxComplete(function() {
                    setTimeout(initCategoryMediaUpload, 100);
                });
            });
        ');
    }
}
add_action('admin_enqueue_scripts', 'category_logo_admin_scripts');

// ======================================================================
// CAMPO DE ORDEN PERSONALIZADO PARA CATEGORÍAS
// ======================================================================

// 1. Agregar campo de orden en categorías
function add_category_order_field() {
    ?>
    <div class="form-field">
        <label for="category_order"><?php _e('Orden personalizado', 'textdomain'); ?></label>
        <input type="number" id="category_order" name="category_order" value="0" min="0" step="1" />
        <p class="description"><?php _e('Número para ordenar las categorías (menor número aparece primero)', 'textdomain'); ?></p>
    </div>
    <?php
}
add_action('product_cat_add_form_fields', 'add_category_order_field', 10, 2);

// 2. Editar campo de orden en categorías existentes
function edit_category_order_field($term) {
    $order = get_term_meta($term->term_id, 'category_order', true);
    $order = $order ? $order : 0;
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="category_order"><?php _e('Orden personalizado', 'textdomain'); ?></label></th>
        <td>
            <input type="number" id="category_order" name="category_order" value="<?php echo esc_attr($order); ?>" min="0" step="1" />
            <p class="description"><?php _e('Número para ordenar las categorías (menor número aparece primero)', 'textdomain'); ?></p>
        </td>
    </tr>
    <?php
}
add_action('product_cat_edit_form_fields', 'edit_category_order_field', 10, 2);

// 3. Guardar el campo de orden
function save_category_order_field($term_id) {
    if (isset($_POST['category_order'])) {
        update_term_meta($term_id, 'category_order', intval($_POST['category_order']));
    }
}
add_action('created_product_cat', 'save_category_order_field', 10, 2);
add_action('edited_product_cat', 'save_category_order_field', 10, 2);

// 4. Estilos para el admin
function category_order_admin_styles() {
    ?>
    <style>
    .term-order-column {
        width: 10%;
    }
    </style>
    <?php
}
add_action('admin_head', 'category_order_admin_styles');

// 5. Agregar columna de orden en la lista de categorías
function add_category_order_column($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key == 'description') {
            $new_columns['order'] = __('Orden', 'textdomain');
        }
    }
    return $new_columns;
}
add_filter('manage_edit-product_cat_columns', 'add_category_order_column');

// 6. Mostrar el valor de orden en la columna
function show_category_order_column($content, $column_name, $term_id) {
    if ($column_name == 'order') {
        $order = get_term_meta($term_id, 'category_order', true);
        return $order ? $order : '0';
    }
    return $content;
}
add_filter('manage_product_cat_custom_column', 'show_category_order_column', 10, 3);

// 7. Hacer la columna ordenable
function make_category_order_column_sortable($sortable_columns) {
    $sortable_columns['order'] = 'order';
    return $sortable_columns;
}
add_filter('manage_edit-product_cat_sortable_columns', 'make_category_order_column_sortable');

// 8. Función para ordenar términos en consultas
function order_terms_by_custom_field($terms, $taxonomies, $args) {
    // Solo para categorías de productos
    if (!in_array('product_cat', $taxonomies) || is_admin()) {
        return $terms;
    }
    
    // Solo si no hay otro orden específico
    if (empty($args['orderby'])) {
        $ordered_terms = array();
        foreach ($terms as $term) {
            $order = get_term_meta($term->term_id, 'category_order', true);
            $order = $order ? intval($order) : 9999; // Valor por defecto alto
            
            $ordered_terms[] = array(
                'term' => $term,
                'order' => $order
            );
        }
        
        usort($ordered_terms, function($a, $b) {
            if ($a['order'] == $b['order']) {
                return strcmp($a['term']->name, $b['term']->name); // Orden alfabético si mismo orden
            }
            return $a['order'] - $b['order']; // Orden numérico
        });
        
        // Extraer solo los términos ordenados
        $terms = array();
        foreach ($ordered_terms as $item) {
            $terms[] = $item['term'];
        }
    }
    
    return $terms;
}
add_filter('get_terms', 'order_terms_by_custom_field', 10, 3);

// ======================================================================
// SOLUCIÓN PARA CATEGORÍAS CON LOGOS Y ACORDEÓN
// ======================================================================

// 1. Registrar sidebar para WooCommerce
function custom_woocommerce_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar de Tienda WooCommerce', 'textdomain'),
        'id'            => 'woocommerce-sidebar',
        'description'   => __('Widgets para la tienda WooCommerce', 'textdomain'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'custom_woocommerce_widgets_init', 25);

// 2. Mostrar sidebar solo en páginas de categorías y tienda (no en productos individuales)
function custom_woocommerce_sidebar() {
    // Mostrar solo en: tienda (shop), categorías de productos, y archivos de productos
    // NO mostrar en productos individuales (single product)
    if (is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy()) {
        echo '<aside id="secondary" class="widget-area">';
        if (is_active_sidebar('woocommerce-sidebar')) {
            dynamic_sidebar('woocommerce-sidebar');
        } else {
            echo '<div class="widget"><p>Agrega widgets al "Sidebar de Tienda WooCommerce" en Apariencia > Widgets</p></div>';
        }
        echo '</aside>';
    }
}
add_action('woocommerce_before_main_content', 'custom_woocommerce_sidebar', 5);

// Quitar la miga de pan por defecto de WooCommerce: el tema usa gp_breadcrumbs (con schema BreadcrumbList).
// Evita la miga de pan DUPLICADA en el PDP.
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
add_action('woocommerce_before_main_content', function () {
    // En el PDP ya se imprime desde content-single-product.php; aquí solo para archivos/categorías.
    if (!is_product() && function_exists('gp_breadcrumbs')) {
        gp_breadcrumbs();
    }
}, 20);

// Opcional: desactivar el sidebar por defecto de WooCommerce para evitar duplicados
add_action('init', function(){
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
});

// 3. Widget de categorías con acordeón para subcategorías
class Simple_Categories_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'simple_categories_widget',
            __('Categorías con Logos', 'textdomain'),
            array('description' => __('Muestra categorías principales con logos y acordeón para subcategorías', 'textdomain'))
        );
    }

    public function widget($args, $instance) {
        $title = apply_filters('widget_title', empty($instance['title']) ? '' : $instance['title']);
        
        echo $args['before_widget'];
        
        if (!empty($title)) {
            echo $args['before_title'] . $title . $args['after_title'];
        }
        
        // Obtener categorías principales
        $categories = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'parent' => 0
        ));
        
        // Obtener la categoría actual
        $current_category_id = false;
        if (is_product_category()) {
            $queried_object = get_queried_object();
            $current_category_id = $queried_object->term_id;
        }
        
        if ($categories && !is_wp_error($categories)) {
            // Preparar array con información de orden
            $categorized = array();
            foreach ($categories as $category) {
                $order = get_term_meta($category->term_id, 'category_order', true);
                $order = $order ? intval($order) : 9999; // Valor por defecto alto
                
                $categorized[] = array(
                    'term' => $category,
                    'order' => $order
                );
            }
            
            // Ordenar por el campo personalizado
            usort($categorized, function($a, $b) {
                if ($a['order'] == $b['order']) {
                    return strcmp($a['term']->name, $b['term']->name); // Orden alfabético si mismo orden
                }
                return $a['order'] - $b['order']; // Orden numérico
            });
            
            echo '<ul class="simple-categories-list">';
            
            foreach ($categorized as $category_data) {
                $category = $category_data['term'];
                $logo_id = get_term_meta($category->term_id, 'category_logo_id', true);
                $logo_html = '';
                
                if ($logo_id) {
                    $logo_html = wp_get_attachment_image($logo_id, 'thumbnail', false, array(
                        'class' => 'category-logo',
                        'style' => 'max-width: 80px; height: auto; margin-right: 10px;'
                    ));
                }
                
                // Obtener subcategorías
                $subcategories = get_terms(array(
                    'taxonomy' => 'product_cat',
                    'hide_empty' => true,
                    'parent' => $category->term_id
                ));
                
                $has_children = !empty($subcategories) && !is_wp_error($subcategories);
                
                // Verificar si esta categoría o sus hijos están activos
                $is_current_category = ($current_category_id == $category->term_id);
                $has_active_child = false;
                
                if ($has_children && $current_category_id) {
                    foreach ($subcategories as $subcategory) {
                        if ($subcategory->term_id == $current_category_id) {
                            $has_active_child = true;
                            break;
                        }
                    }
                }
                
                $is_active = $is_current_category || $has_active_child;
                
                echo '<li class="category-item' . ($has_children ? ' has-children' : '') . ($is_active ? ' active' : '') . '">';
                
                echo '<div class="category-header">';
                if ($has_children) {
                    echo '<span class="toggle-arrow">▶</span>';
                }
                echo '<a href="' . esc_url(get_term_link($category)) . '" class="category-link' . ($is_current_category ? ' current-category' : '') . '">';
                echo $logo_html . '<span class="category-name">' . esc_html($category->name) . '</span>';
                echo '</a>';
                echo '</div>';
                
                // Subcategorías
                if ($has_children) {
                    $should_display = $is_active ? 'style="display: block;"' : 'style="display: none;"';
                    echo '<ul class="subcategories" ' . $should_display . '>';
                    
                    // También ordenar subcategorías si es necesario
                    $sorted_subcategories = array();
                    foreach ($subcategories as $subcategory) {
                        $sub_order = get_term_meta($subcategory->term_id, 'category_order', true);
                        $sub_order = $sub_order ? intval($sub_order) : 9999;
                        
                        $sorted_subcategories[] = array(
                            'term' => $subcategory,
                            'order' => $sub_order
                        );
                    }
                    
                    // Ordenar subcategorías
                    usort($sorted_subcategories, function($a, $b) {
                        if ($a['order'] == $b['order']) {
                            return strcmp($a['term']->name, $b['term']->name);
                        }
                        return $a['order'] - $b['order'];
                    });
                    
                    foreach ($sorted_subcategories as $subcategory_data) {
                        $subcategory = $subcategory_data['term'];
                        $is_current_subcategory = ($current_category_id == $subcategory->term_id);
                        echo '<li class="subcategory-item' . ($is_current_subcategory ? ' current-subcategory' : '') . '">';
                        echo '<a href="' . esc_url(get_term_link($subcategory)) . '" class="' . ($is_current_subcategory ? 'current-subcategory-link' : '') . '">';
                        echo '<span class="subcategory-name">' . esc_html($subcategory->name) . '</span>';
                        echo '</a>';
                        echo '</li>';
                    }
                    echo '</ul>';
                }
                
                echo '</li>';
            }
            
            echo '</ul>';
        }
        
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = isset($instance['title']) ? $instance['title'] : __('Categorías', 'textdomain');
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Título:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}

// Registrar el widget
function register_simple_categories_widget() {
    register_widget('Simple_Categories_Widget');
}
add_action('widgets_init', 'register_simple_categories_widget', 30);

// 4. Cargar estilos y scripts para el acordeón
function simple_categories_acordeon_styles() {
    if (is_woocommerce() || is_product_category() || is_product() || is_shop()) {
        $css = '
        .simple-categories-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .simple-categories-list .category-item {
            margin-bottom: 5px;
            border-bottom: 1px solid #eee;
        }
        .simple-categories-list .category-header {
    display: flex;
    align-items: center;
    padding: 12px 0;
    cursor: pointer;
    user-select: none; /* Evita que el texto se seleccione al hacer click */
}

.simple-categories-list .category-link {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-grow: 1;
    cursor: pointer; /* Cambia el cursor a pointer para indicar que es clickeable */
}
        .simple-categories-list .toggle-arrow {
            margin-right: 10px;
            font-size: 12px;
            transition: transform 0.3s ease;
            min-width: 15px;
            text-align: center;
        }
        .simple-categories-list .category-item.active .toggle-arrow {
            transform: rotate(90deg);
        }
        .simple-categories-list .category-link {
            display: flex;
            align-items: center;
            text-decoration: none;
            flex-grow: 1;
        }
        .simple-categories-list .category-logo {
            max-width: 80px;
            height: auto;
            margin-right: 10px;
        }
        .simple-categories-list .category-name {
            color: #333;
            font-weight: 600;
            flex-grow: 1;
        }
        .simple-categories-list .subcategories {
            list-style: none;
            padding: 0;
            margin: 0;
            padding-left: 40px;
        }
        .simple-categories-list .subcategory-item {
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        .simple-categories-list .subcategory-item:last-child {
            border-bottom: none;
        }
        .simple-categories-list .subcategory-item a {
            text-decoration: none;
            color: #666;
            font-size: 0.9em;
            display: block;
        }
        .simple-categories-list .subcategory-item a:hover {
            color: #000;
        }
        .simple-categories-list .subcategory-name {
            display: block;
        }
        ';
        wp_add_inline_style('global-style-main', $css);
        
        // JavaScript para el acordeón - VERSIÓN MEJORADA
$js = '
jQuery(document).ready(function($) {
    $(".simple-categories-list .category-header").on("click", function(e) {
        // Solo procesar si no se hizo click en un enlace dentro del header
        if (!$(e.target).is("a") && !$(e.target).is("img")) {
            var $this = $(this);
            var $categoryItem = $this.closest(".category-item");
            var $subcategories = $categoryItem.find(".subcategories");
            var $categoryLink = $this.find(".category-link");
            
            if ($subcategories.length) {
                $categoryItem.toggleClass("active");
                
                if ($categoryItem.hasClass("active")) {
                    $subcategories.slideDown(200);
                } else {
                    $subcategories.slideUp(200);
                }
                
                e.preventDefault();
                return false;
            }
        }
    });
    
    // Permitir que los enlaces funcionen normalmente pero previniendo la propagación
    $(".simple-categories-list .category-link").on("click", function(e) {
        // Si hay subcategorías, prevenir la navegación y toggle el acordeón
        var $categoryItem = $(this).closest(".category-item");
        var $subcategories = $categoryItem.find(".subcategories");
        
        if ($subcategories.length > 0) {
            e.preventDefault();
            e.stopPropagation();
            
            $categoryItem.toggleClass("active");
            if ($categoryItem.hasClass("active")) {
                $subcategories.slideDown(200);
            } else {
                $subcategories.slideUp(200);
            }
            
            return false;
        }
    });
});
';
        wp_add_inline_script('global-main', $js);
    }
}
add_action('wp_enqueue_scripts', 'simple_categories_acordeon_styles', 100);

// 5. Script para admin de categorías
function category_admin_scripts_function($hook) {
    if ($hook == 'edit-tags.php' || $hook == 'term.php') {
        wp_enqueue_media();
        ?>
        <script>
        jQuery(document).ready(function($) {
            $('.ct_tax_media_button').on('click', function(e) {
                e.preventDefault();
                var button = $(this);
                var custom_media = true;
                var orig_send_attachment = wp.media.editor.send.attachment;
                
                wp.media.editor.send.attachment = function(props, attachment){
                    if (custom_media) {
                        $('#category_logo').val(attachment.id);
                        $('#category-logo-wrapper').html('<img class="custom_media_image" src="" style="max-height:100px;" />');
                        $('#category-logo-wrapper img').attr('src', attachment.url).css('display', 'block');
                    } else {
                        return orig_send_attachment.apply(button, [props, attachment]);
                    }
                }
                wp.media.editor.open(button);
                return false;
            });
            
            $('.ct_tax_media_remove').on('click', function(){
                $('#category_logo').val('');
                $('#category-logo-wrapper').html('');
            });
        });
        </script>
        <?php
    }
}
add_action('admin_footer', 'category_admin_scripts_function');

// ======================================================================
// ORDEN DE PRODUCTOS POR CATEGORÍA (UI DRAG & DROP + APLICACIÓN FRONT)
// ======================================================================

// UI en edición de término para ordenar productos de la categoría
function global_product_cat_order_ui( $term ) {
    if ( ! function_exists('wc_get_products') ) { return; }
    $term_id = $term->term_id;
    $saved_ids = get_term_meta( $term_id, 'custom_product_order', true );
    if ( is_string($saved_ids) ) { $saved_ids = array_filter(array_map('intval', explode(',', $saved_ids))); }
    if ( ! is_array($saved_ids) ) { $saved_ids = array(); }

    // Obtener productos de la categoría
    $products_q = new WP_Query( array(
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $term_id,
            )
        ),
        'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
        'suppress_filters' => true,
    ) );

    $ordered = array();
    $rest    = array();
    $all_posts = $products_q->posts;
    if ( ! empty($saved_ids) ) {
        // Indexar por ID para acceso rápido
        $by_id = array();
        foreach ( $all_posts as $p ) { $by_id[$p->ID] = $p; }
        foreach ( $saved_ids as $pid ) { if ( isset($by_id[$pid]) ) { $ordered[] = $by_id[$pid]; unset($by_id[$pid]); } }
        // Resto
        foreach ( $by_id as $p ) { $rest[] = $p; }
    } else {
        $rest = $all_posts;
    }

    $final_list = array_merge($ordered, $rest);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label><?php _e('Ordenar productos (arrastrar y soltar)', 'textdomain'); ?></label></th>
        <td>
            <?php wp_nonce_field('save_custom_product_order_'.$term_id, 'custom_product_order_nonce'); ?>
            <input type="hidden" id="custom_product_order_input" name="custom_product_order" value="<?php echo esc_attr( implode(',', array_map('intval', $saved_ids)) ); ?>" />
            <p class="description"><?php _e('Arrastra para definir el orden de prioridad de productos en esta categoría. Los no listados aparecerán después según el orden del catálogo.', 'textdomain'); ?></p>
            <ul id="product-order-list" style="max-height: 320px; overflow:auto; border:1px solid #ddd; padding:8px; background:#fff;">
                <?php if ( ! empty($final_list) ) : foreach ( $final_list as $p ) : ?>
                    <li data-id="<?php echo esc_attr($p->ID); ?>" style="cursor:move; display:flex; align-items:center; padding:6px 8px; border:1px solid #eee; background:#fafafa; margin-bottom:6px;">
                        <span class="dashicons dashicons-move" style="margin-right:8px;"></span>
                        <span><?php echo esc_html(get_the_title($p)); ?></span>
                        <span style="margin-left:auto; color:#999;">#<?php echo $p->ID; ?></span>
                    </li>
                <?php endforeach; else: ?>
                    <li style="padding:6px 8px; color:#777;"><?php _e('No hay productos en esta categoría.', 'textdomain'); ?></li>
                <?php endif; ?>
            </ul>
        </td>
    </tr>
    <?php
}
add_action('product_cat_edit_form_fields', 'global_product_cat_order_ui', 30, 1);

// Guardar orden personalizado
function global_save_product_cat_order( $term_id ){
    if ( ! isset($_POST['custom_product_order_nonce']) || ! wp_verify_nonce($_POST['custom_product_order_nonce'], 'save_custom_product_order_'.$term_id) ) {
        return;
    }
    if ( isset($_POST['custom_product_order']) ) {
        $raw = sanitize_text_field( wp_unslash($_POST['custom_product_order']) );
        $ids = array_filter( array_map('intval', array_filter( explode(',', $raw) )) );
        update_term_meta( $term_id, 'custom_product_order', $ids );
    }
}
add_action('edited_product_cat', 'global_save_product_cat_order', 10, 1);

// Scripts para hacer sortable la lista en admin de categorías
function global_product_cat_order_admin_assets( $hook ){
    $screen = get_current_screen();
    if ( ($hook === 'term.php' || $hook === 'edit-tags.php') && isset($screen->taxonomy) && $screen->taxonomy === 'product_cat' ) {
        wp_enqueue_script('jquery-ui-sortable');
        $js = "jQuery(function(\$){ var \$list=\$('#product-order-list'); if(\$list.length){ \$list.sortable({ items:'li', cancel:'a, input, button', helper:'clone', axis:'y', tolerance:'pointer', placeholder:'ui-state-highlight', forcePlaceholderSize:true, update:function(){ var ids=[]; \$list.find('li[data-id]').each(function(){ ids.push(\$(this).data('id')); }); \$('#custom_product_order_input').val(ids.join(',')); } }); } });";
        wp_add_inline_script('jquery-ui-sortable', $js);
    }
}
add_action('admin_enqueue_scripts', 'global_product_cat_order_admin_assets');

// Fallback: inicializar sortable en el footer del admin por si otro script bloquea la ejecución temprana
function global_product_cat_order_admin_footer_script() {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ( ! $screen || ! isset($screen->taxonomy) || $screen->taxonomy !== 'product_cat' ) { return; }
    ?>
    <script>
    jQuery(function($){
        var $list = $('#product-order-list');
        if ($list.length && !$list.hasClass('sortable-bound')) {
            $list.addClass('sortable-bound').sortable({
                items: 'li',
                cancel: 'a, input, button',
                helper: 'clone',
                axis: 'y',
                tolerance: 'pointer',
                placeholder: 'ui-state-highlight',
                forcePlaceholderSize: true,
                update: function(){
                    var ids = [];
                    $list.find('li[data-id]').each(function(){ ids.push($(this).data('id')); });
                    $('#custom_product_order_input').val(ids.join(','));
                }
            });
        }
    });
    </script>
    <?php
}
add_action('admin_print_footer_scripts', 'global_product_cat_order_admin_footer_script');

// Botón de descarga de PDF en la ficha del producto (usa el primer enlace válido de _link)
function global_single_product_pdf_button() {
    if ( ! is_product() ) { return; }
    global $product;
    if ( ! $product ) { return; }
    $links_meta = get_post_meta( $product->get_id(), '_link', true );
    if ( ! $links_meta ) { return; }
    $links = json_decode( $links_meta, true );
    if ( ! is_array($links) || empty($links) ) { return; }
    foreach ( $links as $link ) {
        if ( isset($link['attach_id']) && intval($link['attach_id']) > 0 ) {
            $url = wp_get_attachment_url( intval($link['attach_id']) );
            if ( $url ) {
                $label = isset($link['label']) && $link['label'] !== '' ? esc_html($link['label']) : __('Descargar ficha', 'textdomain');
                echo '<p class="product-pdf-download"><a class="button alt" href="'.esc_url($url).'" download>'. $label .'</a></p>';
                break; // Solo el primero
            }
        }
    }
}
add_action('woocommerce_single_product_summary', 'global_single_product_pdf_button', 35);

// Aplicar orden personalizado en el frontend (productos de categorías)
function global_posts_clauses_custom_order( $clauses, $query ){
    if ( is_admin() || ! $query->is_main_query() ) { return $clauses; }
    // Respetar orden del usuario si elige en el desplegable (?orderby=...)
    if ( ! empty($_GET['orderby']) ) { return $clauses; }
    if ( function_exists('is_product_category') && $query->is_tax('product_cat') ) {
        $term = get_queried_object();
        if ( $term && ! is_wp_error($term) ) {
            $ids = get_term_meta( $term->term_id, 'custom_product_order', true );
            if ( is_string($ids) ) { $ids = array_filter(array_map('intval', explode(',', $ids))); }
            if ( is_array($ids) && ! empty($ids) ) {
                global $wpdb;
                $id_list = implode(',', array_map('intval', $ids));
                $prefix = "CASE WHEN {$wpdb->posts}.ID IN ($id_list) THEN 0 ELSE 1 END, FIELD({$wpdb->posts}.ID, $id_list)";
                if ( ! empty($clauses['orderby']) ) {
                    $clauses['orderby'] = $prefix . ', ' . $clauses['orderby'];
                } else {
                    // Fallback si no hay ORDER BY definido aún
                    $clauses['orderby'] = $prefix . ", {$wpdb->posts}.menu_order ASC, {$wpdb->posts}.post_title ASC";
                }
            }
        }
    }
    return $clauses;
}
add_filter('posts_clauses', 'global_posts_clauses_custom_order', 20, 2);