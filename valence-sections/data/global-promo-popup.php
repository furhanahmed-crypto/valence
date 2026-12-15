<?php
/**
 * Content for the promo popup (sections/global-promo-popup.php).
 * To run a new offer: swap the image in assets/images/promo/, change the text, code and end date.
 * To switch it off early: set 'enabled' to false.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'enabled'  => true,
	// Hidden automatically after this moment (site timezone, Settings → General)
	'ends_at'  => '2026-12-31 23:59:59',
	// Opens this long after the page loads, once per browser session (closed = gone until the tab closes)
	'delay_ms' => 3000,
	// 'image': the poster alone, clicking it opens cta url. 'split': poster left, offer text and code right.
	'layout'   => 'image',

	'image'    => array(
		'src'    => 'images/promo/year-end-sale-2026.webp',
		'width'  => 1086,
		'height' => 1448,
		'alt'    => 'Valence Year End Sale: 20% off all Valence English willow bats with promo code WRAP2026, offer ends 31 December 2026',
	),

	'eyebrow'  => 'Year End Sale',
	'heading'  => 'Grab 20% off',
	'lead'     => 'On every Valence English willow bat. Use the promo code below at the checkout screen.',
	'code'     => array(
		'label'  => 'Promo code',
		'value'  => 'WRAP2026',
		'copy'   => 'Copy',
		'copied' => 'Copied',
		'toast'  => 'Promo code copied',
	),
	'note'     => 'Limited period offer. Ends 31 December 2026.',
	'cta'      => array(
		'label' => 'Shop the bats',
		'url'   => '/shop/bats/english-willow/',
	),
	'dismiss'  => 'Maybe later',
	'close'    => 'Close',
);
