<?php
/**
 * Content for ABOUT – About Us (sections/about-us.php).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Page banner (components/page-banner.php): the page's only <h1>
	'banner'     => array(
		'eyebrow' => 'About us',
		'title'   => 'About Valence Asta Sports',
		'lead'    => 'Forged for performance on the 22 yards.',
		// [ value, label ]
		'stats'   => array(
			array( '8+ yrs', 'Making cricket bats' ),
			array( 'England', 'Where every cleft is chosen' ),
			array( 'Worldwide', 'Shipping from Hyderabad' ),
		),
	),

	// Story: text beside a workshop photo
	'story'      => array(
		'eyebrow'    => 'Our story',
		'heading'    => 'Our journey & craftsmanship',
		'paragraphs' => array(
			"At Valence Asta Sports, cricket is more than just a sport. It's our passion and way of life. Founded over 8 years ago, we are committed to delivering premium-quality cricket equipment to players around the world, combining craftsmanship, performance and trust.",
			'Our journey begins in England, where our experienced team personally handpicks the finest English willow clefts to ensure exceptional quality and performance. These carefully selected willows are brought to India and transformed into high-performance cricket bats designed to meet the demands of modern cricketers at every level.',
			'From aspiring youngsters to professional players, we take pride in supplying world-class cricket gear backed by expert knowledge and attention to detail.',
		),
		'image'      => array(
			'src'     => '/wp-content/uploads/2026/06/happy-customer-img-3.jpeg',
			'width'   => 900,
			'height'  => 1600,
			'alt'     => 'A customer collecting a new Valence Asta bat at the Jubilee Hills workshop',
			'caption' => 'At the Jubilee Hills workshop, Hyderabad',
		),
	),

	// From England to the crease: three steps
	'journey'    => array(
		'eyebrow' => 'From cleft to crease',
		'heading' => 'English willow, made in Hyderabad',
		// [ title, text ]
		'steps'   => array(
			array( 'Handpicked in England', 'Our team personally selects the finest English willow clefts for quality and performance.' ),
			array( 'Crafted in Hyderabad', 'The clefts are brought to India and shaped into high-performance bats at our Hyderabad workshop.' ),
			array( 'Shipped worldwide', 'With a growing global customer base, we ship so cricketers everywhere have gear they can rely on.' ),
		),
	),

	// Philosophy: dark closing band
	'philosophy' => array(
		'eyebrow'          => 'Our philosophy',
		'quote'            => "Whether you're stepping onto the field for the first time or competing at the highest level, Valence Asta Sports is dedicated to helping you perform with confidence, precision and passion for the game.",
		'primary_action'   => array( 'Explore our bats', '/shop/bats/english-willow/' ),
		'secondary_action' => array( 'Build your custom bat', '/custom-bat/' ),
	),
);
