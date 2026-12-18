<?php
/**
 * Section:   SHOP – Cart & Checkout
 * Shortcode: none (hooks only)
 * Used on:   Cart (#34), Checkout (#35) and the order-received page; they are WooCommerce blocks
 * Content:   data/shop-cart-checkout.php   Styles: assets/css/shop-cart-checkout.css
 * Replaces:  WPCode snippet #200 "Cart page" (classic-cart styles the block cart never used)
 *
 * Swaps the theme's plain page title for the page banner (components/page-banner.php)
 * and puts the WooCommerce block in a full-width .vx section styled with the design tokens.
 * Also applies the running offer's coupon automatically ('auto_coupon' in the data file).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Which banner this request gets: 'cart', 'checkout', 'received' or ''.
 *
 * @return string
 */
function valence_shop_flow_page() {
	if ( ! function_exists( 'is_cart' ) ) {
		return '';
	}
	if ( is_cart() ) {
		return 'cart';
	}
	if ( is_checkout() ) {
		return is_wc_endpoint_url( 'order-received' ) ? 'received' : 'checkout';
	}
	return '';
}

// The banner holds the <h1>, so the theme's own title is hidden
add_filter(
	'hello_elementor_page_title',
	fn( $show ) => valence_shop_flow_page() ? false : $show
);

add_filter(
	'the_content',
	function ( $content ) {
		$page = valence_shop_flow_page();
		if ( ! $page || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$banner = valence_data( 'shop-cart-checkout' )[ $page ];
		return valence_page_banner( $banner )
			. '<section class="vx vx-bleed vx-section vx-section--paper vx-shop-flow"><div class="vx-container">'
			. $content
			. '</div></section>';
	},
	20
);

/**
 * Apply the running offer's coupon when the cart or checkout opens.
 * Skipped if the customer already uses a coupon, or if WooCommerce says this one is not valid for the cart
 * (expired, wrong products), so no error notice shows.
 */
function valence_auto_apply_coupon() {
	$code = valence_data( 'shop-cart-checkout' )['auto_coupon'] ?? '';
	if ( ! $code || ! in_array( valence_shop_flow_page(), array( 'cart', 'checkout' ), true ) ) {
		return;
	}
	$cart = WC()->cart;
	if ( ! $cart || $cart->is_empty() || $cart->get_applied_coupons() ) {
		return;
	}
	if ( ( new WC_Coupon( $code ) )->is_valid() ) {
		$cart->apply_coupon( $code );
	}
}
add_action( 'template_redirect', 'valence_auto_apply_coupon' );
