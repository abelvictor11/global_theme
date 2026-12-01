<?php
/**
 * Herramientas de Depuración para Sistema de Garantías y Devoluciones
 * Global Pacific S.A.S.
 */

// ======================================================================
// FUNCIÓN DE PRUEBA: ENVIAR EMAIL DE PRUEBA
// ======================================================================

function gp_test_email_configuration() {
    // Obtener configuración de email
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $from_email = isset($OPTIONS['email']) ? $OPTIONS['email'] : get_option('admin_email');
    $admin_email = $from_email;
    
    $to = $admin_email;
    $subject = 'Test Email - Sistema de Garantías';
    $message = '<html><body><h1>Email de Prueba</h1><p>Si recibes este email, la configuración de correo está funcionando correctamente.</p></body></html>';
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: Global Pacific <' . $from_email . '>'
    );
    
    error_log('GP Debug: Testing email configuration');
    error_log('GP Debug: From: ' . $from_email);
    error_log('GP Debug: To: ' . $to);
    
    $result = wp_mail($to, $subject, $message, $headers);
    
    if ($result) {
        error_log('GP Debug: Test email sent successfully');
        return array('success' => true, 'message' => 'Email de prueba enviado correctamente a: ' . $to);
    } else {
        error_log('GP Debug: Test email failed');
        global $phpmailer;
        if (isset($phpmailer)) {
            error_log('GP Debug: PHPMailer Error: ' . $phpmailer->ErrorInfo);
        }
        return array('success' => false, 'message' => 'Error al enviar email de prueba');
    }
}

// ======================================================================
// FUNCIÓN DE PRUEBA: CREAR SOLICITUD DE PRUEBA
// ======================================================================

function gp_create_test_warranty_request() {
    error_log('GP Debug: Creating test warranty request');
    
    // Generar consecutivo (por defecto garantía)
    $consecutive = gp_generate_consecutive_number('garantia');
    error_log('GP Debug: Generated consecutive: ' . $consecutive);
    
    // Crear el post
    $post_data = array(
        'post_title' => 'TEST - Cliente de Prueba',
        'post_content' => 'Esta es una solicitud de prueba para verificar el funcionamiento del sistema.',
        'post_status' => 'publish',
        'post_type' => 'gp_warranty_return'
    );
    
    $post_id = wp_insert_post($post_data);
    
    if (is_wp_error($post_id)) {
        error_log('GP Debug: Error creating post - ' . $post_id->get_error_message());
        return array('success' => false, 'message' => 'Error al crear post: ' . $post_id->get_error_message());
    }
    
    if (!$post_id) {
        error_log('GP Debug: wp_insert_post returned 0');
        return array('success' => false, 'message' => 'wp_insert_post retornó 0');
    }
    
    error_log('GP Debug: Post created successfully - ID: ' . $post_id);
    
    // Asignar taxonomías
    $term_result_type = wp_set_post_terms($post_id, 'garantia', 'gp_request_type');
    $term_result_status = wp_set_post_terms($post_id, 'pendiente', 'gp_request_status');
    
    if (is_wp_error($term_result_type)) {
        error_log('GP Debug: Error setting request type term: ' . $term_result_type->get_error_message());
    }
    if (is_wp_error($term_result_status)) {
        error_log('GP Debug: Error setting status term: ' . $term_result_status->get_error_message());
    }
    
    // Guardar meta data
    update_post_meta($post_id, '_gp_consecutive', $consecutive);
    update_post_meta($post_id, '_gp_request_date', current_time('mysql'));
    update_post_meta($post_id, '_gp_customer_name', 'Cliente de Prueba');
    update_post_meta($post_id, '_gp_customer_email', 'test@example.com');
    update_post_meta($post_id, '_gp_customer_phone', '1234567890');
    update_post_meta($post_id, '_gp_customer_id_number', '123456789');
    update_post_meta($post_id, '_gp_customer_address', 'Dirección de Prueba 123');
    update_post_meta($post_id, '_gp_customer_city', 'Ciudad de Prueba');
    update_post_meta($post_id, '_gp_product_id', 0);
    update_post_meta($post_id, '_gp_product_reference', 'REF-TEST-001');
    update_post_meta($post_id, '_gp_product_name', 'Producto de Prueba');
    update_post_meta($post_id, '_gp_purchase_date', date('Y-m-d'));
    update_post_meta($post_id, '_gp_invoice_number', 'FAC-TEST-001');
    update_post_meta($post_id, '_gp_reason', 'Esta es una solicitud de prueba del sistema.');
    
    error_log('GP Debug: All meta data saved');
    
    // Verificar que los datos se guardaron
    $saved_consecutive = get_post_meta($post_id, '_gp_consecutive', true);
    $saved_email = get_post_meta($post_id, '_gp_customer_email', true);
    
    error_log('GP Debug: Verification - Consecutive: ' . $saved_consecutive);
    error_log('GP Debug: Verification - Email: ' . $saved_email);
    
    return array(
        'success' => true, 
        'message' => 'Solicitud de prueba creada exitosamente',
        'post_id' => $post_id,
        'consecutive' => $consecutive,
        'edit_link' => admin_url('post.php?post=' . $post_id . '&action=edit')
    );
}

// ======================================================================
// SHORTCODE PARA PANEL DE DEPURACIÓN (SOLO ADMIN)
// ======================================================================

function gp_debug_panel_shortcode() {
    if (!current_user_can('manage_options')) {
        return '<p>Acceso denegado. Solo administradores pueden ver este panel.</p>';
    }
    
    ob_start();
    ?>
    <div class="gp-debug-panel" style="max-width: 800px; margin: 40px auto; padding: 20px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 5px;">
        <h2>🔧 Panel de Depuración - Sistema de Garantías</h2>
        
        <div style="background: white; padding: 20px; margin: 20px 0; border-radius: 5px;">
            <h3>1. Probar Configuración de Email</h3>
            <p>Envía un email de prueba para verificar que WordPress puede enviar correos.</p>
            <button onclick="gpTestEmail()" class="button button-primary">Enviar Email de Prueba</button>
            <div id="email-test-result" style="margin-top: 10px;"></div>
        </div>
        
        <div style="background: white; padding: 20px; margin: 20px 0; border-radius: 5px;">
            <h3>2. Crear Solicitud de Prueba</h3>
            <p>Crea una solicitud de garantía de prueba con datos ficticios.</p>
            <button onclick="gpCreateTestRequest()" class="button button-primary">Crear Solicitud de Prueba</button>
            <div id="create-test-result" style="margin-top: 10px;"></div>
        </div>
        
        <div style="background: white; padding: 20px; margin: 20px 0; border-radius: 5px;">
            <h3>3. Información del Sistema</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 8px; font-weight: bold;">Email del Administrador:</td>
                    <td style="padding: 8px;"><?php echo get_option('admin_email'); ?></td>
                </tr>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 8px; font-weight: bold;">Email Configurado:</td>
                    <td style="padding: 8px;">
                        <?php 
                        $options_json = get_option('global_option_name');
                        $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
                        echo isset($OPTIONS['email']) ? $OPTIONS['email'] : 'No configurado';
                        ?>
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 8px; font-weight: bold;">Consecutivo Actual:</td>
                    <td style="padding: 8px;"><?php echo get_option('gp_warranty_return_consecutive', 0); ?></td>
                </tr>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 8px; font-weight: bold;">PHP Version:</td>
                    <td style="padding: 8px;"><?php echo PHP_VERSION; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px; font-weight: bold;">WordPress Version:</td>
                    <td style="padding: 8px;"><?php echo get_bloginfo('version'); ?></td>
                </tr>
            </table>
        </div>
        
        <div style="background: #fff3cd; padding: 15px; margin: 20px 0; border-radius: 5px; border-left: 4px solid #ffc107;">
            <h4>📋 Instrucciones para revisar logs:</h4>
            <p>Los logs de depuración se guardan en el archivo de error de WordPress. Para verlos:</p>
            <ol>
                <li>Activa el modo debug en <code>wp-config.php</code>: <code>define('WP_DEBUG', true);</code></li>
                <li>Activa el log: <code>define('WP_DEBUG_LOG', true);</code></li>
                <li>Revisa el archivo: <code>wp-content/debug.log</code></li>
            </ol>
        </div>
    </div>
    
    <script>
    function gpTestEmail() {
        var resultDiv = document.getElementById('email-test-result');
        resultDiv.innerHTML = '<p style="color: #666;">⏳ Enviando email de prueba...</p>';
        
        jQuery.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'gp_test_email'
            },
            success: function(response) {
                if (response.success) {
                    resultDiv.innerHTML = '<p style="color: green;">✅ ' + response.data.message + '</p>';
                } else {
                    resultDiv.innerHTML = '<p style="color: red;">❌ ' + response.data.message + '</p>';
                }
            },
            error: function() {
                resultDiv.innerHTML = '<p style="color: red;">❌ Error en la petición AJAX</p>';
            }
        });
    }
    
    function gpCreateTestRequest() {
        var resultDiv = document.getElementById('create-test-result');
        resultDiv.innerHTML = '<p style="color: #666;">⏳ Creando solicitud de prueba...</p>';
        
        jQuery.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'gp_create_test_request'
            },
            success: function(response) {
                if (response.success) {
                    resultDiv.innerHTML = '<p style="color: green;">✅ ' + response.data.message + '</p>' +
                        '<p><strong>ID:</strong> ' + response.data.post_id + '</p>' +
                        '<p><strong>Consecutivo:</strong> ' + response.data.consecutive + '</p>' +
                        '<p><a href="' + response.data.edit_link + '" target="_blank" class="button">Ver Solicitud</a></p>';
                } else {
                    resultDiv.innerHTML = '<p style="color: red;">❌ ' + response.data.message + '</p>';
                }
            },
            error: function() {
                resultDiv.innerHTML = '<p style="color: red;">❌ Error en la petición AJAX</p>';
            }
        });
    }
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('gp_debug_panel', 'gp_debug_panel_shortcode');

// ======================================================================
// AJAX HANDLERS PARA PANEL DE DEPURACIÓN
// ======================================================================

add_action('wp_ajax_gp_test_email', 'gp_test_email_ajax');
function gp_test_email_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Acceso denegado'));
    }
    
    $result = gp_test_email_configuration();
    
    if ($result['success']) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error($result);
    }
}

add_action('wp_ajax_gp_create_test_request', 'gp_create_test_request_ajax');
function gp_create_test_request_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Acceso denegado'));
    }
    
    $result = gp_create_test_warranty_request();
    
    if ($result['success']) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error($result);
    }
}
