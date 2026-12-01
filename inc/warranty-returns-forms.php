<?php
/**
 * Formularios Públicos y Handlers AJAX
 * Sistema de Garantías y Devoluciones
 */

// ======================================================================
// PROCESAMIENTO DE FORMULARIO TRADICIONAL (FALLBACK)
// ======================================================================

function gp_process_traditional_form() {
    // Solo procesar si es POST y tiene el campo específico
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gp_warranty_submit'])) {
        
        error_log('GP Warranty: Processing traditional form submission');
        
        // Verificar honeypot
        if (isset($_POST['website']) && !empty($_POST['website'])) {
            error_log('GP Warranty: Honeypot triggered');
            return;
        }
        
        // Validar campos requeridos
        $required_fields = array(
            'customer_name' => 'Nombre completo',
            'customer_email' => 'Email',
            'customer_phone' => 'Teléfono',
            'customer_id_number' => 'Número de identificación',
            'customer_address' => 'Dirección',
            'customer_city' => 'Ciudad',
            'product_reference' => 'Referencia del producto',
            'product_name' => 'Nombre del producto',
            'purchase_date' => 'Fecha de compra',
            'invoice_number' => 'Número de factura',
            'product_quantity' => 'Cantidad de artículos',
            'reason' => 'Motivo de la solicitud'
        );
        
        foreach ($required_fields as $field => $label) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                wp_die('El campo "' . $label . '" es requerido. <a href="javascript:history.back()">Volver</a>');
            }
        }
        
        // Validar email
        $email = sanitize_email($_POST['customer_email']);
        if (!is_email($email)) {
            wp_die('Por favor ingresa un email válido. <a href="javascript:history.back()">Volver</a>');
        }
        
        // Generar consecutivo para GARANTÍA
        $consecutive = gp_generate_consecutive_number('garantia');
        error_log('GP Warranty: Generated consecutive: ' . $consecutive);
        
        // Crear el post
        $post_data = array(
            'post_title' => sanitize_text_field($_POST['customer_name']),
            'post_content' => sanitize_textarea_field($_POST['reason']),
            'post_status' => 'publish',
            'post_type' => 'gp_warranty_return'
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            error_log('GP Warranty: Error creating post - ' . $post_id->get_error_message());
            wp_die('Error al crear la solicitud: ' . $post_id->get_error_message());
        }
        
        if (!$post_id) {
            error_log('GP Warranty: wp_insert_post returned 0');
            wp_die('Error al crear la solicitud. Por favor intenta de nuevo.');
        }
        
        error_log('GP Warranty: Post created successfully - ID: ' . $post_id);
        
        // Asignar taxonomías
        wp_set_post_terms($post_id, 'garantia', 'gp_request_type');
        wp_set_post_terms($post_id, 'pendiente', 'gp_request_status');
        
        // Guardar meta data
        update_post_meta($post_id, '_gp_consecutive', $consecutive);
        update_post_meta($post_id, '_gp_request_date', current_time('mysql'));
        update_post_meta($post_id, '_gp_customer_name', sanitize_text_field($_POST['customer_name']));
        update_post_meta($post_id, '_gp_customer_email', $email);
        update_post_meta($post_id, '_gp_customer_phone', sanitize_text_field($_POST['customer_phone']));
        update_post_meta($post_id, '_gp_customer_id_number', sanitize_text_field($_POST['customer_id_number']));
        update_post_meta($post_id, '_gp_customer_address', sanitize_text_field($_POST['customer_address']));
        update_post_meta($post_id, '_gp_customer_city', sanitize_text_field($_POST['customer_city']));
        update_post_meta($post_id, '_gp_product_id', isset($_POST['product_id']) ? intval($_POST['product_id']) : 0);
        update_post_meta($post_id, '_gp_product_reference', sanitize_text_field($_POST['product_reference']));
        update_post_meta($post_id, '_gp_product_name', sanitize_text_field($_POST['product_name']));
        update_post_meta($post_id, '_gp_purchase_date', sanitize_text_field($_POST['purchase_date']));
        update_post_meta($post_id, '_gp_invoice_number', sanitize_text_field($_POST['invoice_number']));
        update_post_meta($post_id, '_gp_product_quantity', intval($_POST['product_quantity']));
        update_post_meta($post_id, '_gp_reason', sanitize_textarea_field($_POST['reason']));
        update_post_meta($post_id, '_gp_equipment_serial', sanitize_text_field($_POST['equipment_serial']));
        
        error_log('GP Warranty: All meta data saved');
        
        // Procesar archivos adjuntos
        if (isset($_FILES['attachments'])) {
            $attachments = gp_handle_file_uploads($_FILES['attachments'], $post_id);
            if (!empty($attachments)) {
                update_post_meta($post_id, '_gp_attachments', $attachments);
                error_log('GP Warranty: Attachments saved');
            }
        }
        
        // Enviar notificaciones
        $client_email_sent = gp_send_confirmation_email($post_id, $consecutive, $email);
        if (!$client_email_sent) {
            error_log('GP Warranty: Failed to send confirmation email to client - ' . $email);
        } else {
            error_log('GP Warranty: Confirmation email sent to client - ' . $email);
        }
        
        $admin_email_sent = gp_send_admin_notification($post_id);
        if (!$admin_email_sent) {
            error_log('GP Warranty: Failed to send notification email to admin');
        } else {
            error_log('GP Warranty: Notification email sent to admin');
        }
        
        // Redirigir con mensaje de éxito
        $redirect_url = add_query_arg(array(
            'warranty_success' => '1',
            'consecutive' => $consecutive
        ), wp_get_referer());
        
        wp_redirect($redirect_url);
        exit;
    }
}
add_action('template_redirect', 'gp_process_traditional_form');

// ======================================================================
// PROCESAMIENTO DE FORMULARIO DE DEVOLUCIÓN TRADICIONAL (FALLBACK)
// ======================================================================

function gp_process_traditional_return_form() {
    // Solo procesar si es POST y tiene el campo específico
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gp_return_submit'])) {
        
        error_log('GP Return: Processing traditional form submission');
        
        // Verificar honeypot
        if (isset($_POST['website']) && !empty($_POST['website'])) {
            error_log('GP Return: Honeypot triggered');
            return;
        }
        
        // Validar campos requeridos
        $required_fields = array(
            'customer_name' => 'Nombre completo',
            'customer_email' => 'Email',
            'customer_phone' => 'Teléfono',
            'customer_id_number' => 'Número de identificación',
            'customer_address' => 'Dirección',
            'customer_city' => 'Ciudad',
            'product_reference' => 'Referencia del producto',
            'product_name' => 'Nombre del producto',
            'purchase_date' => 'Fecha de compra',
            'invoice_number' => 'Número de factura',
            'product_quantity' => 'Cantidad de artículos',
            'reason' => 'Motivo de la solicitud'
        );
        
        foreach ($required_fields as $field => $label) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                wp_die('El campo "' . $label . '" es requerido. <a href="javascript:history.back()">Volver</a>');
            }
        }
        
        // Validar email
        $email = sanitize_email($_POST['customer_email']);
        if (!is_email($email)) {
            wp_die('Por favor ingresa un email válido. <a href="javascript:history.back()">Volver</a>');
        }
        
        // Generar consecutivo para DEVOLUCIÓN
        $consecutive = gp_generate_consecutive_number('devolucion');
        error_log('GP Return: Generated consecutive: ' . $consecutive);
        
        // Crear el post
        $post_data = array(
            'post_title' => sanitize_text_field($_POST['customer_name']),
            'post_content' => sanitize_textarea_field($_POST['reason']),
            'post_status' => 'publish',
            'post_type' => 'gp_warranty_return'
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            error_log('GP Return: Error creating post - ' . $post_id->get_error_message());
            wp_die('Error al crear la solicitud: ' . $post_id->get_error_message());
        }
        
        if (!$post_id) {
            error_log('GP Return: wp_insert_post returned 0');
            wp_die('Error al crear la solicitud. Por favor intenta de nuevo.');
        }
        
        error_log('GP Return: Post created successfully - ID: ' . $post_id);
        
        // Asignar taxonomías (DEVOLUCIÓN en lugar de garantía)
        wp_set_post_terms($post_id, 'devolucion', 'gp_request_type');
        wp_set_post_terms($post_id, 'pendiente', 'gp_request_status');
        
        // Guardar meta data
        update_post_meta($post_id, '_gp_consecutive', $consecutive);
        update_post_meta($post_id, '_gp_request_date', current_time('mysql'));
        update_post_meta($post_id, '_gp_customer_name', sanitize_text_field($_POST['customer_name']));
        update_post_meta($post_id, '_gp_customer_email', $email);
        update_post_meta($post_id, '_gp_customer_phone', sanitize_text_field($_POST['customer_phone']));
        update_post_meta($post_id, '_gp_customer_id_number', sanitize_text_field($_POST['customer_id_number']));
        update_post_meta($post_id, '_gp_customer_address', sanitize_text_field($_POST['customer_address']));
        update_post_meta($post_id, '_gp_customer_city', sanitize_text_field($_POST['customer_city']));
        update_post_meta($post_id, '_gp_product_id', isset($_POST['product_id']) ? intval($_POST['product_id']) : 0);
        update_post_meta($post_id, '_gp_product_reference', sanitize_text_field($_POST['product_reference']));
        update_post_meta($post_id, '_gp_product_name', sanitize_text_field($_POST['product_name']));
        update_post_meta($post_id, '_gp_purchase_date', sanitize_text_field($_POST['purchase_date']));
        update_post_meta($post_id, '_gp_invoice_number', sanitize_text_field($_POST['invoice_number']));
        update_post_meta($post_id, '_gp_product_quantity', intval($_POST['product_quantity']));
        update_post_meta($post_id, '_gp_reason', sanitize_textarea_field($_POST['reason']));
        update_post_meta($post_id, '_gp_equipment_serial', sanitize_text_field($_POST['equipment_serial']));
        
        error_log('GP Return: All meta data saved');
        
        // Procesar archivos adjuntos
        if (isset($_FILES['attachments'])) {
            $attachments = gp_handle_file_uploads($_FILES['attachments'], $post_id);
            if (!empty($attachments)) {
                update_post_meta($post_id, '_gp_attachments', $attachments);
                error_log('GP Return: Attachments saved');
            }
        }
        
        // Enviar notificaciones
        $client_email_sent = gp_send_confirmation_email($post_id, $consecutive, $email);
        if (!$client_email_sent) {
            error_log('GP Return: Failed to send confirmation email to client - ' . $email);
        } else {
            error_log('GP Return: Confirmation email sent to client - ' . $email);
        }
        
        $admin_email_sent = gp_send_admin_notification($post_id);
        if (!$admin_email_sent) {
            error_log('GP Return: Failed to send notification email to admin');
        } else {
            error_log('GP Return: Notification email sent to admin');
        }
        
        // Redirigir con mensaje de éxito
        $redirect_url = add_query_arg(array(
            'return_success' => '1',
            'consecutive' => $consecutive
        ), wp_get_referer());
        
        wp_redirect($redirect_url);
        exit;
    }
}
add_action('template_redirect', 'gp_process_traditional_return_form');

// ======================================================================
// AJAX: BÚSQUEDA DE PRODUCTOS
// ======================================================================

add_action('wp_ajax_gp_search_products', 'gp_search_products_ajax');
add_action('wp_ajax_nopriv_gp_search_products', 'gp_search_products_ajax');

function gp_search_products_ajax() {
    $response = array('success' => false, 'products' => array());
    
    if (!isset($_POST['search']) || empty($_POST['search'])) {
        wp_send_json($response);
    }
    
    $search_term = sanitize_text_field($_POST['search']);
    
    // Buscar por SKU o título
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 10,
        'post_status' => 'publish',
        's' => $search_term
    );
    
    // También buscar por SKU en meta
    $meta_query = array(
        'relation' => 'OR',
        array(
            'key' => '_sku',
            'value' => $search_term,
            'compare' => 'LIKE'
        )
    );
    
    $args['meta_query'] = $meta_query;
    
    $products_query = new WP_Query($args);
    
    if ($products_query->have_posts()) {
        $response['success'] = true;
        while ($products_query->have_posts()) {
            $products_query->the_post();
            $product = wc_get_product(get_the_ID());
            
            $response['products'][] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'sku' => $product->get_sku(),
                'image' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'),
                'price' => $product->get_price_html()
            );
        }
        wp_reset_postdata();
    }
    
    wp_send_json($response);
}

// ======================================================================
// AJAX: ENVÍO DE FORMULARIO DE GARANTÍA
// ======================================================================

add_action('wp_ajax_gp_submit_warranty', 'gp_submit_warranty_ajax');
add_action('wp_ajax_nopriv_gp_submit_warranty', 'gp_submit_warranty_ajax');

function gp_submit_warranty_ajax() {
    $response = array(
        'success' => false,
        'message' => __('Ocurrió un error. Por favor intenta de nuevo.', 'global')
    );
    
    // Verificar nonce (acepta nonces válidos y del período anterior para tolerar caché)
    $nonce_value = isset($_POST['nonce']) ? $_POST['nonce'] : '';
    $nonce_result = wp_verify_nonce($nonce_value, 'gp_forms_nonce');
    if (!$nonce_value || !$nonce_result) {
        error_log('GP Warranty: Nonce verification failed - nonce: ' . $nonce_value . ' result: ' . var_export($nonce_result, true));
        $response['message'] = __('Error de seguridad. Por favor recarga la página.', 'global');
        wp_send_json($response);
    }
    
    // Verificar honeypot
    if (isset($_POST['website']) && !empty($_POST['website'])) {
        error_log('GP Warranty: Honeypot triggered');
        wp_send_json($response);
    }
    
    // Validar campos requeridos
    $required_fields = array(
        'customer_name' => 'Nombre completo',
        'customer_email' => 'Email',
        'customer_phone' => 'Teléfono',
        'customer_id_number' => 'Número de identificación',
        'customer_address' => 'Dirección',
        'customer_city' => 'Ciudad',
        'product_reference' => 'Referencia del producto',
        'product_name' => 'Nombre del producto',
        'purchase_date' => 'Fecha de compra',
        'invoice_number' => 'Número de factura',
        'product_quantity' => 'Cantidad de artículos',
        'reason' => 'Motivo de la solicitud'
    );
    
    foreach ($required_fields as $field => $label) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $response['message'] = sprintf(__('El campo "%s" es requerido.', 'global'), $label);
            wp_send_json($response);
        }
    }
    
    // Validar email
    $email = sanitize_email($_POST['customer_email']);
    if (!is_email($email)) {
        $response['message'] = __('Por favor ingresa un email válido.', 'global');
        wp_send_json($response);
    }
    
    // Generar consecutivo
    $consecutive = gp_generate_consecutive_number();
    
    // Crear el post
    $post_data = array(
        'post_title' => sanitize_text_field($_POST['customer_name']),
        'post_content' => sanitize_textarea_field($_POST['reason']),
        'post_status' => 'publish',
        'post_type' => 'gp_warranty_return'
    );
    
    $post_id = wp_insert_post($post_data);
    
    if (is_wp_error($post_id)) {
        $response['message'] = __('Error al crear la solicitud: ', 'global') . $post_id->get_error_message();
        error_log('GP Warranty: Error creating post - ' . $post_id->get_error_message());
        wp_send_json($response);
    }
    
    if (!$post_id) {
        $response['message'] = __('Error al crear la solicitud. Por favor intenta de nuevo.', 'global');
        error_log('GP Warranty: wp_insert_post returned 0');
        wp_send_json($response);
    }
    
    error_log('GP Warranty: Post created successfully - ID: ' . $post_id);
    
    // Asignar taxonomía: Garantía
    wp_set_post_terms($post_id, 'garantia', 'gp_request_type');
    wp_set_post_terms($post_id, 'pendiente', 'gp_request_status');
    
    // Guardar meta data
    update_post_meta($post_id, '_gp_consecutive', $consecutive);
    update_post_meta($post_id, '_gp_request_date', current_time('mysql'));
    update_post_meta($post_id, '_gp_customer_name', sanitize_text_field($_POST['customer_name']));
    update_post_meta($post_id, '_gp_customer_email', $email);
    update_post_meta($post_id, '_gp_customer_phone', sanitize_text_field($_POST['customer_phone']));
    update_post_meta($post_id, '_gp_customer_id_number', sanitize_text_field($_POST['customer_id_number']));
    update_post_meta($post_id, '_gp_customer_address', sanitize_text_field($_POST['customer_address']));
    update_post_meta($post_id, '_gp_customer_city', sanitize_text_field($_POST['customer_city']));
    update_post_meta($post_id, '_gp_product_id', intval($_POST['product_id']));
    update_post_meta($post_id, '_gp_product_reference', sanitize_text_field($_POST['product_reference']));
    update_post_meta($post_id, '_gp_product_name', sanitize_text_field($_POST['product_name']));
    update_post_meta($post_id, '_gp_purchase_date', sanitize_text_field($_POST['purchase_date']));
    update_post_meta($post_id, '_gp_invoice_number', sanitize_text_field($_POST['invoice_number']));
    update_post_meta($post_id, '_gp_product_quantity', intval($_POST['product_quantity']));
    update_post_meta($post_id, '_gp_reason', sanitize_textarea_field($_POST['reason']));
    
    // Procesar archivos adjuntos
    if (isset($_FILES['attachments'])) {
        error_log('GP Warranty AJAX: $_FILES[attachments] detected - ' . count($_FILES['attachments']['name']) . ' files');
        $attachments = gp_handle_file_uploads($_FILES['attachments'], $post_id);
        if (!empty($attachments)) {
            update_post_meta($post_id, '_gp_attachments', $attachments);
            error_log('GP Warranty AJAX: Attachments saved - ' . count($attachments) . ' files');
        } else {
            error_log('GP Warranty AJAX: No attachments returned from gp_handle_file_uploads');
        }
    } else {
        error_log('GP Warranty AJAX: No $_FILES[attachments] in request');
    }
    
    // Enviar notificación al cliente
    $client_email_sent = gp_send_confirmation_email($post_id, $consecutive, $email);
    if (!$client_email_sent) {
        error_log('GP Warranty: Failed to send confirmation email to client - ' . $email);
    } else {
        error_log('GP Warranty: Confirmation email sent to client - ' . $email);
    }
    
    // Enviar notificación al administrador
    $admin_email_sent = gp_send_admin_notification($post_id);
    if (!$admin_email_sent) {
        error_log('GP Warranty: Failed to send notification email to admin');
    } else {
        error_log('GP Warranty: Notification email sent to admin');
    }
    
    $response['success'] = true;
    $response['message'] = sprintf(
        __('¡Gracias! Tu solicitud ha sido recibida. Tu número de consecutivo es: <strong>%s</strong>. Recibirás un email de confirmación.', 'global'),
        $consecutive
    );
    $response['consecutive'] = $consecutive;
    
    wp_send_json($response);
}

// ======================================================================
// AJAX: ENVÍO DE FORMULARIO DE DEVOLUCIÓN
// ======================================================================

add_action('wp_ajax_gp_submit_return', 'gp_submit_return_ajax');
add_action('wp_ajax_nopriv_gp_submit_return', 'gp_submit_return_ajax');

function gp_submit_return_ajax() {
    $response = array(
        'success' => false,
        'message' => __('Ocurrió un error. Por favor intenta de nuevo.', 'global')
    );
    
    // Verificar nonce (acepta nonces válidos y del período anterior para tolerar caché)
    $nonce_value = isset($_POST['nonce']) ? $_POST['nonce'] : '';
    $nonce_result = wp_verify_nonce($nonce_value, 'gp_forms_nonce');
    if (!$nonce_value || !$nonce_result) {
        error_log('GP Return: Nonce verification failed - nonce: ' . $nonce_value . ' result: ' . var_export($nonce_result, true));
        $response['message'] = __('Error de seguridad. Por favor recarga la página.', 'global');
        wp_send_json($response);
    }
    
    // Verificar honeypot
    if (isset($_POST['website']) && !empty($_POST['website'])) {
        error_log('GP Return: Honeypot triggered');
        wp_send_json($response);
    }
    
    // Validar campos requeridos (igual que garantía)
    $required_fields = array(
        'customer_name' => 'Nombre completo',
        'customer_email' => 'Email',
        'customer_phone' => 'Teléfono',
        'customer_id_number' => 'Número de identificación',
        'customer_address' => 'Dirección',
        'customer_city' => 'Ciudad',
        'product_reference' => 'Referencia del producto',
        'product_name' => 'Nombre del producto',
        'purchase_date' => 'Fecha de compra',
        'invoice_number' => 'Número de factura',
        'product_quantity' => 'Cantidad de artículos',
        'reason' => 'Motivo de la devolución'
    );
    
    foreach ($required_fields as $field => $label) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $response['message'] = sprintf(__('El campo "%s" es requerido.', 'global'), $label);
            wp_send_json($response);
        }
    }
    
    // Validar email
    $email = sanitize_email($_POST['customer_email']);
    if (!is_email($email)) {
        $response['message'] = __('Por favor ingresa un email válido.', 'global');
        wp_send_json($response);
    }
    
    // Generar consecutivo
    $consecutive = gp_generate_consecutive_number();
    
    // Crear el post
    $post_data = array(
        'post_title' => sanitize_text_field($_POST['customer_name']),
        'post_content' => sanitize_textarea_field($_POST['reason']),
        'post_status' => 'publish',
        'post_type' => 'gp_warranty_return'
    );
    
    $post_id = wp_insert_post($post_data);
    
    if (is_wp_error($post_id)) {
        $response['message'] = __('Error al crear la solicitud: ', 'global') . $post_id->get_error_message();
        error_log('GP Return: Error creating post - ' . $post_id->get_error_message());
        wp_send_json($response);
    }
    
    if (!$post_id) {
        $response['message'] = __('Error al crear la solicitud. Por favor intenta de nuevo.', 'global');
        error_log('GP Return: wp_insert_post returned 0');
        wp_send_json($response);
    }
    
    error_log('GP Return: Post created successfully - ID: ' . $post_id);
    
    // Asignar taxonomía: Devolución
    wp_set_post_terms($post_id, 'devolucion', 'gp_request_type');
    wp_set_post_terms($post_id, 'pendiente', 'gp_request_status');
    
    // Guardar meta data (igual que garantía)
    update_post_meta($post_id, '_gp_consecutive', $consecutive);
    update_post_meta($post_id, '_gp_request_date', current_time('mysql'));
    update_post_meta($post_id, '_gp_customer_name', sanitize_text_field($_POST['customer_name']));
    update_post_meta($post_id, '_gp_customer_email', $email);
    update_post_meta($post_id, '_gp_customer_phone', sanitize_text_field($_POST['customer_phone']));
    update_post_meta($post_id, '_gp_customer_id_number', sanitize_text_field($_POST['customer_id_number']));
    update_post_meta($post_id, '_gp_customer_address', sanitize_text_field($_POST['customer_address']));
    update_post_meta($post_id, '_gp_customer_city', sanitize_text_field($_POST['customer_city']));
    update_post_meta($post_id, '_gp_product_id', intval($_POST['product_id']));
    update_post_meta($post_id, '_gp_product_reference', sanitize_text_field($_POST['product_reference']));
    update_post_meta($post_id, '_gp_product_name', sanitize_text_field($_POST['product_name']));
    update_post_meta($post_id, '_gp_purchase_date', sanitize_text_field($_POST['purchase_date']));
    update_post_meta($post_id, '_gp_invoice_number', sanitize_text_field($_POST['invoice_number']));
    update_post_meta($post_id, '_gp_product_quantity', intval($_POST['product_quantity']));
    update_post_meta($post_id, '_gp_reason', sanitize_textarea_field($_POST['reason']));
    
    // Procesar archivos adjuntos
    if (isset($_FILES['attachments'])) {
        error_log('GP Return AJAX: $_FILES[attachments] detected - ' . count($_FILES['attachments']['name']) . ' files');
        $attachments = gp_handle_file_uploads($_FILES['attachments'], $post_id);
        if (!empty($attachments)) {
            update_post_meta($post_id, '_gp_attachments', $attachments);
            error_log('GP Return AJAX: Attachments saved - ' . count($attachments) . ' files');
        } else {
            error_log('GP Return AJAX: No attachments returned from gp_handle_file_uploads');
        }
    } else {
        error_log('GP Return AJAX: No $_FILES[attachments] in request');
    }
    
    // Enviar notificación al cliente
    $client_email_sent = gp_send_confirmation_email($post_id, $consecutive, $email);
    if (!$client_email_sent) {
        error_log('GP Return: Failed to send confirmation email to client - ' . $email);
    } else {
        error_log('GP Return: Confirmation email sent to client - ' . $email);
    }
    
    // Enviar notificación al administrador
    $admin_email_sent = gp_send_admin_notification($post_id);
    if (!$admin_email_sent) {
        error_log('GP Return: Failed to send notification email to admin');
    } else {
        error_log('GP Return: Notification email sent to admin');
    }
    
    $response['success'] = true;
    $response['message'] = sprintf(
        __('¡Gracias! Tu solicitud de devolución ha sido recibida. Tu número de consecutivo es: <strong>%s</strong>. Recibirás un email de confirmación.', 'global'),
        $consecutive
    );
    $response['consecutive'] = $consecutive;
    
    wp_send_json($response);
}

// ======================================================================
// MANEJO DE ARCHIVOS ADJUNTOS
// ======================================================================

// NOTA: La función gp_handle_file_uploads() está definida en warranty-returns-cloudflare.php
// que se carga ANTES de este archivo. Esa función maneja tanto uploads locales como Cloudflare.

// ======================================================================
// SHORTCODES PARA FORMULARIOS
// ======================================================================

// Shortcode: Formulario de Garantía
function gp_warranty_form_shortcode() {
    ob_start();
    
    // Mostrar mensaje de éxito si viene de redirección
    if (isset($_GET['warranty_success']) && isset($_GET['consecutive'])) {
        echo '<div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 5px; margin: 20px 0;">';
        echo '<h3>✅ ¡Solicitud Recibida!</h3>';
        echo '<p>Tu solicitud ha sido recibida exitosamente.</p>';
        echo '<p><strong>Número de consecutivo: ' . esc_html($_GET['consecutive']) . '</strong></p>';
        echo '<p>Recibirás un email de confirmación en breve.</p>';
        echo '</div>';
    }
    
    include(get_template_directory() . '/template/warranty-form.php');
    return ob_get_clean();
}
add_shortcode('gp_warranty_form', 'gp_warranty_form_shortcode');

// Shortcode: Formulario de Devolución
function gp_return_form_shortcode($atts) {
    ob_start();
    
    // Mostrar mensaje de éxito si viene de redirección
    if (isset($_GET['return_success']) && isset($_GET['consecutive'])) {
        echo '<div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 5px; margin: 20px 0;">';
        echo '<h3>✅ ¡Solicitud de Devolución Recibida!</h3>';
        echo '<p>Tu solicitud de devolución ha sido recibida exitosamente.</p>';
        echo '<p><strong>Número de consecutivo: ' . esc_html($_GET['consecutive']) . '</strong></p>';
        echo '<p>Recibirás un email de confirmación en breve.</p>';
        echo '</div>';
    }
    
    include(get_template_directory() . '/template/return-form.php');
    return ob_get_clean();
}
add_shortcode('gp_return_form', 'gp_return_form_shortcode');

// ======================================================================
// ENQUEUE SCRIPTS Y ESTILOS PARA FORMULARIOS
// ======================================================================

function gp_enqueue_form_assets() {
    global $post;
    
    // Cargar en páginas con shortcodes O en page templates de garantías/devoluciones
    $should_load = false;
    
    // Verificar si es un page template de garantías o devoluciones
    if (is_page()) {
        $template = get_page_template_slug();
        if ($template === 'page-garantias.php' || $template === 'page-devoluciones.php') {
            $should_load = true;
        }
    }
    
    // Verificar si tiene los shortcodes
    if (!$should_load && is_a($post, 'WP_Post')) {
        if (has_shortcode($post->post_content, 'gp_warranty_form') || has_shortcode($post->post_content, 'gp_return_form')) {
            $should_load = true;
        }
    }
    
    if ($should_load) {
        // Asegurarse de que jQuery esté disponible
        wp_enqueue_script('jquery');
        
        wp_enqueue_style('gp-forms-style', get_template_directory_uri() . '/css/warranty-forms.css', array(), '1.0.2');
        
        wp_enqueue_script('gp-forms-script', get_template_directory_uri() . '/js/warranty-forms.js', array('jquery'), '1.0.3', true);
        
        // Script de loading (vanilla JS, sin dependencias)
        wp_enqueue_script('gp-forms-loading', get_template_directory_uri() . '/js/warranty-forms-loading.js', array(), '1.0.0', true);
        
        wp_localize_script('gp-forms-script', 'gpFormsData', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('gp_forms_nonce'),
            'strings' => array(
                'searching' => __('Buscando...', 'global'),
                'noResults' => __('No se encontraron productos', 'global'),
                'selectProduct' => __('Seleccionar', 'global'),
                'uploading' => __('Subiendo archivos...', 'global'),
                'sending' => __('Enviando solicitud...', 'global'),
                'error' => __('Error', 'global'),
                'success' => __('Éxito', 'global')
            )
        ));
    }
}
add_action('wp_enqueue_scripts', 'gp_enqueue_form_assets', 5); // Prioridad 5 para que se ejecute antes que global_scripts (10)
