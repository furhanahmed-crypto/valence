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

	// Plugin image (assets/), 4:5: the six bats and their stone plinth from the hero, cut out on a
	// transparent background (the frame supplies the light gold). To go back to the dark cinematic
	// version, set src to 'images/craft-bats-cinematic.jpg' (kept for that).
	'image'            => array(
		'src'     => 'images/craft-bats.webp',
		'width'   => 960,
		'height'  => 1200,
		'alt'     => 'The six Valence Asta English willow bats, Soar to Sirius, standing on a stone plinth',
		'caption' => 'The range, Soar to Sirius',
	),
	// The round badge on the image (components/ball-badge.php): text circling the edge, label and value in the middle
	'ball'             => array(
		'ring'  => 'The range · Soar · Alpha · Spectre · Aura · Viceroy · Sirius · ',
		'label' => 'The range',
		'value' => '6 bats',
	),
);
