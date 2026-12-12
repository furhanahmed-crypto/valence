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
	// Headlines (8 words each): [ white line, gold line ]. The first is the page's <h1> as served;
	// on screen they take turns every 3 s (assets/js/home-hero.js). Keep each line short enough to
	// fit on one line once split into letters (about 21 letters), or the headline grows to three lines.
	'titles'          => array(
		array( 'Carved To Your Hands,', 'Not Off A Shelf.' ),
		array( 'The Willow Is English,', 'The Craft Is Ours.' ),
		array( 'Your Pickup, Your Feel,', 'Built For Your Game.' ),
	),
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

	// Background photo (full size and a 900px copy for phones)
	'background'      => array(
		'src'    => 'images/hero-bg.jpg',
		'small'  => 'images/hero-bg-900.jpg',
		'width'  => 1671,
		'height' => 941,
		'alt'    => 'The six Valence Asta English willow bats, Soar to Sirius, under stadium floodlights',
	),
);
