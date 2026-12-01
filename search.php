<?php get_header(); ?>
<main id="main">
    <div class="container">
        <header>
            <h1 class="h2"><?php echo esc_html(sprintf(__('Resultados para «%s»', 'global'), get_search_query(false))); ?></h1>
        </header>

        <?php if (have_posts()): ?>
            <ul class="products gp-search-results">
                <?php while (have_posts()): the_post(); ?>
                    <?php if (get_post_type() === 'product' && function_exists('wc_get_template_part')): ?>
                        <?php wc_get_template_part('content', 'product'); ?>
                    <?php else: ?>
                        <li class="gp-search-result">
                            <?php get_template_part('template/excerpt', 'search'); ?>
                        </li>
                    <?php endif; ?>
                <?php endwhile; ?>
            </ul>
            <?php the_posts_pagination(); ?>
        <?php else: ?>
            <p class="empty"><?php esc_html_e('No encontramos resultados para esta búsqueda.', 'global'); ?></p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
