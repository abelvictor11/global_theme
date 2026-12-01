<?php
/**
 * DIAGNÓSTICO COMPLETO - Sistema de Garantías
 * 
 * INSTRUCCIONES:
 * 1. Sube este archivo a la raíz de WordPress
 * 2. Visita: https://tu-sitio.com/diagnostico-garantias.php
 * 3. Revisa los resultados
 */

// Cargar WordPress
require_once('wp-load.php');

// Solo permitir a administradores
if (!current_user_can('manage_options')) {
    die('Acceso denegado. Solo administradores.');
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico - Sistema de Garantías</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #0073aa; border-bottom: 3px solid #0073aa; padding-bottom: 10px; }
        h2 { color: #333; margin-top: 30px; border-left: 4px solid #0073aa; padding-left: 15px; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 12px; border-radius: 4px; margin: 10px 0; }
        .warning { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 12px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; padding: 12px; border-radius: 4px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table th { background: #0073aa; color: white; padding: 12px; text-align: left; }
        table td { padding: 10px; border-bottom: 1px solid #ddd; }
        table tr:hover { background: #f9f9f9; }
        .code { background: #f4f4f4; padding: 10px; border-left: 3px solid #0073aa; font-family: monospace; margin: 10px 0; overflow-x: auto; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-success { background: #28a745; color: white; }
        .badge-error { background: #dc3545; color: white; }
        .badge-warning { background: #ffc107; color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Diagnóstico Completo - Sistema de Garantías y Devoluciones</h1>
        <p><strong>Fecha:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        
        <?php
        $errors = array();
        $warnings = array();
        $success = array();
        
        // ============================================================
        // 1. VERIFICAR ARCHIVOS
        // ============================================================
        echo '<h2>1. Verificación de Archivos</h2>';
        
        $required_files = array(
            'inc/warranty-returns.php',
            'inc/warranty-returns-forms.php',
            'inc/warranty-returns-emails.php',
            'inc/warranty-returns-cloudflare.php',
            'inc/warranty-returns-dashboard.php',
            'inc/warranty-returns-check.php',
            'inc/warranty-returns-debug.php',
            'template/warranty-form.php',
            'template/return-form.php',
            'js/warranty-forms.js',
            'css/warranty-forms.css'
        );
        
        echo '<table>';
        echo '<tr><th>Archivo</th><th>Estado</th></tr>';
        foreach ($required_files as $file) {
            $path = get_template_directory() . '/' . $file;
            $exists = file_exists($path);
            echo '<tr>';
            echo '<td>' . esc_html($file) . '</td>';
            echo '<td>';
            if ($exists) {
                echo '<span class="badge badge-success">✓ Existe</span>';
                $success[] = "Archivo $file encontrado";
            } else {
                echo '<span class="badge badge-error">✗ No existe</span>';
                $errors[] = "Archivo $file NO encontrado";
            }
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
        
        // ============================================================
        // 2. VERIFICAR CUSTOM POST TYPE
        // ============================================================
        echo '<h2>2. Custom Post Type</h2>';
        
        $post_type_exists = post_type_exists('gp_warranty_return');
        if ($post_type_exists) {
            echo '<div class="success">✓ Custom Post Type "gp_warranty_return" está registrado</div>';
            $success[] = "CPT registrado correctamente";
            
            $post_type_obj = get_post_type_object('gp_warranty_return');
            echo '<table>';
            echo '<tr><th>Propiedad</th><th>Valor</th></tr>';
            echo '<tr><td>Label</td><td>' . esc_html($post_type_obj->labels->name) . '</td></tr>';
            echo '<tr><td>Public</td><td>' . ($post_type_obj->public ? 'Sí' : 'No') . '</td></tr>';
            echo '<tr><td>Show UI</td><td>' . ($post_type_obj->show_ui ? 'Sí' : 'No') . '</td></tr>';
            echo '<tr><td>Show in Menu</td><td>' . ($post_type_obj->show_in_menu ? 'Sí' : 'No') . '</td></tr>';
            echo '<tr><td>Menu Position</td><td>' . esc_html($post_type_obj->menu_position) . '</td></tr>';
            echo '<tr><td>Menu Icon</td><td>' . esc_html($post_type_obj->menu_icon) . '</td></tr>';
            echo '</table>';
        } else {
            echo '<div class="error">✗ Custom Post Type "gp_warranty_return" NO está registrado</div>';
            $errors[] = "CPT no registrado - El módulo no aparecerá en el admin";
        }
        
        // ============================================================
        // 3. VERIFICAR TAXONOMÍAS
        // ============================================================
        echo '<h2>3. Taxonomías</h2>';
        
        $taxonomies = array(
            'gp_request_type' => 'Tipo de Solicitud',
            'gp_request_status' => 'Estado de Solicitud'
        );
        
        echo '<table>';
        echo '<tr><th>Taxonomía</th><th>Estado</th><th>Términos</th></tr>';
        foreach ($taxonomies as $tax_slug => $tax_name) {
            $tax_exists = taxonomy_exists($tax_slug);
            echo '<tr>';
            echo '<td>' . esc_html($tax_name) . ' (' . esc_html($tax_slug) . ')</td>';
            echo '<td>';
            if ($tax_exists) {
                echo '<span class="badge badge-success">✓ Existe</span>';
                $success[] = "Taxonomía $tax_slug registrada";
            } else {
                echo '<span class="badge badge-error">✗ No existe</span>';
                $errors[] = "Taxonomía $tax_slug NO registrada";
            }
            echo '</td>';
            echo '<td>';
            if ($tax_exists) {
                $terms = get_terms(array('taxonomy' => $tax_slug, 'hide_empty' => false));
                if (!empty($terms)) {
                    $term_names = array_map(function($t) { return $t->name; }, $terms);
                    echo esc_html(implode(', ', $term_names));
                } else {
                    echo '<span class="badge badge-warning">Sin términos</span>';
                    $warnings[] = "Taxonomía $tax_slug no tiene términos";
                }
            }
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
        
        // ============================================================
        // 4. VERIFICAR SOLICITUDES EXISTENTES
        // ============================================================
        echo '<h2>4. Solicitudes Existentes</h2>';
        
        $requests = new WP_Query(array(
            'post_type' => 'gp_warranty_return',
            'posts_per_page' => 10,
            'orderby' => 'date',
            'order' => 'DESC'
        ));
        
        echo '<div class="info">';
        echo '<strong>Total de solicitudes:</strong> ' . $requests->found_posts;
        echo '</div>';
        
        if ($requests->have_posts()) {
            echo '<table>';
            echo '<tr><th>ID</th><th>Cliente</th><th>Consecutivo</th><th>Email</th><th>Fecha</th></tr>';
            while ($requests->have_posts()) {
                $requests->the_post();
                $post_id = get_the_ID();
                $consecutive = get_post_meta($post_id, '_gp_consecutive', true);
                $email = get_post_meta($post_id, '_gp_customer_email', true);
                echo '<tr>';
                echo '<td>' . $post_id . '</td>';
                echo '<td>' . esc_html(get_the_title()) . '</td>';
                echo '<td>' . esc_html($consecutive) . '</td>';
                echo '<td>' . esc_html($email) . '</td>';
                echo '<td>' . get_the_date('Y-m-d H:i') . '</td>';
                echo '</tr>';
            }
            echo '</table>';
            wp_reset_postdata();
        } else {
            echo '<div class="warning">⚠ No hay solicitudes creadas aún</div>';
            $warnings[] = "No hay solicitudes - Esto es normal si es la primera vez";
        }
        
        // ============================================================
        // 5. VERIFICAR HOOKS AJAX
        // ============================================================
        echo '<h2>5. Hooks AJAX</h2>';
        
        global $wp_filter;
        
        $ajax_actions = array(
            'gp_search_products',
            'gp_submit_warranty',
            'gp_submit_return',
            'gp_test_email',
            'gp_create_test_request'
        );
        
        echo '<table>';
        echo '<tr><th>Acción AJAX</th><th>Público</th><th>Privado</th></tr>';
        foreach ($ajax_actions as $action) {
            $public_exists = isset($wp_filter['wp_ajax_nopriv_' . $action]);
            $private_exists = isset($wp_filter['wp_ajax_' . $action]);
            
            echo '<tr>';
            echo '<td>' . esc_html($action) . '</td>';
            echo '<td>' . ($public_exists ? '<span class="badge badge-success">✓</span>' : '<span class="badge badge-error">✗</span>') . '</td>';
            echo '<td>' . ($private_exists ? '<span class="badge badge-success">✓</span>' : '<span class="badge badge-error">✗</span>') . '</td>';
            echo '</tr>';
            
            if (!$public_exists || !$private_exists) {
                $errors[] = "Hook AJAX $action no está registrado correctamente";
            }
        }
        echo '</table>';
        
        // ============================================================
        // 6. VERIFICAR CONFIGURACIÓN DE EMAIL
        // ============================================================
        echo '<h2>6. Configuración de Email</h2>';
        
        $admin_email = get_option('admin_email');
        $options_json = get_option('global_option_name');
        $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
        $from_email = isset($OPTIONS['email']) ? $OPTIONS['email'] : $admin_email;
        
        echo '<table>';
        echo '<tr><th>Configuración</th><th>Valor</th></tr>';
        echo '<tr><td>Email Admin WordPress</td><td>' . esc_html($admin_email) . '</td></tr>';
        echo '<tr><td>Email Configurado (Tema)</td><td>' . esc_html($from_email) . '</td></tr>';
        echo '<tr><td>Consecutivo Actual</td><td>' . get_option('gp_warranty_return_consecutive', 0) . '</td></tr>';
        echo '</table>';
        
        // ============================================================
        // 7. VERIFICAR SCRIPTS Y ESTILOS
        // ============================================================
        echo '<h2>7. Scripts y Estilos Encolados</h2>';
        
        global $wp_scripts, $wp_styles;
        
        $warranty_scripts = array();
        $warranty_styles = array();
        
        if (isset($wp_scripts->registered)) {
            foreach ($wp_scripts->registered as $handle => $script) {
                if (strpos($handle, 'gp-') !== false || strpos($handle, 'warranty') !== false) {
                    $warranty_scripts[] = $handle . ' → ' . $script->src;
                }
            }
        }
        
        if (isset($wp_styles->registered)) {
            foreach ($wp_styles->registered as $handle => $style) {
                if (strpos($handle, 'gp-') !== false || strpos($handle, 'warranty') !== false) {
                    $warranty_styles[] = $handle . ' → ' . $style->src;
                }
            }
        }
        
        echo '<h3>Scripts:</h3>';
        if (!empty($warranty_scripts)) {
            echo '<ul>';
            foreach ($warranty_scripts as $script) {
                echo '<li>' . esc_html($script) . '</li>';
            }
            echo '</ul>';
        } else {
            echo '<div class="warning">⚠ No se encontraron scripts registrados (normal en admin)</div>';
        }
        
        echo '<h3>Estilos:</h3>';
        if (!empty($warranty_styles)) {
            echo '<ul>';
            foreach ($warranty_styles as $style) {
                echo '<li>' . esc_html($style) . '</li>';
            }
            echo '</ul>';
        } else {
            echo '<div class="warning">⚠ No se encontraron estilos registrados (normal en admin)</div>';
        }
        
        // ============================================================
        // 8. VERIFICAR PÁGINAS CON FORMULARIOS
        // ============================================================
        echo '<h2>8. Páginas con Formularios</h2>';
        
        $pages = get_pages(array(
            'meta_key' => '_wp_page_template',
            'meta_value' => 'page-garantias.php'
        ));
        
        if (!empty($pages)) {
            echo '<table>';
            echo '<tr><th>Página</th><th>URL</th><th>Estado</th></tr>';
            foreach ($pages as $page) {
                echo '<tr>';
                echo '<td>' . esc_html($page->post_title) . '</td>';
                echo '<td><a href="' . get_permalink($page->ID) . '" target="_blank">' . get_permalink($page->ID) . '</a></td>';
                echo '<td>' . esc_html($page->post_status) . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<div class="warning">⚠ No hay páginas usando el template "page-garantias.php"</div>';
            $warnings[] = "No hay páginas con el template de garantías";
        }
        
        // Buscar páginas con shortcodes
        $pages_with_shortcode = get_posts(array(
            'post_type' => 'page',
            'posts_per_page' => -1,
            's' => '[gp_warranty_form]'
        ));
        
        if (!empty($pages_with_shortcode)) {
            echo '<h3>Páginas con shortcode [gp_warranty_form]:</h3>';
            echo '<ul>';
            foreach ($pages_with_shortcode as $page) {
                echo '<li><a href="' . get_permalink($page->ID) . '" target="_blank">' . esc_html($page->post_title) . '</a></li>';
            }
            echo '</ul>';
        }
        
        // ============================================================
        // 9. INFORMACIÓN DEL SISTEMA
        // ============================================================
        echo '<h2>9. Información del Sistema</h2>';
        
        echo '<table>';
        echo '<tr><th>Componente</th><th>Versión/Valor</th></tr>';
        echo '<tr><td>WordPress</td><td>' . get_bloginfo('version') . '</td></tr>';
        echo '<tr><td>PHP</td><td>' . PHP_VERSION . '</td></tr>';
        echo '<tr><td>Tema</td><td>' . wp_get_theme()->get('Name') . ' v' . wp_get_theme()->get('Version') . '</td></tr>';
        echo '<tr><td>WP_DEBUG</td><td>' . (defined('WP_DEBUG') && WP_DEBUG ? '<span class="badge badge-success">Activado</span>' : '<span class="badge badge-warning">Desactivado</span>') . '</td></tr>';
        echo '<tr><td>WP_DEBUG_LOG</td><td>' . (defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ? '<span class="badge badge-success">Activado</span>' : '<span class="badge badge-warning">Desactivado</span>') . '</td></tr>';
        echo '</table>';
        
        // ============================================================
        // 10. RESUMEN
        // ============================================================
        echo '<h2>10. Resumen del Diagnóstico</h2>';
        
        if (!empty($errors)) {
            echo '<div class="error">';
            echo '<h3>❌ Errores Críticos (' . count($errors) . '):</h3>';
            echo '<ul>';
            foreach ($errors as $error) {
                echo '<li>' . esc_html($error) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
        
        if (!empty($warnings)) {
            echo '<div class="warning">';
            echo '<h3>⚠️ Advertencias (' . count($warnings) . '):</h3>';
            echo '<ul>';
            foreach ($warnings as $warning) {
                echo '<li>' . esc_html($warning) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
        
        if (empty($errors) && empty($warnings)) {
            echo '<div class="success">';
            echo '<h3>✅ ¡Todo está correcto!</h3>';
            echo '<p>El sistema de garantías está configurado correctamente.</p>';
            echo '</div>';
        }
        
        // ============================================================
        // 11. ACCIONES RECOMENDADAS
        // ============================================================
        echo '<h2>11. Acciones Recomendadas</h2>';
        
        if (!$post_type_exists) {
            echo '<div class="error">';
            echo '<h3>🔧 Solución Urgente:</h3>';
            echo '<p>El Custom Post Type no está registrado. Haz lo siguiente:</p>';
            echo '<ol>';
            echo '<li>Ve a <strong>Ajustes > Enlaces permanentes</strong></li>';
            echo '<li>Haz clic en <strong>"Guardar cambios"</strong> (sin cambiar nada)</li>';
            echo '<li>Recarga esta página</li>';
            echo '</ol>';
            echo '</div>';
        }
        
        if ($requests->found_posts == 0) {
            echo '<div class="info">';
            echo '<h3>🧪 Prueba el Sistema:</h3>';
            echo '<p>No hay solicitudes aún. Prueba crear una:</p>';
            echo '<ol>';
            echo '<li>Crea una página con el shortcode: <code>[gp_debug_panel]</code></li>';
            echo '<li>Visita la página y usa el botón "Crear Solicitud de Prueba"</li>';
            echo '<li>Verifica que aparezca en el admin</li>';
            echo '</ol>';
            echo '</div>';
        }
        
        ?>
        
        <hr style="margin: 40px 0;">
        <p style="text-align: center; color: #666;">
            <strong>Diagnóstico completado</strong> | 
            <a href="<?php echo admin_url(); ?>">Ir al Admin</a> | 
            <a href="<?php echo home_url(); ?>">Ir al Sitio</a>
        </p>
    </div>
</body>
</html>
