<?php
/**
 * Metaboxes para Slides
 * Campos personalizados para gestionar slides del homepage
 */

// Agregar metaboxes
function global_add_slide_metaboxes() {
    add_meta_box(
        'slide_settings',
        __('Configuración del Slide', 'global'),
        'global_slide_settings_callback',
        'slide',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'global_add_slide_metaboxes');

// Callback del metabox principal
function global_slide_settings_callback($post) {
    wp_nonce_field('global_save_slide_meta', 'global_slide_meta_nonce');
    
    // Obtener valores actuales
    $slide_type = get_post_meta($post->ID, '_slide_type', true);
    $slide_active = get_post_meta($post->ID, '_slide_active', true);
    $slide_order = get_post_meta($post->ID, '_slide_order', true);
    $slide_link = get_post_meta($post->ID, '_slide_link', true);
    $slide_link_target = get_post_meta($post->ID, '_slide_link_target', true);
    
    // Imágenes
    $img_desktop = get_post_meta($post->ID, '_slide_image_desktop', true);
    $img_mobile = get_post_meta($post->ID, '_slide_image_mobile', true);
    
    // Video
    $video_desktop = get_post_meta($post->ID, '_slide_video_desktop', true);
    $video_mobile = get_post_meta($post->ID, '_slide_video_mobile', true);
    $video_poster = get_post_meta($post->ID, '_slide_video_poster', true);
    
    // Valores por defecto
    if (empty($slide_type)) $slide_type = 'image';
    if (empty($slide_active)) $slide_active = '1';
    if (empty($slide_order)) $slide_order = '0';
    if (empty($slide_link_target)) $slide_link_target = '_self';
    ?>
    
    <style>
    .slide-metabox {
        padding: 20px 0;
    }
    .slide-field {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e5e5e5;
    }
    .slide-field:last-child {
        border-bottom: none;
    }
    .slide-field label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }
    .slide-field input[type="text"],
    .slide-field input[type="url"],
    .slide-field input[type="number"],
    .slide-field select {
        width: 100%;
        max-width: 500px;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .slide-field input[type="number"] {
        max-width: 100px;
    }
    .slide-field-description {
        font-size: 13px;
        color: #666;
        margin-top: 5px;
        font-style: italic;
    }
    .slide-image-preview {
        margin-top: 10px;
        max-width: 400px;
    }
    .slide-image-preview img {
        max-width: 100%;
        height: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px;
        background: #fff;
    }
    .slide-button {
        margin-top: 10px;
        margin-right: 10px;
    }
    .slide-type-content {
        display: none;
        margin-top: 20px;
        padding: 20px;
        background: #f9f9f9;
        border-radius: 4px;
    }
    .slide-type-content.active {
        display: block;
    }
    .slide-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }
    .slide-tab {
        padding: 10px 20px;
        background: #f0f0f0;
        border: 1px solid #ddd;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .slide-tab:hover {
        background: #e0e0e0;
    }
    .slide-tab.active {
        background: #0073aa;
        color: #fff;
        border-color: #0073aa;
    }
    .slide-status-active {
        display: inline-block;
        padding: 4px 12px;
        background: #46b450;
        color: #fff;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }
    .slide-status-inactive {
        display: inline-block;
        padding: 4px 12px;
        background: #dc3232;
        color: #fff;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }
    </style>
    
    <div class="slide-metabox">
        
        <!-- Estado y Orden -->
        <div class="slide-field">
            <label>
                <input type="checkbox" name="slide_active" value="1" <?php checked($slide_active, '1'); ?>>
                <strong><?php _e('Slide Activo', 'global'); ?></strong>
                <?php if ($slide_active === '1'): ?>
                    <span class="slide-status-active">ACTIVO</span>
                <?php else: ?>
                    <span class="slide-status-inactive">INACTIVO</span>
                <?php endif; ?>
            </label>
            <p class="slide-field-description">
                <?php _e('Desactiva el slide para ocultarlo del homepage sin eliminarlo.', 'global'); ?>
            </p>
        </div>
        
        <div class="slide-field">
            <label for="slide_order"><?php _e('Orden del Slide', 'global'); ?></label>
            <input type="number" id="slide_order" name="slide_order" value="<?php echo esc_attr($slide_order); ?>" min="0" step="1">
            <p class="slide-field-description">
                <?php _e('Número para ordenar los slides (menor número = aparece primero).', 'global'); ?>
            </p>
        </div>
        
        <!-- Tipo de Slide -->
        <div class="slide-field">
            <label for="slide_type"><?php _e('Tipo de Slide', 'global'); ?></label>
            <select id="slide_type" name="slide_type">
                <option value="image" <?php selected($slide_type, 'image'); ?>><?php _e('Imagen', 'global'); ?></option>
                <option value="video" <?php selected($slide_type, 'video'); ?>><?php _e('Video', 'global'); ?></option>
            </select>
            <p class="slide-field-description">
                <?php _e('Selecciona si este slide es una imagen o un video.', 'global'); ?>
            </p>
        </div>
        
        <!-- Contenido de Imagen -->
        <div id="slide-content-image" class="slide-type-content <?php echo $slide_type === 'image' ? 'active' : ''; ?>">
            <h3><?php _e('Imágenes del Slide', 'global'); ?></h3>
            
            <!-- Imagen Desktop -->
            <div class="slide-field">
                <label for="slide_image_desktop"><?php _e('Imagen Desktop', 'global'); ?></label>
                <input type="url" id="slide_image_desktop" name="slide_image_desktop" value="<?php echo esc_url($img_desktop); ?>" placeholder="https://">
                <button type="button" class="button slide-button upload-image-button" data-target="slide_image_desktop"><?php _e('Subir Imagen', 'global'); ?></button>
                <?php if ($img_desktop): ?>
                    <button type="button" class="button slide-button remove-image-button" data-target="slide_image_desktop"><?php _e('Remover', 'global'); ?></button>
                <?php endif; ?>
                <p class="slide-field-description">
                    <?php _e('Imagen que se mostrará en pantallas grandes (recomendado: 1920x800px).', 'global'); ?>
                </p>
                <?php if ($img_desktop): ?>
                    <div class="slide-image-preview">
                        <img src="<?php echo esc_url($img_desktop); ?>" alt="Preview Desktop">
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Imagen Mobile -->
            <div class="slide-field">
                <label for="slide_image_mobile"><?php _e('Imagen Mobile (Opcional)', 'global'); ?></label>
                <input type="url" id="slide_image_mobile" name="slide_image_mobile" value="<?php echo esc_url($img_mobile); ?>" placeholder="https://">
                <button type="button" class="button slide-button upload-image-button" data-target="slide_image_mobile"><?php _e('Subir Imagen', 'global'); ?></button>
                <?php if ($img_mobile): ?>
                    <button type="button" class="button slide-button remove-image-button" data-target="slide_image_mobile"><?php _e('Remover', 'global'); ?></button>
                <?php endif; ?>
                <p class="slide-field-description">
                    <?php _e('Imagen optimizada para móviles (recomendado: 768x1024px). Si está vacía, se usará la imagen desktop.', 'global'); ?>
                </p>
                <?php if ($img_mobile): ?>
                    <div class="slide-image-preview">
                        <img src="<?php echo esc_url($img_mobile); ?>" alt="Preview Mobile">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Contenido de Video -->
        <div id="slide-content-video" class="slide-type-content <?php echo $slide_type === 'video' ? 'active' : ''; ?>">
            <h3><?php _e('Videos del Slide', 'global'); ?></h3>
            
            <!-- Video Desktop -->
            <div class="slide-field">
                <label for="slide_video_desktop"><?php _e('Video Desktop (URL)', 'global'); ?></label>
                <input type="url" id="slide_video_desktop" name="slide_video_desktop" value="<?php echo esc_url($video_desktop); ?>" placeholder="https://">
                <button type="button" class="button slide-button upload-video-button" data-target="slide_video_desktop"><?php _e('Subir Video', 'global'); ?></button>
                <p class="slide-field-description">
                    <?php _e('URL del video MP4 para desktop. Sube el video a la biblioteca de medios y pega la URL aquí.', 'global'); ?>
                </p>
            </div>
            
            <!-- Video Mobile -->
            <div class="slide-field">
                <label for="slide_video_mobile"><?php _e('Video Mobile (URL - Opcional)', 'global'); ?></label>
                <input type="url" id="slide_video_mobile" name="slide_video_mobile" value="<?php echo esc_url($video_mobile); ?>" placeholder="https://">
                <button type="button" class="button slide-button upload-video-button" data-target="slide_video_mobile"><?php _e('Subir Video', 'global'); ?></button>
                <p class="slide-field-description">
                    <?php _e('Video optimizado para móviles. Si está vacío, se usará el video desktop.', 'global'); ?>
                </p>
            </div>
            
            <!-- Poster del Video -->
            <div class="slide-field">
                <label for="slide_video_poster"><?php _e('Imagen Poster (mientras carga el video)', 'global'); ?></label>
                <input type="url" id="slide_video_poster" name="slide_video_poster" value="<?php echo esc_url($video_poster); ?>" placeholder="https://">
                <button type="button" class="button slide-button upload-image-button" data-target="slide_video_poster"><?php _e('Subir Imagen', 'global'); ?></button>
                <?php if ($video_poster): ?>
                    <button type="button" class="button slide-button remove-image-button" data-target="slide_video_poster"><?php _e('Remover', 'global'); ?></button>
                <?php endif; ?>
                <p class="slide-field-description">
                    <?php _e('Imagen que se muestra antes de que el video comience a reproducirse.', 'global'); ?>
                </p>
                <?php if ($video_poster): ?>
                    <div class="slide-image-preview">
                        <img src="<?php echo esc_url($video_poster); ?>" alt="Preview Poster">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Enlace del Slide -->
        <div class="slide-field">
            <label for="slide_link"><?php _e('Enlace del Slide (Opcional)', 'global'); ?></label>
            <input type="url" id="slide_link" name="slide_link" value="<?php echo esc_url($slide_link); ?>" placeholder="https://">
            <p class="slide-field-description">
                <?php _e('URL a la que redirigirá el slide al hacer clic. Deja vacío si no quieres que sea clickeable.', 'global'); ?>
            </p>
        </div>
        
        <div class="slide-field">
            <label for="slide_link_target"><?php _e('Abrir enlace en', 'global'); ?></label>
            <select id="slide_link_target" name="slide_link_target">
                <option value="_self" <?php selected($slide_link_target, '_self'); ?>><?php _e('Misma ventana', 'global'); ?></option>
                <option value="_blank" <?php selected($slide_link_target, '_blank'); ?>><?php _e('Nueva ventana', 'global'); ?></option>
            </select>
        </div>
        
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        // Cambiar entre tipos de slide
        $('#slide_type').on('change', function() {
            var type = $(this).val();
            $('.slide-type-content').removeClass('active');
            $('#slide-content-' + type).addClass('active');
        });
        
        // Media Uploader para imágenes
        var mediaUploader;
        
        $('.upload-image-button').on('click', function(e) {
            e.preventDefault();
            var button = $(this);
            var targetInput = button.data('target');
            
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media({
                title: '<?php _e('Seleccionar Imagen', 'global'); ?>',
                button: {
                    text: '<?php _e('Usar esta imagen', 'global'); ?>'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#' + targetInput).val(attachment.url);
                
                // Mostrar preview
                var preview = $('#' + targetInput).siblings('.slide-image-preview');
                if (preview.length === 0) {
                    preview = $('<div class="slide-image-preview"></div>');
                    $('#' + targetInput).parent().append(preview);
                }
                preview.html('<img src="' + attachment.url + '" alt="Preview">');
                
                // Agregar botón de remover
                if ($('#' + targetInput).siblings('.remove-image-button').length === 0) {
                    $('#' + targetInput).after('<button type="button" class="button slide-button remove-image-button" data-target="' + targetInput + '"><?php _e('Remover', 'global'); ?></button>');
                }
            });
            
            mediaUploader.open();
        });
        
        // Remover imagen
        $(document).on('click', '.remove-image-button', function(e) {
            e.preventDefault();
            var targetInput = $(this).data('target');
            $('#' + targetInput).val('');
            $('#' + targetInput).siblings('.slide-image-preview').remove();
            $(this).remove();
        });
        
        // Media Uploader para videos
        $('.upload-video-button').on('click', function(e) {
            e.preventDefault();
            var button = $(this);
            var targetInput = button.data('target');
            
            var videoUploader = wp.media({
                title: '<?php _e('Seleccionar Video', 'global'); ?>',
                button: {
                    text: '<?php _e('Usar este video', 'global'); ?>'
                },
                multiple: false,
                library: {
                    type: 'video'
                }
            });
            
            videoUploader.on('select', function() {
                var attachment = videoUploader.state().get('selection').first().toJSON();
                $('#' + targetInput).val(attachment.url);
            });
            
            videoUploader.open();
        });
    });
    </script>
    
    <?php
}

// Guardar los metadatos
function global_save_slide_meta($post_id) {
    // Verificar nonce
    if (!isset($_POST['global_slide_meta_nonce']) || !wp_verify_nonce($_POST['global_slide_meta_nonce'], 'global_save_slide_meta')) {
        return;
    }
    
    // Verificar autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Verificar permisos
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Guardar campos
    $fields = array(
        '_slide_type' => 'sanitize_text_field',
        '_slide_active' => 'sanitize_text_field',
        '_slide_order' => 'absint',
        '_slide_link' => 'esc_url_raw',
        '_slide_link_target' => 'sanitize_text_field',
        '_slide_image_desktop' => 'esc_url_raw',
        '_slide_image_mobile' => 'esc_url_raw',
        '_slide_video_desktop' => 'esc_url_raw',
        '_slide_video_mobile' => 'esc_url_raw',
        '_slide_video_poster' => 'esc_url_raw',
    );
    
    foreach ($fields as $field => $sanitize_callback) {
        // Remover solo el primer guion bajo para obtener el nombre del campo POST
        $post_field = substr($field, 1);
        
        if (isset($_POST[$post_field])) {
            $value = call_user_func($sanitize_callback, $_POST[$post_field]);
            update_post_meta($post_id, $field, $value);
        } else {
            // Para checkbox de slide_active
            if ($field === '_slide_active') {
                update_post_meta($post_id, $field, '0');
            }
        }
    }
}
add_action('save_post_slide', 'global_save_slide_meta');

// Enqueue media uploader
function global_slide_admin_scripts($hook) {
    global $post;
    
    if ($hook == 'post-new.php' || $hook == 'post.php') {
        if ('slide' === $post->post_type) {
            wp_enqueue_media();
        }
    }
}
add_action('admin_enqueue_scripts', 'global_slide_admin_scripts');
