<?php
/**
 * ACCOUNT – My Account, part 03: The [valance_account] shortcode: layout, sidebar, tab switch, page banner wrapper and sign-in/register forms.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
/**
 * [valance_account]: page banner (the page's only <h1>), then the account area in a paper section.
 * Content: data/account-page.php   Styles: assets/css/account-page.css
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function valence_account_page( $atts ) {
	$banner = valence_data( 'account-page' )[ is_user_logged_in() ? 'member' : 'guest' ];
	return valence_page_banner( $banner )
		. '<section class="vx vx-bleed vx-section vx-section--paper vx-account"><div class="vx-container">'
		. valance_account_shortcode( $atts )
		. '</div></section>';
}
add_shortcode( 'valance_account', 'valence_account_page' );

// The banner holds the <h1>, so the theme's own page title is hidden here
add_filter(
	'hello_elementor_page_title',
	fn( $show ) => ( function_exists( 'is_account_page' ) && is_account_page() ) ? false : $show
);
function valance_auth_forms() {
	ob_start();
	?>
	<div class="vac-auth">
		<div class="vac-auth-container">

			<!-- Left: Branding -->
			<div class="vac-auth-brand">
				<div class="vac-auth-brand-content">
					<h2>Welcome to<br><strong>Valence</strong></h2>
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
