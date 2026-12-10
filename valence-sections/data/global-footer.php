<?php
/**
 * Content for GLOBAL – Footer (sections/global-footer.php).
 * Address, phone, email, logo and social links come from data/brand.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'cta_eyebrow'     => 'Made for you',
	'cta_heading'     => 'Ready for a bat that fits your game?',
	'cta_action'      => array( 'Build your custom bat', '/custom-bat/' ),

	// Link columns: heading => [ [ label, url ], ... ]
	'columns'         => array(
		'Our bats' => array(
			array( 'Sirius · Player Edition', '/product/valence-sirius/' ),
			array( 'Viceroy · Grade 1', '/product/valence-viceroy/' ),
			array( 'Aura · Grade 2', '/product/valence-aura/' ),
			array( 'Spectre · Grade 3', '/product/valence-spectre/' ),
			array( 'Alpha · Grade 4', '/product/valence-alpha/' ),
			array( 'Soar · Grade 5', '/product/valence-soar/' ),
			array( 'Custom bat', '/custom-bat/' ),
		),
		'Explore'  => array(
			array( 'About us', '/about-us/' ),
			array( 'Services', '/services/' ),
			array( 'Bat repair', '/bat-repair/' ),
			array( 'Handle replacement', '/handle-replacement/' ),
			array( 'Weight balancing', '/weight-balancing/' ),
			array( 'Beginners bat guide', '/beginners-bat-guide/' ),
			array( 'English vs Kashmir willow', '/english-willow-vs-kashmir-willow/' ),
			array( 'Blog', '/blog/' ),
		),
	),

	'visit_heading'   => 'Visit the workshop',
	'directions_text' => 'Get directions',

	'legal_links'     => array(
		array( 'Privacy policy', '/privacy-policy/' ),
		array( 'Terms & conditions', '/terms-and-conditions/' ),
		array( 'Shipping & returns', '/shipping-and-returns/' ),
	),
);
