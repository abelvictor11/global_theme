<?php get_header() ?>
<main id="main" class="site-main" role="main">
	<div class="container">
			<header><h1 class="h2"><?php the_title() ?></h1></header>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile; // End of the loop.
			?>
	</div>
</main>
<?php get_footer() ?>