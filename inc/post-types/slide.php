<?php
/**
 * Custom Post Type: Slides
 * Gestiona los slides del homepage principal con soporte para imágenes desktop/mobile y videos
 */

function global_register_slides_post_type() {
    $labels = array(
        'name'                  => _x('Slides', 'Post type general name', 'global'),
        'singular_name'         => _x('Slide', 'Post type singular name', 'global'),
        'menu_name'             => _x('Slides Homepage', 'Admin Menu text', 'global'),
        'name_admin_bar'        => _x('Slide', 'Add New on Toolbar', 'global'),
        'add_new'               => __('Agregar Nuevo', 'global'),
        'add_new_item'          => __('Agregar Nuevo Slide', 'global'),
        'new_item'              => __('Nuevo Slide', 'global'),
        'edit_item'             => __('Editar Slide', 'global'),
        'view_item'             => __('Ver Slide', 'global'),
        'all_items'             => __('Todos los Slides', 'global'),
        'search_items'          => __('Buscar Slides', 'global'),
        'parent_item_colon'     => __('Slides Padre:', 'global'),
        'not_found'             => __('No se encontraron slides.', 'global'),
        'not_found_in_trash'    => __('No se encontraron slides en la papelera.', 'global'),
        'featured_image'        => _x('Imagen del Slide', 'Overrides the "Featured Image" phrase', 'global'),
        'set_featured_image'    => _x('Establecer imagen del slide', 'Overrides the "Set featured image" phrase', 'global'),
        'remove_featured_image' => _x('Remover imagen del slide', 'Overrides the "Remove featured image" phrase', 'global'),
        'use_featured_image'    => _x('Usar como imagen del slide', 'Overrides the "Use as featured image" phrase', 'global'),
        'archives'              => _x('Archivo de Slides', 'The post type archive label used in nav menus', 'global'),
        'insert_into_item'      => _x('Insertar en slide', 'Overrides the "Insert into post" phrase', 'global'),
        'uploaded_to_this_item' => _x('Subido a este slide', 'Overrides the "Uploaded to this post" phrase', 'global'),
        'filter_items_list'     => _x('Filtrar lista de slides', 'Screen reader text for the filter links', 'global'),
        'items_list_navigation' => _x('Navegación de lista de slides', 'Screen reader text for the pagination', 'global'),
        'items_list'            => _x('Lista de slides', 'Screen reader text for the items list', 'global'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'slide'),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-images-alt2',
        'supports'           => array('title', 'thumbnail'),
        'show_in_rest'       => false,
    );

    register_post_type('slide', $args);
}
add_action('init', 'global_register_slides_post_type');

// Agregar columnas personalizadas en la lista de slides
function global_slides_custom_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = $columns['title'];
    $new_columns['slide_type'] = __('Tipo', 'global');
    $new_columns['slide_order'] = __('Orden', 'global');
    $new_columns['slide_status'] = __('Estado', 'global');
    $new_columns['thumbnail'] = __('Preview', 'global');
    $new_columns['date'] = $columns['date'];
    return $new_columns;
}
add_filter('manage_slide_posts_columns', 'global_slides_custom_columns');

// Rellenar las columnas personalizadas
function global_slides_custom_columns_content($column, $post_id) {
    switch ($column) {
        case 'slide_type':
            $slide_type = get_post_meta($post_id, '_slide_type', true);
            if ($slide_type === 'video') {
                echo '<span class="dashicons dashicons-video-alt3"></span> Video';
            } else {
                echo '<span class="dashicons dashicons-format-image"></span> Imagen';
            }
            break;
        
        case 'slide_order':
            $order = get_post_meta($post_id, '_slide_order', true);
            echo $order ? $order : '0';
            break;
        
        case 'slide_status':
            $active = get_post_meta($post_id, '_slide_active', true);
            if ($active === '1') {
                echo '<span style="color: #46b450;">● Activo</span>';
            } else {
                echo '<span style="color: #dc3232;">● Inactivo</span>';
            }
            break;
        
        case 'thumbnail':
            $img_desktop = get_post_meta($post_id, '_slide_image_desktop', true);
            if ($img_desktop) {
                echo '<img src="' . esc_url($img_desktop) . '" style="width: 100px; height: auto; border-radius: 4px;">';
            } else {
                echo '—';
            }
            break;
    }
}
add_action('manage_slide_posts_custom_column', 'global_slides_custom_columns_content', 10, 2);

// Hacer columnas ordenables
function global_slides_sortable_columns($columns) {
    $columns['slide_order'] = 'slide_order';
    $columns['slide_status'] = 'slide_status';
    return $columns;
}
add_filter('manage_edit-slide_sortable_columns', 'global_slides_sortable_columns');

// Ordenar por meta
function global_slides_orderby($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    $orderby = $query->get('orderby');

    if ('slide_order' === $orderby) {
        $query->set('meta_key', '_slide_order');
        $query->set('orderby', 'meta_value_num');
    }

    if ('slide_status' === $orderby) {
        $query->set('meta_key', '_slide_active');
        $query->set('orderby', 'meta_value');
    }
}
add_action('pre_get_posts', 'global_slides_orderby');
