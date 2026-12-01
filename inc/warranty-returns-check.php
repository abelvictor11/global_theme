<?php
/**
 * Script de Verificación del Sistema
 * Garantías y Devoluciones
 * 
 * Este archivo verifica que todos los componentes estén correctamente instalados
 */

// ======================================================================
// FUNCIÓN DE VERIFICACIÓN DEL SISTEMA
// ======================================================================

function gp_system_check() {
    $checks = array();
    
    // 1. Verificar Custom Post Type
    $checks['cpt'] = post_type_exists('gp_warranty_return');
    
    // 2. Verificar Taxonomías
    $checks['tax_type'] = taxonomy_exists('gp_request_type');
    $checks['tax_status'] = taxonomy_exists('gp_request_status');
    
    // 3. Verificar Términos de Taxonomías
    $type_terms = get_terms(array('taxonomy' => 'gp_request_type', 'hide_empty' => false));
    $checks['terms_type'] = !empty($type_terms) && count($type_terms) >= 2;
    
    $status_terms = get_terms(array('taxonomy' => 'gp_request_status', 'hide_empty' => false));
    $checks['terms_status'] = !empty($status_terms) && count($status_terms) >= 6;
    
    // 4. Verificar Archivos de Template
    $theme_dir = get_template_directory();
    $checks['template_warranty'] = file_exists($theme_dir . '/template/warranty-form.php');
    $checks['template_return'] = file_exists($theme_dir . '/template/return-form.php');
    
    // 5. Verificar Page Templates
    $checks['page_garantias'] = file_exists($theme_dir . '/page-garantias.php');
    $checks['page_devoluciones'] = file_exists($theme_dir . '/page-devoluciones.php');
    
    // 6. Verificar CSS
    $checks['css_forms'] = file_exists($theme_dir . '/css/warranty-forms.css');
    $checks['css_admin'] = file_exists($theme_dir . '/css/warranty-admin.css');
    
    // 7. Verificar JavaScript
    $checks['js_forms'] = file_exists($theme_dir . '/js/warranty-forms.js');
    
    // 8. Verificar Shortcodes
    $checks['shortcode_warranty'] = shortcode_exists('gp_warranty_form');
    $checks['shortcode_return'] = shortcode_exists('gp_return_form');
    
    // 9. Verificar AJAX Handlers
    $checks['ajax_search'] = has_action('wp_ajax_gp_search_products');
    $checks['ajax_warranty'] = has_action('wp_ajax_gp_submit_warranty');
    $checks['ajax_return'] = has_action('wp_ajax_gp_submit_return');
    
    // 10. Verificar Hooks
    $checks['hook_metaboxes'] = has_action('add_meta_boxes');
    $checks['hook_save_post'] = has_action('save_post_gp_warranty_return');
    
    // 11. Verificar Configuración de Email
    $options_json = get_option('global_option_name');
    $OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
    $checks['email_config'] = !empty($OPTIONS['email']) || !empty(get_option('admin_email'));
    
    // 12. Verificar WooCommerce
    $checks['woocommerce'] = class_exists('WooCommerce');
    
    return $checks;
}

// ======================================================================
// PÁGINA DE VERIFICACIÓN EN EL ADMIN
// ======================================================================

function gp_add_system_check_page() {
    add_submenu_page(
        'edit.php?post_type=gp_warranty_return',
        __('Verificación del Sistema', 'global'),
        __('Verificación del Sistema', 'global'),
        'manage_options',
        'gp-system-check',
        'gp_system_check_page_content'
    );
}
add_action('admin_menu', 'gp_add_system_check_page');

function gp_system_check_page_content() {
    $checks = gp_system_check();
    $all_passed = !in_array(false, $checks);
    
    ?>
    <div class="wrap">
        <h1><?php _e('Verificación del Sistema de Garantías y Devoluciones', 'global'); ?></h1>
        
        <?php if ($all_passed): ?>
            <div class="notice notice-success">
                <p><strong>✅ <?php _e('¡Excelente! Todos los componentes están correctamente instalados.', 'global'); ?></strong></p>
            </div>
        <?php else: ?>
            <div class="notice notice-warning">
                <p><strong>⚠️ <?php _e('Algunos componentes requieren atención.', 'global'); ?></strong></p>
            </div>
        <?php endif; ?>
        
        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2><?php _e('Estado de Componentes', 'global'); ?></h2>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th style="width: 60%;"><?php _e('Componente', 'global'); ?></th>
                        <th style="width: 20%; text-align: center;"><?php _e('Estado', 'global'); ?></th>
                        <th style="width: 20%; text-align: center;"><?php _e('Acción', 'global'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong><?php _e('Custom Post Type', 'global'); ?></strong> (gp_warranty_return)</td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['cpt']); ?></td>
                        <td style="text-align: center;">
                            <?php if (!$checks['cpt']): ?>
                                <span style="color: #d63638;">Verificar functions.php</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Taxonomía: Tipo de Solicitud', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['tax_type']); ?></td>
                        <td style="text-align: center;">
                            <?php if ($checks['tax_type'] && $checks['terms_type']): ?>
                                <a href="<?php echo admin_url('edit-tags.php?taxonomy=gp_request_type&post_type=gp_warranty_return'); ?>">Ver términos</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Taxonomía: Estado', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['tax_status']); ?></td>
                        <td style="text-align: center;">
                            <?php if ($checks['tax_status'] && $checks['terms_status']): ?>
                                <a href="<?php echo admin_url('edit-tags.php?taxonomy=gp_request_status&post_type=gp_warranty_return'); ?>">Ver términos</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Términos de Tipo', 'global'); ?></strong> (Garantía, Devolución)</td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['terms_type']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Términos de Estado', 'global'); ?></strong> (6 estados)</td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['terms_status']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Template: Formulario de Garantía', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['template_warranty']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Template: Formulario de Devolución', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['template_return']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Page Template: Garantías', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['page_garantias']); ?></td>
                        <td style="text-align: center;">
                            <?php if ($checks['page_garantias']): ?>
                                <a href="<?php echo admin_url('post-new.php?post_type=page'); ?>">Crear página</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Page Template: Devoluciones', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['page_devoluciones']); ?></td>
                        <td style="text-align: center;">
                            <?php if ($checks['page_devoluciones']): ?>
                                <a href="<?php echo admin_url('post-new.php?post_type=page'); ?>">Crear página</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('CSS: Formularios', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['css_forms']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('CSS: Admin', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['css_admin']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('JavaScript: Formularios', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['js_forms']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Shortcode: [gp_warranty_form]', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['shortcode_warranty']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Shortcode: [gp_return_form]', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['shortcode_return']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('AJAX: Búsqueda de Productos', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['ajax_search']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('AJAX: Envío de Garantía', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['ajax_warranty']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('AJAX: Envío de Devolución', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['ajax_return']); ?></td>
                        <td style="text-align: center;">-</td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('Configuración de Email', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['email_config']); ?></td>
                        <td style="text-align: center;">
                            <?php if (!$checks['email_config']): ?>
                                <span style="color: #d63638;">Configurar email</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr>
                        <td><strong><?php _e('WooCommerce', 'global'); ?></strong></td>
                        <td style="text-align: center;"><?php echo gp_status_icon($checks['woocommerce']); ?></td>
                        <td style="text-align: center;">
                            <?php if (!$checks['woocommerce']): ?>
                                <span style="color: #d63638;">Instalar WooCommerce</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2><?php _e('Próximos Pasos', 'global'); ?></h2>
            
            <?php
            $pages_exist = false;
            $pages = get_pages(array(
                'meta_key' => '_wp_page_template',
                'meta_value' => array('page-garantias.php', 'page-devoluciones.php'),
                'meta_compare' => 'IN'
            ));
            $pages_exist = !empty($pages);
            ?>
            
            <ol style="line-height: 2;">
                <li>
                    <strong><?php _e('Crear Páginas:', 'global'); ?></strong>
                    <?php if (!$pages_exist): ?>
                        <a href="<?php echo admin_url('post-new.php?post_type=page'); ?>" class="button button-small">
                            <?php _e('Crear Página de Garantías', 'global'); ?>
                        </a>
                        <a href="<?php echo admin_url('post-new.php?post_type=page'); ?>" class="button button-small">
                            <?php _e('Crear Página de Devoluciones', 'global'); ?>
                        </a>
                    <?php else: ?>
                        <span style="color: #46b450;">✓ <?php _e('Páginas creadas', 'global'); ?></span>
                    <?php endif; ?>
                </li>
                
                <li>
                    <strong><?php _e('Verificar Email:', 'global'); ?></strong>
                    <?php if ($checks['email_config']): ?>
                        <span style="color: #46b450;">✓ <?php _e('Email configurado', 'global'); ?></span>
                    <?php else: ?>
                        <span style="color: #d63638;">⚠ <?php _e('Configurar email del administrador', 'global'); ?></span>
                    <?php endif; ?>
                </li>
                
                <li>
                    <strong><?php _e('Probar el Sistema:', 'global'); ?></strong>
                    <?php _e('Enviar una solicitud de prueba desde el frontend', 'global'); ?>
                </li>
                
                <li>
                    <strong><?php _e('Configurar Cloudflare (Opcional):', 'global'); ?></strong>
                    <?php _e('Si deseas usar CDN para archivos', 'global'); ?>
                </li>
            </ol>
        </div>
        
        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2><?php _e('Documentación', 'global'); ?></h2>
            <ul style="line-height: 2;">
                <li>
                    <strong>📖 README Completo:</strong> 
                    <code>GARANTIAS-DEVOLUCIONES-README.md</code>
                </li>
                <li>
                    <strong>🚀 Guía Rápida:</strong> 
                    <code>GUIA-RAPIDA-GARANTIAS.md</code>
                </li>
                <li>
                    <strong>📋 Resumen de Implementación:</strong> 
                    <code>RESUMEN-IMPLEMENTACION.md</code>
                </li>
            </ul>
        </div>
        
        <div style="margin-top: 20px;">
            <a href="<?php echo admin_url('edit.php?post_type=gp_warranty_return'); ?>" class="button button-primary button-large">
                <?php _e('Ir a Garantías y Devoluciones', 'global'); ?>
            </a>
        </div>
    </div>
    
    <style>
        .gp-status-icon {
            font-size: 20px;
        }
        .card h2 {
            margin-top: 0;
        }
    </style>
    <?php
}

function gp_status_icon($status) {
    if ($status) {
        return '<span class="gp-status-icon" style="color: #46b450;">✓</span>';
    } else {
        return '<span class="gp-status-icon" style="color: #d63638;">✗</span>';
    }
}

// ======================================================================
// NOTIFICACIÓN INICIAL DESPUÉS DE ACTIVACIÓN
// ======================================================================

function gp_activation_notice() {
    $dismissed = get_option('gp_activation_notice_dismissed', false);
    
    if ($dismissed) {
        return;
    }
    
    $screen = get_current_screen();
    
    ?>
    <div class="notice notice-info is-dismissible" id="gp-activation-notice">
        <h3><?php _e('🎉 Sistema de Garantías y Devoluciones Instalado', 'global'); ?></h3>
        <p><?php _e('El sistema ha sido instalado correctamente. Para comenzar a usarlo:', 'global'); ?></p>
        <ol>
            <li><?php _e('Crear páginas de Garantías y Devoluciones', 'global'); ?></li>
            <li><?php _e('Verificar configuración de email', 'global'); ?></li>
            <li><?php _e('Probar el sistema con una solicitud de prueba', 'global'); ?></li>
        </ol>
        <p>
            <a href="<?php echo admin_url('edit.php?post_type=gp_warranty_return&page=gp-system-check'); ?>" class="button button-primary">
                <?php _e('Verificar Sistema', 'global'); ?>
            </a>
            <a href="<?php echo admin_url('edit.php?post_type=gp_warranty_return'); ?>" class="button">
                <?php _e('Ver Solicitudes', 'global'); ?>
            </a>
        </p>
    </div>
    
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        $(document).on('click', '#gp-activation-notice .notice-dismiss', function() {
            $.post(ajaxurl, {
                action: 'gp_dismiss_activation_notice'
            });
        });
    });
    </script>
    <?php
}
add_action('admin_notices', 'gp_activation_notice');

// AJAX para descartar notificación
add_action('wp_ajax_gp_dismiss_activation_notice', function() {
    update_option('gp_activation_notice_dismissed', true);
    wp_die();
});
