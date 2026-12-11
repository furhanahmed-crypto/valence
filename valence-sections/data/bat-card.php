<?php
/**
 * Content for the bat card (components/bat-card.php), used by Shop by grade and the product page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Transparent bat photos (studio background removed), named by product slug:
	// assets/<cutouts>/<slug>.webp. A bat without one falls back to its WooCommerce image.
	'cutouts' => 'images/bats',
	'brand'   => 'Valence',
	'action'  => 'View bat',
	'sale'    => 'Sale',
);
