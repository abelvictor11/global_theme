<?php
/**
 * TEST AJAX - Sistema de Garantías
 * 
 * Este archivo simula el envío del formulario para ver dónde falla
 * 
 * INSTRUCCIONES:
 * 1. Sube este archivo a la raíz de WordPress
 * 2. Visita: https://tu-sitio.com/test-ajax-garantias.php
 */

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
    <title>Test AJAX - Garantías</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #0073aa; }
        .test-section { background: #f9f9f9; padding: 20px; margin: 20px 0; border-radius: 5px; border-left: 4px solid #0073aa; }
        .result { margin-top: 20px; padding: 15px; border-radius: 5px; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        .info { background: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; }
        button { background: #0073aa; color: white; border: none; padding: 12px 24px; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #005a87; }
        .code { background: #f4f4f4; padding: 10px; border-left: 3px solid #0073aa; font-family: monospace; margin: 10px 0; overflow-x: auto; white-space: pre-wrap; }
        .loading { display: none; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test AJAX - Sistema de Garantías</h1>
        
        <div class="test-section">
            <h2>Test 1: Verificar Nonce</h2>
            <p>Verifica que el nonce se genere correctamente.</p>
            <?php
            $nonce = wp_create_nonce('gp_forms_nonce');
            $verify = wp_verify_nonce($nonce, 'gp_forms_nonce');
            ?>
            <div class="code">
                Nonce generado: <?php echo $nonce; ?><br>
                Verificación: <?php echo $verify ? '✅ VÁLIDO' : '❌ INVÁLIDO'; ?>
            </div>
        </div>
        
        <div class="test-section">
            <h2>Test 2: Verificar Hook AJAX</h2>
            <p>Verifica que los hooks AJAX estén registrados.</p>
            <?php
            global $wp_filter;
            $hooks_ok = true;
            $hooks_status = array();
            
            $required_hooks = array(
                'wp_ajax_gp_submit_warranty',
                'wp_ajax_nopriv_gp_submit_warranty',
                'wp_ajax_gp_search_products',
                'wp_ajax_nopriv_gp_search_products'
            );
            
            foreach ($required_hooks as $hook) {
                $exists = isset($wp_filter[$hook]);
                $hooks_status[$hook] = $exists;
                if (!$exists) $hooks_ok = false;
            }
            ?>
            <div class="code">
                <?php foreach ($hooks_status as $hook => $exists): ?>
                    <?php echo $exists ? '✅' : '❌'; ?> <?php echo $hook; ?><br>
                <?php endforeach; ?>
            </div>
            <?php if (!$hooks_ok): ?>
                <div class="result error">
                    ⚠️ Algunos hooks no están registrados. Verifica que los archivos se hayan incluido correctamente en functions.php
                </div>
            <?php endif; ?>
        </div>
        
        <div class="test-section">
            <h2>Test 3: Crear Solicitud de Prueba (Directo)</h2>
            <p>Crea una solicitud directamente sin AJAX para verificar que la base de datos funciona.</p>
            <button onclick="testDirectCreate()">Crear Solicitud Directa</button>
            <div id="direct-result" class="result" style="display:none;"></div>
            <div class="loading" id="direct-loading">⏳ Creando...</div>
        </div>
        
        <div class="test-section">
            <h2>Test 4: Simular Envío AJAX</h2>
            <p>Simula el envío del formulario vía AJAX como lo haría el navegador.</p>
            <button onclick="testAjaxSubmit()">Enviar Formulario AJAX</button>
            <div id="ajax-result" class="result" style="display:none;"></div>
            <div class="loading" id="ajax-loading">⏳ Enviando...</div>
        </div>
        
        <div class="test-section">
            <h2>Test 5: Ver Últimas Solicitudes</h2>
            <button onclick="loadRequests()">Cargar Solicitudes</button>
            <div id="requests-result" class="result" style="display:none;"></div>
            <div class="loading" id="requests-loading">⏳ Cargando...</div>
        </div>
        
        <div class="test-section">
            <h2>📋 Logs del Sistema</h2>
            <p>Revisa el archivo de logs para ver errores:</p>
            <div class="code">
                Ubicación: wp-content/debug.log<br>
                <?php
                $log_file = WP_CONTENT_DIR . '/debug.log';
                if (file_exists($log_file)) {
                    $log_size = filesize($log_file);
                    echo "Tamaño: " . number_format($log_size / 1024, 2) . " KB<br>";
                    echo "Última modificación: " . date('Y-m-d H:i:s', filemtime($log_file));
                    
                    // Leer últimas 50 líneas
                    $lines = file($log_file);
                    $last_lines = array_slice($lines, -50);
                    $gp_lines = array_filter($last_lines, function($line) {
                        return strpos($line, 'GP ') !== false;
                    });
                    
                    if (!empty($gp_lines)) {
                        echo "<br><br><strong>Últimas líneas del sistema de garantías:</strong><br>";
                        echo htmlspecialchars(implode('', $gp_lines));
                    }
                } else {
                    echo "❌ Archivo de log no existe. Activa WP_DEBUG_LOG en wp-config.php";
                }
                ?>
            </div>
        </div>
    </div>
    
    <script src="<?php echo includes_url('js/jquery/jquery.min.js'); ?>"></script>
    <script>
    // Test 3: Crear solicitud directa
    function testDirectCreate() {
        var resultDiv = document.getElementById('direct-result');
        var loadingDiv = document.getElementById('direct-loading');
        
        resultDiv.style.display = 'none';
        loadingDiv.style.display = 'block';
        
        jQuery.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'test_direct_create'
            },
            success: function(response) {
                loadingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                
                if (response.success) {
                    resultDiv.className = 'result success';
                    resultDiv.innerHTML = '<strong>✅ Éxito!</strong><br>' + 
                        'Post ID: ' + response.data.post_id + '<br>' +
                        'Consecutivo: ' + response.data.consecutive + '<br>' +
                        '<a href="' + response.data.edit_link + '" target="_blank">Ver en Admin</a>';
                } else {
                    resultDiv.className = 'result error';
                    resultDiv.innerHTML = '<strong>❌ Error:</strong><br>' + response.data.message;
                }
            },
            error: function(xhr, status, error) {
                loadingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                resultDiv.className = 'result error';
                resultDiv.innerHTML = '<strong>❌ Error AJAX:</strong><br>' + error;
            }
        });
    }
    
    // Test 4: Simular envío AJAX
    function testAjaxSubmit() {
        var resultDiv = document.getElementById('ajax-result');
        var loadingDiv = document.getElementById('ajax-loading');
        
        resultDiv.style.display = 'none';
        loadingDiv.style.display = 'block';
        
        var formData = new FormData();
        formData.append('action', 'gp_submit_warranty');
        formData.append('nonce', '<?php echo wp_create_nonce('gp_forms_nonce'); ?>');
        formData.append('customer_name', 'Test Cliente');
        formData.append('customer_email', 'test@example.com');
        formData.append('customer_phone', '1234567890');
        formData.append('customer_id_number', '123456789');
        formData.append('customer_address', 'Dirección Test 123');
        formData.append('customer_city', 'Ciudad Test');
        formData.append('product_id', '0');
        formData.append('product_reference', 'REF-TEST-001');
        formData.append('product_name', 'Producto Test');
        formData.append('purchase_date', '2025-01-27');
        formData.append('invoice_number', 'FAC-TEST-001');
        formData.append('reason', 'Esta es una prueba del sistema AJAX');
        
        jQuery.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                loadingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                
                console.log('Response:', response);
                
                if (response.success) {
                    resultDiv.className = 'result success';
                    resultDiv.innerHTML = '<strong>✅ Éxito!</strong><br>' + response.message;
                } else {
                    resultDiv.className = 'result error';
                    resultDiv.innerHTML = '<strong>❌ Error:</strong><br>' + response.message;
                }
            },
            error: function(xhr, status, error) {
                loadingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                resultDiv.className = 'result error';
                resultDiv.innerHTML = '<strong>❌ Error AJAX:</strong><br>' + error + '<br><br>' +
                    '<strong>Response Text:</strong><br>' + xhr.responseText;
            }
        });
    }
    
    // Test 5: Cargar solicitudes
    function loadRequests() {
        var resultDiv = document.getElementById('requests-result');
        var loadingDiv = document.getElementById('requests-loading');
        
        resultDiv.style.display = 'none';
        loadingDiv.style.display = 'block';
        
        jQuery.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'test_load_requests'
            },
            success: function(response) {
                loadingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                resultDiv.className = 'result info';
                
                if (response.success) {
                    resultDiv.innerHTML = '<strong>📋 Solicitudes encontradas: ' + response.data.count + '</strong><br><br>' +
                        response.data.html;
                } else {
                    resultDiv.innerHTML = '<strong>⚠️ No hay solicitudes</strong>';
                }
            },
            error: function(xhr, status, error) {
                loadingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                resultDiv.className = 'result error';
                resultDiv.innerHTML = '<strong>❌ Error:</strong><br>' + error;
            }
        });
    }
    </script>
</body>
</html>

<?php
// AJAX Handlers para los tests

// Test 3: Crear directamente
add_action('wp_ajax_test_direct_create', function() {
    $result = gp_create_test_warranty_request();
    
    if ($result['success']) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error($result);
    }
});

// Test 5: Cargar solicitudes
add_action('wp_ajax_test_load_requests', function() {
    $requests = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => 10,
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    
    if ($requests->have_posts()) {
        $html = '<table style="width:100%; border-collapse: collapse;">';
        $html .= '<tr style="background:#0073aa; color:white;"><th style="padding:8px;">ID</th><th>Cliente</th><th>Consecutivo</th><th>Fecha</th></tr>';
        
        while ($requests->have_posts()) {
            $requests->the_post();
            $post_id = get_the_ID();
            $consecutive = get_post_meta($post_id, '_gp_consecutive', true);
            
            $html .= '<tr style="border-bottom:1px solid #ddd;">';
            $html .= '<td style="padding:8px;">' . $post_id . '</td>';
            $html .= '<td>' . esc_html(get_the_title()) . '</td>';
            $html .= '<td>' . esc_html($consecutive) . '</td>';
            $html .= '<td>' . get_the_date('Y-m-d H:i') . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</table>';
        wp_reset_postdata();
        
        wp_send_json_success(array(
            'count' => $requests->found_posts,
            'html' => $html
        ));
    } else {
        wp_send_json_error(array('message' => 'No hay solicitudes'));
    }
});
?>
