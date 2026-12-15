<?php
/**
 * Content for GLOBAL – Header (sections/global-header.php): promo bar and main menu.
 * Phone, logo and social links come from data/brand.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Rotating messages in the top bar. 'code' is optional and shown highlighted.
	'promos' => array(
		array(
			// Year End Sale (same offer as the promo popup, data/global-promo-popup.php). Remove after 31 Dec 2026.
			'text' => 'Year End Sale: 20% off English willow bats till 31 Dec · Use code',
			'code' => 'WRAP2026',
		),
		array(
			'text' => 'Hand-carved in Jubilee Hills, Hyderabad · Shipping worldwide',
		),
	),

	// Main menu. 'children' rows are [ label, url, optional note ].
	'menu'   => array(
		array(
			'label' => 'Home',
			'url'   => '/',
		),
		array(
			'label' => 'About Us',
			'url'   => '/about-us/',
		),
		array(
			'label'    => 'Services',
			'url'      => '/services/',
			'children' => array(
				array( 'All services', '/services/', 'Repairs, tuning and care' ),
				array( 'Handle replacement', '/handle-replacement/' ),
				array( 'Weight & pickup tuning', '/weight-balancing/' ),
				array( 'Repairs & refurbishment', '/bat-repair/' ),
			),
		),
		array(
			'label'    => 'Bats',
			'url'      => '/shop/bats/english-willow/',
			'children' => array(
				array( 'All English willow bats', '/shop/bats/english-willow/', 'Grade 5 to Player Edition' ),
				array( 'Sirius', '/product/valence-sirius/', 'Player Edition' ),
				array( 'Viceroy', '/product/valence-viceroy/', 'Grade 1' ),
				array( 'Aura', '/product/valence-aura/', 'Grade 2' ),
				array( 'Spectre', '/product/valence-spectre/', 'Grade 3' ),
				array( 'Alpha', '/product/valence-alpha/', 'Grade 4' ),
				array( 'Soar', '/product/valence-soar/', 'Grade 5' ),
			),
		),
		array(
			'label' => 'Custom Bat',
			'url'   => '/custom-bat/',
		),
		array(
			'label' => 'Blog',
			'url'   => '/blog/',
		),
	),

	// Button at the bottom of the phone menu
	'menu_action' => array( 'Build your custom bat', '/custom-bat/' ),
);
