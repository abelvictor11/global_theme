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
		<?php $blog = new WP_Query(array(
			'post_type' => 'post',
			'post_status' => 'publish',
			'posts_per_page' => 3,
			'post__not_in' => array($post->ID)
		)); ?>
		<?php if( $blog->have_posts() ): ?>
		<aside id="related">
			<header><h5><?php _e('También podría interesarte', 'global') ?></h5></header>
			<div class="card-deck">
			  <?php while( $blog->have_posts() ): $blog->the_post(); ?>
					<?php get_template_part('template/excerpt', 'post') ?>
			  <?php endwhile ?>
			</div>
		</aside>
		<?php endif ?>
	</div>
</main>
<?php get_footer() ?>