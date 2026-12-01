 <?php if(is_archive()): ?><aside id="sidebar">
 	<button id="sidebar-toggle" class="btn btn-secondary"><i class="icon-angle-right"></i></button>
	<ul class="tree">
		<?php 
		wp_list_categories(array(
			'taxonomy' => 'product_cat',
			'hide_empty' => false,
			'depth' => 2
		));
		?>
	</ul>
</aside><?php endif ?>