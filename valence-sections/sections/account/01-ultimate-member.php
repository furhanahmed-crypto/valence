<?php
/**
 * ACCOUNT – My Account, part 01: Ultimate Member embed helpers: form IDs, asset loading, the login/register form HTML.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ultimate Member embed helpers (merged into this snippet).
 * Fixes blank login/register when [valance_account] is used with UM outside standard UM pages.
 */

/**
 * Ultimate Member form IDs (WP Admin → Ultimate Member → Forms).
 * Your site: Login 91, Register 90, Profile 92. "Default" column can be No — these IDs still work.
 * Override per environment in wp-config.php: define( 'VALANCE_UM_LOGIN_FORM_ID', 91 );
 */
if ( ! defined( 'VALANCE_UM_LOGIN_FORM_ID' ) ) {
	define( 'VALANCE_UM_LOGIN_FORM_ID', 91 );
}
if ( ! defined( 'VALANCE_UM_REGISTER_FORM_ID' ) ) {
	define( 'VALANCE_UM_REGISTER_FORM_ID', 90 );
}
if ( ! defined( 'VALANCE_UM_PROFILE_FORM_ID' ) ) {
	define( 'VALANCE_UM_PROFILE_FORM_ID', 92 );
}

/**
 * Enqueue Ultimate Member assets when forms are embedded outside standard UM pages.
 */
function valance_um_force_enqueue() {
	if ( ! function_exists( 'UM' ) ) {
		return;
	}
	$obj = UM()->enqueue();
	if ( ! is_object( $obj ) || ! method_exists( $obj, 'enqueue_scripts' ) ) {
		return;
	}
	$obj->enqueue_scripts();
	// Some UM versions hook extra assets here.
	if ( function_exists( 'do_action' ) ) {
		do_action( 'um_enqueue_scripts' );
	}
}

/**
 * Output HTML for UM form by mode: login | register | profile.
 *
 * @param string $mode login|register
 * @return string
 */
function valance_um_get_form_html( $mode ) {
	if ( ! function_exists( 'UM' ) ) {
		return '';
	}

	valance_um_force_enqueue();

	$mode = sanitize_key( $mode );
	if ( ! in_array( $mode, array( 'login', 'register' ), true ) ) {
		return '';
	}

	/**
	 * Allow plugins / wp-config to override: add_filter( 'valance_um_form_id', fn( $id, $m ) => $m === 'login' ? 91 : $id, 10, 2 );
	 */
	$form_id = absint( apply_filters( 'valance_um_form_id', 0, $mode ) );

	// Explicit IDs from this file (or wp-config constants) — matches UM shortcodes e.g. [ultimatemember form_id="91"].
	if ( ! $form_id ) {
		if ( 'login' === $mode ) {
			$form_id = absint( VALANCE_UM_LOGIN_FORM_ID );
		} elseif ( 'register' === $mode ) {
			$form_id = absint( VALANCE_UM_REGISTER_FORM_ID );
		}
	}

	// UM global settings (when "default" forms are assigned in UM).
	if ( ! $form_id && method_exists( UM()->options(), 'get' ) ) {
		$key = ( 'login' === $mode ) ? 'core_login_form' : 'core_register_form';
		$form_id = absint( UM()->options()->get( $key ) );
	}

	// Last resort: first published um_form with matching _um_mode.
	if ( ! $form_id ) {
		$forms = get_posts(
			array(
				'post_type'      => 'um_form',
				'posts_per_page' => 1,
				'post_status'    => 'publish',
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'meta_key'       => '_um_mode',
				'meta_value'     => $mode,
			)
		);
		if ( ! empty( $forms[0] ) ) {
			$form_id = absint( $forms[0]->ID );
		}
	}

	if ( ! $form_id ) {
		return '';
	}

	$html = do_shortcode( '[ultimatemember form_id="' . $form_id . '"]' );

	/**
	 * If still empty, try legacy shortcodes (some UM versions).
	 */
	if ( ! $html && shortcode_exists( 'ultimatemember_login' ) && 'login' === $mode ) {
		$html = do_shortcode( '[ultimatemember_login]' );
	}
	if ( ! $html && shortcode_exists( 'ultimatemember_register' ) && 'register' === $mode ) {
		$html = do_shortcode( '[ultimatemember_register]' );
	}

	return $html;
}

/**
 * Load UM assets early on pages that need them (before shortcode runs).
 */
function valance_um_enqueue_on_account_and_shortcode() {
	if ( ! function_exists( 'UM' ) ) {
		return;
	}

	$need = false;

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$need = true;
	}

	global $post;
	if ( $post instanceof WP_Post ) {
		if ( has_shortcode( $post->post_content, 'valance_account' ) ) {
			$need = true;
		}
		// Elementor / page builders: shortcode may live in meta, not post_content.
		if ( ! $need && function_exists( 'get_post_meta' ) ) {
			$elementor = get_post_meta( $post->ID, '_elementor_data', true );
			if ( is_string( $elementor ) && false !== strpos( $elementor, 'valance_account' ) ) {
				$need = true;
			}
		}
	}

	if ( $need ) {
		valance_um_force_enqueue();
	}
}
add_action( 'wp_enqueue_scripts', 'valance_um_enqueue_on_account_and_shortcode', 5 );

/**
 * Use this at the start of your Valance `wp_enqueue_scripts` inline-CSS block
 * instead of only has_shortcode(), so Elementor / My Account still get assets.
 *
 * @return bool
 */
function valance_vac_should_load_inline_assets() {
	global $post;

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return true;
	}

	if ( $post instanceof WP_Post ) {
		if ( has_shortcode( $post->post_content, 'valance_account' ) ) {
			return true;
		}
		$elementor = get_post_meta( $post->ID, '_elementor_data', true );
		if ( is_string( $elementor ) && false !== strpos( $elementor, 'valance_account' ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Prevent UM wrappers from staying invisible when CSS/JS load order conflicts.
 */
function valance_um_embed_visibility_css() {
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
		return;
	}
	echo '<style id="valance-um-embed-fix">.vac-um-form .um,.vac-um-form .um-form,.vac-auth-forms .um{opacity:1!important;visibility:visible!important;position:relative!important;min-height:80px}.vac-auth-forms .um-field,.vac-auth-forms .um-field-label{display:block!important}</style>';
}
add_action( 'wp_head', 'valance_um_embed_visibility_css', 99 );
