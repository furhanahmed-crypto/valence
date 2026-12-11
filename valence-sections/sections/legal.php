<?php
/**
 * Section:   LEGAL – Privacy, Terms, Shipping and Returns
 * Shortcodes: [privacy_policy]    Privacy Policy (#291)
 *             [terms_conditions]  Terms and Conditions (#300)
 *             [shipping_policy]   Shipping and Returns (#305)
 * Content:   data/legal.php   Layout: components/article.php
 * From:      WPCode snippets (legal pages; redesigned Dec 2026)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'privacy_policy', fn() => valence_article( valence_data( 'legal' )['privacy'] ) );
add_shortcode( 'terms_conditions', fn() => valence_article( valence_data( 'legal' )['terms'] ) );
add_shortcode( 'shipping_policy', fn() => valence_article( valence_data( 'legal' )['shipping'] ) );
