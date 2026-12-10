<?php
/**
 * Section:   GLOBAL – Footer
 * Shortcode: [valence_footer]
 * Used on:   Elementor Footer template #266 (every page)
 * From:      WPCode snippet #279 "Footer shortcode" (redesigned Dec 2026)
 *
 * Call-to-action band, four link columns and the legal bar. Also prints the
 * contact form ([valance_contact_form]) once in the page footer, as before.
 * Phone and social links come from the constants in global-header-nav.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VALENCE_EMAIL    = 'ananthvss@gmail.com';
const VALENCE_MAPS_URL = 'https://www.google.com/maps/search/?api=1&query=Valence+Asta+Sports+Jubilee+Hills+Hyderabad';

/**
 * Footer link columns: title => [ [label, url], ... ].
 *
 * @return array<string, array<int, array{0: string, 1: string}>>
 */
function valence_footer_columns() {
	return array(
		'Our bats' => array(
			array( 'Sirius · Player Edition', '/product/valence-sirius/' ),
			array( 'Viceroy · Grade 1', '/product/valence-viceroy/' ),
			array( 'Aura · Grade 2', '/product/valence-aura/' ),
			array( 'Spectre · Grade 3', '/product/valence-spectre/' ),
			array( 'Alpha · Grade 4', '/product/valence-alpha/' ),
			array( 'Soar · Grade 5', '/product/valence-soar/' ),
			array( 'Custom bat', '/custom-bat/' ),
		),
		'Explore'  => array(
			array( 'About us', '/about-us/' ),
			array( 'Services', '/services/' ),
			array( 'Bat repair', '/bat-repair/' ),
			array( 'Handle replacement', '/handle-replacement/' ),
			array( 'Weight balancing', '/weight-balancing/' ),
			array( 'Beginners bat guide', '/beginners-bat-guide/' ),
			array( 'English vs Kashmir willow', '/english-willow-vs-kashmir-willow/' ),
			array( 'Blog', '/blog/' ),
		),
	);
}

function valence_custom_footer_shortcode() {
	$arrow    = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

	ob_start();
	?>
	<footer class="vx vx-bleed vxf">

		<div class="vx-container">
			<div class="vxf-cta">
				<div>
					<p class="vx-eyebrow">Made for you</p>
					<h2 class="vx-h2">Ready for a bat that fits your game?</h2>
				</div>
				<div class="vxf-cta__actions">
					<a href="/custom-bat/" class="vx-btn vx-btn--gold">Build your custom bat <?php echo $arrow; // phpcs:ignore ?></a>
					<a href="<?php echo esc_attr( VALENCE_PHONE_LINK ); ?>" class="vx-btn vx-btn--ghost-light">Call <?php echo esc_html( VALENCE_PHONE_DISPLAY ); ?></a>
				</div>
			</div>

			<div class="vxf-grid">
				<div class="vxf-brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="vxf-logo" aria-label="Valence Asta Sports, home">
						<img src="<?php echo esc_url( VALENCE_LOGO_URL ); ?>" alt="Valence Asta Sports" width="600" height="153" loading="lazy">
					</a>
					<p>Handcrafted English willow cricket bats, built for players who demand precision, power and performance at every level of the game.</p>
					<div class="vxf-social">
						<a href="<?php echo esc_url( VALENCE_INSTAGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
						</a>
						<a href="<?php echo esc_url( VALENCE_FACEBOOK_URL ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
						</a>
					</div>
				</div>

				<?php foreach ( valence_footer_columns() as $title => $links ) : ?>
					<div class="vxf-col">
						<h3 class="vxf-title"><?php echo esc_html( $title ); ?></h3>
						<ul>
							<?php foreach ( $links as $link ) : ?>
								<li><a href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>

				<div class="vxf-col">
					<h3 class="vxf-title">Visit the workshop</h3>
					<address>
						Valence Asta Sports Pvt Ltd<br>
						1st Floor, TreeInn, Plot 1274<br>
						Road No. 63 &amp; 63A, Jubilee Hills Check Post Rd<br>
						Jubilee Hills, Hyderabad<br>
						Telangana 500033
					</address>
					<ul class="vxf-contact">
						<li><a href="<?php echo esc_url( VALENCE_MAPS_URL ); ?>" target="_blank" rel="noopener noreferrer">Get directions</a></li>
						<li><a href="<?php echo esc_attr( VALENCE_PHONE_LINK ); ?>"><?php echo esc_html( VALENCE_PHONE_DISPLAY ); ?></a></li>
						<li><a href="<?php echo esc_attr( 'mailto:' . VALENCE_EMAIL ); ?>"><?php echo esc_html( VALENCE_EMAIL ); ?></a></li>
					</ul>
				</div>
			</div>

			<div class="vxf-bottom">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Valence Asta Sports. All rights reserved.</p>
				<nav aria-label="Legal">
					<a href="/privacy-policy/">Privacy policy</a>
					<a href="/terms-and-conditions/">Terms &amp; conditions</a>
					<a href="/shipping-and-returns/">Shipping &amp; returns</a>
				</nav>
			</div>
		</div>
	</footer>

	<style>
		.vxf {
			position: relative;
			background:
				radial-gradient(50% 60% at 100% 0%, rgba(201, 162, 90, 0.12), transparent 70%),
				var(--vx-ink);
			color: var(--vx-muted-on-dark);
			font-size: 0.9rem;
		}
		.vxf-cta {
			display: flex;
			align-items: flex-end;
			justify-content: space-between;
			gap: 32px;
			flex-wrap: wrap;
			padding: clamp(56px, 8vw, 96px) 0 clamp(40px, 5vw, 64px);
			border-bottom: 1px solid var(--vx-line-on-dark);
		}
		.vxf-cta .vx-h2 {
			color: #fff;
			max-width: 640px;
		}
		.vxf-cta__actions {
			display: flex;
			flex-wrap: wrap;
			gap: 14px;
		}
		.vxf-grid {
			display: grid;
			grid-template-columns: 1.3fr 1fr 1fr 1.2fr;
			gap: 48px;
			padding: clamp(48px, 6vw, 72px) 0;
		}
		.vxf-logo img {
			height: 48px;
			width: auto;
			margin-bottom: 20px;
		}
		.vxf-brand p {
			margin: 0 0 24px;
			max-width: 320px;
			line-height: 1.75;
		}
		.vxf-social {
			display: flex;
			gap: 10px;
		}
		.vx .vxf-social a {
			display: grid;
			place-items: center;
			width: 42px;
			height: 42px;
			border-radius: 50%;
			border: 1px solid var(--vx-line-on-dark);
			color: #fff;
			transition: border-color 0.2s, color 0.2s;
		}
		.vx .vxf-social a:hover {
			border-color: var(--vx-gold);
			color: var(--vx-gold);
		}
		.vxf-social svg {
			width: 18px;
			height: 18px;
		}
		.vx .vxf-title {
			margin: 0 0 20px;
			font-family: var(--vx-font-body);
			font-size: 0.72rem;
			font-weight: 600;
			letter-spacing: 0.22em;
			text-transform: uppercase;
			color: var(--vx-gold);
		}
		.vxf-col ul {
			list-style: none;
			margin: 0;
			padding: 0;
			display: grid;
			gap: 12px;
		}
		.vx .vxf-col a {
			color: rgba(255, 255, 255, 0.78);
			transition: color 0.2s;
		}
		.vx .vxf-col a:hover {
			color: #fff;
		}
		.vxf address {
			margin: 0 0 18px;
			font-style: normal;
			line-height: 1.75;
		}
		.vx .vxf-contact a {
			color: #fff;
		}
		.vxf-bottom {
			display: flex;
			justify-content: space-between;
			align-items: center;
			gap: 16px;
			flex-wrap: wrap;
			padding: 24px 0 32px;
			border-top: 1px solid var(--vx-line-on-dark);
			font-size: 0.78rem;
		}
		.vxf-bottom p {
			margin: 0;
		}
		.vxf-bottom nav {
			display: flex;
			gap: 24px;
			flex-wrap: wrap;
		}
		.vx .vxf-bottom a {
			color: var(--vx-muted-on-dark);
		}
		.vx .vxf-bottom a:hover {
			color: #fff;
		}

		@media (max-width: 1000px) {
			.vxf-grid {
				grid-template-columns: 1fr 1fr;
			}
		}
		@media (max-width: 560px) {
			.vxf-grid {
				grid-template-columns: 1fr;
				gap: 40px;
			}
			.vxf-cta__actions .vx-btn {
				width: 100%;
			}
		}
	</style>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_footer', 'valence_custom_footer_shortcode' );

// Print the contact form once on every page (opened from buttons around the site).
add_action(
	'wp_footer',
	function () {
		if ( shortcode_exists( 'valance_contact_form' ) ) {
			echo do_shortcode( '[valance_contact_form]' );
		}
	}
);
