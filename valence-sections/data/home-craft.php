<?php
/**
 * Content for HOME – The Craft (sections/home-craft.php).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'eyebrow'          => 'The craft',
	'heading'          => 'Handcrafted English willow cricket bats, custom-built in Hyderabad',
	'lead'             => 'From grain structure and balance to pickup and weight, every bat is individually hand-carved by our master craftsmen to match your playing style.',

	// [ title, text ]
	'steps'            => array(
		array( 'Cleft chosen in England', 'Every English willow cleft is graded and handpicked for straight grains and a clean face.' ),
		array( 'Hand-carved in Hyderabad', 'Our craftsmen shape the profile, edges and spine by hand in our Jubilee Hills workshop.' ),
		array( 'Tuned to how you play', 'Weight, pickup, handle and balance are set to your style, not to a factory average.' ),
		array( 'Looked after for life', 'Repairs, handle replacement and weight balancing at the same workshop that made it.' ),
	),

	'primary_action'   => array( 'Start your custom bat', '/custom-bat/' ),
	'secondary_action' => array( 'Our services', '/services/' ),

	'image'            => array(
		'src'     => '/wp-content/uploads/2026/06/happy-customer-img-12.jpeg',
		'width'   => 960,
		'height'  => 1280,
		'alt'     => 'A young cricketer with his handcrafted Valence Asta English willow bat at the Hyderabad workshop',
		'caption' => 'Picked up from the workshop, Hyderabad',
	),
);
