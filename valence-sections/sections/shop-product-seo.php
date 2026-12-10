<?php
/**
 * Section:   SHOP – Product SEO (Yoast)
 * Shortcode: none (hooks only)
 * Used on:   Every product page (Yoast filters, no shortcode)
 * From:      WPCode snippet #610 "Product SEO Manager"
 */

/**
 * A2 WooCommerce Product SEO Manager
 *
 * Dynamically controls:
 * - Yoast SEO Title
 * - Yoast Meta Description
 * - Yoast Open Graph Title
 * - Yoast Open Graph Description
 *
 * Product pages continue using the same:
 * [a2_woo_product_page]
 *
 * No individual Yoast editing is required.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ---------------------------------------------------------
 * PRODUCT SEO CONFIGURATION
 * ---------------------------------------------------------
 *
 * Use the WooCommerce product slug as the key.
 *
 * Example:
 * /product/valence-soar
 * becomes:
 * valence-soar
 */

function a2_product_seo_config() {

	return array(

		'valence-soar' => array(
			'title'       => 'Valence Soar Grade 5 English Willow Cricket Bat ₹13,125',
			'description' => 'Valence Soar: Grade 5 English willow cricket bat with light pickup and a forgiving sweet spot built for players developing their game. ₹13,125, Hyderabad.',
			'h1'          => 'Valence Soar Grade 5 English Willow Cricket Bat',
		),

		'valence-alpha' => array(
			'title'       => 'Valence Alpha Grade 4 English Willow Cricket Bat',
			'description' => 'Valence Alpha: Grade 4 English willow bat with a fuller profile and enlarged sweet spot for explosive power with control. ₹18,375. Handcrafted in Hyderabad.',
			'h1'          => 'Valence Alpha Grade 4 English Willow Cricket Bat',
		),

		'valence-spectre' => array(
			'title'       => 'Valence Spectre Grade 3 English Willow Cricket Bat',
			'description' => 'Valence Spectre: Grade 3 English willow bat with a sharp pickup and responsive sweet spot, built for timing and placement. ₹26,250. Made in Hyderabad.',
			'h1'          => 'Valence Spectre Grade 3 English Willow Cricket Bat',
		),

		'valence-aura' => array(
			'title'       => 'Valence Aura Grade 2 English Willow Cricket Bat',
			'description' => 'Valence Aura: Grade 2 English willow bat balancing power and control, with an enhanced sweet spot and crisp feel. ₹31,500. Handcrafted, Hyderabad.',
			'h1'          => 'Valence Aura Grade 2 English Willow Cricket Bat',
		),

		'valence-viceroy' => array(
			'title'       => 'Valence Viceroy Grade 1 English Willow Cricket Bat',
			'description' => 'Valence Viceroy: Grade 1 English willow, our finest standard grade — exceptional pickup, sculpted spine and enhanced edges. ₹52,500. Hyderabad craftsmanship.',
			'h1'          => 'Valence Viceroy Grade 1 English Willow Cricket Bat',
		),

		'valence-sirius' => array(
			'title'       => 'Valence Sirius Player Edition English Willow Bat',
			'description' => 'Valence Sirius: our Player Edition bat, hand-selected English willow with a sculpted spine and enlarged sweet spot. ₹68,250. The peak of Valence craftsmanship.',
			'h1'          => 'Valence Sirius Player Edition English Willow Cricket Bat',
		),

	);

}


/**
 * ---------------------------------------------------------
 * GET CURRENT PRODUCT SEO DATA
 * ---------------------------------------------------------
 */

function a2_get_current_product_seo() {

	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return false;
	}

	$product_id = get_queried_object_id();

	if ( ! $product_id ) {
		return false;
	}

	$product = wc_get_product( $product_id );

	if ( ! $product ) {
		return false;
	}

	$slug   = $product->get_slug();
	$config = a2_product_seo_config();

	if ( empty( $config[ $slug ] ) ) {
		return false;
	}

	return $config[ $slug ];
}


/**
 * ---------------------------------------------------------
 * YOAST SEO TITLE
 * ---------------------------------------------------------
 *
 * Controls:
 * <title>...</title>
 */

function a2_product_yoast_title( $title ) {

	$seo = a2_get_current_product_seo();

	if ( ! empty( $seo['title'] ) ) {
		return $seo['title'];
	}

	return $title;
}

add_filter(
	'wpseo_title',
	'a2_product_yoast_title',
	20
);


/**
 * ---------------------------------------------------------
 * YOAST META DESCRIPTION
 * ---------------------------------------------------------
 */

function a2_product_yoast_description( $description ) {

	$seo = a2_get_current_product_seo();

	if ( ! empty( $seo['description'] ) ) {
		return $seo['description'];
	}

	return $description;
}

add_filter(
	'wpseo_metadesc',
	'a2_product_yoast_description',
	20
);


/**
 * ---------------------------------------------------------
 * YOAST OPEN GRAPH TITLE
 * ---------------------------------------------------------
 *
 * Used when the product URL is shared on:
 * - Facebook
 * - WhatsApp
 * - LinkedIn
 * etc.
 */

function a2_product_yoast_og_title( $title ) {

	$seo = a2_get_current_product_seo();

	if ( ! empty( $seo['title'] ) ) {
		return $seo['title'];
	}

	return $title;
}

add_filter(
	'wpseo_opengraph_title',
	'a2_product_yoast_og_title',
	20
);


/**
 * ---------------------------------------------------------
 * YOAST OPEN GRAPH DESCRIPTION
 * ---------------------------------------------------------
 */

function a2_product_yoast_og_description( $description ) {

	$seo = a2_get_current_product_seo();

	if ( ! empty( $seo['description'] ) ) {
		return $seo['description'];
	}

	return $description;
}

add_filter(
	'wpseo_opengraph_desc',
	'a2_product_yoast_og_description',
	20
);
