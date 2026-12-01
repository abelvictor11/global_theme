<?php get_header(); ?>
<main id="main" class="site-main gp-blog">
    <div class="container">
        <header class="gp-blog__intro">
            <h1><?php esc_html_e('Blog de Global Pacific', 'global'); ?></h1>
            <p><?php esc_html_e('Guías, novedades y recursos para piscinas, spa e hidráulica en Colombia.', 'global'); ?></p>
        </header>

        <?php if (have_posts()): ?>
            <div class="gp-blog__grid">
                <?php while (have_posts()): the_post(); ?>
                    <?php get_template_part('template/excerpt', 'post'); ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(); ?>
        <?php else: ?>
            <p><?php esc_html_e('Aún no hay entradas publicadas.', 'global'); ?></p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
