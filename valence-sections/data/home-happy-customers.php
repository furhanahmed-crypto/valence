<?php
/**
 * Content for HOME – Happy Customers (sections/home-happy-customers.php).
 * To add a photo, upload it to Media and add its path to 'photos'.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'eyebrow'   => 'Happy customers',
	'title'     => 'Picked up by players across Hyderabad', // default; the shortcode's title="" overrides it
	'note'      => 'Every bat is collected from, or shipped out of, our Jubilee Hills workshop.',
	'strip_label' => 'Photos of Valence Asta customers with their bats',
	'photo_alt' => 'Valence Asta customer %d with a new English willow bat', // %d = photo number

	'photos'    => array(
		'/wp-content/uploads/2026/06/happy-customer-img-1.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-2.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-3.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-4.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-5.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-6.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-7.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-8.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-9.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-10.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-11.jpeg',
		'/wp-content/uploads/2026/06/happy-customer-img-12.jpeg',
	),
);
