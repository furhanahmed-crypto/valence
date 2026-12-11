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

	// English Willow Bats page only: banner above the grid (its title is the shortcode title)
	'banner'        => array(
		'eyebrow' => 'English willow bats',
		'lead'    => 'Hand-picked English willow, shaped and pressed in Hyderabad.',
		'stats'   => array(
			array( '6 grades', 'Grade 5 to Player Edition' ),
			array( 'England', 'Where every cleft is chosen' ),
			array( 'Hyderabad', 'Where every bat is made' ),
		),
	),
	'inner_heading' => 'Choose your grade',
);
