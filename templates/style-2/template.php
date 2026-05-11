<?php
/**
 * Style 2 - Simple Cart Design
 * 
 * @package WC_Product_Carousel_MarufLabs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

global $product;

if ( ! $product ) {
	return;
}

$settings = isset( $args['settings'] ) ? $args['settings'] : [];
?>
<li <?php wc_product_class( 'swiper-slide', $product ); ?>>
	<?php do_action( 'woocommerce_before_shop_loop_item' ); ?>

	<div class="product-thumbnail">
		<?php do_action( 'woocommerce_before_shop_loop_item_title' ); ?>

		<!-- <div class="product-actions">
			<?php 
			// In Style 2, we ONLY show the cart button.
			// woocommerce_template_loop_add_to_cart();
			?>
		</div> -->
	</div>

	<div class="product-details">
		<?php
		do_action( 'woocommerce_shop_loop_item_title' );
		do_action( 'woocommerce_after_shop_loop_item_title' );
		
		// Close standard links manually to avoid duplicate action wrappers from theme hooks
		woocommerce_template_loop_product_link_close();
		?>
	</div>
</li>
