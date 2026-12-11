<?php
/**
 * Section:   GUIDE – Beginners Bat Guide
 * Shortcode: [valance_bat_guide]
 * Used on:   Beginners Bat Guide (#455)
 * Content:   data/guide-beginners-bat.php   Layout: components/article.php
 * From:      WPCode snippet "Beginners Bat Guide" (redesigned Dec 2026)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'valance_bat_guide', fn() => valence_article( valence_data( 'guide-beginners-bat' ) ) );
