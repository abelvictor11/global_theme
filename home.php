<?php get_header() ?>
<main id="main" class="site-main" role="main">
	<header><h1 class="h2"><?php _e('De Interés', 'global') ?></h1></header>
	<div class="container">	
		<div class="card-deck">
			<?php if( have_posts() ): ?>
			  <?php while( have_posts() ): the_post(); ?>
					<?php get_template_part('template/excerpt', 'post') ?>
			  <?php endwhile ?>
			<?php endif ?>
		</div>
	</div>
</main>
<?php get_footer() ?>