<?php
/**
 * Where the floating cricket icons sit (components/floating-icons.php), per section.
 * Each row: icon (bat | ball | wicket), side (left = measured from the top, right = from the bottom),
 * offset (CSS length) and rotate (degrees). Two per section, as on eatrrite.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'home-craft'           => array(
		array( 'icon' => 'ball', 'side' => 'left', 'offset' => '12%', 'rotate' => -14 ),
		array( 'icon' => 'wicket', 'side' => 'right', 'offset' => '10%', 'rotate' => 10 ),
	),
	'home-reels'           => array(
		array( 'icon' => 'bat', 'side' => 'left', 'offset' => '20%', 'rotate' => 16 ),
		array( 'icon' => 'ball', 'side' => 'right', 'offset' => '12%', 'rotate' => -10 ),
	),
	'shop-by-grade'        => array(
		array( 'icon' => 'bat', 'side' => 'left', 'offset' => '30%', 'rotate' => -18 ),
		array( 'icon' => 'ball', 'side' => 'right', 'offset' => '14%', 'rotate' => 12 ),
	),
	'home-happy-customers' => array(
		array( 'icon' => 'wicket', 'side' => 'left', 'offset' => '22%', 'rotate' => -10 ),
		array( 'icon' => 'bat', 'side' => 'right', 'offset' => '12%', 'rotate' => 16 ),
	),
	'home-reviews'         => array(
		array( 'icon' => 'ball', 'side' => 'left', 'offset' => '26%', 'rotate' => 14 ),
		array( 'icon' => 'bat', 'side' => 'right', 'offset' => '12%', 'rotate' => -16 ),
	),
	'about-story'          => array(
		array( 'icon' => 'wicket', 'side' => 'left', 'offset' => '18%', 'rotate' => -12 ),
		array( 'icon' => 'ball', 'side' => 'right', 'offset' => '10%', 'rotate' => 14 ),
	),
	'about-journey'        => array(
		array( 'icon' => 'bat', 'side' => 'left', 'offset' => '24%', 'rotate' => 14 ),
		array( 'icon' => 'wicket', 'side' => 'right', 'offset' => '12%', 'rotate' => -10 ),
	),
	'about-philosophy'     => array(
		array( 'icon' => 'ball', 'side' => 'left', 'offset' => '24%', 'rotate' => -12 ),
		array( 'icon' => 'bat', 'side' => 'right', 'offset' => '14%', 'rotate' => 18 ),
	),
);
