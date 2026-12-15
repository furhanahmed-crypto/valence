<?php
/**
 * Section:   GLOBAL – Promo popup (Year End Sale)
 * Shortcode: none (hooks only)
 * Used on:   Every page except cart, checkout and My Account (wp_footer hook, no shortcode)
 * Content:   data/global-promo-popup.php   Styles: assets/css/global-promo-popup.css
 * Script:    assets/js/global-promo-popup.js (opens it after the delay, once per browser session)
 * From:      new (Dec 2026)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * True when the popup should be printed on this page: switched on, before the end date,
 * and not on pages where it would get in the way of buying or signing in.
 *
 * @param array $data Content from data/global-promo-popup.php.
 * @return bool
 */
function valence_promo_popup_is_live( $data ) {
	if ( empty( $data['enabled'] ) || is_admin() ) {
		return false;
	}
	if ( ! empty( $data['ends_at'] ) && current_time( 'Y-m-d H:i:s' ) > $data['ends_at'] ) {
		return false;
	}
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	$on_shop_flow = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
	return ! $on_shop_flow && ! is_page( 'my-account' );
}

/**
 * The promo popup: a native <dialog>, image left, offer right. Printed once per page, closed;
 * assets/js/global-promo-popup.js opens it.
 */
function valence_promo_popup() {
	$data = valence_data( 'global-promo-popup' );
	if ( ! valence_promo_popup_is_live( $data ) ) {
		return;
	}
	$image = $data['image'];
	?>
	<dialog class="vx vx-promo" data-promo data-promo-delay="<?php echo esc_attr( (int) $data['delay_ms'] ); ?>" aria-labelledby="vx-promo-title">
		<button type="button" class="vx-btn vx-btn--outline vx-btn--icon vx-promo__close" data-promo-close aria-label="<?php echo esc_attr( $data['close'] ); ?>"><?php echo valence_icon( 'close' ); // phpcs:ignore ?></button>
		<div class="vx-promo__media">
			<img data-promo-src="<?php echo esc_url( valence_asset_url( $image['src'] ) ); ?>" width="<?php echo esc_attr( $image['width'] ); ?>" height="<?php echo esc_attr( $image['height'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
		</div>
		<div class="vx-promo__body">
			<p class="vx-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></p>
			<h2 class="vx-h2 vx-promo__title" id="vx-promo-title"><?php echo esc_html( $data['heading'] ); ?></h2>
			<p class="vx-promo__lead"><?php echo esc_html( $data['lead'] ); ?></p>
			<div class="vx-promo__code">
				<span class="vx-promo__code-label"><?php echo esc_html( $data['code']['label'] ); ?></span>
				<strong class="vx-promo__code-value" data-promo-code><?php echo esc_html( $data['code']['value'] ); ?></strong>
				<button type="button" class="vx-promo__copy" data-promo-copy data-copied="<?php echo esc_attr( $data['code']['copied'] ); ?>"><?php echo esc_html( $data['code']['copy'] ); ?></button>
			</div>
			<p class="vx-promo__note"><?php echo esc_html( $data['note'] ); ?></p>
			<div class="vx-promo__actions">
				<a class="vx-btn vx-btn--gold" href="<?php echo esc_url( home_url( $data['cta']['url'] ) ); ?>" data-promo-close><?php echo esc_html( $data['cta']['label'] ); ?><?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></a>
				<button type="button" class="vx-promo__dismiss" data-promo-close><?php echo esc_html( $data['dismiss'] ); ?></button>
			</div>
		</div>
		<p class="vx-promo__toast" data-promo-toast role="status" aria-live="polite"><?php echo valence_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $data['code']['toast'] ); ?></p>
	</dialog>
	<?php
}
add_action( 'wp_footer', 'valence_promo_popup' );
