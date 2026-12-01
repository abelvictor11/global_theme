<?php
/**
 * Template Name: Garantías
 * Página de Solicitud de Garantías
 */

get_header(); ?>

<main class="container" id="main" role="main">
    <header class="page-header">
        <h1><?php the_title(); ?></h1>
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php if (get_the_content()) : ?>
                <div class="page-intro">
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>
        <?php endwhile; endif; ?>
    </header>
    
    <?php if (current_user_can('manage_options') && isset($_GET['debug'])): ?>
    <div style="background: #fff3cd; border: 2px solid #ffc107; padding: 20px; margin: 20px 0; border-radius: 5px;">
        <h3>🔍 Modo Debug (Solo Admin)</h3>
        <p><strong>Scripts encolados:</strong></p>
        <ul>
            <?php
            global $wp_scripts;
            foreach ($wp_scripts->queue as $handle) {
                $script = $wp_scripts->registered[$handle];
                if (strpos($handle, 'gp-') !== false || strpos($handle, 'warranty') !== false || strpos($handle, 'jquery') !== false) {
                    echo '<li>' . $handle . ' → ' . $script->src . '</li>';
                }
            }
            ?>
        </ul>
        <p><strong>gpFormsData:</strong></p>
        <pre><?php 
        if (isset($wp_scripts->registered['gp-forms-script'])) {
            print_r($wp_scripts->registered['gp-forms-script']->extra);
        } else {
            echo "Script 'gp-forms-script' NO está registrado";
        }
        ?></pre>
        <p><strong>Template actual:</strong> <?php echo get_page_template_slug(); ?></p>
    </div>
    <?php endif; ?>
    
    <div class="warranty-page-content">
        <?php echo do_shortcode('[gp_warranty_form]'); ?>
    </div>
</main>

<?php get_footer(); ?>
