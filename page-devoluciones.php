<?php
/**
 * Template Name: Devoluciones
 * Página de Solicitud de Devoluciones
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
    
    <div class="return-page-content">
        <?php echo do_shortcode('[gp_return_form]'); ?>
    </div>
</main>

<?php get_footer(); ?>
