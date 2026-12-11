<?php
/**
 * Section:   ABOUT – Our Story
 * Shortcode: [vas_our_story]
 * Used on:   Our Story (#83, not linked from the menu)
 * Content:   data/about-our-story.php   Layout: components/article.php
 * From:      WPCode snippet "Our Story" (redesigned Dec 2026)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'vas_our_story', fn() => valence_article( valence_data( 'about-our-story' ) ) );
