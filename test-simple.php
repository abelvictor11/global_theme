<?php
/**
 * TEST SIMPLE - Verificar que el código se cargó
 * 
 * Sube este archivo a la raíz de WordPress
 * Visita: https://tu-sitio.com/test-simple.php
 */

require_once('wp-load.php');

if (!current_user_can('manage_options')) {
    die('Solo administradores');
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Test Simple - Garantías</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; border-left: 4px solid #dc3545; }
        .info { background: #d1ecf1; border-left: 4px solid #17a2b8; }
        h1 { color: #0073aa; }
        pre { background: #f4f4f4; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .code { font-family: monospace; background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>🔍 Test Simple - Sistema de Garantías</h1>
    </div>

    <?php
    // Test 1: Verificar que los archivos existen
    echo '<div class="box">';
    echo '<h2>1. Archivos del Sistema</h2>';
    
    $files = array(
        'inc/warranty-returns.php',
        'inc/warranty-returns-forms.php',
        'inc/warranty-returns-emails.php',
        'template/warranty-form.php'
    );
    
    $all_exist = true;
    foreach ($files as $file) {
        $path = get_template_directory() . '/' . $file;
        $exists = file_exists($path);
        echo '<p>' . ($exists ? '✅' : '❌') . ' ' . $file;
        if ($exists) {
            echo ' <span style="color:#666;">(' . number_format(filesize($path)) . ' bytes)</span>';
        }
        echo '</p>';
        if (!$exists) $all_exist = false;
    }
    
    if (!$all_exist) {
        echo '<div class="box error"><strong>⚠️ PROBLEMA:</strong> Algunos archivos no existen. Asegúrate de subir TODOS los archivos del tema.</div>';
    }
    echo '</div>';
    
    // Test 2: Verificar que las funciones existen
    echo '<div class="box">';
    echo '<h2>2. Funciones del Sistema</h2>';
    
    $functions = array(
        'gp_register_warranty_returns_cpt',
        'gp_submit_warranty_ajax',
        'gp_process_traditional_form',
        'gp_generate_consecutive_number',
        'gp_send_confirmation_email'
    );
    
    $all_functions_exist = true;
    foreach ($functions as $func) {
        $exists = function_exists($func);
        echo '<p>' . ($exists ? '✅' : '❌') . ' ' . $func . '()</p>';
        if (!$exists) $all_functions_exist = false;
    }
    
    if (!$all_functions_exist) {
        echo '<div class="box error"><strong>⚠️ PROBLEMA:</strong> Algunas funciones no existen. Los archivos no se cargaron correctamente.</div>';
    }
    echo '</div>';
    
    // Test 3: Verificar Custom Post Type
    echo '<div class="box">';
    echo '<h2>3. Custom Post Type</h2>';
    
    $cpt_exists = post_type_exists('gp_warranty_return');
    if ($cpt_exists) {
        echo '<div class="box success">✅ Custom Post Type "gp_warranty_return" está registrado</div>';
    } else {
        echo '<div class="box error">❌ Custom Post Type NO está registrado</div>';
        echo '<p><strong>Solución:</strong> Ve a Ajustes > Enlaces permanentes > Guardar cambios</p>';
    }
    echo '</div>';
    
    // Test 4: Verificar hooks
    echo '<div class="box">';
    echo '<h2>4. Hooks Registrados</h2>';
    
    global $wp_filter;
    
    $hooks_to_check = array(
        'template_redirect' => 'gp_process_traditional_form',
        'wp_ajax_gp_submit_warranty' => 'gp_submit_warranty_ajax',
        'wp_ajax_nopriv_gp_submit_warranty' => 'gp_submit_warranty_ajax'
    );
    
    foreach ($hooks_to_check as $hook => $expected_function) {
        if (isset($wp_filter[$hook])) {
            $found = false;
            foreach ($wp_filter[$hook]->callbacks as $priority => $callbacks) {
                foreach ($callbacks as $callback) {
                    if (is_array($callback['function'])) {
                        $func_name = get_class($callback['function'][0]) . '::' . $callback['function'][1];
                    } else {
                        $func_name = $callback['function'];
                    }
                    if (strpos($func_name, $expected_function) !== false || strpos($func_name, 'gp_') !== false) {
                        $found = true;
                        echo '<p>✅ ' . $hook . ' → ' . $func_name . '</p>';
                        break 2;
                    }
                }
            }
            if (!$found) {
                echo '<p>⚠️ ' . $hook . ' existe pero no tiene la función esperada</p>';
            }
        } else {
            echo '<p>❌ ' . $hook . ' NO está registrado</p>';
        }
    }
    echo '</div>';
    
    // Test 5: Probar creación de post directamente
    echo '<div class="box">';
    echo '<h2>5. Test de Creación de Post</h2>';
    
    if (isset($_GET['create_test'])) {
        echo '<div class="box info">⏳ Creando post de prueba...</div>';
        
        $test_post = array(
            'post_title' => 'TEST - ' . date('Y-m-d H:i:s'),
            'post_content' => 'Post de prueba del sistema de garantías',
            'post_status' => 'publish',
            'post_type' => 'gp_warranty_return'
        );
        
        $post_id = wp_insert_post($test_post);
        
        if (is_wp_error($post_id)) {
            echo '<div class="box error">❌ Error: ' . $post_id->get_error_message() . '</div>';
        } elseif ($post_id) {
            update_post_meta($post_id, '_gp_consecutive', 'TEST-' . time());
            update_post_meta($post_id, '_gp_customer_name', 'Cliente Test');
            update_post_meta($post_id, '_gp_customer_email', 'test@example.com');
            
            echo '<div class="box success">';
            echo '<p>✅ Post creado exitosamente!</p>';
            echo '<p><strong>ID:</strong> ' . $post_id . '</p>';
            echo '<p><a href="' . admin_url('post.php?post=' . $post_id . '&action=edit') . '" target="_blank">Ver en Admin</a></p>';
            echo '</div>';
        } else {
            echo '<div class="box error">❌ wp_insert_post retornó 0</div>';
        }
    } else {
        echo '<p><a href="?create_test=1" class="button">Crear Post de Prueba</a></p>';
    }
    echo '</div>';
    
    // Test 6: Información del tema
    echo '<div class="box">';
    echo '<h2>6. Información del Tema</h2>';
    echo '<pre>';
    echo 'Tema: ' . wp_get_theme()->get('Name') . "\n";
    echo 'Versión: ' . wp_get_theme()->get('Version') . "\n";
    echo 'Directorio: ' . get_template_directory() . "\n";
    echo 'WordPress: ' . get_bloginfo('version') . "\n";
    echo 'PHP: ' . PHP_VERSION . "\n";
    echo '</pre>';
    echo '</div>';
    
    // Test 7: Simular envío de formulario
    echo '<div class="box">';
    echo '<h2>7. Simular Envío de Formulario</h2>';
    echo '<form method="POST" action="">';
    echo '<input type="hidden" name="gp_warranty_submit" value="1">';
    echo '<input type="hidden" name="website" value="">';
    echo '<input type="text" name="customer_name" value="Test Cliente" required><br><br>';
    echo '<input type="email" name="customer_email" value="test@example.com" required><br><br>';
    echo '<input type="tel" name="customer_phone" value="1234567890" required><br><br>';
    echo '<input type="text" name="customer_id_number" value="123456789" required><br><br>';
    echo '<input type="text" name="customer_address" value="Dirección Test" required><br><br>';
    echo '<input type="text" name="customer_city" value="Ciudad Test" required><br><br>';
    echo '<input type="text" name="product_reference" value="REF-TEST" required><br><br>';
    echo '<input type="text" name="product_name" value="Producto Test" required><br><br>';
    echo '<input type="date" name="purchase_date" value="' . date('Y-m-d') . '" required><br><br>';
    echo '<textarea name="reason" required>Motivo de prueba</textarea><br><br>';
    echo '<button type="submit">Enviar Formulario de Prueba</button>';
    echo '</form>';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gp_warranty_submit'])) {
        echo '<div class="box info">';
        echo '<h3>📨 Formulario Recibido</h3>';
        echo '<p>El formulario se envió correctamente. Si ves este mensaje pero no se creó la solicitud, el problema está en la función gp_process_traditional_form().</p>';
        echo '<pre>';
        print_r($_POST);
        echo '</pre>';
        echo '</div>';
    }
    echo '</div>';
    ?>
    
    <div class="box">
        <h2>📋 Resumen</h2>
        <?php if ($all_exist && $all_functions_exist && $cpt_exists): ?>
            <div class="box success">
                <h3>✅ Todo parece estar correcto</h3>
                <p>El sistema debería funcionar. Si el formulario no guarda:</p>
                <ol>
                    <li>Usa el formulario de arriba para hacer una prueba</li>
                    <li>Revisa si aparece el mensaje "Formulario Recibido"</li>
                    <li>Verifica que se creó el post en el admin</li>
                </ol>
            </div>
        <?php else: ?>
            <div class="box error">
                <h3>❌ Hay problemas que resolver</h3>
                <p>Revisa los errores marcados arriba.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <style>
        .button {
            display: inline-block;
            padding: 10px 20px;
            background: #0073aa;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .button:hover {
            background: #005a87;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 12px 24px;
            background: #0073aa;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #005a87;
        }
    </style>
</body>
</html>
