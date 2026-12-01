<?php
/**
 * Sistema de Notificaciones por Email
 * Garantías y Devoluciones
 */

// ======================================================================
// EMAIL: CONFIRMACIÓN AL CLIENTE
// ======================================================================

function gp_send_confirmation_email($post_id, $consecutive, $customer_email) {
    $customer_name = get_post_meta($post_id, '_gp_customer_name', true);
    $request_type = wp_get_post_terms($post_id, 'gp_request_type', array('fields' => 'names'));
    $request_type_name = !empty($request_type) ? $request_type[0] : 'Solicitud';
    $product_reference = get_post_meta($post_id, '_gp_product_reference', true);
    $product_name = get_post_meta($post_id, '_gp_product_name', true);
    
    $subject = sprintf('[Global Pacific] Confirmación de %s - %s', $request_type_name, $consecutive);
    
    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #0073aa; color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
            .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #0073aa; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            .consecutive { font-size: 24px; font-weight: bold; color: #0073aa; text-align: center; padding: 20px; background: #e8f4f8; border-radius: 5px; margin: 20px 0; }
            .button { display: inline-block; padding: 12px 30px; background: #0073aa; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>Global Pacific S.A.S.</h1>
                <p>Confirmación de ' . esc_html($request_type_name) . '</p>
            </div>
            
            <div class="content">
                <p>Estimado/a <strong>' . esc_html($customer_name) . '</strong>,</p>
                
                <p>Hemos recibido tu solicitud de ' . strtolower(esc_html($request_type_name)) . '. A continuación encontrarás los detalles:</p>
                
                <div class="consecutive">
                    Número de Consecutivo<br>
                    ' . esc_html($consecutive) . '
                </div>
                
                <div class="info-box">
                    <h3>Información del Producto</h3>
                    <p><strong>Referencia:</strong> ' . esc_html($product_reference) . '</p>
                    <p><strong>Producto:</strong> ' . esc_html($product_name) . '</p>
                </div>
                
                <div class="info-box">
                    <h3>¿Qué sigue?</h3>
                    <ol>
                        <li>Nuestro equipo revisará tu solicitud en un plazo máximo de 48 horas hábiles.</li>
                        <li>Recibirás una notificación por email con la respuesta y los pasos a seguir.</li>
                        <li>Puedes usar el número de consecutivo <strong>' . esc_html($consecutive) . '</strong> para hacer seguimiento de tu solicitud.</li>
                    </ol>
                </div>
                
                <p><strong>Importante:</strong> Guarda este número de consecutivo para futuras referencias.</p>
                
                <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
                
                <p>Atentamente,<br>
                <strong>Equipo de Global Pacific S.A.S.</strong></p>
            </div>
            
            <div class="footer">
                <p>Este es un email automático, por favor no respondas a este mensaje.</p>
                <p>&copy; ' . date('Y') . ' Global Pacific S.A.S. Todos los derechos reservados.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    // Obtener email del administrador desde opciones
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $from_email = isset($OPTIONS['email']) ? $OPTIONS['email'] : get_option('admin_email');
    
    $headers[] = 'From: Global Pacific <' . $from_email . '>';
    
    error_log('GP Email: Attempting to send confirmation email');
    error_log('GP Email: To: ' . $customer_email);
    error_log('GP Email: From: ' . $from_email);
    error_log('GP Email: Subject: ' . $subject);
    
    $result = wp_mail($customer_email, $subject, $message, $headers);
    
    if (!$result) {
        error_log('GP Email: wp_mail returned false for confirmation email');
    }
    
    return $result;
}

// ======================================================================
// EMAIL: NOTIFICACIÓN AL ADMINISTRADOR
// ======================================================================

function gp_send_admin_notification($post_id) {
    $consecutive = get_post_meta($post_id, '_gp_consecutive', true);
    $customer_name = get_post_meta($post_id, '_gp_customer_name', true);
    $customer_email = get_post_meta($post_id, '_gp_customer_email', true);
    $customer_phone = get_post_meta($post_id, '_gp_customer_phone', true);
    $request_type = wp_get_post_terms($post_id, 'gp_request_type', array('fields' => 'names'));
    $request_type_name = !empty($request_type) ? $request_type[0] : 'Solicitud';
    $product_reference = get_post_meta($post_id, '_gp_product_reference', true);
    $product_name = get_post_meta($post_id, '_gp_product_name', true);
    $product_quantity = get_post_meta($post_id, '_gp_product_quantity', true);
    $invoice_number = get_post_meta($post_id, '_gp_invoice_number', true);
    $equipment_serial = get_post_meta($post_id, '_gp_equipment_serial', true);
    $reason = get_post_meta($post_id, '_gp_reason', true);
    
    // Emails de administradores (múltiples destinatarios)
    $admin_emails = array(
        'gerencia@globalpacificsas.com',
        'servicioalcliente@globalpacificsas.com'
    );
    
    $subject = sprintf('[Nueva Solicitud] %s - %s', $request_type_name, $consecutive);
    
    $edit_link = admin_url('post.php?post=' . $post_id . '&action=edit');
    
    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #d9534f; color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
            .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #d9534f; }
            .button { display: inline-block; padding: 12px 30px; background: #d9534f; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            table { width: 100%; border-collapse: collapse; }
            table td { padding: 8px; border-bottom: 1px solid #ddd; }
            table td:first-child { font-weight: bold; width: 40%; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>⚠️ Nueva Solicitud Recibida</h1>
                <p>' . esc_html($request_type_name) . ' - ' . esc_html($consecutive) . '</p>
            </div>
            
            <div class="content">
                <p>Se ha recibido una nueva solicitud de ' . strtolower(esc_html($request_type_name)) . ' que requiere tu atención.</p>
                
                <div class="info-box">
                    <h3>Información del Cliente</h3>
                    <table>
                        <tr>
                            <td>Nombre:</td>
                            <td>' . esc_html($customer_name) . '</td>
                        </tr>
                        <tr>
                            <td>Email:</td>
                            <td><a href="mailto:' . esc_attr($customer_email) . '">' . esc_html($customer_email) . '</a></td>
                        </tr>
                        <tr>
                            <td>Teléfono:</td>
                            <td>' . esc_html($customer_phone) . '</td>
                        </tr>
                    </table>
                </div>
                
                <div class="info-box">
                    <h3>Información del Producto</h3>
                    <table>
                        <tr>
                            <td>Referencia:</td>
                            <td>' . esc_html($product_reference) . '</td>
                        </tr>
                        <tr>
                            <td>Producto:</td>
                            <td>' . esc_html($product_name) . '</td>
                        </tr>
                        <tr>
                            <td>Número de Factura:</td>
                            <td><strong>' . esc_html($invoice_number ? $invoice_number : 'N/A') . '</strong></td>
                        </tr>
                        <tr>
                            <td>Cantidad:</td>
                            <td><strong style="font-size: 16px; color: #d9534f;">' . esc_html($product_quantity ? $product_quantity : '1') . '</strong></td>
                        </tr>
                        ' . ($equipment_serial ? '<tr>
                            <td>Serial del Equipo:</td>
                            <td><strong>' . esc_html($equipment_serial) . '</strong></td>
                        </tr>' : '') . '
                    </table>
                </div>
                
                <div class="info-box">
                    <h3>Motivo de la Solicitud</h3>
                    <p>' . nl2br(esc_html($reason)) . '</p>
                </div>
                
                <div style="text-align: center;">
                    <a href="' . esc_url($edit_link) . '" class="button">Ver Solicitud Completa</a>
                </div>
                
                <p><small><strong>Consecutivo:</strong> ' . esc_html($consecutive) . '</small></p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    $headers[] = 'Reply-To: ' . $customer_email;
    
    error_log('GP Email: Attempting to send admin notification to multiple recipients');
    error_log('GP Email: Recipients: ' . implode(', ', $admin_emails));
    error_log('GP Email: Subject: ' . $subject);
    
    // Enviar a todos los administradores
    $result = wp_mail($admin_emails, $subject, $message, $headers);
    
    if (!$result) {
        error_log('GP Email: wp_mail returned false for admin notification');
    } else {
        error_log('GP Email: Admin notification sent successfully to ' . count($admin_emails) . ' recipients');
    }
    
    return $result;
}

// ======================================================================
// EMAIL: RESPUESTA DEL ADMINISTRADOR AL CLIENTE
// ======================================================================

function gp_send_admin_response_notification($post_id) {
    $consecutive = get_post_meta($post_id, '_gp_consecutive', true);
    $customer_name = get_post_meta($post_id, '_gp_customer_name', true);
    $customer_email = get_post_meta($post_id, '_gp_customer_email', true);
    $admin_response = get_post_meta($post_id, '_gp_admin_response', true);
    $request_type = wp_get_post_terms($post_id, 'gp_request_type', array('fields' => 'names'));
    $request_type_name = !empty($request_type) ? $request_type[0] : 'Solicitud';
    $status = wp_get_post_terms($post_id, 'gp_request_status', array('fields' => 'names'));
    $status_name = !empty($status) ? $status[0] : 'Actualizada';
    $product_reference = get_post_meta($post_id, '_gp_product_reference', true);
    $product_name = get_post_meta($post_id, '_gp_product_name', true);
    
    $subject = sprintf('[Global Pacific] Respuesta a tu %s - %s', $request_type_name, $consecutive);
    
    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #5cb85c; color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
            .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #5cb85c; }
            .status-badge { display: inline-block; padding: 5px 15px; background: #5cb85c; color: white; border-radius: 3px; font-weight: bold; }
            .response-box { background: #fff; padding: 20px; margin: 20px 0; border: 2px solid #5cb85c; border-radius: 5px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>Global Pacific S.A.S.</h1>
                <p>Respuesta a tu ' . esc_html($request_type_name) . '</p>
            </div>
            
            <div class="content">
                <p>Estimado/a <strong>' . esc_html($customer_name) . '</strong>,</p>
                
                <p>Hemos revisado tu solicitud y tenemos una respuesta para ti.</p>
                
                <div class="info-box">
                    <p><strong>Consecutivo:</strong> ' . esc_html($consecutive) . '</p>
                    <p><strong>Producto:</strong> ' . esc_html($product_reference) . ' - ' . esc_html($product_name) . '</p>
                    <p><strong>Estado:</strong> <span class="status-badge">' . esc_html($status_name) . '</span></p>
                </div>
                
                <div class="response-box">
                    <h3>Respuesta de Global Pacific:</h3>
                    <p>' . nl2br(esc_html($admin_response)) . '</p>
                </div>
                
                <p>Si tienes alguna pregunta adicional sobre esta respuesta, no dudes en contactarnos.</p>
                
                <p>Atentamente,<br>
                <strong>Equipo de Global Pacific S.A.S.</strong></p>
            </div>
            
            <div class="footer">
                <p>Este es un email automático, por favor no respondas a este mensaje.</p>
                <p>&copy; ' . date('Y') . ' Global Pacific S.A.S. Todos los derechos reservados.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    // Obtener email del administrador desde opciones
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $from_email = isset($OPTIONS['email']) ? $OPTIONS['email'] : get_option('admin_email');
    
    $headers[] = 'From: Global Pacific <' . $from_email . '>';
    
    return wp_mail($customer_email, $subject, $message, $headers);
}

// ======================================================================
// FUNCIÓN AUXILIAR: OBTENER PLANTILLA DE EMAIL
// ======================================================================

function gp_get_email_header($title, $bg_color = '#0073aa') {
    return '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: ' . $bg_color . '; color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
            .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid ' . $bg_color . '; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            .button { display: inline-block; padding: 12px 30px; background: ' . $bg_color . '; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            table { width: 100%; border-collapse: collapse; }
            table td { padding: 8px; border-bottom: 1px solid #ddd; }
            table td:first-child { font-weight: bold; width: 40%; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>' . $title . '</h1>
            </div>
            <div class="content">
    ';
}

function gp_get_email_footer() {
    return '
            </div>
            <div class="footer">
                <p>Este es un email automático, por favor no respondas a este mensaje.</p>
                <p>&copy; ' . date('Y') . ' Global Pacific S.A.S. Todos los derechos reservados.</p>
            </div>
        </div>
    </body>
    </html>
    ';
}
