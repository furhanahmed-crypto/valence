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
	'title'     => 'Delivered over 5000 smiles across India', // default; the shortcode's title="" overrides it
	'note'      => 'Every bat is collected from, or shipped out of, our Jubilee Hills workshop.',
	'strip_label' => 'Photos of Valence Asta customers with their bats',
	'photo_alt' => 'Valence Asta customer %d with a new English willow bat', // %d = photo number
	'show_label' => 'Show photo %d', // %d = photo number
	'prev_label' => 'Previous photo',
	'next_label' => 'Next photo',

	// The stack: seven cards show at once, so use at least 8 photos (more photos = a longer intro spin feel).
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
