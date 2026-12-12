<?php
/**
 * ACCOUNT – My Account, part 02: After registration and login: welcome banner flag and fixes for /my-account/{username}/ 404s.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// POST-REGISTRATION FLOW + ACCOUNT URL SAFETY
// (WooCommerce hub + one-time welcome; fixes UM "redirect to profile" 404s on /my-account/{username}/)
// ============================================

/**
 * My Account page URL with optional first-visit welcome flag (query string for Valance UI).
 *
 * @param bool $with_welcome Whether to append vac_welcome=1 for the onboarding banner.
 * @return string
 */
function valance_vac_myaccount_url( $with_welcome = false ) {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return home_url( '/' );
	}
	$page_id = wc_get_page_id( 'myaccount' );
	if ( $page_id <= 0 ) {
		return home_url( '/' );
	}
	$url = get_permalink( $page_id );
	if ( ! $url ) {
		return home_url( '/' );
	}
	$args = array( 'tab' => 'dashboard' );
	if ( $with_welcome ) {
		$args['vac_welcome'] = '1';
	}
	return add_query_arg( $args, $url );
}

/**
 * Mark user for one-time "welcome to your account" banner (Amazon/Shopify-style hub landing).
 *
 * @param int $user_id User ID.
 */
function valance_vac_flag_welcome_banner( $user_id ) {
	$user_id = absint( $user_id );
	if ( ! $user_id ) {
		return;
	}
	update_user_meta( $user_id, 'vac_show_welcome_onboarding', '1' );
}

/**
 * Known WooCommerce My Account endpoint path segments (avoids redirecting real endpoints).
 *
 * @return string[]
 */
function valance_vac_wc_account_endpoint_segments() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$segments = array();
	if ( function_exists( 'WC' ) && WC()->query && method_exists( WC()->query, 'get_query_vars' ) ) {
		foreach ( WC()->query->get_query_vars() as $key => $val ) {
			$segments[] = (string) $key;
			if ( $val && (string) $val !== (string) $key ) {
				$segments[] = (string) $val;
			}
		}
	}
	$segments = array_unique( array_filter( $segments ) );
	$cache    = $segments;
	return $cache;
}

/**
 * If UM sends users to /my-account/{username}/, WooCommerce does not define that route → 404.
 * Redirect to the real My Account page (dashboard tab) with optional welcome.
 */
function valance_vac_fix_myaccount_username_404() {
	if ( is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		return;
	}
	if ( ! function_exists( 'wc_get_page_id' ) || ! is_404() ) {
		return;
	}
	$page_id = wc_get_page_id( 'myaccount' );
	if ( $page_id <= 0 ) {
		return;
	}
	$account_slug = get_post_field( 'post_name', $page_id );
	if ( ! $account_slug ) {
		return;
	}
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) : '';
	$path = trim( (string) $path, '/' );
	if ( '' === $path ) {
		return;
	}
	$parts = explode( '/', $path );
	if ( count( $parts ) < 2 || $parts[0] !== $account_slug ) {
		return;
	}
	$second = $parts[1];
	if ( valance_vac_wc_account_endpoint_segments() && in_array( $second, valance_vac_wc_account_endpoint_segments(), true ) ) {
		return;
	}
	// Order-received / pay flows often use extra segments; avoid hijacking.
	if ( count( $parts ) > 2 ) {
		return;
	}
	// Pure numeric second segment might be a legacy order URL on some setups.
	if ( ctype_digit( $second ) ) {
		return;
	}
	$uid = function_exists( 'get_current_user_id' ) ? get_current_user_id() : 0;
	$welcome = false;
	if ( $uid ) {
		$user = get_userdata( $uid );
		if ( $user && $user->user_nicename === $second ) {
			$welcome = (bool) get_user_meta( $uid, 'vac_show_welcome_onboarding', true );
		}
	}
	wp_safe_redirect( valance_vac_myaccount_url( $welcome ), 302 );
	exit;
}
add_action( 'template_redirect', 'valance_vac_fix_myaccount_username_404', 0 );

/** UM: flag welcome banner once registration is approved (before redirects). */
function valance_vac_um_flag_welcome_on_approved( $user_id ) {
	valance_vac_flag_welcome_banner( $user_id );
}
add_action( 'um_post_registration_approved_hook', 'valance_vac_um_flag_welcome_on_approved', 10, 1 );

// UM may still redirect to um_user_profile_url() (often /my-account/{username}/). template_redirect above fixes the 404 without fighting UM's internal redirect order.

/**
 * Normalize login redirects that point at /my-account/{username}/ to the dashboard.
 *
 * @param string           $redirect_to URL user is being redirected to.
 * @param string           $requested_redirect_to Requested redirect.
 * @param WP_User|WP_Error $user User or error.
 * @return string
 */
function valance_vac_login_redirect_normalize( $redirect_to, $requested_redirect_to, $user ) {
	if ( is_wp_error( $user ) || ! function_exists( 'wc_get_page_id' ) ) {
		return $redirect_to;
	}
	$page_id = wc_get_page_id( 'myaccount' );
	if ( $page_id <= 0 ) {
		return $redirect_to;
	}
	$account_slug = get_post_field( 'post_name', $page_id );
	if ( ! $account_slug ) {
		return $redirect_to;
	}
	$path = wp_parse_url( $redirect_to, PHP_URL_PATH );
	if ( ! $path ) {
		return $redirect_to;
	}
	$path = trim( $path, '/' );
	$parts = explode( '/', $path );
	if ( count( $parts ) === 2 && $parts[0] === $account_slug ) {
		$seg = $parts[1];
		if ( $seg && ! in_array( $seg, valance_vac_wc_account_endpoint_segments(), true ) && ! ctype_digit( $seg ) && $seg === $user->user_nicename ) {
			return valance_vac_myaccount_url( (bool) get_user_meta( $user->ID, 'vac_show_welcome_onboarding', true ) );
		}
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'valance_vac_login_redirect_normalize', 999, 3 );

/**
 * WooCommerce template redirect: keep checkout flows on My Account consistent.
 *
 * @param string $url Redirect.
 * @return string
 */
function valance_vac_wc_login_redirect( $url, $user = null ) {
	if ( ! $user instanceof WP_User ) {
		return $url;
	}
	return valance_vac_login_redirect_normalize( $url, '', $user );
}
add_filter( 'woocommerce_login_redirect', 'valance_vac_wc_login_redirect', 99, 2 );
