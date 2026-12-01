<?php get_header() ?>
<main id="main" class="site-main" role="main">
	<div class="row">
		<div class="col-lg-6 col-bg">
			
		</div>
		<div class="col-lg-6">
			<div class="txt">
				<header><h1 class="h2"><?php the_title() ?></h1></header>
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile; // End of the loop.
				?>
			</div>
		</div>
	</div>
</main>
<?php get_footer() ?>