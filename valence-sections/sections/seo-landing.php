<?php
/**
 * Section:   SEO – Hyderabad landing pages
 * Shortcodes: [vas_custom_bat_content]         Custom Cricket Bat Hyderabad (#556)
 *             [vas_english_willow_content]     English Willow Cricket Bat Hyderabad (#571)
 *             [vas_repair_page_content]        Cricket Bat Repair Hyderabad (#576)
 *             [vas_willow_comparison_content]  English Willow vs Kashmir Willow (#581)
 * Content:   data/seo-landing.php   Layout: components/article.php
 * From:      WPCode snippets #555, #570, #575, #580 (redesigned Dec 2026)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'vas_custom_bat_content', fn() => valence_article( valence_data( 'seo-landing' )['custom-bat'] ) );
add_shortcode( 'vas_english_willow_content', fn() => valence_article( valence_data( 'seo-landing' )['english-willow'] ) );
add_shortcode( 'vas_repair_page_content', fn() => valence_article( valence_data( 'seo-landing' )['bat-repair'] ) );
add_shortcode( 'vas_willow_comparison_content', fn() => valence_article( valence_data( 'seo-landing' )['willow-comparison'] ) );
