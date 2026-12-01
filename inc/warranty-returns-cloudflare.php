<?php
/**
 * Integración con Cloudflare CDN
 * Sistema de Garantías y Devoluciones
 * 
 * Este módulo permite subir archivos directamente a Cloudflare R2/Images
 * para optimizar el almacenamiento y la entrega de contenido.
 */

// ======================================================================
// CONFIGURACIÓN DE CLOUDFLARE
// ======================================================================

/**
 * Obtener configuración de Cloudflare desde opciones de WordPress
 */
function gp_get_cloudflare_config() {
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    
    return array(
        'enabled' => isset($OPTIONS['cloudflare_enabled']) ? $OPTIONS['cloudflare_enabled'] : false,
        'account_id' => isset($OPTIONS['cloudflare_account_id']) ? $OPTIONS['cloudflare_account_id'] : '',
        'api_token' => isset($OPTIONS['cloudflare_api_token']) ? $OPTIONS['cloudflare_api_token'] : '',
        'bucket_name' => isset($OPTIONS['cloudflare_bucket_name']) ? $OPTIONS['cloudflare_bucket_name'] : '',
        'public_url' => isset($OPTIONS['cloudflare_public_url']) ? $OPTIONS['cloudflare_public_url'] : '',
        // Credenciales S3 para R2
        'access_key_id' => isset($OPTIONS['cloudflare_access_key_id']) ? $OPTIONS['cloudflare_access_key_id'] : '',
        'secret_access_key' => isset($OPTIONS['cloudflare_secret_access_key']) ? $OPTIONS['cloudflare_secret_access_key'] : '',
        's3_endpoint' => isset($OPTIONS['cloudflare_s3_endpoint']) ? $OPTIONS['cloudflare_s3_endpoint'] : '',
    );
}

// ======================================================================
// SUBIDA DE ARCHIVOS A CLOUDFLARE
// ======================================================================

/**
 * Subir archivo a Cloudflare R2 usando S3 API
 */
function gp_upload_to_cloudflare($file_path, $file_name, $mime_type) {
    $config = gp_get_cloudflare_config();
    
    // Verificar que Cloudflare S3 esté configurado
    if (!$config['enabled'] || empty($config['access_key_id']) || empty($config['secret_access_key']) || empty($config['s3_endpoint'])) {
        error_log('GP Cloudflare: S3 not configured - missing credentials');
        return false;
    }
    
    // Preparar el archivo
    if (!file_exists($file_path)) {
        error_log('GP Cloudflare: File not found - ' . $file_path);
        return false;
    }
    
    $file_content = file_get_contents($file_path);
    if ($file_content === false) {
        error_log('GP Cloudflare: Cannot read file');
        return false;
    }
    
    // Generar nombre único con estructura de carpetas
    $year_month = date('Y/m');
    $unique_name = $year_month . '/' . uniqid() . '_' . sanitize_file_name($file_name);
    
    // Endpoint S3
    $endpoint = rtrim($config['s3_endpoint'], '/');
    $bucket = $config['bucket_name'];
    $url = $endpoint . '/' . $bucket . '/' . $unique_name;
    
    // Generar firma AWS Signature V4
    $headers = gp_generate_s3_headers('PUT', $url, $mime_type, $file_content, $config);
    
    // Hacer request con cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $file_content);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    error_log('GP Cloudflare S3: HTTP ' . $http_code . ' - Response: ' . substr($response, 0, 500));
    
    // Verificar respuesta
    if ($http_code >= 200 && $http_code < 300) {
        // Construir URL pública
        $public_url = rtrim($config['public_url'], '/') . '/' . $unique_name;
        
        error_log('GP Cloudflare S3: Upload successful - ' . $public_url);
        
        return array(
            'success' => true,
            'url' => $public_url,
            'filename' => $unique_name,
            'original_filename' => $file_name
        );
    }
    
    error_log('GP Cloudflare S3: Upload failed - HTTP ' . $http_code . ' - Error: ' . $curl_error);
    return false;
}

/**
 * Generar headers con firma AWS Signature V4 para S3
 */
function gp_generate_s3_headers($method, $url, $content_type, $content, $config) {
    $access_key = $config['access_key_id'];
    $secret_key = $config['secret_access_key'];
    
    $timestamp = gmdate('Ymd\THis\Z');
    $date = gmdate('Ymd');
    
    // Parse URL
    $parsed_url = parse_url($url);
    $host = $parsed_url['host'];
    $path = isset($parsed_url['path']) ? $parsed_url['path'] : '/';
    
    // SHA256 hash del contenido
    $content_hash = hash('sha256', $content);
    
    // Headers canonizados
    $headers = array(
        'host' => $host,
        'x-amz-content-sha256' => $content_hash,
        'x-amz-date' => $timestamp
    );
    
    if ($content_type) {
        $headers['content-type'] = $content_type;
    }
    
    // Crear canonical request
    $canonical_headers = '';
    $signed_headers = '';
    foreach ($headers as $key => $value) {
        $canonical_headers .= strtolower($key) . ':' . trim($value) . "\n";
        $signed_headers .= strtolower($key) . ';';
    }
    $signed_headers = rtrim($signed_headers, ';');
    
    $canonical_request = implode("\n", array(
        $method,
        $path,
        '', // query string
        $canonical_headers,
        $signed_headers,
        $content_hash
    ));
    
    // Scope y string to sign
    $region = 'auto';
    $service = 's3';
    $scope = $date . '/' . $region . '/' . $service . '/aws4_request';
    
    $string_to_sign = "AWS4-HMAC-SHA256\n" . $timestamp . "\n" . $scope . "\n" . hash('sha256', $canonical_request);
    
    // Calcular firma
    $date_key = hash_hmac('sha256', $date, 'AWS4' . $secret_key, true);
    $region_key = hash_hmac('sha256', $region, $date_key, true);
    $service_key = hash_hmac('sha256', $service, $region_key, true);
    $signing_key = hash_hmac('sha256', 'aws4_request', $service_key, true);
    $signature = hash_hmac('sha256', $string_to_sign, $signing_key);
    
    // Authorization header
    $auth_header = 'AWS4-HMAC-SHA256 Credential=' . $access_key . '/' . $scope . ', SignedHeaders=' . $signed_headers . ', Signature=' . $signature;
    
    // Preparar headers para cURL
    $curl_headers = array(
        'Authorization: ' . $auth_header,
        'x-amz-content-sha256: ' . $content_hash,
        'x-amz-date: ' . $timestamp,
        'Host: ' . $host
    );
    
    if ($content_type) {
        $curl_headers[] = 'Content-Type: ' . $content_type;
    }
    
    return $curl_headers;
}

/**
 * Subir imagen a Cloudflare R2 (S3)
 * Las imágenes se almacenan en R2 con las mismas credenciales S3
 */
function gp_upload_image_to_cloudflare($file_path, $file_name) {
    // Verificar que sea una imagen
    $image_info = getimagesize($file_path);
    if ($image_info === false) {
        return false;
    }
    
    // Usar la misma función de upload de S3
    $result = gp_upload_to_cloudflare($file_path, $file_name, $image_info['mime']);
    
    if ($result && $result['success']) {
        return array(
            'success' => true,
            'url' => $result['url'],
            'id' => $result['filename'],
            'filename' => $file_name
        );
    }
    
    return false;
}

// ======================================================================
// MANEJO MEJORADO DE ARCHIVOS CON CLOUDFLARE
// ======================================================================

/**
 * Obtener el directorio personalizado para archivos de garantías/devoluciones
 */
function gp_get_custom_upload_dir() {
    $upload_dir = wp_upload_dir();
    $custom_dir = $upload_dir['basedir'] . '/warranty-returns';
    $custom_url = $upload_dir['baseurl'] . '/warranty-returns';
    
    // Crear directorio si no existe
    if (!file_exists($custom_dir)) {
        wp_mkdir_p($custom_dir);
        
        // Crear .htaccess para proteger el directorio (solo acceso directo a archivos)
        $htaccess_content = "Options -Indexes\n";
        $htaccess_content .= "<FilesMatch \"\.(php|php5|phtml|cgi|pl|py)$\">\n";
        $htaccess_content .= "    Order Deny,Allow\n";
        $htaccess_content .= "    Deny from all\n";
        $htaccess_content .= "</FilesMatch>\n";
        file_put_contents($custom_dir . '/.htaccess', $htaccess_content);
        
        // Crear index.php vacío para prevenir listado de directorio
        file_put_contents($custom_dir . '/index.php', '<?php // Silence is golden');
    }
    
    return array(
        'path' => $custom_dir,
        'url' => $custom_url
    );
}

/**
 * Manejo de uploads con soporte para Cloudflare
 * Los archivos se guardan en un directorio personalizado, NO en la biblioteca de medios
 */
function gp_handle_file_uploads_with_cloudflare($files, $post_id) {
    $attachments = array();
    $config = gp_get_cloudflare_config();
    $use_cloudflare = $config['enabled'] && !empty($config['access_key_id']) && !empty($config['secret_access_key']);
    
    error_log('GP Upload: Starting file upload process for post_id: ' . $post_id);
    error_log('GP Upload: Cloudflare enabled raw: ' . var_export($config['enabled'], true));
    error_log('GP Upload: Cloudflare has access_key: ' . (!empty($config['access_key_id']) ? 'yes' : 'no'));
    error_log('GP Upload: Cloudflare has secret_key: ' . (!empty($config['secret_access_key']) ? 'yes' : 'no'));
    error_log('GP Upload: Cloudflare has endpoint: ' . (!empty($config['s3_endpoint']) ? 'yes' : 'no'));
    error_log('GP Upload: Cloudflare will be used: ' . ($use_cloudflare ? 'yes' : 'no'));
    
    // Obtener directorio personalizado
    $custom_upload = gp_get_custom_upload_dir();
    $upload_path = $custom_upload['path'];
    $upload_url = $custom_upload['url'];
    
    // Crear subdirectorio por año/mes para organización
    $year_month = date('Y/m');
    $target_dir = $upload_path . '/' . $year_month;
    $target_url = $upload_url . '/' . $year_month;
    
    if (!file_exists($target_dir)) {
        wp_mkdir_p($target_dir);
    }
    
    // Reorganizar array de archivos
    $file_array = array();
    $file_count = count($files['name']);
    
    error_log('GP Upload: Processing ' . $file_count . ' files');
    
    for ($i = 0; $i < $file_count; $i++) {
        if ($files['error'][$i] == 0) {
            $file_array[] = array(
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i]
            );
            error_log('GP Upload: File ' . $i . ' - ' . $files['name'][$i] . ' (' . $files['size'][$i] . ' bytes)');
        } else {
            error_log('GP Upload: File ' . $i . ' has error: ' . $files['error'][$i]);
        }
    }
    
    // Tipos de archivo permitidos
    $allowed_types = array(
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp',
        'video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/webm',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    );
    
    // Subir cada archivo
    foreach ($file_array as $file) {
        // Validar tipo de archivo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mime_type, $allowed_types)) {
            error_log('GP Upload: File type not allowed - ' . $mime_type);
            continue;
        }
        
        // Generar nombre único para el archivo
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $safe_filename = sanitize_file_name(pathinfo($file['name'], PATHINFO_FILENAME));
        $unique_filename = $safe_filename . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . '/' . $unique_filename;
        
        // Mover archivo al directorio personalizado
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $file_url = $target_url . '/' . $unique_filename;
            $cloudflare_url = null;
            
            // Intentar subir a Cloudflare si está habilitado
            if ($use_cloudflare) {
                // Determinar si es imagen
                $is_image = strpos($mime_type, 'image/') === 0;
                
                if ($is_image) {
                    // Usar Cloudflare Images para imágenes
                    $cf_result = gp_upload_image_to_cloudflare($target_file, $file['name']);
                } else {
                    // Usar Cloudflare R2 para otros archivos
                    $cf_result = gp_upload_to_cloudflare($target_file, $file['name'], $mime_type);
                }
                
                if ($cf_result && $cf_result['success']) {
                    $cloudflare_url = $cf_result['url'];
                }
            }
            
            // Generar un ID único para el archivo (no es un attachment de WordPress)
            $file_id = 'gp_' . $post_id . '_' . uniqid();
            
            $attachments[] = array(
                'id' => $file_id,
                'url' => $cloudflare_url ? $cloudflare_url : $file_url,
                'local_url' => $file_url,
                'local_path' => $target_file,
                'cloudflare_url' => $cloudflare_url,
                'filename' => $unique_filename,
                'original_filename' => $file['name'],
                'type' => $mime_type,
                'size' => filesize($target_file)
            );
            
            error_log('GP Upload: File uploaded successfully - ID: ' . $file_id . ', URL: ' . ($cloudflare_url ? $cloudflare_url : $file_url));
        } else {
            error_log('GP Upload: Failed to move uploaded file - ' . $file['name']);
        }
    }
    
    error_log('GP Upload: Total attachments processed: ' . count($attachments));
    
    return $attachments;
}

// ======================================================================
// AGREGAR CAMPOS DE CONFIGURACIÓN EN SETTINGS
// ======================================================================

/**
 * Agregar campos de Cloudflare a la página de configuración
 */
function gp_add_cloudflare_settings_fields() {
    add_settings_section(
        'gp_cloudflare_section',
        __('Configuración de Cloudflare CDN', 'global'),
        'gp_cloudflare_section_callback',
        'global_settings'
    );
    
    add_settings_field(
        'cloudflare_enabled',
        __('Habilitar Cloudflare', 'global'),
        'gp_cloudflare_enabled_callback',
        'global_settings',
        'gp_cloudflare_section'
    );
    
    add_settings_field(
        'cloudflare_account_id',
        __('Account ID', 'global'),
        'gp_cloudflare_account_id_callback',
        'global_settings',
        'gp_cloudflare_section'
    );
    
    add_settings_field(
        'cloudflare_api_token',
        __('API Token', 'global'),
        'gp_cloudflare_api_token_callback',
        'global_settings',
        'gp_cloudflare_section'
    );
    
    add_settings_field(
        'cloudflare_bucket_name',
        __('Bucket Name (R2)', 'global'),
        'gp_cloudflare_bucket_name_callback',
        'global_settings',
        'gp_cloudflare_section'
    );
    
    add_settings_field(
        'cloudflare_public_url',
        __('Public URL', 'global'),
        'gp_cloudflare_public_url_callback',
        'global_settings',
        'gp_cloudflare_section'
    );
}
add_action('admin_init', 'gp_add_cloudflare_settings_fields');

function gp_cloudflare_section_callback() {
    echo '<p>' . __('Configure la integración con Cloudflare para almacenamiento y entrega optimizada de archivos.', 'global') . '</p>';
    echo '<p><small>' . __('Nota: Si no configura Cloudflare, los archivos se almacenarán localmente en WordPress.', 'global') . '</small></p>';
}

function gp_cloudflare_enabled_callback() {
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $checked = isset($OPTIONS['cloudflare_enabled']) && $OPTIONS['cloudflare_enabled'] ? 'checked' : '';
    echo '<input type="checkbox" name="global_option_name[cloudflare_enabled]" value="1" ' . $checked . '>';
}

function gp_cloudflare_account_id_callback() {
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $value = isset($OPTIONS['cloudflare_account_id']) ? $OPTIONS['cloudflare_account_id'] : '';
    echo '<input type="text" name="global_option_name[cloudflare_account_id]" value="' . esc_attr($value) . '" class="regular-text">';
}

function gp_cloudflare_api_token_callback() {
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $value = isset($OPTIONS['cloudflare_api_token']) ? $OPTIONS['cloudflare_api_token'] : '';
    echo '<input type="password" name="global_option_name[cloudflare_api_token]" value="' . esc_attr($value) . '" class="regular-text">';
}

function gp_cloudflare_bucket_name_callback() {
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $value = isset($OPTIONS['cloudflare_bucket_name']) ? $OPTIONS['cloudflare_bucket_name'] : '';
    echo '<input type="text" name="global_option_name[cloudflare_bucket_name]" value="' . esc_attr($value) . '" class="regular-text">';
    echo '<p class="description">' . __('Nombre del bucket de Cloudflare R2 para archivos.', 'global') . '</p>';
}

function gp_cloudflare_public_url_callback() {
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $value = isset($OPTIONS['cloudflare_public_url']) ? $OPTIONS['cloudflare_public_url'] : '';
    echo '<input type="text" name="global_option_name[cloudflare_public_url]" value="' . esc_attr($value) . '" class="regular-text">';
    echo '<p class="description">' . __('URL pública del bucket (ej: https://pub-xxxxx.r2.dev)', 'global') . '</p>';
}

// ======================================================================
// LIMPIEZA DE ARCHIVOS AL ELIMINAR SOLICITUD
// ======================================================================

/**
 * Eliminar archivos del directorio personalizado cuando se elimina una solicitud
 */
function gp_delete_attachments_on_post_delete($post_id) {
    // Verificar que sea un post de garantía/devolución
    if (get_post_type($post_id) !== 'gp_warranty_return') {
        return;
    }
    
    $attachments = get_post_meta($post_id, '_gp_attachments', true);
    
    if ($attachments && is_array($attachments)) {
        foreach ($attachments as $attachment) {
            // Eliminar archivo local si existe
            if (isset($attachment['local_path']) && file_exists($attachment['local_path'])) {
                @unlink($attachment['local_path']);
                error_log('GP Cleanup: Deleted file - ' . $attachment['local_path']);
            }
        }
    }
}
add_action('before_delete_post', 'gp_delete_attachments_on_post_delete');

// ======================================================================
// REEMPLAZAR FUNCIÓN DE UPLOAD EN FORMS
// ======================================================================

// Sobrescribir la función de upload si Cloudflare está habilitado
if (!function_exists('gp_handle_file_uploads')) {
    function gp_handle_file_uploads($files, $post_id) {
        return gp_handle_file_uploads_with_cloudflare($files, $post_id);
    }
}
