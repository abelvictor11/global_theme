<?php 

function global_link_schema(){
    $schema = array(
        'attach_id' => array(
            'control' => 'media',
            'type' => 'number',
            'label' => 'Archivo PDF'
        ),
        'label' => array(
            'control' => 'input',
            'type' => 'text',
            'label' => 'Etiqueta del botón'
        )
    );
    return $schema;
}

add_action('add_meta_boxes', 'global_link_meta_box_options');

function global_link_meta_box_options(){
    $post_types = array('product');
    foreach ($post_types as $ptype) {
        add_meta_box(
            'links-meta-box', // ID attribute of metabox
            'Links',          // Title of metabox visible to user
            'global_link_meta_box_callback', // Function that prints box in wp-admin
            $ptype,           // Show box for posts, pages, custom, etc.
            'normal',         // Where on the page to show the box
            'high'            // Priority of box in display order
        );
    }
}

function global_link_meta_box_callback($post){
    // Nonce único para evitar conflicto con otros metaboxes que usan 'meta_box_nonce'
    wp_nonce_field('global_links_meta_nonce_action', 'global_links_meta_nonce_field');
    $values = get_post_meta($post->ID, '_link', true);
    $values = $values ? json_decode($values, true) : array();
    $schema = global_link_schema();
    $empty_item = array();
    foreach ($schema as $field_key => $config) {
        $empty_item[$field_key] = null;
    }
    $values[] = $empty_item; // Add an empty item for the clonable field
    ?>
    <?php foreach ($values as $index => $item_values): ?>
        <div class="options-link-item <?php echo ($index === count($values) - 1) ? 'clonable' : ''; ?>">
            <?php foreach ($schema as $field_key => $config): 
                $value = isset($item_values[$field_key]) ? $item_values[$field_key] : '';
                ?>
                <div class="options-field <?php echo $config['control'] == 'media' ? 'media-field' : $config['type'] ?>">
                    <strong><?php echo $config['label'] ?> (*):</strong>
                    <?php if ($config['control'] == 'input'): ?>
                        <input type="<?php echo $config['type'] ?>" name="global_links[<?php echo $index ?>][<?php echo $field_key ?>]" value="<?php echo esc_attr($value) ?>" />
                    <?php elseif ($config['control'] == 'media'): ?>
                        <input type="text" id="global_links[<?php echo $index ?>][<?php echo $field_key ?>]" name="global_links[<?php echo $index ?>][<?php echo $field_key ?>]" value="<?php echo esc_attr($value) ?>" />
                        <button class="button button-secondary button-select is-document"><?php echo 'Cambiar ' . $config['label'] ?></button>
                        <?php if ($value): 
                            $file_url = wp_get_attachment_url($value); ?>
                            <a href="<?php echo esc_url($file_url) ?>" target="_blank" class="preview"><i class="dashicons-before dashicons-media-document"></i> <?php echo get_the_title($value) ?></a>
                        <?php endif ?>
                    <?php endif ?>
                </div>
            <?php endforeach; ?>
            <button class="button button-secondary button-clear-link-item"><span class="dashicons dashicons-no"></span></button>
        </div>
    <?php endforeach; ?>
    <button class="button button-primary button-add-link-item"><span class="dashicons dashicons-plus"></span> <b>Add document</b></button>
    <?php
}

add_action('save_post', 'links_meta_box_contents_save');

function links_meta_box_contents_save($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    $nonce_ok = false;
    if (isset($_POST['global_links_meta_nonce_field']) && wp_verify_nonce($_POST['global_links_meta_nonce_field'], 'global_links_meta_nonce_action')) {
        $nonce_ok = true;
    } elseif (isset($_POST['meta_box_nonce']) && (wp_verify_nonce($_POST['meta_box_nonce'], 'links_meta_box_nonce') || wp_verify_nonce($_POST['meta_box_nonce'], 'my_meta_box_nonce'))) {
        // Aceptar nonce heredado para compatibilidad
        $nonce_ok = true;
    }
    if (!$nonce_ok) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $new_values = isset($_POST['global_links']) ? (array) $_POST['global_links'] : array();

    $valid_links = array();
    foreach ($new_values as $new_value) {
        $attach_id = isset($new_value['attach_id']) ? intval($new_value['attach_id']) : 0;
        $label_raw = isset($new_value['label']) ? $new_value['label'] : '';
        if ($attach_id > 0) {
            $label = sanitize_text_field($label_raw);
            if ($label === '' || $label === null) { $label = __('Descargar', 'textdomain'); }
            $valid_links[] = array(
                'attach_id' => $attach_id,
                'label'     => $label,
            );
        }
    }

    update_post_meta($post_id, '_link', json_encode($valid_links, JSON_UNESCAPED_UNICODE));
}

function global_link_validate_data($data, $type) {
    switch ($type) {
        case 'number':
            return is_numeric($data) ? $data : null;
        case 'text':
        default:
            return sanitize_text_field($data);
    }
}

// ==============================================
// Agregar pestaña "Links" en el producto (frontend)
// ==============================================
// Solo añadir la pestaña si NO existe una plantilla sobrescrita de tabs en el tema
if ( ! locate_template('woocommerce/single-product/tabs/tabs.php', false, false) ) :
add_filter('woocommerce_product_tabs', function($tabs){
    if ( is_admin() ) { return $tabs; }
    $product_id = get_the_ID();
    if ( ! $product_id ) { return $tabs; }
    $links_meta = get_post_meta($product_id, '_link', true);
    $links = $links_meta ? json_decode($links_meta, true) : array();
    if ( is_array($links) ) {
        // Filtrar entradas inválidas
        $links = array_values(array_filter($links, function($row){
            return isset($row['attach_id']) && intval($row['attach_id']) > 0;
        }));
    }
    if ( ! empty($links) ) {
        $tabs['links'] = array(
            'title'    => __('Links', 'textdomain'),
            'priority' => 50,
            'callback' => function() use ($links){
                foreach ($links as $link_data) {
                    $file_url = wp_get_attachment_url(intval($link_data['attach_id']));
                    $button_label = isset($link_data['label']) && $link_data['label'] !== '' ? esc_html($link_data['label']) : __('Descargar', 'textdomain');
                    if ($file_url) {
                        echo '<p><a class="button" href="'.esc_url($file_url).'" download>'. $button_label .'</a></p>';
                    }
                }
            }
        );
    }
    return $tabs;
}, 20, 1);
endif;
