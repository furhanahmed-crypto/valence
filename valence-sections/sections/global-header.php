<?php
/**
 * Section:   GLOBAL – Header (promo bar + main header)
 * Shortcode: [vas_header_nav]
 * Used on:   Elementor Header template #66 (every page)
 * Content:   data/global-header.php + data/brand.php
 * Styles:    assets/css/global-header.css   Script: assets/js/global-header.js
 * From:      WPCode snippet #316 "Header Shortcode" (redesigned Dec 2026)
 *
 * Fixed header: rotating promo bar, logo, menu with dropdowns, account and cart.
 * On phones the menu opens as a full-screen panel. The cart count updates live
 * after AJAX add-to-cart (WooCommerce fragments, .vas-cart-badge).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * True when the menu item points at the page being viewed.
 *
 * @param string $url Site-relative URL.
 * @return bool
 */
function valence_header_is_current( $url ) {
	$current = trailingslashit( wp_parse_url( add_query_arg( array() ), PHP_URL_PATH ) ?: '/' );
	return trailingslashit( $url ) === $current;
}

add_shortcode(
	'vas_header_nav',
	function () {
		$data       = valence_data( 'global-header' );
		$brand      = valence_data( 'brand' );
		$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
		$cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '/cart/';
		$chevron    = valence_icon( 'chevron-down', 'vxh-chev' );

		ob_start();
		?>
		<header class="vx vxh" data-vxh data-reveal="down">

			<div class="vxh-bar">
				<div class="vx-container vxh-bar__inner">
					<a class="vxh-bar__side" href="<?php echo esc_attr( $brand['phone']['link'] ); ?>"><?php echo esc_html( $brand['phone']['display'] ); ?></a>
					<div class="vxh-bar__ticker" aria-live="polite">
						<?php foreach ( $data['promos'] as $index => $promo ) : ?>
							<p<?php echo 0 === $index ? ' class="is-active"' : ''; ?>>
								<?php echo esc_html( $promo['text'] ); ?>
								<?php if ( ! empty( $promo['code'] ) ) : ?>
									<strong><?php echo esc_html( $promo['code'] ); ?></strong>
								<?php endif; ?>
							</p>
						<?php endforeach; ?>
					</div>
					<div class="vxh-bar__side vxh-bar__social">
						<?php foreach ( $brand['social'] as $network => $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $network ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="vxh-main">
				<div class="vx-container vxh-main__inner">

					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="vxh-logo" aria-label="<?php echo esc_attr( $brand['name'] . ', home' ); ?>">
						<img src="<?php echo esc_url( valence_asset_url( $brand['logo']['src'] ) ); ?>" alt="<?php echo esc_attr( $brand['name'] ); ?>" width="<?php echo esc_attr( $brand['logo']['width'] ); ?>" height="<?php echo esc_attr( $brand['logo']['height'] ); ?>">
					</a>

					<nav class="vxh-nav" id="vxhNav" aria-label="Main">
						<ul class="vxh-menu">
							<?php foreach ( $data['menu'] as $item ) : ?>
								<?php $has_children = ! empty( $item['children'] ); ?>
								<li class="vxh-item<?php echo $has_children ? ' vxh-item--parent' : ''; ?>">
									<a href="<?php echo esc_url( $item['url'] ); ?>" class="vxh-link"<?php echo valence_header_is_current( $item['url'] ) ? ' aria-current="page"' : ''; ?>>
										<?php echo esc_html( $item['label'] ); ?>
										<?php echo $has_children ? $chevron : ''; // phpcs:ignore ?>
									</a>
									<?php if ( $has_children ) : ?>
										<button type="button" class="vxh-sub-toggle" aria-expanded="false" aria-label="<?php echo esc_attr( 'Show ' . $item['label'] . ' menu' ); ?>"><?php echo $chevron; // phpcs:ignore ?></button>
										<div class="vxh-drop">
											<?php foreach ( $item['children'] as $child ) : ?>
												<a href="<?php echo esc_url( $child[1] ); ?>">
													<span><?php echo esc_html( $child[0] ); ?></span>
													<?php if ( ! empty( $child[2] ) ) : ?>
														<small><?php echo esc_html( $child[2] ); ?></small>
													<?php endif; ?>
												</a>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
						<div class="vxh-nav__footer">
							<a href="<?php echo esc_url( $data['menu_action'][1] ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['menu_action'][0] ); ?></a>
							<a href="<?php echo esc_attr( $brand['phone']['link'] ); ?>" class="vxh-nav__phone">Call <?php echo esc_html( $brand['phone']['display'] ); ?></a>
						</div>
					</nav>

					<div class="vxh-actions">
						<a href="/my-account/" class="vxh-icon" aria-label="My account">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						</a>
						<a href="<?php echo esc_url( $cart_url ); ?>" class="vxh-icon" aria-label="Cart">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
							<span class="vas-cart-badge"><?php echo esc_html( $cart_count ); ?></span>
						</a>
						<button type="button" class="vxh-burger" aria-label="Open menu" aria-expanded="false" aria-controls="vxhNav">
							<span></span><span></span>
						</button>
					</div>

				</div>
			</div>
		</header>
		<div class="vxh-spacer" aria-hidden="true"></div>
		<?php
		return ob_get_clean();
	}
);

// Live cart badge update after AJAX add-to-cart
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$cart_count                   = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
		$fragments['.vas-cart-badge'] = '<span class="vas-cart-badge">' . esc_html( $cart_count ) . '</span>';
		return $fragments;
	}
);
