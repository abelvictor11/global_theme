<?php
/**
 * Sistema de Gestión de Garantías y Devoluciones
 * Global Pacific S.A.S.
 * 
 * Este módulo maneja:
 * - Custom Post Type para solicitudes
 * - Formularios públicos
 * - Dashboard administrativo
 * - Sistema de consecutivos
 * - Notificaciones por email
 * - Integración con Cloudflare CDN
 */

// ======================================================================
// CUSTOM POST TYPE: SOLICITUDES DE GARANTÍA Y DEVOLUCIÓN
// ======================================================================

function gp_register_warranty_returns_cpt() {
    $labels = array(
        'name'                  => _x('Garantías y Devoluciones', 'Post Type General Name', 'global'),
        'singular_name'         => _x('Solicitud', 'Post Type Singular Name', 'global'),
        'menu_name'             => __('Garantías y Devoluciones', 'global'),
        'name_admin_bar'        => __('Solicitud', 'global'),
        'archives'              => __('Archivo de Solicitudes', 'global'),
        'attributes'            => __('Atributos de Solicitud', 'global'),
        'parent_item_colon'     => __('Solicitud Padre:', 'global'),
        'all_items'             => __('Todas las Solicitudes', 'global'),
        'add_new_item'          => __('Agregar Nueva Solicitud', 'global'),
        'add_new'               => __('Agregar Nueva', 'global'),
        'new_item'              => __('Nueva Solicitud', 'global'),
        'edit_item'             => __('Editar Solicitud', 'global'),
        'update_item'           => __('Actualizar Solicitud', 'global'),
        'view_item'             => __('Ver Solicitud', 'global'),
        'view_items'            => __('Ver Solicitudes', 'global'),
        'search_items'          => __('Buscar Solicitud', 'global'),
        'not_found'             => __('No encontrado', 'global'),
        'not_found_in_trash'    => __('No encontrado en papelera', 'global'),
    );
    
    $args = array(
        'label'                 => __('Solicitud', 'global'),
        'description'           => __('Solicitudes de Garantías y Devoluciones', 'global'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'custom-fields'),
        'hierarchical'          => false,
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 26,
        'menu_icon'             => 'dashicons-clipboard',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => false,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
        'show_in_rest'          => false,
    );
    
    register_post_type('gp_warranty_return', $args);
}
add_action('init', 'gp_register_warranty_returns_cpt', 0);

// ======================================================================
// TAXONOMÍA: TIPO DE SOLICITUD
// ======================================================================

function gp_register_request_type_taxonomy() {
    $labels = array(
        'name'              => _x('Tipos de Solicitud', 'taxonomy general name', 'global'),
        'singular_name'     => _x('Tipo de Solicitud', 'taxonomy singular name', 'global'),
        'search_items'      => __('Buscar Tipos', 'global'),
        'all_items'         => __('Todos los Tipos', 'global'),
        'edit_item'         => __('Editar Tipo', 'global'),
        'update_item'       => __('Actualizar Tipo', 'global'),
        'add_new_item'      => __('Agregar Nuevo Tipo', 'global'),
        'new_item_name'     => __('Nuevo Nombre de Tipo', 'global'),
        'menu_name'         => __('Tipos de Solicitud', 'global'),
    );

    $args = array(
        'hierarchical'      => false,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo-solicitud'),
        'show_in_rest'      => false,
    );

    register_taxonomy('gp_request_type', array('gp_warranty_return'), $args);
}
add_action('init', 'gp_register_request_type_taxonomy', 0);

// Crear términos por defecto
function gp_create_default_request_types() {
    if (!term_exists('Garantía', 'gp_request_type')) {
        wp_insert_term('Garantía', 'gp_request_type', array(
            'description' => 'Solicitud de garantía de producto',
            'slug' => 'garantia'
        ));
    }
    if (!term_exists('Devolución', 'gp_request_type')) {
        wp_insert_term('Devolución', 'gp_request_type', array(
            'description' => 'Solicitud de devolución de producto',
            'slug' => 'devolucion'
        ));
    }
}
add_action('init', 'gp_create_default_request_types', 1);

// ======================================================================
// TAXONOMÍA: ESTADO DE SOLICITUD
// ======================================================================

function gp_register_request_status_taxonomy() {
    $labels = array(
        'name'              => _x('Estados', 'taxonomy general name', 'global'),
        'singular_name'     => _x('Estado', 'taxonomy singular name', 'global'),
        'search_items'      => __('Buscar Estados', 'global'),
        'all_items'         => __('Todos los Estados', 'global'),
        'edit_item'         => __('Editar Estado', 'global'),
        'update_item'       => __('Actualizar Estado', 'global'),
        'add_new_item'      => __('Agregar Nuevo Estado', 'global'),
        'new_item_name'     => __('Nuevo Nombre de Estado', 'global'),
        'menu_name'         => __('Estados', 'global'),
    );

    $args = array(
        'hierarchical'      => false,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'estado-solicitud'),
        'show_in_rest'      => false,
    );

    register_taxonomy('gp_request_status', array('gp_warranty_return'), $args);
}
add_action('init', 'gp_register_request_status_taxonomy', 0);

// Remover el metabox por defecto de la taxonomía de estados
function gp_remove_default_status_metabox() {
    remove_meta_box('gp_request_statusdiv', 'gp_warranty_return', 'side');
}
add_action('add_meta_boxes', 'gp_remove_default_status_metabox', 999);

// Crear estados por defecto
function gp_create_default_request_statuses() {
    $statuses = array(
        'pendiente' => array(
            'name' => 'Pendiente',
            'description' => 'Solicitud recibida, pendiente de revisión'
        ),
        'en-revision' => array(
            'name' => 'En Revisión',
            'description' => 'Solicitud en proceso de revisión'
        ),
        'aprobada' => array(
            'name' => 'Aprobada',
            'description' => 'Solicitud aprobada'
        ),
        'rechazada' => array(
            'name' => 'Rechazada',
            'description' => 'Solicitud rechazada'
        ),
        'completada' => array(
            'name' => 'Completada',
            'description' => 'Solicitud completada exitosamente'
        ),
        'cerrada' => array(
            'name' => 'Cerrada',
            'description' => 'Caso cerrado'
        )
    );
    
    foreach ($statuses as $slug => $data) {
        if (!term_exists($slug, 'gp_request_status')) {
            wp_insert_term($data['name'], 'gp_request_status', array(
                'description' => $data['description'],
                'slug' => $slug
            ));
        }
    }
}
add_action('init', 'gp_create_default_request_statuses', 1);

// ======================================================================
// SISTEMA DE CONSECUTIVOS
// ======================================================================

function gp_generate_consecutive_number($type = 'garantia') {
    // Determinar el prefijo y la opción según el tipo
    if ($type === 'devolucion') {
        $prefix = 'DEV';
        $option_name = 'gp_return_consecutive';
    } else {
        $prefix = 'GAR';
        $option_name = 'gp_warranty_consecutive';
    }
    
    // Obtener el consecutivo actual para este tipo
    $current = get_option($option_name, 0);
    $next = intval($current) + 1;
    update_option($option_name, $next);
    
    // Formato: GAR-YYYYMMDD-XXXX o DEV-YYYYMMDD-XXXX
    $consecutive = $prefix . '-' . date('Ymd') . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    
    return $consecutive;
}

// ======================================================================
// META BOXES PARA EL ADMIN
// ======================================================================

function gp_add_warranty_return_meta_boxes() {
    add_meta_box(
        'gp_request_details',
        __('Detalles de la Solicitud', 'global'),
        'gp_request_details_callback',
        'gp_warranty_return',
        'normal',
        'high'
    );
    
    add_meta_box(
        'gp_customer_info',
        __('Información del Cliente', 'global'),
        'gp_customer_info_callback',
        'gp_warranty_return',
        'normal',
        'high'
    );
    
    add_meta_box(
        'gp_product_info',
        __('Información del Producto', 'global'),
        'gp_product_info_callback',
        'gp_warranty_return',
        'normal',
        'high'
    );
    
    add_meta_box(
        'gp_attachments',
        __('Archivos Adjuntos', 'global'),
        'gp_attachments_callback',
        'gp_warranty_return',
        'normal',
        'default'
    );
    
    add_meta_box(
        'gp_admin_response',
        __('Respuesta del Administrador', 'global'),
        'gp_admin_response_callback',
        'gp_warranty_return',
        'side',
        'high'
    );
    
    // Metabox personalizado para estado (con radio buttons)
    add_meta_box(
        'gp_status_selector',
        __('Estado de la Solicitud', 'global'),
        'gp_status_selector_callback',
        'gp_warranty_return',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'gp_add_warranty_return_meta_boxes');

// Callback: Detalles de la solicitud
function gp_request_details_callback($post) {
    wp_nonce_field('gp_save_request_details', 'gp_request_details_nonce');
    
    $consecutive = get_post_meta($post->ID, '_gp_consecutive', true);
    $request_date = get_post_meta($post->ID, '_gp_request_date', true);
    $request_type = wp_get_post_terms($post->ID, 'gp_request_type', array('fields' => 'names'));
    $status = wp_get_post_terms($post->ID, 'gp_request_status', array('fields' => 'names'));
    
    ?>
    <table class="form-table">
        <tr>
            <th><label><?php _e('Número de Consecutivo:', 'global'); ?></label></th>
            <td>
                <strong style="font-size: 16px; color: #0073aa;"><?php echo esc_html($consecutive ? $consecutive : 'N/A'); ?></strong>
            </td>
        </tr>
        <tr>
            <th><label><?php _e('Fecha de Solicitud:', 'global'); ?></label></th>
            <td>
                <?php echo $request_date ? date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($request_date)) : 'N/A'; ?>
            </td>
        </tr>
        <tr>
            <th><label><?php _e('Tipo de Solicitud:', 'global'); ?></label></th>
            <td>
                <?php echo !empty($request_type) ? esc_html($request_type[0]) : 'N/A'; ?>
            </td>
        </tr>
        <tr>
            <th><label><?php _e('Estado Actual:', 'global'); ?></label></th>
            <td>
                <?php echo !empty($status) ? esc_html($status[0]) : 'N/A'; ?>
            </td>
        </tr>
    </table>
    <?php
}

// Callback: Información del cliente
function gp_customer_info_callback($post) {
    $customer_name = get_post_meta($post->ID, '_gp_customer_name', true);
    $customer_email = get_post_meta($post->ID, '_gp_customer_email', true);
    $customer_phone = get_post_meta($post->ID, '_gp_customer_phone', true);
    $customer_address = get_post_meta($post->ID, '_gp_customer_address', true);
    $customer_city = get_post_meta($post->ID, '_gp_customer_city', true);
    $customer_id_number = get_post_meta($post->ID, '_gp_customer_id_number', true);
    
    ?>
    <table class="form-table">
        <tr>
            <th><label><?php _e('Nombre Completo:', 'global'); ?></label></th>
            <td><?php echo esc_html($customer_name); ?></td>
        </tr>
        <tr>
            <th><label><?php _e('Email:', 'global'); ?></label></th>
            <td><a href="mailto:<?php echo esc_attr($customer_email); ?>"><?php echo esc_html($customer_email); ?></a></td>
        </tr>
        <tr>
            <th><label><?php _e('Teléfono:', 'global'); ?></label></th>
            <td><?php echo esc_html($customer_phone); ?></td>
        </tr>
        <tr>
            <th><label><?php _e('Número de Identificación:', 'global'); ?></label></th>
            <td><?php echo esc_html($customer_id_number); ?></td>
        </tr>
        <tr>
            <th><label><?php _e('Dirección:', 'global'); ?></label></th>
            <td><?php echo esc_html($customer_address); ?></td>
        </tr>
        <tr>
            <th><label><?php _e('Ciudad:', 'global'); ?></label></th>
            <td><?php echo esc_html($customer_city); ?></td>
        </tr>
    </table>
    <?php
}

// Callback: Información del producto
function gp_product_info_callback($post) {
    $product_id = get_post_meta($post->ID, '_gp_product_id', true);
    $product_reference = get_post_meta($post->ID, '_gp_product_reference', true);
    $product_name = get_post_meta($post->ID, '_gp_product_name', true);
    $purchase_date = get_post_meta($post->ID, '_gp_purchase_date', true);
    $invoice_number = get_post_meta($post->ID, '_gp_invoice_number', true);
    $product_quantity = get_post_meta($post->ID, '_gp_product_quantity', true);
    $equipment_serial = get_post_meta($post->ID, '_gp_equipment_serial', true);
    $reason = get_post_meta($post->ID, '_gp_reason', true);
    
    ?>
    <table class="form-table">
        <tr>
            <th><label><?php _e('Referencia del Producto:', 'global'); ?></label></th>
            <td>
                <strong><?php echo esc_html($product_reference); ?></strong>
                <?php if ($product_id): ?>
                    <br><a href="<?php echo get_edit_post_link($product_id); ?>" target="_blank">Ver producto en tienda</a>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th><label><?php _e('Nombre del Producto:', 'global'); ?></label></th>
            <td><?php echo esc_html($product_name); ?></td>
        </tr>
        <tr>
            <th><label><?php _e('Fecha de Compra:', 'global'); ?></label></th>
            <td><?php echo $purchase_date ? date_i18n(get_option('date_format'), strtotime($purchase_date)) : 'N/A'; ?></td>
        </tr>
        <tr>
            <th><label><?php _e('Número de Factura:', 'global'); ?></label></th>
            <td><strong><?php echo esc_html($invoice_number ? $invoice_number : 'N/A'); ?></strong></td>
        </tr>
        <tr>
            <th><label><?php _e('Cantidad de Artículos:', 'global'); ?></label></th>
            <td><strong style="font-size: 16px; color: #0073aa;"><?php echo esc_html($product_quantity ? $product_quantity : '1'); ?></strong></td>
        </tr>
        <tr>
            <th><label><?php _e('Serial del Equipo:', 'global'); ?></label></th>
            <td><?php echo $equipment_serial ? '<strong>' . esc_html($equipment_serial) . '</strong>' : '<em>No proporcionado</em>'; ?></td>
        </tr>
        <tr>
            <th><label><?php _e('Motivo de la Solicitud:', 'global'); ?></label></th>
            <td><?php echo nl2br(esc_html($reason)); ?></td>
        </tr>
    </table>
    <?php
}

// Callback: Archivos adjuntos
function gp_attachments_callback($post) {
    $attachments = get_post_meta($post->ID, '_gp_attachments', true);
    
    if ($attachments && is_array($attachments)) {
        echo '<ul style="list-style: none; padding: 0;">';
        foreach ($attachments as $index => $attachment) {
            $url = esc_url($attachment['url']);
            // Usar nombre original si está disponible, si no usar filename
            $display_name = isset($attachment['original_filename']) ? $attachment['original_filename'] : $attachment['filename'];
            $filename = esc_html($display_name);
            
            // Determinar icono según tipo de archivo
            $icon = 'dashicons-download';
            if (isset($attachment['type'])) {
                if (strpos($attachment['type'], 'image/') === 0) {
                    $icon = 'dashicons-format-image';
                } elseif (strpos($attachment['type'], 'video/') === 0) {
                    $icon = 'dashicons-video-alt3';
                } elseif ($attachment['type'] === 'application/pdf') {
                    $icon = 'dashicons-pdf';
                }
            }
            
            echo '<li style="margin-bottom: 10px;">';
            echo '<a href="' . $url . '" target="_blank" class="button">';
            echo '<span class="dashicons ' . $icon . '" style="margin-top: 3px;"></span> ' . $filename;
            echo '</a>';
            
            // Mostrar tamaño del archivo si está disponible
            if (isset($attachment['size'])) {
                echo ' <small style="color: #666;">(' . size_format($attachment['size']) . ')</small>';
            }
            
            echo '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>' . __('No hay archivos adjuntos.', 'global') . '</p>';
    }
}

// Callback: Respuesta del administrador
function gp_admin_response_callback($post) {
    wp_nonce_field('gp_save_admin_response', 'gp_admin_response_nonce');
    
    $admin_response = get_post_meta($post->ID, '_gp_admin_response', true);
    $response_date = get_post_meta($post->ID, '_gp_response_date', true);
    $notification_sent = get_post_meta($post->ID, '_gp_notification_sent', true);
    
    ?>
    <p>
        <label for="gp_admin_response"><strong><?php _e('Respuesta:', 'global'); ?></strong></label>
        <textarea id="gp_admin_response" name="gp_admin_response" rows="8" style="width: 100%;"><?php echo esc_textarea($admin_response); ?></textarea>
    </p>
    
    <?php if ($response_date): ?>
        <p><small><?php _e('Última respuesta:', 'global'); ?> <?php echo date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($response_date)); ?></small></p>
    <?php endif; ?>
    
    <p>
        <label>
            <input type="checkbox" name="gp_send_notification" value="1" />
            <?php _e('Enviar notificación al cliente', 'global'); ?>
        </label>
    </p>
    
    <?php if ($notification_sent): ?>
        <p style="color: #46b450;"><span class="dashicons dashicons-yes"></span> <?php _e('Notificación enviada', 'global'); ?></p>
    <?php endif; ?>
    <?php
}

// Callback: Selector de estado con radio buttons
function gp_status_selector_callback($post) {
    wp_nonce_field('gp_save_status', 'gp_status_nonce');
    
    // Obtener el estado actual
    $current_status = wp_get_post_terms($post->ID, 'gp_request_status', array('fields' => 'slugs'));
    $current_status_slug = !empty($current_status) ? $current_status[0] : 'pendiente';
    
    // Definir los estados disponibles
    $statuses = array(
        'pendiente' => array(
            'label' => '🟡 Pendiente',
            'description' => 'Recién recibida, sin revisar'
        ),
        'en-revision' => array(
            'label' => '🔵 En Revisión',
            'description' => 'Siendo evaluada por el equipo'
        ),
        'aprobada' => array(
            'label' => '🟢 Aprobada',
            'description' => 'Garantía/devolución aprobada'
        ),
        'rechazada' => array(
            'label' => '🔴 Rechazada',
            'description' => 'Solicitud rechazada'
        ),
        'completada' => array(
            'label' => '✅ Completada',
            'description' => 'Proceso finalizado exitosamente'
        ),
        'cerrada' => array(
            'label' => '⚫ Cerrada',
            'description' => 'Caso cerrado'
        )
    );
    
    ?>
    <div style="padding: 10px 0;">
        <?php foreach ($statuses as $slug => $status): ?>
            <div style="margin-bottom: 12px; padding: 8px; background: <?php echo $current_status_slug === $slug ? '#f0f0f1' : 'transparent'; ?>; border-radius: 4px;">
                <label style="display: flex; align-items: flex-start; cursor: pointer;">
                    <input 
                        type="radio" 
                        name="gp_request_status" 
                        value="<?php echo esc_attr($slug); ?>" 
                        <?php checked($current_status_slug, $slug); ?>
                        style="margin-top: 2px; margin-right: 8px;"
                    />
                    <div>
                        <strong style="font-size: 14px;"><?php echo esc_html($status['label']); ?></strong>
                        <br>
                        <small style="color: #666;"><?php echo esc_html($status['description']); ?></small>
                    </div>
                </label>
            </div>
        <?php endforeach; ?>
    </div>
    
    <style>
        #gp_status_selector .inside {
            margin: 0;
            padding: 0;
        }
        #gp_status_selector label:hover {
            background: #f0f0f1;
        }
    </style>
    <?php
}

// Guardar meta data
function gp_save_warranty_return_meta($post_id) {
    // Verificar autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Verificar permisos
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Guardar estado (desde el metabox de radio buttons)
    if (isset($_POST['gp_status_nonce']) && wp_verify_nonce($_POST['gp_status_nonce'], 'gp_save_status')) {
        if (isset($_POST['gp_request_status'])) {
            $status_slug = sanitize_text_field($_POST['gp_request_status']);
            
            // Limpiar términos anteriores y asignar el nuevo
            wp_set_object_terms($post_id, $status_slug, 'gp_request_status', false);
        }
    }
    
    // Guardar respuesta del administrador
    if (isset($_POST['gp_admin_response_nonce']) && wp_verify_nonce($_POST['gp_admin_response_nonce'], 'gp_save_admin_response')) {
        if (isset($_POST['gp_admin_response'])) {
            $admin_response = sanitize_textarea_field($_POST['gp_admin_response']);
            update_post_meta($post_id, '_gp_admin_response', $admin_response);
            update_post_meta($post_id, '_gp_response_date', current_time('mysql'));
            
            // Enviar notificación si está marcado
            if (isset($_POST['gp_send_notification']) && $_POST['gp_send_notification'] == '1') {
                gp_send_admin_response_notification($post_id);
                update_post_meta($post_id, '_gp_notification_sent', current_time('mysql'));
            }
        }
    }
}
add_action('save_post_gp_warranty_return', 'gp_save_warranty_return_meta');

// ======================================================================
// ENQUEUE ADMIN STYLES
// ======================================================================

function gp_warranty_admin_styles($hook) {
    global $post_type;
    
    if (($hook == 'post.php' || $hook == 'post-new.php' || $hook == 'edit.php') && $post_type == 'gp_warranty_return') {
        wp_enqueue_style('gp-warranty-admin', get_template_directory_uri() . '/css/warranty-admin.css', array(), '1.0.0');
    }
}
add_action('admin_enqueue_scripts', 'gp_warranty_admin_styles');

// ======================================================================
// COLUMNAS PERSONALIZADAS EN EL ADMIN
// ======================================================================

function gp_custom_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = __('Cliente', 'global');
    $new_columns['consecutive'] = __('Consecutivo', 'global');
    $new_columns['request_type'] = __('Tipo', 'global');
    $new_columns['product'] = __('Producto', 'global');
    $new_columns['status'] = __('Estado', 'global');
    $new_columns['date'] = __('Fecha', 'global');
    
    return $new_columns;
}
add_filter('manage_gp_warranty_return_posts_columns', 'gp_custom_columns');

function gp_custom_column_content($column, $post_id) {
    switch ($column) {
        case 'consecutive':
            $consecutive = get_post_meta($post_id, '_gp_consecutive', true);
            echo '<strong>' . esc_html($consecutive) . '</strong>';
            break;
            
        case 'request_type':
            $terms = wp_get_post_terms($post_id, 'gp_request_type');
            if (!empty($terms)) {
                echo esc_html($terms[0]->name);
            }
            break;
            
        case 'product':
            $product_reference = get_post_meta($post_id, '_gp_product_reference', true);
            $product_name = get_post_meta($post_id, '_gp_product_name', true);
            echo '<strong>' . esc_html($product_reference) . '</strong><br>';
            echo '<small>' . esc_html($product_name) . '</small>';
            break;
            
        case 'status':
            $terms = wp_get_post_terms($post_id, 'gp_request_status');
            if (!empty($terms)) {
                $status_colors = array(
                    'pendiente' => '#f0ad4e',
                    'en-revision' => '#5bc0de',
                    'aprobada' => '#5cb85c',
                    'rechazada' => '#d9534f',
                    'completada' => '#46b450',
                    'cerrada' => '#666'
                );
                $slug = $terms[0]->slug;
                $color = isset($status_colors[$slug]) ? $status_colors[$slug] : '#999';
                echo '<span style="display: inline-block; padding: 3px 8px; background: ' . $color . '; color: white; border-radius: 3px; font-size: 11px;">';
                echo esc_html($terms[0]->name);
                echo '</span>';
            }
            break;
    }
}
add_action('manage_gp_warranty_return_posts_custom_column', 'gp_custom_column_content', 10, 2);

// Hacer columnas ordenables
function gp_sortable_columns($columns) {
    $columns['consecutive'] = 'consecutive';
    $columns['request_type'] = 'request_type';
    $columns['status'] = 'status';
    return $columns;
}
add_filter('manage_edit-gp_warranty_return_sortable_columns', 'gp_sortable_columns');

// ======================================================================
// FILTROS EN EL ADMIN
// ======================================================================

function gp_add_admin_filters() {
    global $typenow;
    
    if ($typenow == 'gp_warranty_return') {
        // Filtro por tipo
        $request_types = get_terms(array('taxonomy' => 'gp_request_type', 'hide_empty' => false));
        if (!empty($request_types)) {
            echo '<select name="request_type_filter">';
            echo '<option value="">' . __('Todos los tipos', 'global') . '</option>';
            foreach ($request_types as $type) {
                $selected = isset($_GET['request_type_filter']) && $_GET['request_type_filter'] == $type->slug ? 'selected' : '';
                echo '<option value="' . esc_attr($type->slug) . '" ' . $selected . '>' . esc_html($type->name) . '</option>';
            }
            echo '</select>';
        }
        
        // Filtro por estado
        $statuses = get_terms(array('taxonomy' => 'gp_request_status', 'hide_empty' => false));
        if (!empty($statuses)) {
            echo '<select name="status_filter">';
            echo '<option value="">' . __('Todos los estados', 'global') . '</option>';
            foreach ($statuses as $status) {
                $selected = isset($_GET['status_filter']) && $_GET['status_filter'] == $status->slug ? 'selected' : '';
                echo '<option value="' . esc_attr($status->slug) . '" ' . $selected . '>' . esc_html($status->name) . '</option>';
            }
            echo '</select>';
        }
    }
}
add_action('restrict_manage_posts', 'gp_add_admin_filters');

function gp_apply_admin_filters($query) {
    global $pagenow, $typenow;
    
    if ($pagenow == 'edit.php' && $typenow == 'gp_warranty_return') {
        $tax_query = array();
        
        if (isset($_GET['request_type_filter']) && $_GET['request_type_filter'] != '') {
            $tax_query[] = array(
                'taxonomy' => 'gp_request_type',
                'field' => 'slug',
                'terms' => sanitize_text_field($_GET['request_type_filter'])
            );
        }
        
        if (isset($_GET['status_filter']) && $_GET['status_filter'] != '') {
            $tax_query[] = array(
                'taxonomy' => 'gp_request_status',
                'field' => 'slug',
                'terms' => sanitize_text_field($_GET['status_filter'])
            );
        }
        
        if (!empty($tax_query)) {
            $query->set('tax_query', $tax_query);
        }
    }
}
add_filter('parse_query', 'gp_apply_admin_filters');
