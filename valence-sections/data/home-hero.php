<?php
/**
 * Content for HOME – Hero (sections/home-hero.php).
 * The "From" price badge is not here: it is read live from the cheapest bat in the shop.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'eyebrow'         => 'English Willow · Hand-carved in Hyderabad',
	'title'           => 'Carved To Your Hands,',
	'title_highlight' => 'Not Off A Shelf.',
	'lead'            => 'Every Valence Asta bat starts as an English willow cleft handpicked in England, then is hand-carved by our craftsmen in Hyderabad to the weight, pickup and profile you play with.',

	'primary_action'   => array( 'Build your custom bat', '/custom-bat/' ),
	'secondary_action' => array( 'Shop by grade', '/shop/bats/english-willow/' ),

	// [ value, label ]
	'stats'           => array(
		array( '8+ yrs', 'Making bats' ),
		array( '6 grades', 'Grade 5 to Player Edition' ),
		array( 'Worldwide', 'Shipping from Hyderabad' ),
	),

	'badge_label'     => 'From',
	'badge_ring'      => 'English willow · Hand-carved in Hyderabad', // runs round the badge after the bat name

	// Background photo: web copies of design-source/hero-bg.png
	'background'      => array(
		'src'    => 'images/hero-bg.jpg',
		'small'  => 'images/hero-bg-900.jpg',
		'width'  => 1671,
		'height' => 941,
		'alt'    => 'The six Valence Asta English willow bats, Soar to Sirius, under stadium floodlights',
	),
);
