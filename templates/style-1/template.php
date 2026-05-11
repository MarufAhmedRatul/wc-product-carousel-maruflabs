<?php
/**
 * Layout 1 - Default Design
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
	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item.
	 *
	 * @hooked woocommerce_template_loop_product_link_open - 10
	 */
	do_action( 'woocommerce_before_shop_loop_item' );
	?>

	<div class="product-thumbnail">
		<?php
		/**
		 * Hook: woocommerce_before_shop_loop_item_title.
		 *
		 * @hooked woocommerce_show_product_loop_sale_flash - 10
		 * @hooked woocommerce_template_loop_product_thumbnail - 10
		 */
		do_action( 'woocommerce_before_shop_loop_item_title' );
		?>

		<?php 
		// We add the action wrapper here directly if we want it on the thumbnail, 
		// but the current design uses hooks on woocommerce_after_shop_loop_item.
		// To keep it clean and compatible with the current CSS, we'll keep using the hooks 
		// but we'll ensure they are called in a way that respects the layout.
		?>
	</div>

	<div class="product-details">
		<?php
		/**
		 * Hook: woocommerce_shop_loop_item_title.
		 *
		 * @hooked woocommerce_template_loop_product_title - 10
		 */
		do_action( 'woocommerce_shop_loop_item_title' );

		/**
		 * Hook: woocommerce_after_shop_loop_item_title.
		 *
		 * @hooked woocommerce_template_loop_rating - 5
		 * @hooked woocommerce_template_loop_price - 10
		 */
		do_action( 'woocommerce_after_shop_loop_item_title' );

		// Close standard links manually to avoid duplicate action wrappers from theme hooks
		woocommerce_template_loop_product_link_close();
		?>
	</div>
</li>
