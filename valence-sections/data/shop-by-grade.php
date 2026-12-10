<?php
/**
 * Content for SHOP – Shop by Grade (sections/shop-by-grade.php).
 * The bats themselves come from WooCommerce.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'eyebrow'       => 'Shop by grade',
	'title'         => 'English Willow Cricket Bats Shop by Grade', // default; the shortcode's title="" overrides it
	'lead'          => 'Six English willow bats, from Grade 5 to Player Edition. Not sure which suits you? Read our',
	'guide_link'    => array( "beginner's bat guide", '/beginners-bat-guide/' ),
	'all_bats_link' => array( 'All English willow bats', '/shop/bats/english-willow/' ), // homepage only
	'count'         => 9,

	// Transparent bat photos (made with design-source/tools/cutout-bats.py), named by product slug:
	// assets/<cutouts>/<slug>.webp. A bat without one falls back to its WooCommerce image.
	'cutouts'       => 'images/bats',

	// Card labels
	'card_brand'    => 'Valence',
	'card_action'   => 'View bat',
	'sale_label'    => 'Sale',
);
