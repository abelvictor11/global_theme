<?php get_header() ?>
<main id="main" role="main">
	<div class="container">
		<header><h1 class="h2"><?php echo esc_html(sprintf(__('Resultados para «%s»', 'global'), get_search_query(false))); ?></h1></header>
			<?php if( have_posts() ): ?>
				<ul class="posts">
				  <?php while( have_posts() ): the_post(); ?>
				  <li>
						<?php get_template_part('template/excerpt', 'search') ?>
				  </li>
				  <?php endwhile ?>
				</ul>
                <?php the_posts_pagination(); ?>
			<?php else: ?>
			<div class="empty">
				<p>No hay resultados</p>
			</div>
			<?php endif ?>
	</div>
</main>
<?php get_footer() ?>