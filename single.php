<?php get_header() ?>
<main id="main" role="main">
	<div>
		<?php if (function_exists('gp_breadcrumbs')) gp_breadcrumbs(); ?>
		<?php
		while ( have_posts() ) : the_post(); ?>
			<article itemscope itemtype="https://schema.org/Article">
			<header><h1 class="h2" itemprop="headline"><?php the_title() ?></h1></header>
			<?php get_template_part('widget/share') ?>
			<div class="txt" itemprop="articleBody">
				<?php the_content(); ?>
			</div>
			</article>
		<?php endwhile; // End of the loop.
		?>
		<?php if (is_singular('post')):
			$blog = new WP_Query(array(
				'post_type' => 'post',
				'post_status' => 'publish',
				'posts_per_page' => 3,
				'post__not_in' => array(get_queried_object_id()),
				'ignore_sticky_posts' => true,
				'no_found_rows' => true,
			));
			if ($blog->have_posts()): ?>
				<aside class="gp-related-posts" aria-labelledby="gp-related-title" data-gp-carousel>
					<header class="gp-interest__header">
						<h2 id="gp-related-title" class="h2"><?php esc_html_e('También podría interesarte', 'global'); ?></h2>
						<div class="gp-carousel__controls" hidden>
							<button class="gp-disclosure" type="button" data-previous aria-controls="gp-related-posts" aria-label="<?php esc_attr_e('Artículo anterior', 'global'); ?>"><span aria-hidden="true">←</span></button>
							<button class="gp-disclosure" type="button" data-next aria-controls="gp-related-posts" aria-label="<?php esc_attr_e('Siguiente artículo', 'global'); ?>"><span aria-hidden="true">→</span></button>
						</div>
					</header>
					<div class="gp-interest__track" id="gp-related-posts" data-gp-carousel-track role="region" aria-labelledby="gp-related-title" tabindex="0">
						<?php while ($blog->have_posts()): $blog->the_post(); ?>
							<?php get_template_part('template/excerpt', 'post'); ?>
						<?php endwhile; ?>
					</div>
				</aside>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</main>
<?php get_footer() ?>