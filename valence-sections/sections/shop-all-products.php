<?php
/**
 * Section:   SHOP – All Products
 * Shortcode: [all_products]
 * Used on:   All Products (#76)
 * Content:   data/shop-all-products.php   Cards: components/bat-card.php
 * From:      WPCode snippet #75 "All Products Page" (redesigned Dec 2026)
 *
 * Page banner, then every published product as a bat card, dearest first.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [all_products]
 *
 * @return string
 */
function valence_all_products() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}
	$data     = valence_data( 'shop-all-products' );
	$products = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => -1,
		)
	);
	usort( $products, fn( $a, $b ) => (float) $b->get_price() <=> (float) $a->get_price() );

	$cards = '';
	foreach ( $products as $product ) {
		if ( $product->is_visible() ) {
			$cards .= valence_bat_card( $product, 'h2' );
		}
	}

	return valence_page_banner( $data['banner'] )
		. '<section class="vx vx-bleed vx-section vx-stadium vx-stadium--floodlights vx-grades"><div class="vx-container">'
		. ( $cards ? '<div class="vx-bat-grid" data-reveal-stagger>' . $cards . '</div>' : '<p class="vx-lead">' . esc_html( $data['empty'] ) . '</p>' )
		. '</div></section>';
}
add_shortcode( 'all_products', 'valence_all_products' );
