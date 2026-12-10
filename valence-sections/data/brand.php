<?php
/**
 * Brand manifest: one place for the business details used across the site
 * (header, footer and any section). Read with valence_data( 'brand' ).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'Valence Asta Sports',
	'legal_name'  => 'Valence Asta Sports Pvt Ltd',
	'description' => 'Handcrafted English willow cricket bats, built for players who demand precision, power and performance at every level of the game.',

	// White horizontal logo for dark backgrounds. Original artwork: design-source/logo-white.png.
	'logo'        => array(
		'src'    => 'images/logo-white.png',
		'width'  => 600,
		'height' => 153,
	),

	'phone'       => array(
		'display' => '+91 98494 76365',
		'link'    => 'tel:+919849476365',
	),
	'email'       => 'ananthvss@gmail.com',
	'address'     => array(
		'1st Floor, TreeInn, Plot 1274',
		'Road No. 63 & 63A, Jubilee Hills Check Post Rd',
		'Jubilee Hills, Hyderabad',
		'Telangana 500033',
	),
	'maps_url'    => 'https://www.google.com/maps/search/?api=1&query=Valence+Asta+Sports+Jubilee+Hills+Hyderabad',

	'social'      => array(
		'Instagram' => 'https://www.instagram.com/valenceastasports/',
		'Facebook'  => 'https://www.facebook.com/valenceastasports/',
	),
);
