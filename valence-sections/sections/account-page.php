<?php
/**
 * Section:   ACCOUNT – My Account
 * Shortcode: [valance_account]
 * Used on:   My account (#36)
 * From:      WPCode snippet #149 "Account page"
 */

/**
 * Valance Premium Account — complete single snippet (WooCommerce + Ultimate Member)
 *
 * Shortcode: [valance_account]
 *
 * Includes: UM asset enqueue/embed helpers, account UI, AJAX login/register, inline CSS/JS.
 * UM form IDs: Login 91, Register 90 (override via wp-config or filters).
 */
if (!defined('ABSPATH')) exit;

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

// ============================================
// MAIN ACCOUNT SHORTCODE
// ============================================

function valance_account_shortcode($atts) {
    
    if (!class_exists('WooCommerce')) {
        return '<p style="text-align:center;padding:40px;">WooCommerce is required.</p>';
    }

    ob_start();
    
    if (!is_user_logged_in()) {
        echo valance_auth_forms();
        return ob_get_clean();
    }

    $user = wp_get_current_user();
    $tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'dashboard';
    
    ?>
    <div class="vac" data-uid="<?php echo $user->ID; ?>">
        
        <!-- Sidebar -->
        <aside class="vac-side">
            <div class="vac-profile">
                <div class="vac-avatar">
                    <?php echo get_avatar($user->ID, 96); ?>
                    <span class="vac-avatar-badge">✓</span>
                </div>
                <h3 class="vac-name"><?php echo esc_html($user->display_name); ?></h3>
                <p class="vac-email"><?php echo esc_html($user->user_email); ?></p>
                <div class="vac-member-since">
                    Member since <?php echo date('M Y', strtotime($user->user_registered)); ?>
                </div>
            </div>

            <nav class="vac-menu">
                <a href="?tab=dashboard" class="vac-menu-item <?php echo $tab === 'dashboard' ? 'active' : ''; ?>">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </span>
                    <span>Dashboard</span>
                </a>
                <a href="?tab=orders" class="vac-menu-item <?php echo $tab === 'orders' ? 'active' : ''; ?>">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                    </span>
                    <span>My Orders</span>
                    <?php 
                    $pending = count(wc_get_orders(['customer_id' => $user->ID, 'status' => ['processing', 'on-hold'], 'limit' => -1]));
                    if ($pending > 0) : ?>
                        <span class="vac-badge"><?php echo $pending; ?></span>
                    <?php endif; ?>
                </a>
                <a href="?tab=tracking" class="vac-menu-item <?php echo $tab === 'tracking' ? 'active' : ''; ?>">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </span>
                    <span>Track Order</span>
                </a>
                <a href="?tab=wishlist" class="vac-menu-item <?php echo $tab === 'wishlist' ? 'active' : ''; ?>">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                    </span>
                    <span>Wishlist</span>
                </a>
                <a href="?tab=addresses" class="vac-menu-item <?php echo $tab === 'addresses' ? 'active' : ''; ?>">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </span>
                    <span>Addresses</span>
                </a>
                
                <div class="vac-menu-divider"></div>
                
                <a href="?tab=profile" class="vac-menu-item <?php echo $tab === 'profile' ? 'active' : ''; ?>">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <span>Profile Settings</span>
                </a>
                <a href="?tab=security" class="vac-menu-item <?php echo $tab === 'security' ? 'active' : ''; ?>">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                    </span>
                    <span>Security</span>
                </a>
                <a href="<?php echo wp_logout_url(home_url()); ?>" class="vac-menu-item vac-logout">
                    <span class="vac-menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </span>
                    <span>Sign Out</span>
                </a>
            </nav>
        </aside>

        <!-- Mobile Header -->
        <div class="vac-mobile-header">
            <button class="vac-mobile-toggle" id="vacMenuToggle">
                <span></span><span></span><span></span>
            </button>
            <span class="vac-mobile-title"><?php echo ucfirst($tab); ?></span>
            <div class="vac-mobile-avatar"><?php echo get_avatar($user->ID, 36); ?></div>
        </div>

        <!-- Main Content -->
        <main class="vac-main">
            <?php
            switch ($tab) {
                case 'orders':
                    echo valance_tab_orders();
                    break;
                case 'tracking':
                    echo valance_tab_tracking();
                    break;
                case 'wishlist':
                    echo valance_tab_wishlist();
                    break;
                case 'addresses':
                    echo valance_tab_addresses();
                    break;
                case 'profile':
                    echo valance_tab_profile();
                    break;
                case 'security':
                    echo valance_tab_security();
                    break;
                default:
                    echo valance_tab_dashboard();
            }
            ?>
        </main>

        <!-- Mobile Overlay -->
        <div class="vac-overlay" id="vacOverlay"></div>
    </div>
    <?php
    
    return ob_get_clean();
}
add_shortcode('valance_account', 'valance_account_shortcode');
function valance_auth_forms() {
	ob_start();
	?>
	<div class="vac-auth">
		<div class="vac-auth-container">

			<!-- Left: Branding -->
			<div class="vac-auth-brand">
				<div class="vac-auth-brand-content">
					<h1>Welcome to<br><strong>Valance</strong></h1>
					<p>Your premium cricket gear destination. Sign in to track orders, save favorites, and enjoy a personalized shopping experience.</p>

					<div class="vac-auth-features">
						<div class="vac-auth-feature">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
							<span>Track your orders in real-time</span>
						</div>
						<div class="vac-auth-feature">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
							<span>Save items to your wishlist</span>
						</div>
						<div class="vac-auth-feature">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
							<span>Faster checkout with saved details</span>
						</div>
					</div>
				</div>
			</div>

			<!-- Right: Forms -->
			<div class="vac-auth-forms">
				<div class="vac-auth-tabs">
					<button type="button" class="vac-auth-tab active" data-tab="login">Sign In</button>
					<button type="button" class="vac-auth-tab" data-tab="register">Create Account</button>
				</div>

				<!-- Login Form -->
				<div class="vac-auth-panel active" id="vac-login">
					<?php
					$um_login = function_exists( 'valance_um_get_form_html' ) ? valance_um_get_form_html( 'login' ) : '';
					if ( $um_login ) :
						?>
						<div class="vac-um-form vac-um-login">
							<?php echo $um_login; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- UM form HTML ?>
						</div>
					<?php else : ?>
						<form class="vac-form" id="vacLoginForm">
							<?php wp_nonce_field( 'vac_login', 'vac_login_nonce' ); ?>

							<div class="vac-field">
								<label>Email Address</label>
								<div class="vac-input-wrap">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
									<input type="email" name="user_login" placeholder="you@example.com" required autocomplete="username">
								</div>
							</div>

							<div class="vac-field">
								<label>Password</label>
								<div class="vac-input-wrap">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
									<input type="password" name="user_password" placeholder="••••••••" required autocomplete="current-password">
									<button type="button" class="vac-toggle-pw" aria-label="Show password">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
									</button>
								</div>
							</div>

							<div class="vac-field-row">
								<label class="vac-check">
									<input type="checkbox" name="remember" value="1">
									<span class="vac-checkmark"></span>
									Remember me
								</label>
								<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="vac-link">Forgot password?</a>
							</div>

							<button type="submit" class="vac-btn vac-btn-primary vac-btn-full">
								<span>Sign In</span>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
							</button>

							<div class="vac-form-msg"></div>
						</form>
					<?php endif; ?>
				</div>

				<!-- Register Form -->
				<div class="vac-auth-panel" id="vac-register">
					<?php
					$um_register = function_exists( 'valance_um_get_form_html' ) ? valance_um_get_form_html( 'register' ) : '';
					if ( $um_register ) :
						?>
						<div class="vac-um-form vac-um-register">
							<?php echo $um_register; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php else : ?>
						<form class="vac-form" id="vacRegisterForm">
							<?php wp_nonce_field( 'vac_register', 'vac_register_nonce' ); ?>

							<div class="vac-field-grid">
								<div class="vac-field">
									<label>First Name</label>
									<input type="text" name="first_name" placeholder="John" required autocomplete="given-name">
								</div>
								<div class="vac-field">
									<label>Last Name</label>
									<input type="text" name="last_name" placeholder="Doe" required autocomplete="family-name">
								</div>
							</div>

							<div class="vac-field">
								<label>Email Address</label>
								<div class="vac-input-wrap">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
									<input type="email" name="user_email" placeholder="you@example.com" required autocomplete="email">
								</div>
							</div>

							<div class="vac-field">
								<label>Phone Number</label>
								<div class="vac-input-wrap">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
									<input type="tel" name="phone" placeholder="+91 98765 43210" required autocomplete="tel">
								</div>
							</div>

							<div class="vac-field">
								<label>Password</label>
								<div class="vac-input-wrap">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
									<input type="password" name="user_password" id="regPassword" placeholder="Min 8 characters" required minlength="8" autocomplete="new-password">
									<button type="button" class="vac-toggle-pw" aria-label="Show password">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
									</button>
								</div>
								<div class="vac-pw-strength">
									<div class="vac-pw-bar"></div>
								</div>
							</div>

							<label class="vac-check">
								<input type="checkbox" name="terms" required value="1">
								<span class="vac-checkmark"></span>
								I agree to the <a href="/terms">Terms</a> & <a href="/privacy">Privacy Policy</a>
							</label>

							<label class="vac-check">
								<input type="checkbox" name="newsletter" value="1">
								<span class="vac-checkmark"></span>
								Subscribe to newsletter for exclusive offers
							</label>

							<button type="submit" class="vac-btn vac-btn-primary vac-btn-full">
								<span>Create Account</span>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
							</button>

							<div class="vac-form-msg"></div>
						</form>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
// ============================================
// DASHBOARD TAB
// ============================================

function valance_tab_dashboard() {
    $user = wp_get_current_user();
    $orders = wc_get_orders(['customer_id' => $user->ID, 'limit' => 3, 'orderby' => 'date', 'order' => 'DESC']);
    $total_orders = wc_get_customer_order_count($user->ID);
    $total_spent = wc_get_customer_total_spent($user->ID);
    $pending = wc_get_orders(['customer_id' => $user->ID, 'status' => ['processing'], 'limit' => -1]);

    $show_onboarding = false;
    if ( get_user_meta( $user->ID, 'vac_show_welcome_onboarding', true ) || isset( $_GET['vac_welcome'] ) ) {
        $show_onboarding = true;
        delete_user_meta( $user->ID, 'vac_show_welcome_onboarding' );
    }

    ob_start();
    ?>
    <div class="vac-dashboard">
        <?php if ( $show_onboarding ) : ?>
        <div class="vac-onboarding" role="status">
            <div class="vac-onboarding-inner">
                <div class="vac-onboarding-text">
                    <strong><?php echo esc_html( __( 'Welcome to your account', 'woocommerce' ) ); ?></strong>
                    <p><?php echo esc_html( __( 'Track orders, manage addresses, and shop faster next time. Use the shortcuts below to get started.', 'woocommerce' ) ); ?></p>
                </div>
                <a class="vac-onboarding-dismiss" href="<?php echo esc_url( remove_query_arg( 'vac_welcome' ) ); ?>"><?php echo esc_html( __( 'Dismiss', 'woocommerce' ) ); ?></a>
            </div>
        </div>
        <?php endif; ?>
        <div class="vac-welcome">
            <div class="vac-welcome-text">
                <span class="vac-greeting"><?php echo valance_get_greeting(); ?></span>
                <h1><?php echo esc_html($user->first_name ?: $user->display_name); ?> 👋</h1>
                <p>Here's what's happening with your account today.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="vac-stats">
            <div class="vac-stat">
                <div class="vac-stat-icon" style="--c:#6366f1">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                </div>
                <div class="vac-stat-content">
                    <span class="vac-stat-value"><?php echo $total_orders; ?></span>
                    <span class="vac-stat-label">Total Orders</span>
                </div>
            </div>
            <div class="vac-stat">
                <div class="vac-stat-icon" style="--c:#f59e0b">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="vac-stat-content">
                    <span class="vac-stat-value"><?php echo count($pending); ?></span>
                    <span class="vac-stat-label">In Progress</span>
                </div>
            </div>
            <div class="vac-stat">
                <div class="vac-stat-icon" style="--c:#10b981">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <div class="vac-stat-content">
                    <span class="vac-stat-value"><?php echo wc_price($total_spent); ?></span>
                    <span class="vac-stat-label">Total Spent</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="vac-quick-actions">
            <a href="?tab=tracking" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <span>Track Order</span>
            </a>
            <a href="?tab=addresses" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <span>Addresses</span>
            </a>
            <a href="?tab=wishlist" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                </div>
                <span>Wishlist</span>
            </a>
            <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
                </div>
                <span>Shop Now</span>
            </a>
        </div>

        <!-- Recent Orders -->
        <div class="vac-section">
            <div class="vac-section-header">
                <h2>Recent Orders</h2>
                <a href="?tab=orders" class="vac-view-all">View All →</a>
            </div>
            
            <?php if (!empty($orders)) : ?>
                <div class="vac-orders-mini">
                    <?php foreach ($orders as $order) : 
                        $items = $order->get_items();
                        $first_item = reset($items);
                        $product = $first_item ? $first_item->get_product() : null;
                    ?>
                        <div class="vac-order-mini">
                            <div class="vac-order-mini-img">
                                <?php 
                                if ($product) {
                                    echo $product->get_image('thumbnail');
                                } else {
                                    echo wc_placeholder_img('thumbnail');
                                }
                                ?>
                                <?php if (count($items) > 1) : ?>
                                    <span class="vac-order-mini-more">+<?php echo count($items) - 1; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="vac-order-mini-info">
                                <span class="vac-order-mini-id">#<?php echo $order->get_order_number(); ?></span>
                                <span class="vac-order-mini-date"><?php echo wc_format_datetime($order->get_date_created(), 'M j, Y'); ?></span>
                            </div>
                            <div class="vac-order-mini-status">
                                <span class="vac-status vac-status--<?php echo $order->get_status(); ?>">
                                    <?php echo wc_get_order_status_name($order->get_status()); ?>
                                </span>
                            </div>
                            <div class="vac-order-mini-total">
                                <?php echo $order->get_formatted_order_total(); ?>
                            </div>
                            <a href="?tab=orders&view=<?php echo $order->get_id(); ?>" class="vac-order-mini-action">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="vac-empty-state">
                    <div class="vac-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                    </div>
                    <h3>No orders yet</h3>
                    <p>When you place orders, they'll appear here</p>
                    <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-btn vac-btn-primary">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

function valance_get_greeting() {
    $hour = current_time('G');
    if ($hour < 12) return 'Good morning,';
    if ($hour < 17) return 'Good afternoon,';
    return 'Good evening,';
}

// ============================================
// ORDERS TAB
// ============================================

function valance_tab_orders() {
    $user = wp_get_current_user();
    
    // Single order view
    if (isset($_GET['view'])) {
        return valance_single_order(intval($_GET['view']));
    }
    
    $page = max(1, isset($_GET['pg']) ? intval($_GET['pg']) : 1);
    $per_page = 8;
    $orders = wc_get_orders([
        'customer_id' => $user->ID,
        'limit' => $per_page,
        'offset' => ($page - 1) * $per_page,
        'orderby' => 'date',
        'order' => 'DESC',
    ]);
    $total = wc_get_customer_order_count($user->ID);
    $pages = ceil($total / $per_page);

    ob_start();
    ?>
    <div class="vac-orders">
        <div class="vac-page-header">
            <h1>My Orders</h1>
            <p><?php echo $total; ?> order<?php echo $total !== 1 ? 's' : ''; ?> placed</p>
        </div>

        <?php if (!empty($orders)) : ?>
            <div class="vac-orders-list">
                <?php foreach ($orders as $order) : 
                    $items = $order->get_items();
                ?>
                    <div class="vac-order-card">
                        <div class="vac-order-card-header">
                            <div class="vac-order-card-meta">
                                <span class="vac-order-id">Order #<?php echo $order->get_order_number(); ?></span>
                                <span class="vac-order-date"><?php echo wc_format_datetime($order->get_date_created(), 'F j, Y'); ?></span>
                            </div>
                            <span class="vac-status vac-status--<?php echo $order->get_status(); ?>">
                                <?php echo wc_get_order_status_name($order->get_status()); ?>
                            </span>
                        </div>
                        
                        <div class="vac-order-card-items">
                            <?php 
                            $count = 0;
                            foreach ($items as $item) : 
                                if ($count >= 4) break;
                                $product = $item->get_product();
                                $count++;
                            ?>
                                <div class="vac-order-item-thumb" title="<?php echo esc_attr($item->get_name()); ?>">
                                    <?php echo $product ? $product->get_image('thumbnail') : wc_placeholder_img('thumbnail'); ?>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($items) > 4) : ?>
                                <div class="vac-order-item-more">+<?php echo count($items) - 4; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="vac-order-card-footer">
                            <div class="vac-order-total">
                                <span>Total</span>
                                <strong><?php echo $order->get_formatted_order_total(); ?></strong>
                            </div>
                            <div class="vac-order-actions">
                                <?php if (in_array($order->get_status(), ['processing', 'completed', 'shipped'])) : ?>
                                    <a href="?tab=tracking&order=<?php echo $order->get_id(); ?>" class="vac-btn vac-btn-outline vac-btn-sm">Track</a>
                                <?php endif; ?>
                                <a href="?tab=orders&view=<?php echo $order->get_id(); ?>" class="vac-btn vac-btn-primary vac-btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pages > 1) : ?>
                <div class="vac-pagination">
                    <?php if ($page > 1) : ?>
                        <a href="?tab=orders&pg=<?php echo $page - 1; ?>" class="vac-page-btn">← Previous</a>
                    <?php endif; ?>
                    <span class="vac-page-info">Page <?php echo $page; ?> of <?php echo $pages; ?></span>
                    <?php if ($page < $pages) : ?>
                        <a href="?tab=orders&pg=<?php echo $page + 1; ?>" class="vac-page-btn">Next →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        <?php else : ?>
            <div class="vac-empty-state">
                <div class="vac-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                </div>
                <h3>No orders yet</h3>
                <p>Your order history will appear here</p>
                <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-btn vac-btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

function valance_single_order($order_id) {
    $order = wc_get_order($order_id);
    $user = wp_get_current_user();
    
    if (!$order || $order->get_customer_id() !== $user->ID) {
        return '<div class="vac-error">Order not found.</div>';
    }

    ob_start();
    ?>
    <div class="vac-order-detail">
        <a href="?tab=orders" class="vac-back-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Orders
        </a>

        <div class="vac-order-detail-header">
            <div>
                <h1>Order #<?php echo $order->get_order_number(); ?></h1>
                <p>Placed on <?php echo wc_format_datetime($order->get_date_created(), 'F j, Y \a\t g:i A'); ?></p>
            </div>
            <span class="vac-status vac-status--<?php echo $order->get_status(); ?> vac-status--lg">
                <?php echo wc_get_order_status_name($order->get_status()); ?>
            </span>
        </div>

        <!-- Progress -->
        <div class="vac-order-progress">
            <?php
            $steps = [
                ['id' => 'placed', 'label' => 'Order Placed', 'done' => true],
                ['id' => 'confirmed', 'label' => 'Confirmed', 'done' => in_array($order->get_status(), ['processing', 'completed', 'shipped'])],
                ['id' => 'shipped', 'label' => 'Shipped', 'done' => in_array($order->get_status(), ['completed', 'shipped'])],
                ['id' => 'delivered', 'label' => 'Delivered', 'done' => $order->get_status() === 'completed'],
            ];
            foreach ($steps as $i => $step) :
            ?>
                <div class="vac-progress-step <?php echo $step['done'] ? 'done' : ''; ?>">
                    <div class="vac-progress-dot"><?php echo $step['done'] ? '✓' : ($i + 1); ?></div>
                    <span><?php echo $step['label']; ?></span>
                </div>
                <?php if ($i < count($steps) - 1) : ?>
                    <div class="vac-progress-line <?php echo $step['done'] && $steps[$i+1]['done'] ? 'done' : ($step['done'] ? 'active' : ''); ?>"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Items -->
        <div class="vac-card">
            <h3>Items Ordered</h3>
            <div class="vac-order-items">
                <?php foreach ($order->get_items() as $item) : 
                    $product = $item->get_product();
                ?>
                    <div class="vac-order-item">
                        <div class="vac-order-item-img">
                            <?php echo $product ? $product->get_image('thumbnail') : wc_placeholder_img('thumbnail'); ?>
                        </div>
                        <div class="vac-order-item-info">
                            <h4><?php echo $item->get_name(); ?></h4>
                            <span class="vac-order-item-qty">Qty: <?php echo $item->get_quantity(); ?></span>
                        </div>
                        <div class="vac-order-item-price">
                            <?php echo $order->get_formatted_line_subtotal($item); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Summary Grid -->
        <div class="vac-order-grid">
            <div class="vac-card">
                <h3>Shipping Address</h3>
                <address><?php echo $order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address(); ?></address>
            </div>
            <div class="vac-card">
                <h3>Payment Method</h3>
                <p><?php echo $order->get_payment_method_title(); ?></p>
            </div>
            <div class="vac-card">
                <h3>Order Summary</h3>
                <div class="vac-summary">
                    <div class="vac-summary-row">
                        <span>Subtotal</span>
                        <span><?php echo wc_price($order->get_subtotal()); ?></span>
                    </div>
                    <?php if ($order->get_shipping_total() > 0) : ?>
                        <div class="vac-summary-row">
                            <span>Shipping</span>
                            <span><?php echo wc_price($order->get_shipping_total()); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($order->get_total_discount() > 0) : ?>
                        <div class="vac-summary-row vac-discount">
                            <span>Discount</span>
                            <span>-<?php echo wc_price($order->get_total_discount()); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="vac-summary-row vac-total">
                        <span>Total</span>
                        <span><?php echo $order->get_formatted_order_total(); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="vac-order-detail-actions">
            <?php if (in_array($order->get_status(), ['processing', 'completed', 'shipped'])) : ?>
                <a href="?tab=tracking&order=<?php echo $order->get_id(); ?>" class="vac-btn vac-btn-primary">Track Shipment</a>
            <?php endif; ?>
            <a href="mailto:support@valance.com?subject=Order%20<?php echo $order->get_order_number(); ?>" class="vac-btn vac-btn-outline">Need Help?</a>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// ============================================
// TRACKING TAB
// ============================================

function valance_tab_tracking() {
    $user = wp_get_current_user();
    $order_id = isset($_GET['order']) ? intval($_GET['order']) : 0;
    $recent = wc_get_orders(['customer_id' => $user->ID, 'status' => ['processing', 'on-hold', 'shipped'], 'limit' => 5]);

    ob_start();
    ?>
    <div class="vac-tracking">
        <div class="vac-page-header">
            <h1>Track Your Order</h1>
            <p>Enter your order number to track your shipment</p>
        </div>

        <div class="vac-tracking-search">
            <div class="vac-input-wrap vac-input-lg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="vacTrackInput" placeholder="Enter Order ID (e.g., 12345)" value="<?php echo $order_id; ?>">
                <button type="button" id="vacTrackBtn" class="vac-btn vac-btn-primary">Track</button>
            </div>
        </div>

        <div id="vacTrackResult">
            <?php if ($order_id) : 
                $order = wc_get_order($order_id);
                if ($order && $order->get_customer_id() === $user->ID) :
                    $tracking = get_post_meta($order_id, '_tracking_number', true);
                    $carrier = get_post_meta($order_id, '_shipping_carrier', true);
            ?>
                <div class="vac-tracking-result">
                    <div class="vac-tracking-header">
                        <div>
                            <h2>Order #<?php echo $order->get_order_number(); ?></h2>
                            <p><?php echo wc_format_datetime($order->get_date_created(), 'F j, Y'); ?></p>
                        </div>
                        <span class="vac-status vac-status--<?php echo $order->get_status(); ?>">
                            <?php echo wc_get_order_status_name($order->get_status()); ?>
                        </span>
                    </div>

                    <?php if ($tracking) : ?>
                        <div class="vac-tracking-info">
                            <div class="vac-tracking-info-item">
                                <span class="vac-label">Carrier</span>
                                <span class="vac-value"><?php echo $carrier ?: 'Standard Shipping'; ?></span>
                            </div>
                            <div class="vac-tracking-info-item">
                                <span class="vac-label">Tracking Number</span>
                                <span class="vac-value"><?php echo $tracking; ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="vac-timeline">
                        <div class="vac-timeline-item done">
                            <div class="vac-timeline-dot">✓</div>
                            <div class="vac-timeline-content">
                                <strong>Order Placed</strong>
                                <span><?php echo wc_format_datetime($order->get_date_created(), 'M j, Y - g:i A'); ?></span>
                            </div>
                        </div>
                        <div class="vac-timeline-item <?php echo in_array($order->get_status(), ['processing', 'completed']) ? 'done' : ''; ?>">
                            <div class="vac-timeline-dot"><?php echo in_array($order->get_status(), ['processing', 'completed']) ? '✓' : ''; ?></div>
                            <div class="vac-timeline-content">
                                <strong>Order Confirmed</strong>
                                <span>Your order is being prepared</span>
                            </div>
                        </div>
                        <div class="vac-timeline-item <?php echo $order->get_status() === 'completed' ? 'done' : ''; ?>">
                            <div class="vac-timeline-dot"><?php echo $order->get_status() === 'completed' ? '✓' : ''; ?></div>
                            <div class="vac-timeline-content">
                                <strong>Shipped</strong>
                                <span>On its way to you</span>
                            </div>
                        </div>
                        <div class="vac-timeline-item <?php echo $order->get_status() === 'completed' ? 'done' : ''; ?>">
                            <div class="vac-timeline-dot"><?php echo $order->get_status() === 'completed' ? '✓' : ''; ?></div>
                            <div class="vac-timeline-content">
                                <strong>Delivered</strong>
                                <span>Package delivered</span>
                            </div>
                        </div>
                    </div>

                    <div class="vac-tracking-address">
                        <strong>Delivering to:</strong>
                        <address><?php echo $order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address(); ?></address>
                    </div>
                </div>
            <?php else : ?>
                <div class="vac-error-msg">Order not found or you don't have access.</div>
            <?php endif; endif; ?>
        </div>

        <?php if (!empty($recent) && !$order_id) : ?>
            <div class="vac-section">
                <h2>Orders In Transit</h2>
                <div class="vac-transit-list">
                    <?php foreach ($recent as $o) : ?>
                        <a href="?tab=tracking&order=<?php echo $o->get_id(); ?>" class="vac-transit-item">
                            <div class="vac-transit-info">
                                <span class="vac-transit-id">#<?php echo $o->get_order_number(); ?></span>
                                <span class="vac-transit-date"><?php echo wc_format_datetime($o->get_date_created(), 'M j'); ?></span>
                            </div>
                            <span class="vac-status vac-status--<?php echo $o->get_status(); ?>">
                                <?php echo wc_get_order_status_name($o->get_status()); ?>
                            </span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

// ============================================
// WISHLIST TAB
// ============================================

function valance_tab_wishlist() {
    $user_id = get_current_user_id();
    $wishlist = get_user_meta($user_id, 'valance_wishlist', true) ?: [];

    ob_start();
    ?>
    <div class="vac-wishlist">
        <div class="vac-page-header">
            <h1>My Wishlist</h1>
            <p><?php echo count($wishlist); ?> item<?php echo count($wishlist) !== 1 ? 's' : ''; ?> saved</p>
        </div>

        <?php if (!empty($wishlist)) : ?>
            <div class="vac-wishlist-grid">
                <?php foreach ($wishlist as $pid) : 
                    $product = wc_get_product($pid);
                    if (!$product || !$product->is_visible()) continue;
                ?>
                    <div class="vac-wishlist-item" data-id="<?php echo $pid; ?>">
                        <button class="vac-wishlist-remove" data-id="<?php echo $pid; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                        <a href="<?php echo $product->get_permalink(); ?>" class="vac-wishlist-img">
                            <?php echo $product->get_image('woocommerce_thumbnail'); ?>
                        </a>
                        <div class="vac-wishlist-info">
                            <h3><a href="<?php echo $product->get_permalink(); ?>"><?php echo $product->get_name(); ?></a></h3>
                            <div class="vac-wishlist-price"><?php echo $product->get_price_html(); ?></div>
                            <?php if ($product->is_in_stock()) : ?>
                                <button class="vac-btn vac-btn-primary vac-btn-sm vac-add-cart" data-id="<?php echo $pid; ?>">Add to Cart</button>
                            <?php else : ?>
                                <span class="vac-out-stock">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="vac-empty-state">
                <div class="vac-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                </div>
                <h3>Your wishlist is empty</h3>
                <p>Save items you love for later</p>
                <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-btn vac-btn-primary">Explore Products</a>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

// ============================================
// ADDRESSES TAB
// ============================================

function valance_tab_addresses() {
    $user_id = get_current_user_id();
    
    // Handle save
    if (isset($_POST['save_address']) && wp_verify_nonce($_POST['addr_nonce'], 'save_addr')) {
        $type = sanitize_text_field($_POST['addr_type']);
        foreach (['first_name', 'last_name', 'company', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country', 'phone'] as $f) {
            update_user_meta($user_id, $type . '_' . $f, sanitize_text_field($_POST[$f] ?? ''));
        }
        echo '<div class="vac-notice vac-notice-success">Address saved successfully!</div>';
    }

    $editing = isset($_GET['edit']) ? sanitize_text_field($_GET['edit']) : '';
    
    ob_start();
    ?>
    <div class="vac-addresses">
        <div class="vac-page-header">
            <h1>My Addresses</h1>
            <p>Manage your shipping and billing addresses</p>
        </div>

        <?php if ($editing) : 
            $fields = [];
            foreach (['first_name', 'last_name', 'company', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country', 'phone'] as $f) {
                $fields[$f] = get_user_meta($user_id, $editing . '_' . $f, true);
            }
            $countries = WC()->countries->get_countries();
        ?>
            <a href="?tab=addresses" class="vac-back-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                Back
            </a>
            
            <div class="vac-card">
                <h2>Edit <?php echo ucfirst($editing); ?> Address</h2>
                <form method="post" class="vac-form">
                    <?php wp_nonce_field('save_addr', 'addr_nonce'); ?>
                    <input type="hidden" name="addr_type" value="<?php echo $editing; ?>">
                    
                    <div class="vac-field-grid">
                        <div class="vac-field">
                            <label>First Name *</label>
                            <input type="text" name="first_name" value="<?php echo esc_attr($fields['first_name']); ?>" required>
                        </div>
                        <div class="vac-field">
                            <label>Last Name *</label>
                            <input type="text" name="last_name" value="<?php echo esc_attr($fields['last_name']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="vac-field">
                        <label>Company (Optional)</label>
                        <input type="text" name="company" value="<?php echo esc_attr($fields['company']); ?>">
                    </div>
                    
                    <div class="vac-field">
                        <label>Phone *</label>
                        <input type="tel" name="phone" value="<?php echo esc_attr($fields['phone']); ?>" required>
                    </div>
                    
                    <div class="vac-field">
                        <label>Address Line 1 *</label>
                        <input type="text" name="address_1" value="<?php echo esc_attr($fields['address_1']); ?>" required>
                    </div>
                    
                    <div class="vac-field">
                        <label>Address Line 2</label>
                        <input type="text" name="address_2" value="<?php echo esc_attr($fields['address_2']); ?>">
                    </div>
                    
                    <div class="vac-field-grid">
                        <div class="vac-field">
                            <label>City *</label>
                            <input type="text" name="city" value="<?php echo esc_attr($fields['city']); ?>" required>
                        </div>
                        <div class="vac-field">
                            <label>State *</label>
                            <input type="text" name="state" value="<?php echo esc_attr($fields['state']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="vac-field-grid">
                        <div class="vac-field">
                            <label>Postcode *</label>
                            <input type="text" name="postcode" value="<?php echo esc_attr($fields['postcode']); ?>" required>
                        </div>
                        <div class="vac-field">
                            <label>Country *</label>
                            <select name="country" required>
                                <?php foreach ($countries as $code => $name) : ?>
                                    <option value="<?php echo $code; ?>" <?php selected($fields['country'], $code); ?>><?php echo $name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" name="save_address" class="vac-btn vac-btn-primary">Save Address</button>
                </form>
            </div>
        <?php else : ?>
            <div class="vac-address-grid">
                <?php foreach (['billing' => 'Billing Address', 'shipping' => 'Shipping Address'] as $type => $label) : 
                    $addr = [];
                    foreach (['first_name', 'last_name', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country'] as $f) {
                        $addr[$f] = get_user_meta($user_id, $type . '_' . $f, true);
                    }
                    $formatted = WC()->countries->get_formatted_address($addr);
                ?>
                    <div class="vac-card vac-address-card">
                        <div class="vac-address-header">
                            <h3><?php echo $label; ?></h3>
                            <a href="?tab=addresses&edit=<?php echo $type; ?>" class="vac-edit-btn">Edit</a>
                        </div>
                        <address>
                            <?php echo $formatted ?: '<span class="vac-no-addr">No address set</span>'; ?>
                        </address>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

// ============================================
// PROFILE TAB
// ============================================

function valance_tab_profile() {
    $user = wp_get_current_user();
    $user_id = $user->ID;
    
    // Handle save
    if (isset($_POST['save_profile']) && wp_verify_nonce($_POST['profile_nonce'], 'save_profile')) {
        wp_update_user([
            'ID' => $user_id,
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'display_name' => sanitize_text_field($_POST['display_name']),
        ]);
        update_user_meta($user_id, 'billing_phone', sanitize_text_field($_POST['phone']));
        $user = wp_get_current_user();
        echo '<div class="vac-notice vac-notice-success">Profile updated!</div>';
    }

    ob_start();
    ?>
    <div class="vac-profile">
        <div class="vac-page-header">
            <h1>Profile Settings</h1>
            <p>Manage your account information</p>
        </div>

        <div class="vac-card">
            <div class="vac-profile-header">
                <div class="vac-profile-avatar">
                    <?php echo get_avatar($user_id, 100); ?>
                </div>
                <div class="vac-profile-avatar-info">
                    <h3><?php echo esc_html( $user->display_name ); ?></h3>
                </div>
            </div>

            <form method="post" class="vac-form">
                <?php wp_nonce_field('save_profile', 'profile_nonce'); ?>
                
                <div class="vac-field-grid">
                    <div class="vac-field">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?php echo esc_attr($user->first_name); ?>" required>
                    </div>
                    <div class="vac-field">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?php echo esc_attr($user->last_name); ?>" required>
                    </div>
                </div>
                
                <div class="vac-field">
                    <label>Display Name</label>
                    <input type="text" name="display_name" value="<?php echo esc_attr($user->display_name); ?>" required>
                </div>
                
                <div class="vac-field">
                    <label>Email Address</label>
                    <input type="email" value="<?php echo esc_attr($user->user_email); ?>" disabled>
                    <span class="vac-field-hint">Contact support to change email</span>
                </div>
                
                <div class="vac-field">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" value="<?php echo esc_attr(get_user_meta($user_id, 'billing_phone', true)); ?>">
                </div>
                
                <button type="submit" name="save_profile" class="vac-btn vac-btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// ============================================
// SECURITY TAB
// ============================================

function valance_tab_security() {
    $user = wp_get_current_user();
    $error = $success = '';
    
    if (isset($_POST['change_pw']) && wp_verify_nonce($_POST['pw_nonce'], 'change_pw')) {
        if (!wp_check_password($_POST['current_pw'], $user->user_pass, $user->ID)) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($_POST['new_pw']) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($_POST['new_pw'] !== $_POST['confirm_pw']) {
            $error = 'Passwords do not match.';
        } else {
            wp_set_password($_POST['new_pw'], $user->ID);
            wp_logout();
            wp_redirect(add_query_arg('pw_changed', '1', wp_login_url()));
            exit;
        }
    }

    ob_start();
    ?>
    <div class="vac-security">
        <div class="vac-page-header">
            <h1>Security</h1>
            <p>Keep your account secure</p>
        </div>

        <?php if ($error) : ?>
            <div class="vac-notice vac-notice-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="vac-card">
            <h2>Change Password</h2>
            <form method="post" class="vac-form">
                <?php wp_nonce_field('change_pw', 'pw_nonce'); ?>
                
                <div class="vac-field">
                    <label>Current Password</label>
                    <div class="vac-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input type="password" name="current_pw" required>
                    </div>
                </div>
                
                <div class="vac-field">
                    <label>New Password</label>
                    <div class="vac-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input type="password" name="new_pw" id="newPw" required minlength="8">
                    </div>
                    <div class="vac-pw-strength"><div class="vac-pw-bar"></div></div>
                </div>
                
                <div class="vac-field">
                    <label>Confirm New Password</label>
                    <div class="vac-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input type="password" name="confirm_pw" required>
                    </div>
                </div>

                <div class="vac-pw-hints">
                    <span>Password must contain:</span>
                    <ul>
                        <li>At least 8 characters</li>
                        <li>Mix of letters and numbers</li>
                    </ul>
                </div>
                
                <button type="submit" name="change_pw" class="vac-btn vac-btn-primary">Update Password</button>
            </form>
        </div>

        <div class="vac-card">
            <h2>Account Activity</h2>
            <p class="vac-activity-info">
                <strong>Last login:</strong> <?php echo date('F j, Y \a\t g:i A'); ?><br>
                <strong>Member since:</strong> <?php echo date('F j, Y', strtotime($user->user_registered)); ?>
            </p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// ============================================
// AJAX HANDLERS
// ============================================

// Wishlist toggle
add_action('wp_ajax_vac_wishlist', function() {
    $pid = intval($_POST['product_id']);
    $uid = get_current_user_id();
    if (!$uid || !$pid) wp_send_json_error();
    
    $list = get_user_meta($uid, 'valance_wishlist', true) ?: [];
    
    if (in_array($pid, $list)) {
        $list = array_diff($list, [$pid]);
        $action = 'removed';
    } else {
        $list[] = $pid;
        $action = 'added';
    }
    
    update_user_meta($uid, 'valance_wishlist', array_values($list));
    wp_send_json_success(['action' => $action, 'count' => count($list)]);
});

// Login
add_action('wp_ajax_nopriv_vac_login', function() {
    check_ajax_referer('vac_login', 'vac_login_nonce');
    
    $user = wp_signon([
        'user_login' => sanitize_text_field($_POST['user_login']),
        'user_password' => $_POST['user_password'],
        'remember' => !empty($_POST['remember']),
    ], is_ssl());
    
    if (is_wp_error($user)) {
        wp_send_json_error($user->get_error_message());
    }
    wp_send_json_success(['redirect' => valance_vac_myaccount_url(false)]);
});

// Register
add_action('wp_ajax_nopriv_vac_register', function() {
    check_ajax_referer('vac_register', 'vac_register_nonce');
    
    $email = sanitize_email($_POST['user_email']);
    if (!is_email($email)) wp_send_json_error('Invalid email');
    if (email_exists($email)) wp_send_json_error('Email already registered');
    
    $uid = wp_create_user($email, $_POST['user_password'], $email);
    if (is_wp_error($uid)) wp_send_json_error($uid->get_error_message());
    
    wp_update_user([
        'ID' => $uid,
        'first_name' => sanitize_text_field($_POST['first_name']),
        'last_name' => sanitize_text_field($_POST['last_name']),
        'display_name' => sanitize_text_field($_POST['first_name'] . ' ' . $_POST['last_name']),
    ]);
    
    update_user_meta($uid, 'billing_phone', sanitize_text_field($_POST['phone']));
    update_user_meta($uid, 'billing_email', $email);
    
    wp_set_auth_cookie($uid);
    valance_vac_flag_welcome_banner($uid);
    wp_send_json_success(['redirect' => valance_vac_myaccount_url(true)]);
});

// ============================================
// STYLES
// ============================================

add_action('wp_enqueue_scripts', function() {
    if (!function_exists('valance_vac_should_load_inline_assets') || !valance_vac_should_load_inline_assets()) return;

    $css = '
:root{--vac-primary:#111;--vac-accent:#6366f1;--vac-success:#10b981;--vac-warning:#f59e0b;--vac-danger:#ef4444;--vac-bg:#f8fafc;--vac-card:#fff;--vac-border:#e2e8f0;--vac-text:#1e293b;--vac-muted:#64748b;--vac-radius:16px;--vac-shadow:0 1px 3px rgba(0,0,0,.05),0 1px 2px rgba(0,0,0,.1)}

*{box-sizing:border-box}

/* LAYOUT */
.vac{display:grid;grid-template-columns:280px 1fr;gap:30px;max-width:1400px;margin:0 auto;padding:40px 24px;min-height:80vh;background:var(--vac-bg)}
@media(max-width:968px){.vac{grid-template-columns:1fr;padding:0 0 100px}}

/* SIDEBAR */
.vac-side{background:var(--vac-card);border-radius:var(--vac-radius);padding:28px 20px;box-shadow:var(--vac-shadow);height:fit-content;position:sticky;top:100px}
@media(max-width:968px){.vac-side{position:fixed;top:0;left:0;width:300px;height:100%;z-index:9999;border-radius:0;transform:translateX(-100%);transition:transform .3s cubic-bezier(.4,0,.2,1)}.vac-side.open{transform:translateX(0)}}

.vac-profile{text-align:center;padding-bottom:24px;border-bottom:1px solid var(--vac-border);margin-bottom:20px}
.vac-avatar{width:80px;height:80px;margin:0 auto 14px;position:relative}
.vac-avatar img{width:100%;height:100%;border-radius:50%;object-fit:cover;border:3px solid var(--vac-card);box-shadow:0 4px 14px rgba(0,0,0,.1)}
.vac-avatar-badge{position:absolute;bottom:2px;right:2px;width:22px;height:22px;background:var(--vac-success);color:#fff;border-radius:50%;font-size:11px;display:flex;align-items:center;justify-content:center;border:2px solid var(--vac-card)}
.vac-name{font-size:18px;font-weight:700;margin:0 0 4px;color:var(--vac-text)}
.vac-email{font-size:13px;color:var(--vac-muted);margin:0 0 8px;word-break:break-all}
.vac-member-since{font-size:11px;color:var(--vac-muted);background:var(--vac-bg);padding:6px 12px;border-radius:20px;display:inline-block}

.vac-menu{display:flex;flex-direction:column;gap:4px}
.vac-menu-item{display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;color:var(--vac-text);text-decoration:none;font-size:14px;font-weight:500;transition:all .2s}
.vac-menu-item:hover{background:var(--vac-bg);color:var(--vac-text)}
.vac-menu-item.active{background:var(--vac-primary);color:#fff}
.vac-menu-item.active .vac-menu-icon svg{stroke:#fff}
.vac-menu-icon{width:20px;height:20px;flex-shrink:0}
.vac-menu-icon svg{width:100%;height:100%;stroke:var(--vac-muted)}
.vac-menu-item:hover .vac-menu-icon svg{stroke:var(--vac-text)}
.vac-badge{margin-left:auto;background:var(--vac-danger);color:#fff;font-size:11px;font-weight:600;padding:2px 8px;border-radius:10px}
.vac-menu-divider{height:1px;background:var(--vac-border);margin:12px 0}
.vac-logout{color:var(--vac-danger)}
.vac-logout:hover{background:#fef2f2}
.vac-logout .vac-menu-icon svg{stroke:var(--vac-danger)}

/* MOBILE HEADER */
.vac-mobile-header{display:none;position:fixed;top:0;left:0;right:0;height:60px;background:var(--vac-card);border-bottom:1px solid var(--vac-border);z-index:999;padding:0 16px;align-items:center;justify-content:space-between}
@media(max-width:968px){.vac-mobile-header{display:flex}}
.vac-mobile-toggle{width:40px;height:40px;background:none;border:none;cursor:pointer;display:flex;flex-direction:column;justify-content:center;gap:5px;padding:10px}
.vac-mobile-toggle span{display:block;width:20px;height:2px;background:var(--vac-text);transition:all .3s}
.vac-mobile-title{font-weight:600;font-size:16px}
.vac-mobile-avatar img{width:36px;height:36px;border-radius:50%}
.vac-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9998}
@media(max-width:968px){.vac-overlay.show{display:block}}

/* MAIN */
.vac-main{min-width:0}
@media(max-width:968px){.vac-main{padding:76px 16px 20px}}

/* PAGE HEADER */
.vac-page-header{margin-bottom:28px}
.vac-page-header h1{font-size:clamp(24px,5vw,32px);font-weight:700;margin:0 0 6px;color:var(--vac-text)}
.vac-page-header p{font-size:15px;color:var(--vac-muted);margin:0}

/* DASHBOARD */
.vac-onboarding{background:linear-gradient(135deg,#eef2ff 0%,#f8fafc 100%);border:1px solid var(--vac-border);border-radius:var(--vac-radius);padding:20px 22px;margin-bottom:24px;box-shadow:var(--vac-shadow)}
.vac-onboarding-inner{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}
.vac-onboarding-text strong{display:block;font-size:16px;color:var(--vac-text);margin-bottom:6px}
.vac-onboarding-text p{margin:0;font-size:14px;color:var(--vac-muted);line-height:1.5;max-width:52ch}
.vac-onboarding-dismiss{flex-shrink:0;font-size:14px;font-weight:600;color:var(--vac-accent);text-decoration:none;white-space:nowrap}
.vac-onboarding-dismiss:hover{text-decoration:underline}
.vac-welcome{margin-bottom:28px}
.vac-greeting{font-size:14px;color:var(--vac-muted);text-transform:uppercase;letter-spacing:1px}
.vac-welcome h1{font-size:clamp(26px,5vw,36px);font-weight:700;margin:8px 0 10px;color:var(--vac-text)}
.vac-welcome p{font-size:16px;color:var(--vac-muted);margin:0}

/* STATS */
.vac-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:28px}
.vac-stat{display:flex;align-items:center;gap:16px;background:var(--vac-card);padding:20px;border-radius:var(--vac-radius);box-shadow:var(--vac-shadow)}
.vac-stat-icon{width:52px;height:52px;border-radius:14px;background:color-mix(in srgb,var(--c) 12%,transparent);display:flex;align-items:center;justify-content:center}
.vac-stat-icon svg{width:24px;height:24px;stroke:var(--c)}
.vac-stat-value{font-size:24px;font-weight:700;color:var(--vac-text);display:block}
.vac-stat-label{font-size:13px;color:var(--vac-muted)}

/* QUICK ACTIONS */
.vac-quick-actions{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:28px}
@media(max-width:600px){.vac-quick-actions{grid-template-columns:repeat(2,1fr)}}
.vac-quick-action{display:flex;flex-direction:column;align-items:center;gap:10px;padding:20px 16px;background:var(--vac-card);border-radius:var(--vac-radius);text-decoration:none;color:var(--vac-text);font-size:13px;font-weight:500;box-shadow:var(--vac-shadow);transition:all .2s}
.vac-quick-action:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,0,0,.1);color:var(--vac-text)}
.vac-qa-icon{width:44px;height:44px;background:var(--vac-bg);border-radius:12px;display:flex;align-items:center;justify-content:center}
.vac-qa-icon svg{width:22px;height:22px;stroke:var(--vac-muted)}

/* SECTION */
.vac-section{margin-bottom:28px}
.vac-section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.vac-section-header h2{font-size:18px;font-weight:600;margin:0;color:var(--vac-text)}
.vac-view-all{font-size:14px;color:var(--vac-accent);text-decoration:none;font-weight:500}
.vac-view-all:hover{text-decoration:underline}

/* MINI ORDERS */
.vac-orders-mini{background:var(--vac-card);border-radius:var(--vac-radius);overflow:hidden;box-shadow:var(--vac-shadow)}
.vac-order-mini{display:grid;grid-template-columns:70px 1fr auto auto 32px;gap:16px;align-items:center;padding:16px 20px;border-bottom:1px solid var(--vac-border)}
.vac-order-mini:last-child{border-bottom:none}
@media(max-width:600px){.vac-order-mini{grid-template-columns:60px 1fr auto;gap:12px}.vac-order-mini-status,.vac-order-mini-action{display:none}}
.vac-order-mini-img{width:60px;height:60px;border-radius:10px;overflow:hidden;background:var(--vac-bg);position:relative}
.vac-order-mini-img img{width:100%;height:100%;object-fit:cover}
.vac-order-mini-more{position:absolute;inset:0;background:rgba(0,0,0,.6);color:#fff;font-size:12px;font-weight:600;display:flex;align-items:center;justify-content:center}
.vac-order-mini-id{font-weight:600;color:var(--vac-text);display:block}
.vac-order-mini-date{font-size:13px;color:var(--vac-muted)}
.vac-order-mini-total{font-weight:600;color:var(--vac-text)}
.vac-order-mini-action{width:32px;height:32px;display:flex;align-items:center;justify-content:center;color:var(--vac-muted)}
.vac-order-mini-action svg{width:18px;height:18px}

/* STATUS */
.vac-status{display:inline-flex;align-items:center;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600;text-transform:capitalize}
.vac-status--pending,.vac-status--on-hold{background:#fef3c7;color:#92400e}
.vac-status--processing{background:#dbeafe;color:#1e40af}
.vac-status--completed,.vac-status--shipped{background:#d1fae5;color:#065f46}
.vac-status--cancelled,.vac-status--failed{background:#fee2e2;color:#991b1b}
.vac-status--lg{padding:8px 18px;font-size:14px}

/* EMPTY STATE */
.vac-empty-state{text-align:center;padding:60px 20px;background:var(--vac-card);border-radius:var(--vac-radius);box-shadow:var(--vac-shadow)}
.vac-empty-icon{width:80px;height:80px;margin:0 auto 20px;background:var(--vac-bg);border-radius:50%;display:flex;align-items:center;justify-content:center}
.vac-empty-icon svg{width:40px;height:40px;stroke:var(--vac-muted)}
.vac-empty-state h3{font-size:20px;font-weight:600;margin:0 0 8px;color:var(--vac-text)}
.vac-empty-state p{font-size:15px;color:var(--vac-muted);margin:0 0 24px}

/* CARDS */
.vac-card{background:var(--vac-card);border-radius:var(--vac-radius);padding:24px;box-shadow:var(--vac-shadow);margin-bottom:20px}
.vac-card h2,.vac-card h3{font-size:16px;font-weight:600;margin:0 0 20px;color:var(--vac-text)}

/* ORDERS LIST */
.vac-orders-list{display:flex;flex-direction:column;gap:16px}
.vac-order-card{background:var(--vac-card);border-radius:var(--vac-radius);overflow:hidden;box-shadow:var(--vac-shadow)}
.vac-order-card-header{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;background:var(--vac-bg);border-bottom:1px solid var(--vac-border)}
.vac-order-id{font-weight:600;color:var(--vac-text)}
.vac-order-date{font-size:13px;color:var(--vac-muted);margin-left:12px}
.vac-order-card-items{display:flex;gap:8px;padding:20px;flex-wrap:wrap}
.vac-order-item-thumb{width:60px;height:60px;border-radius:10px;overflow:hidden;background:var(--vac-bg)}
.vac-order-item-thumb img{width:100%;height:100%;object-fit:cover}
.vac-order-item-more{width:60px;height:60px;border-radius:10px;background:var(--vac-bg);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:var(--vac-muted)}
.vac-order-card-footer{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-top:1px solid var(--vac-border)}
.vac-order-total span{font-size:13px;color:var(--vac-muted);display:block}
.vac-order-total strong{font-size:18px;color:var(--vac-text)}
.vac-order-actions{display:flex;gap:10px}

/* SINGLE ORDER */
.vac-back-btn{display:inline-flex;align-items:center;gap:6px;color:var(--vac-muted);text-decoration:none;font-size:14px;font-weight:500;margin-bottom:20px}
.vac-back-btn:hover{color:var(--vac-text)}
.vac-back-btn svg{width:18px;height:18px}
.vac-order-detail-header{display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:28px}
.vac-order-detail-header h1{font-size:28px;font-weight:700;margin:0 0 6px}
.vac-order-detail-header p{font-size:14px;color:var(--vac-muted);margin:0}

/* PROGRESS */
.vac-order-progress{display:flex;align-items:center;justify-content:space-between;padding:28px 24px;background:var(--vac-card);border-radius:var(--vac-radius);margin-bottom:24px;box-shadow:var(--vac-shadow)}
@media(max-width:600px){.vac-order-progress{flex-wrap:wrap;gap:16px;justify-content:center}.vac-progress-line{display:none}}
.vac-progress-step{display:flex;flex-direction:column;align-items:center;gap:10px}
.vac-progress-dot{width:40px;height:40px;border-radius:50%;background:var(--vac-border);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:600;color:var(--vac-muted)}
.vac-progress-step.done .vac-progress-dot{background:var(--vac-success);color:#fff}
.vac-progress-step span{font-size:12px;font-weight:500;color:var(--vac-muted)}
.vac-progress-step.done span{color:var(--vac-text)}
.vac-progress-line{flex:1;height:3px;background:var(--vac-border);margin:0 8px;margin-bottom:30px}
.vac-progress-line.done{background:var(--vac-success)}
.vac-progress-line.active{background:linear-gradient(90deg,var(--vac-success) 50%,var(--vac-border) 50%)}

/* ORDER ITEMS */
.vac-order-items{display:flex;flex-direction:column}
.vac-order-item{display:grid;grid-template-columns:70px 1fr auto;gap:16px;align-items:center;padding:16px 0;border-bottom:1px solid var(--vac-border)}
.vac-order-item:last-child{border-bottom:none}
.vac-order-item-img{width:70px;height:70px;border-radius:10px;overflow:hidden;background:var(--vac-bg)}
.vac-order-item-img img{width:100%;height:100%;object-fit:cover}
.vac-order-item-info h4{font-size:15px;font-weight:600;margin:0 0 6px;color:var(--vac-text)}
.vac-order-item-qty{font-size:13px;color:var(--vac-muted)}
.vac-order-item-price{font-weight:600;color:var(--vac-text)}

/* ORDER GRID */
.vac-order-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:20px}
.vac-order-grid .vac-card{margin:0}
.vac-order-grid address{font-style:normal;font-size:14px;line-height:1.7;color:var(--vac-muted)}
.vac-summary{display:flex;flex-direction:column;gap:10px}
.vac-summary-row{display:flex;justify-content:space-between;font-size:14px;color:var(--vac-muted)}
.vac-summary-row.vac-discount{color:var(--vac-success)}
.vac-summary-row.vac-total{font-weight:700;font-size:16px;color:var(--vac-text);padding-top:10px;border-top:1px solid var(--vac-border);margin-top:6px}
.vac-order-detail-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:24px}

/* TRACKING */
.vac-tracking-search{margin-bottom:28px}
.vac-input-lg{max-width:500px}
.vac-input-lg input{padding-right:120px}
.vac-input-lg .vac-btn{position:absolute;right:6px;top:50%;transform:translateY(-50%)}
.vac-tracking-result{background:var(--vac-card);border-radius:var(--vac-radius);padding:24px;box-shadow:var(--vac-shadow)}
.vac-tracking-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px}
.vac-tracking-header h2{font-size:20px;font-weight:600;margin:0 0 4px}
.vac-tracking-header p{font-size:14px;color:var(--vac-muted);margin:0}
.vac-tracking-info{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;padding:20px;background:var(--vac-bg);border-radius:12px;margin-bottom:24px}
.vac-label{font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:var(--vac-muted);display:block;margin-bottom:4px}
.vac-value{font-size:15px;font-weight:600;color:var(--vac-text)}

/* TIMELINE */
.vac-timeline{position:relative;padding-left:40px;margin:24px 0}
.vac-timeline::before{content:"";position:absolute;left:15px;top:10px;bottom:10px;width:2px;background:var(--vac-border)}
.vac-timeline-item{position:relative;padding-bottom:28px}
.vac-timeline-item:last-child{padding-bottom:0}
.vac-timeline-dot{position:absolute;left:-40px;width:32px;height:32px;border-radius:50%;background:var(--vac-card);border:2px solid var(--vac-border);display:flex;align-items:center;justify-content:center;font-size:12px;color:var(--vac-muted)}
.vac-timeline-item.done .vac-timeline-dot{background:var(--vac-success);border-color:var(--vac-success);color:#fff}
.vac-timeline-content strong{display:block;font-size:15px;margin-bottom:4px;color:var(--vac-text)}
.vac-timeline-content span{font-size:13px;color:var(--vac-muted)}
.vac-tracking-address{margin-top:24px;padding-top:20px;border-top:1px solid var(--vac-border)}
.vac-tracking-address strong{font-size:14px;display:block;margin-bottom:8px}
.vac-tracking-address address{font-style:normal;font-size:14px;color:var(--vac-muted);line-height:1.6}

.vac-transit-list{display:flex;flex-direction:column;gap:10px}
.vac-transit-item{display:flex;align-items:center;gap:16px;padding:16px 20px;background:var(--vac-card);border-radius:12px;text-decoration:none;box-shadow:var(--vac-shadow);transition:all .2s}
.vac-transit-item:hover{transform:translateX(4px)}
.vac-transit-id{font-weight:600;color:var(--vac-text)}
.vac-transit-date{font-size:13px;color:var(--vac-muted);margin-left:8px}
.vac-transit-item svg{margin-left:auto;width:18px;height:18px;stroke:var(--vac-muted)}

/* WISHLIST */
.vac-wishlist-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px}
.vac-wishlist-item{position:relative;background:var(--vac-card);border-radius:var(--vac-radius);overflow:hidden;box-shadow:var(--vac-shadow)}
.vac-wishlist-remove{position:absolute;top:10px;right:10px;width:32px;height:32px;background:var(--vac-card);border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:2;box-shadow:0 2px 8px rgba(0,0,0,.1)}
.vac-wishlist-remove svg{width:16px;height:16px;stroke:var(--vac-muted)}
.vac-wishlist-remove:hover{background:#fee2e2}
.vac-wishlist-remove:hover svg{stroke:var(--vac-danger)}
.vac-wishlist-img{display:block;aspect-ratio:1;background:var(--vac-bg)}
.vac-wishlist-img img{width:100%;height:100%;object-fit:contain;padding:16px}
.vac-wishlist-info{padding:16px}
.vac-wishlist-info h3{font-size:14px;font-weight:600;margin:0 0 8px;line-height:1.4}
.vac-wishlist-info h3 a{color:var(--vac-text);text-decoration:none}
.vac-wishlist-price{font-size:16px;font-weight:600;margin-bottom:12px;color:var(--vac-text)}
.vac-out-stock{color:var(--vac-danger);font-size:13px;font-weight:500}

/* ADDRESSES */
.vac-address-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px}
.vac-address-card{margin:0}
.vac-address-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.vac-address-header h3{margin:0}
.vac-edit-btn{font-size:13px;color:var(--vac-accent);text-decoration:none;font-weight:500}
.vac-edit-btn:hover{text-decoration:underline}
.vac-address-card address{font-style:normal;font-size:14px;line-height:1.7;color:var(--vac-muted)}
.vac-no-addr{color:var(--vac-muted);font-style:italic}

/* PROFILE */
.vac-profile-header{display:flex;align-items:center;gap:20px;padding-bottom:24px;border-bottom:1px solid var(--vac-border);margin-bottom:24px}
.vac-profile-avatar img{width:80px;height:80px;border-radius:50%;object-fit:cover}
.vac-profile-avatar-info h3{font-size:18px;font-weight:600;margin:0 0 4px}
.vac-profile-avatar-info p{font-size:13px;color:var(--vac-muted);margin:0}
.vac-profile-avatar-info a{color:var(--vac-accent)}

/* SECURITY */
.vac-pw-hints{background:var(--vac-bg);padding:16px;border-radius:10px;margin:16px 0}
.vac-pw-hints span{font-size:14px;font-weight:500;display:block;margin-bottom:8px}
.vac-pw-hints ul{margin:0;padding-left:20px;font-size:13px;color:var(--vac-muted)}
.vac-activity-info{font-size:14px;line-height:2;color:var(--vac-muted)}

/* FORMS */
.vac-form{max-width:480px}
.vac-field{margin-bottom:20px}
.vac-field label{display:block;font-size:13px;font-weight:600;color:var(--vac-text);margin-bottom:8px}
.vac-field input,.vac-field select,.vac-field textarea{width:100%;padding:14px 16px;border:1px solid var(--vac-border);border-radius:10px;font-size:15px;background:var(--vac-card);color:var(--vac-text);transition:all .2s}
.vac-field input:focus,.vac-field select:focus{outline:none;border-color:var(--vac-primary);box-shadow:0 0 0 3px rgba(0,0,0,.05)}
.vac-field input:disabled{background:var(--vac-bg);color:var(--vac-muted)}
.vac-field-hint{font-size:12px;color:var(--vac-muted);margin-top:6px;display:block}
.vac-field-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:500px){.vac-field-grid{grid-template-columns:1fr}}
.vac-input-wrap{position:relative}
.vac-input-wrap svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:20px;height:20px;stroke:var(--vac-muted);pointer-events:none}
.vac-input-wrap input{padding-left:44px}
.vac-toggle-pw{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--vac-muted)}
.vac-pw-strength{height:4px;background:var(--vac-border);border-radius:2px;margin-top:8px;overflow:hidden}
.vac-pw-bar{height:100%;width:0;transition:all .3s}
.vac-pw-strength.weak .vac-pw-bar{width:33%;background:var(--vac-danger)}
.vac-pw-strength.medium .vac-pw-bar{width:66%;background:var(--vac-warning)}
.vac-pw-strength.strong .vac-pw-bar{width:100%;background:var(--vac-success)}
.vac-field-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.vac-check{display:flex;align-items:flex-start;gap:10px;font-size:14px;color:var(--vac-text);cursor:pointer;margin-bottom:14px}
.vac-check input{display:none}
.vac-checkmark{width:20px;height:20px;border:2px solid var(--vac-border);border-radius:5px;flex-shrink:0;position:relative;transition:all .2s}
.vac-check input:checked+.vac-checkmark{background:var(--vac-primary);border-color:var(--vac-primary)}
.vac-check input:checked+.vac-checkmark::after{content:"✓";position:absolute;inset:0;color:#fff;font-size:12px;display:flex;align-items:center;justify-content:center}
.vac-check a{color:var(--vac-accent)}
.vac-link{font-size:14px;color:var(--vac-accent);text-decoration:none}
.vac-link:hover{text-decoration:underline}

/* BUTTONS */
.vac-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 24px;font-size:14px;font-weight:600;text-decoration:none;border-radius:10px;cursor:pointer;transition:all .2s;border:2px solid transparent}
.vac-btn-primary{background:var(--vac-primary);border-color:var(--vac-primary);color:#fff}
.vac-btn-primary:hover{background:#333;border-color:#333;color:#fff}
.vac-btn-outline{background:transparent;border-color:var(--vac-border);color:var(--vac-text)}
.vac-btn-outline:hover{border-color:var(--vac-text);background:var(--vac-bg)}
.vac-btn-sm{padding:10px 18px;font-size:13px}
.vac-btn-full{width:100%}
.vac-btn svg{width:18px;height:18px}

/* NOTICES */
.vac-notice{padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:14px;font-weight:500}
.vac-notice-success{background:#d1fae5;color:#065f46}
.vac-notice-error{background:#fee2e2;color:#991b1b}
.vac-error-msg{padding:16px;background:#fee2e2;color:#991b1b;border-radius:10px;font-size:14px}

/* PAGINATION */
.vac-pagination{display:flex;justify-content:center;align-items:center;gap:20px;margin-top:28px;padding-top:20px;border-top:1px solid var(--vac-border)}
.vac-page-btn{padding:10px 20px;background:var(--vac-card);border:1px solid var(--vac-border);border-radius:8px;color:var(--vac-text);text-decoration:none;font-size:14px;font-weight:500;transition:all .2s}
.vac-page-btn:hover{border-color:var(--vac-text);background:var(--vac-bg)}
.vac-page-info{font-size:14px;color:var(--vac-muted)}

/* AUTH */
.vac-auth{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;background:var(--vac-bg)}
.vac-auth-container{display:grid;grid-template-columns:1fr 1fr;max-width:1000px;width:100%;background:var(--vac-card);border-radius:24px;overflow:hidden;box-shadow:0 25px 50px rgba(0,0,0,.1)}
@media(max-width:800px){.vac-auth-container{grid-template-columns:1fr}.vac-auth-brand{display:none}}
.vac-auth-brand{background:linear-gradient(135deg,#111 0%,#333 100%);color:#fff;padding:60px 50px;display:flex;flex-direction:column;justify-content:center}
.vac-auth-brand h1{font-size:36px;font-weight:300;line-height:1.2;margin:0 0 20px}
.vac-auth-brand strong{font-weight:700}
.vac-auth-brand>p{font-size:16px;opacity:.8;line-height:1.7;margin:0 0 40px}
.vac-auth-features{display:flex;flex-direction:column;gap:16px}
.vac-auth-feature{display:flex;align-items:center;gap:12px;font-size:14px;opacity:.9}
.vac-auth-feature svg{width:20px;height:20px;stroke:#10b981;flex-shrink:0}
.vac-auth-forms{padding:50px}
@media(max-width:500px){.vac-auth-forms{padding:30px 24px}}
.vac-auth-tabs{display:flex;gap:8px;margin-bottom:32px}
.vac-auth-tab{flex:1;padding:14px;background:var(--vac-bg);border:none;border-radius:10px;font-size:15px;font-weight:600;color:var(--vac-muted);cursor:pointer;transition:all .2s}
.vac-auth-tab.active{background:var(--vac-primary);color:#fff}
.vac-auth-panel{display:none}
.vac-auth-panel.active{display:block}
.vac-form-msg{margin-top:16px;padding:12px 16px;border-radius:8px;font-size:14px;display:none}
.vac-form-msg.error{display:block;background:#fee2e2;color:#991b1b}
.vac-form-msg.success{display:block;background:#d1fae5;color:#065f46}
.vac-um-form .um-form{max-width:100%!important}
';

    wp_register_style('vac-css', false);
    wp_enqueue_style('vac-css');
    wp_add_inline_style('vac-css', $css);

    $js = '
(function($){
if(!$)return;
var ajax="' . admin_url('admin-ajax.php') . '";

// Mobile menu
$("#vacMenuToggle").on("click",function(){
    $(".vac-side").addClass("open");
    $("#vacOverlay").addClass("show");
});
$("#vacOverlay,.vac-menu-item").on("click",function(){
    $(".vac-side").removeClass("open");
    $("#vacOverlay").removeClass("show");
});

// Auth tabs
$(".vac-auth-tab").on("click",function(){
    var t=$(this).data("tab");
    $(".vac-auth-tab").removeClass("active");
    $(this).addClass("active");
    $(".vac-auth-panel").removeClass("active");
    $("#vac-"+t).addClass("active");
});

// Toggle password
$(".vac-toggle-pw").on("click",function(){
    var i=$(this).siblings("input");
    i.attr("type",i.attr("type")==="password"?"text":"password");
});

// Password strength
$("#regPassword,#newPw").on("input",function(){
    var v=$(this).val(),s=$(this).closest(".vac-field").find(".vac-pw-strength");
    s.removeClass("weak medium strong");
    if(v.length>=8){
        if(/[A-Z]/.test(v)&&/[0-9]/.test(v)&&/[a-z]/.test(v)){s.addClass("strong");}
        else if(/[A-Z]/.test(v)||/[0-9]/.test(v)){s.addClass("medium");}
        else{s.addClass("weak");}
    }else if(v.length>0){s.addClass("weak");}
});

// Wishlist remove
$(".vac-wishlist-remove").on("click",function(){
    var $i=$(this).closest(".vac-wishlist-item"),id=$(this).data("id");
    $.post(ajax,{action:"vac_wishlist",product_id:id},function(r){
        if(r.success)$i.fadeOut(300,function(){$(this).remove();});
    });
});

// Add to cart
$(".vac-add-cart").on("click",function(){
    var $b=$(this),id=$b.data("id");
    $b.text("Adding...");
    $.post(wc_add_to_cart_params.wc_ajax_url.replace("%%endpoint%%","add_to_cart"),{product_id:id,quantity:1},function(r){
        $b.text("Added!");
        $(document.body).trigger("added_to_cart",[r.fragments,r.cart_hash,$b]);
    });
});

// Track search
$("#vacTrackBtn").on("click",function(){
    var v=$("#vacTrackInput").val().trim();
    if(v)window.location.href="?tab=tracking&order="+v;
});
$("#vacTrackInput").on("keypress",function(e){
    if(e.which===13){$("#vacTrackBtn").click();}
});

// Login form
$("#vacLoginForm").on("submit",function(e){
    e.preventDefault();
    var $f=$(this),$m=$f.find(".vac-form-msg"),$b=$f.find("button[type=submit]");
    $b.prop("disabled",true).find("span").text("Signing in...");
    $m.removeClass("error success").hide();
    $.post(ajax,{
        action:"vac_login",
        nonce:$f.find("[name=vac_login_nonce]").val(),
        user_login:$f.find("[name=user_login]").val(),
        user_password:$f.find("[name=user_password]").val(),
        remember:$f.find("[name=remember]").is(":checked")?1:0
    },function(r){
        if(r.success){window.location.href=r.data.redirect;}
        else{$m.addClass("error").text(r.data).show();$b.prop("disabled",false).find("span").text("Sign In");}
    });
});

// Register form
$("#vacRegisterForm").on("submit",function(e){
    e.preventDefault();
    var $f=$(this),$m=$f.find(".vac-form-msg"),$b=$f.find("button[type=submit]");
    $b.prop("disabled",true).find("span").text("Creating...");
    $m.removeClass("error success").hide();
    $.post(ajax,{
        action:"vac_register",
        nonce:$f.find("[name=vac_register_nonce]").val(),
        first_name:$f.find("[name=first_name]").val(),
        last_name:$f.find("[name=last_name]").val(),
        user_email:$f.find("[name=user_email]").val(),
        phone:$f.find("[name=phone]").val(),
        user_password:$f.find("[name=user_password]").val()
    },function(r){
        if(r.success){window.location.href=r.data.redirect;}
        else{$m.addClass("error").text(r.data).show();$b.prop("disabled",false).find("span").text("Create Account");}
    });
});

})(jQuery);
';

    wp_register_script('vac-js', '', ['jquery'], '', true);
    wp_enqueue_script('vac-js');
    wp_add_inline_script('vac-js', $js);
});
