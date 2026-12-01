<?php

global $post_meta_schema;

$post_meta_schema = array();
$post_meta_schema['slide'] = array(
	'btn_label' => array(
		'control' => 'input',
		'type' => 'text',
		'label' => 'Etiqueta del botón'
	),
	'btn_target' => array(
		'control' => 'select',
		'type' => 'text',
		'label' => 'Abrir en',
		'options' => array(
			'_self' => 'Misma pestaña',
			'_blank' => 'Nueva pestaña',
		)
	),
	'btn_url' => array(
		'control' => 'input',
		'type' => 'url',
		'label' => 'URL del enlace'
	),
	// 'btn_target_new' => array(
	// 	'control' => 'checkbox',
	// 	'type' => 'checkbox',
	// 	'label' => 'Abrir enlance en nueva pestaña'
	// ),
	'title_img' => array(
		'control' => 'media',
		'type' => 'number',
		'label' => 'Imagen para título'
	)
);

add_action( 'add_meta_boxes', 'global_meta_box_options' );

function global_meta_box_options(){
	$post_types = array( 'video', 'podcast', 'slide', 'event');
	foreach ($post_types as $ptype) {
    add_meta_box( 'options-meta-box-'.$ptype, // ID attribute of metabox
                  'Options',       // Title of metabox visible to user
                  'meta_box_callback', // Function that prints box in wp-admin
                  $ptype,              // Show box for posts, pages, custom, etc.
                  'side',            // Where on the page to show the box
                  'high' );            // Priority of box in display order
	}
}

function meta_box_callback( $post ){
    $values = get_post_custom( $post->ID );
    error_log('saved values' . json_encode($values));
    wp_nonce_field( 'my_meta_box_nonce', 'meta_box_nonce' );
    global $post_meta_schema;
    if(isset($post_meta_schema[$post->post_type])): ?>
    <?php foreach ($post_meta_schema[$post->post_type] as $field_key => $config): 
      $value = isset($values[$field_key]) ? $values[$field_key][0] : null;
      ?>
      <div class="options-field <?php echo $config['control'] == 'media' ? 'media-field' : $config['type'] ?>">
      	<strong><?php echo $config['label'] ?>:</strong>
	      <?php if($config['control'] == 'input'): ?>
	      <input type="<?php echo $config['type'] ?>" name="<?php echo $field_key ?>" value="<?php echo $value ?>" />
	      <?php elseif($config['control'] == 'checkbox'): ?>
	      <input type="checkbox" name="<?php echo $field_key ?>" <?php echo $value ? 'checked' : '' ?> />
	      <?php elseif($config['control'] == 'select'): ?>
	      <select name="<?php echo $field_key ?>">
	      	<option value=""></option>
	      	<?php foreach ($config['options'] as $value_key => $value_label): ?>
	      	<option value="<?php echo $value_key ?>" <?php echo $value_key == $value ? 'selected' : '' ?>><?php echo $value_label ?></option>
	      	<?php endforeach ?>
	      </select>
	      <?php elseif($config['control'] == 'media'): ?>

	        
	        <input type="text" id="field-<?php echo $field_key ?>" name="<?php echo $field_key ?>" value="<?php echo $value ?>" />
	        <button class="button button-secondary button-select"><?php echo 'Cambiar ' . $config['label'] ?></button>
	        <button class="button button-secondary button-clear"><span class="dashicons dashicons-no"></span></button>
	        <?php 
	        $attachment_meta = $value ? wp_get_attachment_metadata($value) : null;
	        $is_image = is_array($attachment_meta) && isset($attachment_meta['sizes']);
	        $is_audio = is_array($attachment_meta) && isset($attachment_meta['mime_type']) && strpos($attachment_meta['mime_type'], 'audio') !== false;
	        $file_url = $value ? wp_get_attachment_url($value) : null;
	        if($is_image && $file_url): ?>
	        <img src="<?php echo $file_url ?>" class="preview" />
	        <?php elseif($is_audio && $file_url): ?>
					<audio controls class="preview"><source src="<?php echo $file_url ?>" type="audio/mpeg"></audio>
	        <?php endif ?>

	      <?php elseif($config['control'] == 'textarea'): ?>
	      <textarea name="<?php echo $field_key ?>"><?php echo $value ?></textarea>
	      <?php endif ?>
      </div>
    <?php endforeach ?>
    <?php endif;
}












add_action( 'save_post', 'meta_box_contents_save' );
function meta_box_contents_save( $post_id )
{
    if( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if( !isset( $_POST['meta_box_nonce'] ) || !wp_verify_nonce( $_POST['meta_box_nonce'], 'my_meta_box_nonce' ) ) return;
    if( !current_user_can( 'edit_post' ) ) return;
    global $post_meta_schema;
    $post_type = get_post_field( 'post_type', $post_id );
    if(isset($post_meta_schema[$post_type])):
      foreach ($post_meta_schema[$post_type] as $field_key => $config){
        $new_value = isset($_POST[$field_key]) ? global_validate_data($_POST[$field_key], $config['type']) : null;
        error_log('checking val ' . $field_key . ' ' . $_POST[$field_key] . ' ' . $new_value);
        if($new_value){
          update_post_meta($post_id, $field_key, $new_value);
        }else{
          delete_post_meta($post_id, $field_key);
        }
      }
    endif;
}


