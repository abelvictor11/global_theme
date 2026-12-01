<?php 
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'custom_loop_product_thumbnail', 10 );
function custom_loop_product_thumbnail() {
	// echo woocommerce_get_product_thumbnail('medium');
		global $product;
		$image_id = $product->get_image_id();
		// $image = wp_get_attachment_image( $product->get_image_id(), 'medium', false, array() );
		$image = $image_id ? wp_get_attachment_image_src( $product->get_image_id(), 'medium' ) : array();
		?>
		<span class="img <?php echo !$image ? 'no-img' : '' ?>" style="background-image: url(<?php echo $image ? $image[0] : '' ?>)">
			<?php if($image): ?>
			<img src="<?php echo $image[0] ?>" alt="<?php echo $image ? get_the_title($image_id) : '' ?>">
			<?php endif ?>
		</span>
		<?php
		// $image_size = apply_filters( 'single_product_archive_thumbnail_size', 'medium' );
		// echo $product ? $product->get_image( $image_size ) : '';
}
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart');
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );


add_filter( 'woocommerce_variable_sale_price_html', 'global_remove_prices', 10, 2 );
add_filter( 'woocommerce_variable_price_html', 'global_remove_prices', 10, 2 );
add_filter( 'woocommerce_get_price_html', 'global_remove_prices', 10, 2 );
 
function global_remove_prices( $price, $product ) {
if ( ! is_admin() ) $price = '';
return $price;
}


/**
 * Change number of products that are displayed per page (shop page)
 */
add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 20 );

function new_loop_shop_per_page( $cols ) {
  // $cols contains the current number of products per page based on the value stored on Options -> Reading
  // Return the number of products you wanna show per page.
  $cols = 24;
  return $cols;
}


remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
add_action( 'woocommerce_after_single_product', 'woocommerce_output_related_products', 20 );


