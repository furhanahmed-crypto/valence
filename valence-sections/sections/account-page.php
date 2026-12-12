<?php
/**
 * Section:   ACCOUNT – My Account
 * Shortcode: [valance_account]
 * Used on:   My account (#36)
 * Content:   data/account-page.php (banners)   Styles: assets/css/account-page.css
 * From:      WPCode snippet #149 "Account page" (restyled Dec 2026: banner, design tokens;
 *            sign-in, registration, orders, tracking, wishlist and settings logic unchanged)
 */

/**
 * Valance Premium Account — complete single snippet (WooCommerce + Ultimate Member)
 *
 * Shortcode: [valance_account]
 *
 * Includes: UM asset enqueue/embed helpers, account UI, AJAX login/register, inline CSS/JS.
 * UM form IDs: Login 91, Register 90 (override via wp-config or filters).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The account area is split into parts in sections/account/ (numbered in reading order):
 * 01 Ultimate Member forms · 02 redirects · 03 shortcode + sign-in · 04–10 the tabs · 11 AJAX · 12 script.
 * If the old WPCode snippet #149 is still active its functions already exist: then nothing is loaded
 * (and it is logged), so the site never crashes with "Cannot redeclare".
 */
( function () {
	$parts = glob( __DIR__ . '/account/*.php' );
	foreach ( $parts as $part ) {
		$clash = valence_sections_find_clash( $part );
		if ( $clash ) {
			error_log( 'Valence Sections: skipped account-page.php (' . $clash . '() already exists; turn off its WPCode snippet).' );
			return;
		}
	}
	foreach ( $parts as $part ) {
		require_once $part;
	}
} )();
