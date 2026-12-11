<?php
/**
 * Content for SHOP – Custom Bat Builder (sections/shop-custom-bat-builder.php).
 *
 * Step 1 (the model) lists the WooCommerce bats. Every other step and every price is here.
 * The server adds these prices up itself when the bat goes in the cart, so the browser's
 * total is only a display: change a price here and it changes everywhere.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'banner'       => array(
		'eyebrow' => 'Custom bat',
		'title'   => 'Build Your Custom English Willow Cricket Bat',
		'lead'    => 'Made to order: your weight, your profile, your identity.',
		// [ value, label ]
		'stats'   => array(
			array( '10 steps', 'From willow to grip' ),
			array( 'Made to order', 'In our Hyderabad workshop' ),
			array( 'English willow', 'Hand-picked in England' ),
		),
	),

	'model_step'   => array(
		'title' => 'Choose your model',
		'desc'  => 'Pick the willow grade your bat is built from. Everything after this is shaped to you.',
	),

	// Option steps, in order. Each option: [ value, label, description, price ].
	// An option may add 'image' => '/wp-content/uploads/…' (shown above its label).
	'steps'        => array(
		'handle'    => array(
			'label'   => 'Handle',
			'title'   => 'Handle type',
			'desc'    => 'Choose how the handle sits in your hands.',
			'options' => array(
				array( 'round', 'Round', 'The traditional feel, used by most professionals.', 0 ),
				array( 'oval', 'Oval', 'Better grip orientation; suits top-hand-dominant players.', 0 ),
				array( 'semi-oval', 'Semi-oval', 'A blend of round and oval that suits every style.', 0 ),
			),
		),
		'profile'   => array(
			'label'   => 'Profile',
			'title'   => 'Bat profile',
			'desc'    => 'The profile sets how weight is spread down the blade and where the sweet spot sits.',
			'options' => array(
				array( 'duck-bill', 'Duck bill', 'A high spine that tapers sharply to the toe: a very light pickup with a big middle.', 0 ),
				array( 'semi-duck-bill', 'Semi duck bill', 'A gentler taper with a more traditional look; power and an easy pickup in balance.', 0 ),
				array( 'mid-to-low', 'Mid to low', 'A lower sweet spot for front-foot power, ideal on slower, low-bouncing pitches.', 0 ),
			),
		),
		'toe'       => array(
			'label'   => 'Toe',
			'title'   => 'Toe shape',
			'desc'    => 'The toe changes the look, the balance and how long the bottom of the bat lasts.',
			'options' => array(
				array( 'round-toe', 'Round toe', 'Classic rounded toe with an even balance.', 0 ),
				array( 'square-toe', 'Square toe', 'Modern square toe with more wood low down for power.', 0 ),
			),
		),
		'spine'     => array(
			'label'   => 'Spine',
			'title'   => 'Spine profile',
			'desc'    => 'Spine height changes the pickup and the depth of the sweet spot.',
			'options' => array(
				array( 'thin', 'Thin spine', 'Lighter pickup for bat speed and timing.', 0 ),
				array( 'medium', 'Medium spine', 'The best all-rounder, popular with most batters.', 0 ),
				array( 'thick', 'Thick spine', 'Maximum power for players who hit through the ball.', 0 ),
			),
		),
		'knocking'  => array(
			'label'   => 'Knocking',
			'title'   => 'Oiling & knocking-in',
			'desc'    => 'Oiling feeds the willow and stops cracks; knocking-in readies the bat for the hard ball.',
			'options' => array(
				array( 'oiling-knocking', 'Oiling & knocking', 'Hand-oiled and knocked in by machine and by hand. Arrives ready to play.', 1300 ),
				array( 'knocking-only', 'Knocking only', 'Knocked in by machine and by hand. You oil it yourself.', 1000 ),
				array( 'knocking-no', 'Do it myself', 'Sent without oiling or knocking. Prepare it yourself before playing.', 0 ),
			),
		),
		'scuff'     => array(
			'label'   => 'Scuff sheet',
			'title'   => 'Scuff sheet',
			'desc'    => 'A protective face sheet that adds years to the blade.',
			'options' => array(
				array( 'scuff-full', 'Full fibre', 'Fibre-glass protection across the whole face.', 300, 'image' => '/wp-content/uploads/2026/06/full-fiber-scuff-sheet-300x300.jpg' ),
				array( 'scuff-clear', 'Clear with fibre edge', 'Clear face protection with fibre-reinforced edges.', 300, 'image' => '/wp-content/uploads/2026/06/clear-plus-fibre-scuff-sheet-300x300.jpg' ),
				array( 'scuff-none', 'No scuff sheet', 'The natural willow face.', 0 ),
			),
		),
		'grip'      => array(
			'label'   => 'Extra grip',
			'title'   => 'Extra grip',
			'desc'    => 'A second grip on top for a thicker, more cushioned handle.',
			'options' => array(
				array( 'grip-yes', 'Add an extra grip', 'A second grip fitted over the first.', 300 ),
				array( 'grip-no', 'Standard grip', 'One grip, as usual.', 0 ),
			),
		),
		'engraving' => array(
			'label'   => 'Engraving',
			'title'   => 'Name engraving',
			'desc'    => 'Have your name engraved on the blade.',
			'options' => array(
				array( 'name-engraving', 'Add my name', 'Your name laser-engraved on the blade. Type it in the last step.', 1000 ),
				array( 'skip-engraving', 'No engraving', 'Continue without engraving.', 0 ),
			),
		),
	),

	// Last step: measurements and contact details
	'details_step' => array(
		'title' => 'Your measurements & details',
		'desc'  => 'Almost done. Add your measurements and contact details, then pay securely.',
	),
	'measurements' => array(
		'weight'      => array( 'Bat weight', array( '2lb 7oz', '2lb 8oz', '2lb 9oz', '2lb 10oz', '2lb 11oz', '2lb 12oz', '2lb 13oz', '2lb 14oz', '3lb+' ) ),
		'size'        => array( 'Bat size', array( 'Size 4', 'Size 5', 'Size 6', 'Harrow', 'Full Size' ) ),
		'handle_size' => array( 'Handle size', array( 'Short Handle', 'Long Handle' ) ),
	),
	'fields'       => array(
		'fname'        => 'First name',
		'lname'        => 'Last name',
		'email'        => 'Email',
		'phone'        => 'Phone',
		'engrave_text' => 'Name to engrave',
		'notes'        => 'Notes or special requests (optional)',
	),

	// Buttons and the build summary
	'labels'       => array(
		'step'        => 'Step %1$d of %2$d',
		'back'        => 'Back',
		'next'        => 'Next',
		'pay'         => 'Pay securely',
		'paying'      => 'Taking you to payment…',
		'select'      => 'Select',
		'summary'     => 'Your build',
		'model'       => 'Model',
		'empty'       => 'Choose a model to begin.',
		'total'       => 'Total',
		'included'    => 'Included',
		'tax_note'    => 'Inclusive of taxes. Shipping is added at checkout.',
		'required'    => 'Please fill in the highlighted fields.',
		'failed'      => 'Something went wrong. Please try again or call us.',
	),
);
