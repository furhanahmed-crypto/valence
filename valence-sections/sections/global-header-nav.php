<?php
/**
 * Section:   GLOBAL – Header Nav (top bar + main header)
 * Shortcode: [vas_header_nav]
 * Used on:   Elementor Header template #66 (every page)
 * From:      WPCode snippet #316 "Header Shortcode" (redesigned Dec 2026)
 *
 * Fixed header: rotating promo bar, logo, menu with dropdowns, account and cart.
 * On phones the menu opens as a full-screen panel. The cart count updates live
 * after AJAX add-to-cart (WooCommerce fragments, .vas-cart-badge).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VALENCE_PHONE_DISPLAY = '+91 98494 76365';
const VALENCE_PHONE_LINK    = 'tel:+919849476365';
const VALENCE_INSTAGRAM_URL = 'https://www.instagram.com/valenceastasports/';
const VALENCE_FACEBOOK_URL  = 'https://www.facebook.com/valenceastasports/';

/**
 * Main menu. Items with 'children' get a dropdown.
 *
 * @return array<int, array{label: string, url: string, children?: array<int, array{0: string, 1: string, 2?: string}>}>
 */
function valence_header_menu() {
	return array(
		array(
			'label' => 'Home',
			'url'   => '/',
		),
		array(
			'label' => 'About Us',
			'url'   => '/about-us/',
		),
		array(
			'label'    => 'Services',
			'url'      => '/services/',
			'children' => array(
				array( 'All services', '/services/', 'Repairs, tuning and care' ),
				array( 'Handle replacement', '/handle-replacement/' ),
				array( 'Weight & pickup tuning', '/weight-balancing/' ),
				array( 'Repairs & refurbishment', '/bat-repair/' ),
			),
		),
		array(
			'label'    => 'Bats',
			'url'      => '/shop/bats/english-willow/',
			'children' => array(
				array( 'All English willow bats', '/shop/bats/english-willow/', 'Grade 5 to Player Edition' ),
				array( 'Sirius', '/product/valence-sirius/', 'Player Edition' ),
				array( 'Viceroy', '/product/valence-viceroy/', 'Grade 1' ),
				array( 'Aura', '/product/valence-aura/', 'Grade 2' ),
				array( 'Spectre', '/product/valence-spectre/', 'Grade 3' ),
				array( 'Alpha', '/product/valence-alpha/', 'Grade 4' ),
				array( 'Soar', '/product/valence-soar/', 'Grade 5' ),
			),
		),
		array(
			'label' => 'Custom Bat',
			'url'   => '/custom-bat/',
		),
		array(
			'label' => 'Blog',
			'url'   => '/blog/',
		),
	);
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
		$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
		$cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '/cart/';
		$chevron    = '<svg class="vxh-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';

		ob_start();
		?>
		<header class="vx vxh" data-vxh>

			<div class="vxh-bar">
				<div class="vx-container vxh-bar__inner">
					<a class="vxh-bar__side" href="<?php echo esc_attr( VALENCE_PHONE_LINK ); ?>"><?php echo esc_html( VALENCE_PHONE_DISPLAY ); ?></a>
					<div class="vxh-bar__ticker" aria-live="polite">
						<p class="is-active">Get 10% off all bats and services &middot; Use code <strong>VAS10</strong></p>
						<p>Hand-carved in Jubilee Hills, Hyderabad &middot; Shipping worldwide</p>
					</div>
					<div class="vxh-bar__side vxh-bar__social">
						<a href="<?php echo esc_url( VALENCE_INSTAGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
						<a href="<?php echo esc_url( VALENCE_FACEBOOK_URL ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
					</div>
				</div>
			</div>

			<div class="vxh-main">
				<div class="vx-container vxh-main__inner">

					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="vxh-logo" aria-label="Valence Asta Sports, home">
						<img src="<?php echo esc_url( VALENCE_LOGO_URL ); ?>" alt="Valence Asta Sports" width="600" height="153">
					</a>

					<nav class="vxh-nav" id="vxhNav" aria-label="Main">
						<ul class="vxh-menu">
							<?php foreach ( valence_header_menu() as $item ) : ?>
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
							<a href="/custom-bat/" class="vx-btn vx-btn--gold">Build your custom bat</a>
							<a href="<?php echo esc_attr( VALENCE_PHONE_LINK ); ?>" class="vxh-nav__phone">Call <?php echo esc_html( VALENCE_PHONE_DISPLAY ); ?></a>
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

		<style>
			.vxh {
				position: fixed;
				top: 0;
				left: 0;
				right: 0;
				z-index: 999;
				color: #fff;
			}
			.admin-bar .vxh {
				top: 32px;
			}
			@media (max-width: 782px) {
				.admin-bar .vxh {
					top: 46px;
				}
			}
			/* Fixed height (not the live header height) so the page never jumps when the header shrinks on scroll */
			.vxh-spacer {
				height: 116px;
			}
			@media (max-width: 1024px) {
				.vxh-spacer {
					height: 106px;
				}
			}

			/* Top bar */
			.vxh-bar {
				background: #000;
				border-bottom: 1px solid var(--vx-line-on-dark);
				font-size: 0.72rem;
				letter-spacing: 0.08em;
				overflow: hidden;
				max-height: 40px;
				transition: max-height 0.4s var(--vx-ease);
			}
			.vxh.is-scrolled .vxh-bar {
				max-height: 0;
				border-bottom-color: transparent;
			}
			.vxh-bar__inner {
				display: grid;
				grid-template-columns: 1fr auto 1fr;
				align-items: center;
				height: 40px;
			}
			.vx .vxh-bar__side,
			.vx .vxh-bar__side a {
				color: var(--vx-muted-on-dark);
				transition: color 0.2s;
			}
			.vx .vxh-bar__side:hover,
			.vx .vxh-bar__side a:hover {
				color: var(--vx-gold);
			}
			.vxh-bar__social {
				display: flex;
				justify-content: flex-end;
				gap: 22px;
			}
			.vxh-bar__ticker {
				position: relative;
				height: 40px;
				min-width: 420px;
				text-align: center;
			}
			.vxh-bar__ticker p {
				position: absolute;
				inset: 0;
				margin: 0;
				display: flex;
				align-items: center;
				justify-content: center;
				color: rgba(255, 255, 255, 0.88);
				opacity: 0;
				transform: translateY(8px);
				transition: opacity 0.5s var(--vx-ease), transform 0.5s var(--vx-ease);
				white-space: nowrap;
			}
			.vxh-bar__ticker p.is-active {
				opacity: 1;
				transform: none;
			}
			.vxh-bar__ticker strong {
				color: var(--vx-gold);
				font-weight: 700;
				margin-left: 0.4em;
				letter-spacing: 0.14em;
			}

			/* Main row */
			/* The blur sits on a pseudo-element: backdrop-filter on .vxh-main itself
			   would trap the fixed mobile menu panel inside the header. */
			.vxh-main {
				position: relative;
				border-bottom: 1px solid var(--vx-line-on-dark);
			}
			.vxh-main::before {
				content: '';
				position: absolute;
				inset: 0;
				z-index: -1;
				background: rgba(11, 11, 12, 0.88);
				backdrop-filter: blur(16px) saturate(140%);
				-webkit-backdrop-filter: blur(16px) saturate(140%);
				transition: background-color 0.3s var(--vx-ease);
			}
			.vxh.is-scrolled .vxh-main::before,
			.vxh.is-open .vxh-main::before {
				background: rgba(11, 11, 12, 0.97);
			}
			/* Undo the theme's button colours (pink hover/focus) */
			.vx .vxh-burger,
			.vx .vxh-burger:hover,
			.vx .vxh-burger:focus,
			.vx .vxh-sub-toggle:hover,
			.vx .vxh-sub-toggle:focus {
				background: transparent;
				color: #fff;
				box-shadow: none;
			}
			.vx .vxh-burger:focus-visible,
			.vx .vxh-sub-toggle:focus-visible {
				outline: 1px solid var(--vx-gold);
				outline-offset: 2px;
			}
			.vxh-main__inner {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 32px;
				height: 76px;
				transition: height 0.3s var(--vx-ease);
			}
			.vxh.is-scrolled .vxh-main__inner {
				height: 64px;
			}
			.vxh-logo {
				flex-shrink: 0;
				display: flex;
				align-items: center;
				height: 100%;
			}
			.vxh-logo img {
				height: 40px;
				width: auto;
				transition: height 0.3s var(--vx-ease);
			}
			.vxh.is-scrolled .vxh-logo img {
				height: 34px;
			}

			/* Desktop menu */
			.vxh-menu {
				display: flex;
				align-items: center;
				gap: 6px;
				margin: 0;
				padding: 0;
				list-style: none;
			}
			.vxh-item {
				position: relative;
			}
			.vx .vxh-link {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				padding: 10px 14px;
				font-size: 0.78rem;
				font-weight: 500;
				letter-spacing: 0.14em;
				text-transform: uppercase;
				color: rgba(255, 255, 255, 0.82);
				position: relative;
				transition: color 0.2s;
			}
			.vx .vxh-link::after {
				content: '';
				position: absolute;
				left: 14px;
				right: 14px;
				bottom: 4px;
				height: 1px;
				background: var(--vx-gold);
				transform: scaleX(0);
				transform-origin: left;
				transition: transform 0.3s var(--vx-ease);
			}
			.vx .vxh-link:hover,
			.vx .vxh-link[aria-current="page"] {
				color: #fff;
			}
			.vx .vxh-link:hover::after,
			.vx .vxh-link[aria-current="page"]::after {
				transform: scaleX(1);
			}
			.vxh-chev {
				width: 12px;
				height: 12px;
				opacity: 0.7;
				transition: transform 0.3s var(--vx-ease);
			}
			.vxh-item--parent:hover .vxh-link .vxh-chev {
				transform: rotate(180deg);
			}
			.vxh-sub-toggle {
				display: none;
			}
			.vxh-drop {
				position: absolute;
				top: calc(100% + 10px);
				left: 50%;
				min-width: 320px;
				padding: 10px;
				border-radius: var(--vx-radius);
				background: var(--vx-ink-2);
				border: 1px solid var(--vx-line-on-dark);
				box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.7);
				opacity: 0;
				visibility: hidden;
				transform: translate(-50%, 8px);
				transition: opacity 0.25s var(--vx-ease), transform 0.25s var(--vx-ease), visibility 0.25s;
			}
			.vxh-drop::before {
				content: '';
				position: absolute;
				left: 0;
				right: 0;
				top: -12px;
				height: 12px;
			}
			.vxh-item--parent:hover .vxh-drop,
			.vxh-item--parent:focus-within .vxh-drop {
				opacity: 1;
				visibility: visible;
				transform: translate(-50%, 0);
			}
			.vx .vxh-drop a {
				display: flex;
				align-items: baseline;
				justify-content: space-between;
				gap: 18px;
				padding: 11px 14px;
				border-radius: var(--vx-radius-sm);
				font-size: 0.88rem;
				color: rgba(255, 255, 255, 0.88);
				white-space: nowrap;
				transition: background-color 0.2s, color 0.2s;
			}
			.vx .vxh-drop a:first-child {
				border-bottom: 1px solid var(--vx-line-on-dark);
				border-radius: var(--vx-radius-sm) var(--vx-radius-sm) 0 0;
				margin-bottom: 6px;
				padding-bottom: 14px;
				color: var(--vx-gold);
			}
			.vx .vxh-drop a:hover {
				background: var(--vx-ink-3);
				color: #fff;
			}
			.vxh-drop small {
				font-size: 0.68rem;
				letter-spacing: 0.1em;
				text-transform: uppercase;
				color: var(--vx-muted-on-dark);
				white-space: nowrap;
			}
			.vxh-nav__footer {
				display: none;
			}

			/* Icons */
			.vxh-actions {
				display: flex;
				align-items: center;
				gap: 6px;
			}
			.vx .vxh-icon {
				position: relative;
				display: grid;
				place-items: center;
				width: 44px;
				height: 44px;
				border-radius: 50%;
				color: #fff;
				transition: background-color 0.2s;
			}
			.vx .vxh-icon:hover {
				background: var(--vx-ink-3);
				color: #fff;
			}
			.vxh-icon svg {
				width: 21px;
				height: 21px;
			}
			.vxh .vas-cart-badge {
				position: absolute;
				top: 5px;
				right: 4px;
				min-width: 17px;
				height: 17px;
				padding: 0 4px;
				border-radius: 999px;
				background: var(--vx-gold);
				color: var(--vx-ink);
				font-size: 0.64rem;
				font-weight: 700;
				line-height: 17px;
				text-align: center;
			}
			.vxh-burger {
				display: none;
			}

			/* Tablet and phone: full-screen menu */
			@media (max-width: 1024px) {
				.vxh-bar__side {
					display: none;
				}
				.vxh-bar__inner {
					grid-template-columns: 1fr;
				}
				.vxh-bar__ticker {
					min-width: 0;
				}
				.vxh-bar__ticker p {
					white-space: normal;
					font-size: 0.66rem;
					line-height: 1.3;
				}
				.vxh-main__inner {
					height: 66px;
				}
				.vxh-logo img,
				.vxh.is-scrolled .vxh-logo img {
					height: 32px;
				}
				.vxh-burger {
					display: grid;
					place-items: center;
					align-content: center;
					gap: 7px;
					width: 44px;
					height: 44px;
					padding: 0;
					border: 0;
					background: transparent;
					cursor: pointer;
				}
				.vxh-burger span {
					display: block;
					width: 22px;
					height: 1.5px;
					background: #fff;
					transition: transform 0.3s var(--vx-ease);
				}
				.vxh.is-open .vxh-burger span:first-child {
					transform: translateY(4.25px) rotate(45deg);
				}
				.vxh.is-open .vxh-burger span:last-child {
					transform: translateY(-4.25px) rotate(-45deg);
				}
				.vxh-nav {
					position: fixed;
					left: 0;
					right: 0;
					bottom: 0;
					top: var(--vx-header-h, 106px);
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					padding: 12px var(--vx-gutter) 32px;
					background: var(--vx-ink);
					overflow-y: auto;
					opacity: 0;
					visibility: hidden;
					transform: translateY(-12px);
					transition: opacity 0.3s var(--vx-ease), transform 0.3s var(--vx-ease), visibility 0.3s;
				}
				.vxh.is-open .vxh-nav {
					opacity: 1;
					visibility: visible;
					transform: none;
				}
				.vxh-menu {
					flex-direction: column;
					align-items: stretch;
					gap: 0;
				}
				.vxh-item {
					display: flex;
					flex-wrap: wrap;
					align-items: center;
					border-bottom: 1px solid var(--vx-line-on-dark);
				}
				.vx .vxh-link {
					flex: 1;
					padding: 18px 0;
					font-family: var(--vx-font-display);
					font-size: 1.35rem;
					letter-spacing: 0.02em;
					text-transform: none;
					color: #fff;
				}
				.vx .vxh-link::after,
				.vxh-link .vxh-chev {
					display: none;
				}
				.vx .vxh-link[aria-current="page"] {
					color: var(--vx-gold);
				}
				.vxh-sub-toggle {
					display: grid;
					place-items: center;
					width: 44px;
					height: 44px;
					padding: 0;
					border: 1px solid var(--vx-line-on-dark);
					border-radius: 50%;
					background: transparent;
					color: #fff;
					cursor: pointer;
				}
				.vxh-sub-toggle .vxh-chev {
					width: 16px;
					height: 16px;
					opacity: 1;
				}
				.vxh-sub-toggle[aria-expanded="true"] .vxh-chev {
					transform: rotate(180deg);
				}
				.vxh-drop {
					position: static;
					flex-basis: 100%;
					min-width: 0;
					padding: 0;
					border: 0;
					border-radius: 0;
					background: transparent;
					box-shadow: none;
					opacity: 1;
					visibility: visible;
					transform: none;
					max-height: 0;
					overflow: hidden;
					transition: max-height 0.35s var(--vx-ease);
				}
				.vxh-drop::before {
					display: none;
				}
				.vxh-item.is-expanded .vxh-drop {
					max-height: 600px;
					padding-bottom: 14px;
				}
				.vxh-item--parent:hover .vxh-drop {
					transform: none;
				}
				.vx .vxh-drop a,
				.vx .vxh-drop a:first-child {
					padding: 10px 0;
					margin: 0;
					border: 0;
					font-size: 0.95rem;
				}
				.vx .vxh-drop a:hover {
					background: transparent;
				}
				.vxh-drop a:first-child small {
					display: none;
				}
				.vxh-nav__footer {
					display: grid;
					gap: 18px;
					padding-top: 32px;
					text-align: center;
				}
				.vx .vxh-nav__phone {
					font-size: 0.85rem;
					letter-spacing: 0.08em;
					color: var(--vx-muted-on-dark);
				}
				body.vxh-locked {
					overflow: hidden;
				}
			}
		</style>

		<script>
			(function () {
				var TICKER_INTERVAL_MS = 4500;
				var SCROLL_THRESHOLD_PX = 40;
				var header = document.querySelector('[data-vxh]');
				if (!header || header.dataset.vxhBound) {
					return;
				}
				header.dataset.vxhBound = '1';

				var burger = header.querySelector('.vxh-burger');
				var root = document.documentElement;

				function setHeaderHeight() {
					root.style.setProperty('--vx-header-h', header.offsetHeight + 'px');
				}

				function onScroll() {
					header.classList.toggle('is-scrolled', window.scrollY > SCROLL_THRESHOLD_PX);
				}

				function setMenuOpen(isOpen) {
					header.classList.toggle('is-open', isOpen);
					document.body.classList.toggle('vxh-locked', isOpen);
					burger.setAttribute('aria-expanded', String(isOpen));
					burger.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
				}

				// Rotating promo messages
				var slides = header.querySelectorAll('.vxh-bar__ticker p');
				var current = 0;
				if (slides.length > 1) {
					setInterval(function () {
						slides[current].classList.remove('is-active');
						current = (current + 1) % slides.length;
						slides[current].classList.add('is-active');
					}, TICKER_INTERVAL_MS);
				}

				burger.addEventListener('click', function () {
					setMenuOpen(!header.classList.contains('is-open'));
				});

				header.querySelectorAll('.vxh-sub-toggle').forEach(function (toggle) {
					toggle.addEventListener('click', function () {
						var item = toggle.closest('.vxh-item');
						var isExpanded = !item.classList.contains('is-expanded');
						item.classList.toggle('is-expanded', isExpanded);
						toggle.setAttribute('aria-expanded', String(isExpanded));
					});
				});

				document.addEventListener('keydown', function (event) {
					if (event.key === 'Escape' && header.classList.contains('is-open')) {
						setMenuOpen(false);
						burger.focus();
					}
				});

				window.addEventListener('scroll', onScroll, { passive: true });
				window.addEventListener('resize', setHeaderHeight);
				window.addEventListener('load', setHeaderHeight);
				header.addEventListener('transitionend', setHeaderHeight);
				onScroll();
				setHeaderHeight();
			})();
		</script>
		<?php
		return ob_get_clean();
	}
);

// Live cart badge update after AJAX add-to-cart
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$cart_count                 = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
		$fragments['.vas-cart-badge'] = '<span class="vas-cart-badge">' . esc_html( $cart_count ) . '</span>';
		return $fragments;
	}
);
