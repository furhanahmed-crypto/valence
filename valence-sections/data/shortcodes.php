<?php
/**
 * Clean "va_" names for every shortcode this plugin provides (read by valence_sections_register_va_shortcodes()
 * in valence-sections.php). Use these on new pages: [va_home_hero] instead of [valence_hero_section].
 *
 * The original names on the right keep working too, because live pages already use them. Never remove them.
 * va_name => original shortcode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Global
	'va_header'                  => 'vas_header_nav',
	'va_footer'                  => 'valence_footer',

	// Home
	'va_home_hero'               => 'valence_hero_section',
	'va_home_craft'              => 'vas_home_intro',
	'va_home_marquee'            => 'valence_home_marquee',
	'va_home_reels'              => 'valence_home_reels',
	'va_shop_by_grade'           => 'product_list_shortcode',
	'va_home_customers'          => 'happy_customers',
	'va_home_reviews'            => 'testimonials_section',
	'va_philosophy'              => 'valence_philosophy',

	// About
	'va_about'                   => 'premium_bat_about',
	'va_our_story'               => 'vas_our_story',

	// Services
	'va_services'                => 'premium_bat_services',
	'va_service_bat_repair'      => 'service_bat_repairs',
	'va_service_handle'          => 'service_handle_replacement',
	'va_service_weight'          => 'service_weight_balancing',

	// Shop
	'va_all_products'            => 'all_products',
	'va_product_page'            => 'a2_woo_product_page',
	'va_custom_bat'              => 'valance_custom_bat',

	// Pages
	'va_contact'                 => 'valance_contact_form',
	'va_blog'                    => 'vas_blog_section',
	'va_account'                 => 'valance_account',
	'va_bat_guide'               => 'valance_bat_guide',
	'va_seo_custom_bat'          => 'vas_custom_bat_content',
	'va_seo_english_willow'      => 'vas_english_willow_content',
	'va_seo_bat_repair'          => 'vas_repair_page_content',
	'va_seo_willow_comparison'   => 'vas_willow_comparison_content',
	'va_privacy_policy'          => 'privacy_policy',
	'va_terms'                   => 'terms_conditions',
	'va_shipping_policy'         => 'shipping_policy',
);
