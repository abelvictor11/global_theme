<?php
/**
 * Dashboard Widget y Estadísticas
 * Sistema de Garantías y Devoluciones
 */

// ======================================================================
// DASHBOARD WIDGET
// ======================================================================

function gp_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'gp_warranty_returns_widget',
        __('Garantías y Devoluciones - Resumen', 'global'),
        'gp_dashboard_widget_content'
    );
}
add_action('wp_dashboard_setup', 'gp_add_dashboard_widget');

function gp_dashboard_widget_content() {
    // Obtener estadísticas
    $stats = gp_get_warranty_stats();
    
    ?>
    <div class="gp-dashboard-stats">
        <div class="gp-stat-box" style="border-left-color: #f0ad4e;">
            <h4><?php _e('Pendientes', 'global'); ?></h4>
            <div class="gp-stat-number"><?php echo $stats['pending']; ?></div>
        </div>
        
        <div class="gp-stat-box" style="border-left-color: #5bc0de;">
            <h4><?php _e('En Revisión', 'global'); ?></h4>
            <div class="gp-stat-number"><?php echo $stats['in_review']; ?></div>
        </div>
        
        <div class="gp-stat-box" style="border-left-color: #5cb85c;">
            <h4><?php _e('Aprobadas', 'global'); ?></h4>
            <div class="gp-stat-number"><?php echo $stats['approved']; ?></div>
        </div>
        
        <div class="gp-stat-box" style="border-left-color: #0073aa;">
            <h4><?php _e('Total Este Mes', 'global'); ?></h4>
            <div class="gp-stat-number"><?php echo $stats['this_month']; ?></div>
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <h4><?php _e('Solicitudes Recientes', 'global'); ?></h4>
        <?php
        $recent_requests = new WP_Query(array(
            'post_type' => 'gp_warranty_return',
            'posts_per_page' => 5,
            'orderby' => 'date',
            'order' => 'DESC'
        ));
        
        if ($recent_requests->have_posts()) {
            echo '<ul style="margin: 10px 0; padding-left: 20px;">';
            while ($recent_requests->have_posts()) {
                $recent_requests->the_post();
                $consecutive = get_post_meta(get_the_ID(), '_gp_consecutive', true);
                $request_type = wp_get_post_terms(get_the_ID(), 'gp_request_type', array('fields' => 'names'));
                $type_name = !empty($request_type) ? $request_type[0] : 'Solicitud';
                
                echo '<li>';
                echo '<a href="' . get_edit_post_link() . '">';
                echo '<strong>' . $consecutive . '</strong> - ' . get_the_title() . ' (' . $type_name . ')';
                echo '</a>';
                echo ' - ' . human_time_diff(get_the_time('U'), current_time('timestamp')) . ' ' . __('ago', 'global');
                echo '</li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else {
            echo '<p>' . __('No hay solicitudes recientes.', 'global') . '</p>';
        }
        ?>
    </div>
    
    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
        <a href="<?php echo admin_url('edit.php?post_type=gp_warranty_return'); ?>" class="button button-primary">
            <?php _e('Ver Todas las Solicitudes', 'global'); ?>
        </a>
    </div>
    <?php
}

// ======================================================================
// FUNCIONES DE ESTADÍSTICAS
// ======================================================================

function gp_get_warranty_stats() {
    $stats = array(
        'pending' => 0,
        'in_review' => 0,
        'approved' => 0,
        'rejected' => 0,
        'completed' => 0,
        'this_month' => 0,
        'total' => 0
    );
    
    // Total de solicitudes
    $total_query = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => -1,
        'fields' => 'ids'
    ));
    $stats['total'] = $total_query->found_posts;
    
    // Pendientes
    $pending_query = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'tax_query' => array(
            array(
                'taxonomy' => 'gp_request_status',
                'field' => 'slug',
                'terms' => 'pendiente'
            )
        )
    ));
    $stats['pending'] = $pending_query->found_posts;
    
    // En revisión
    $review_query = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'tax_query' => array(
            array(
                'taxonomy' => 'gp_request_status',
                'field' => 'slug',
                'terms' => 'en-revision'
            )
        )
    ));
    $stats['in_review'] = $review_query->found_posts;
    
    // Aprobadas
    $approved_query = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'tax_query' => array(
            array(
                'taxonomy' => 'gp_request_status',
                'field' => 'slug',
                'terms' => 'aprobada'
            )
        )
    ));
    $stats['approved'] = $approved_query->found_posts;
    
    // Este mes
    $month_query = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'date_query' => array(
            array(
                'year' => date('Y'),
                'month' => date('m')
            )
        )
    ));
    $stats['this_month'] = $month_query->found_posts;
    
    return $stats;
}

// ======================================================================
// NOTIFICACIÓN DE SOLICITUDES PENDIENTES
// ======================================================================

function gp_admin_notice_pending_requests() {
    $screen = get_current_screen();
    
    // Solo mostrar en el dashboard
    if ($screen->id !== 'dashboard') {
        return;
    }
    
    // Contar pendientes
    $pending_query = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'tax_query' => array(
            array(
                'taxonomy' => 'gp_request_status',
                'field' => 'slug',
                'terms' => 'pendiente'
            )
        )
    ));
    
    $pending_count = $pending_query->found_posts;
    
    if ($pending_count > 0) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p>
                <strong><?php _e('Garantías y Devoluciones:', 'global'); ?></strong>
                <?php 
                printf(
                    _n(
                        'Tienes %d solicitud pendiente de revisión.',
                        'Tienes %d solicitudes pendientes de revisión.',
                        $pending_count,
                        'global'
                    ),
                    $pending_count
                );
                ?>
                <a href="<?php echo admin_url('edit.php?post_type=gp_warranty_return&status_filter=pendiente'); ?>">
                    <?php _e('Ver ahora', 'global'); ?>
                </a>
            </p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'gp_admin_notice_pending_requests');

// ======================================================================
// QUICK STATS EN ADMIN BAR
// ======================================================================

function gp_admin_bar_stats($wp_admin_bar) {
    if (!current_user_can('edit_posts')) {
        return;
    }
    
    $stats = gp_get_warranty_stats();
    
    $wp_admin_bar->add_node(array(
        'id' => 'gp-warranty-stats',
        'title' => '<span class="ab-icon dashicons-clipboard"></span> ' . __('Garantías', 'global') . ' (' . $stats['pending'] . ')',
        'href' => admin_url('edit.php?post_type=gp_warranty_return')
    ));
    
    $wp_admin_bar->add_node(array(
        'id' => 'gp-warranty-pending',
        'parent' => 'gp-warranty-stats',
        'title' => __('Pendientes', 'global') . ': ' . $stats['pending'],
        'href' => admin_url('edit.php?post_type=gp_warranty_return&status_filter=pendiente')
    ));
    
    $wp_admin_bar->add_node(array(
        'id' => 'gp-warranty-review',
        'parent' => 'gp-warranty-stats',
        'title' => __('En Revisión', 'global') . ': ' . $stats['in_review'],
        'href' => admin_url('edit.php?post_type=gp_warranty_return&status_filter=en-revision')
    ));
    
    $wp_admin_bar->add_node(array(
        'id' => 'gp-warranty-all',
        'parent' => 'gp-warranty-stats',
        'title' => __('Ver Todas', 'global'),
        'href' => admin_url('edit.php?post_type=gp_warranty_return')
    ));
}
add_action('admin_bar_menu', 'gp_admin_bar_stats', 100);

// ======================================================================
// EXPORTAR SOLICITUDES A CSV
// ======================================================================

function gp_add_export_button() {
    global $typenow;
    
    if ($typenow == 'gp_warranty_return') {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('.tablenav.top .actions:last').append(
                '<a href="<?php echo admin_url('admin-ajax.php?action=gp_export_requests'); ?>" class="button" style="margin-left: 5px;">' +
                '<?php _e('Exportar a CSV', 'global'); ?></a>'
            );
        });
        </script>
        <?php
    }
}
add_action('admin_footer', 'gp_add_export_button');

function gp_export_requests_to_csv() {
    if (!current_user_can('edit_posts')) {
        wp_die(__('No tienes permisos para realizar esta acción.', 'global'));
    }
    
    $requests = new WP_Query(array(
        'post_type' => 'gp_warranty_return',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    
    $filename = 'garantias-devoluciones-' . date('Y-m-d') . '.csv';
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    
    $output = fopen('php://output', 'w');
    
    // BOM para UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Encabezados
    fputcsv($output, array(
        'Consecutivo',
        'Fecha',
        'Tipo',
        'Estado',
        'Cliente',
        'Email',
        'Teléfono',
        'Producto',
        'Referencia',
        'Motivo'
    ));
    
    // Datos
    if ($requests->have_posts()) {
        while ($requests->have_posts()) {
            $requests->the_post();
            $post_id = get_the_ID();
            
            $consecutive = get_post_meta($post_id, '_gp_consecutive', true);
            $request_type = wp_get_post_terms($post_id, 'gp_request_type', array('fields' => 'names'));
            $status = wp_get_post_terms($post_id, 'gp_request_status', array('fields' => 'names'));
            
            fputcsv($output, array(
                $consecutive,
                get_the_date('Y-m-d H:i:s'),
                !empty($request_type) ? $request_type[0] : '',
                !empty($status) ? $status[0] : '',
                get_post_meta($post_id, '_gp_customer_name', true),
                get_post_meta($post_id, '_gp_customer_email', true),
                get_post_meta($post_id, '_gp_customer_phone', true),
                get_post_meta($post_id, '_gp_product_name', true),
                get_post_meta($post_id, '_gp_product_reference', true),
                get_post_meta($post_id, '_gp_reason', true)
            ));
        }
        wp_reset_postdata();
    }
    
    fclose($output);
    exit;
}
add_action('wp_ajax_gp_export_requests', 'gp_export_requests_to_csv');

// ======================================================================
// ACCIONES RÁPIDAS EN LISTADO
// ======================================================================

function gp_add_quick_actions($actions, $post) {
    if ($post->post_type == 'gp_warranty_return') {
        $customer_email = get_post_meta($post->ID, '_gp_customer_email', true);
        
        if ($customer_email) {
            $actions['email_customer'] = '<a href="mailto:' . esc_attr($customer_email) . '">' . __('Enviar Email', 'global') . '</a>';
        }
        
        $consecutive = get_post_meta($post->ID, '_gp_consecutive', true);
        if ($consecutive) {
            $actions['copy_consecutive'] = '<span class="copy-consecutive" data-consecutive="' . esc_attr($consecutive) . '" style="cursor: pointer; color: #0073aa;">' . __('Copiar Consecutivo', 'global') . '</span>';
        }
    }
    
    return $actions;
}
add_filter('post_row_actions', 'gp_add_quick_actions', 10, 2);

// Script para copiar consecutivo
function gp_quick_actions_script() {
    global $typenow;
    
    if ($typenow == 'gp_warranty_return') {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            $(document).on('click', '.copy-consecutive', function() {
                var consecutive = $(this).data('consecutive');
                var $temp = $('<input>');
                $('body').append($temp);
                $temp.val(consecutive).select();
                document.execCommand('copy');
                $temp.remove();
                
                $(this).text('✓ Copiado');
                var $this = $(this);
                setTimeout(function() {
                    $this.text('Copiar Consecutivo');
                }, 2000);
            });
        });
        </script>
        <?php
    }
}
add_action('admin_footer', 'gp_quick_actions_script');
