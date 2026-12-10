<?php
/**
 * Section:   HOME – Hero
 * Shortcode: [valence_hero_section]
 * Used on:   Home (#95)
 * From:      WPCode snippet #623 "hero-section snippet" (redesigned Dec 2026)
 *
 * Full-width hero on the floodlit bat photo (assets/images/hero-bg*.jpg).
 * The page's only <h1>. The "From" badge shows the cheapest bat in the shop,
 * so it stays right when prices change.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cheapest visible product, for the "From" badge.
 *
 * @return WC_Product|null
 */
function valence_hero_cheapest_product() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return null;
	}
	$products = wc_get_products(
		array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => 1,
			'meta_key'   => '_price',
			'orderby'    => 'meta_value_num',
			'order'      => 'ASC',
		)
	);
	return $products ? $products[0] : null;
}

function valence_hero_section_shortcode() {
	$cheapest = valence_hero_cheapest_product();
	$images   = VALENCE_SECTIONS_URL . 'assets/images/';
	$arrow    = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

	ob_start();
	?>
	<section class="vx vx-bleed vx-hero">
		<img
			class="vx-hero__bg"
			src="<?php echo esc_url( $images . 'hero-bg.jpg' ); ?>"
			srcset="<?php echo esc_attr( $images . 'hero-bg-900.jpg 900w, ' . $images . 'hero-bg.jpg 1671w' ); ?>"
			sizes="100vw"
			width="1671" height="941"
			alt="The six Valence Asta English willow bats, Soar to Sirius, under stadium floodlights"
			fetchpriority="high">

		<div class="vx-container vx-hero__inner">
			<div class="vx-hero__copy vx-reveal">
				<p class="vx-eyebrow">English Willow &middot; Hand-carved in Hyderabad</p>
				<h1 class="vx-h1 vx-hero__title">Carved to your hands, <span class="vx-gold">not off a shelf.</span></h1>
				<p class="vx-lead vx-hero__lead">
					Every Valence Asta bat starts as an English willow cleft handpicked in England, then is
					hand-carved by our craftsmen in Hyderabad to the weight, pickup and profile you play with.
				</p>

				<div class="vx-hero__actions">
					<a href="/custom-bat/" class="vx-btn vx-btn--gold">Build your custom bat <?php echo $arrow; // phpcs:ignore ?></a>
					<a href="/shop/bats/english-willow/" class="vx-btn vx-btn--ghost-light">Shop by grade</a>
				</div>

				<dl class="vx-hero__stats">
					<div><dt>8+ yrs</dt><dd>Making bats</dd></div>
					<div><dt>6 grades</dt><dd>Grade 5 to Player Edition</dd></div>
					<div><dt>Worldwide</dt><dd>Shipping from Hyderabad</dd></div>
				</dl>
			</div>

			<?php if ( $cheapest ) : ?>
				<a class="vx-hero__badge vx-reveal" href="<?php echo esc_url( $cheapest->get_permalink() ); ?>">
					<span class="vx-hero__badge-label">From</span>
					<span class="vx-hero__badge-price"><?php echo wp_kses_post( wc_price( $cheapest->get_price() ) ); ?></span>
					<span class="vx-hero__badge-name"><?php echo esc_html( $cheapest->get_name() ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</section>

	<style>
		.vx-hero {
			position: relative;
			isolation: isolate;
			overflow: hidden;
			display: flex;
			align-items: center;
			/* Fill the first screen under the fixed header (116px), within sensible limits */
			min-height: clamp(520px, calc(100svh - 116px), 860px);
			background: var(--vx-ink);
			color: #fff;
		}
		.vx-hero__bg {
			position: absolute;
			inset: 0;
			z-index: -2;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: 25% center; /* keeps the bats as far right as possible on mid-size screens */
		}
		/* Darken the left side so the text always reads, fade into the next section at the bottom */
		.vx-hero::before {
			content: '';
			position: absolute;
			inset: 0;
			z-index: -1;
			background:
				linear-gradient(90deg, rgba(11, 11, 12, 0.92) 0%, rgba(11, 11, 12, 0.72) 34%, rgba(11, 11, 12, 0.1) 62%, rgba(11, 11, 12, 0) 100%),
				linear-gradient(0deg, rgba(11, 11, 12, 0.6) 0%, rgba(11, 11, 12, 0) 30%);
		}
		.vx-hero__inner {
			position: relative;
			width: 100%;
			max-width: 1360px;
			padding-left: clamp(20px, 3.5vw, 48px);
			padding-right: clamp(20px, 3.5vw, 48px);
			padding-top: clamp(56px, 7vw, 96px);
			padding-bottom: clamp(56px, 7vw, 96px);
		}
		.vx-hero__copy {
			max-width: 720px;
		}
		@media (max-width: 1200px) and (min-width: 901px) {
			.vx-hero__copy {
				max-width: 560px;
			}
			.vx-hero .vx-hero__title {
				font-size: clamp(2.2rem, 3.9vw, 3rem);
			}
		}
		.vx-hero .vx-hero__title {
			font-size: clamp(2.2rem, 4vw, 3.6rem);
			margin-bottom: 24px;
		}
		.vx-hero .vx-hero__lead {
			max-width: 600px;
		}
		.vx-hero__title .vx-gold {
			display: block;
		}
		.vx-hero .vx-hero__lead {
			margin-bottom: 36px;
			color: rgba(255, 255, 255, 0.78);
		}
		.vx-hero__actions {
			display: flex;
			flex-wrap: wrap;
			gap: 14px;
			margin-bottom: 48px;
		}
		.vx-hero__stats {
			display: grid;
			grid-template-columns: repeat(3, auto);
			justify-content: start;
			margin: 0;
			padding-top: 28px;
			border-top: 1px solid var(--vx-line-on-dark);
		}
		.vx-hero__stats > div {
			padding-right: 28px;
			margin-right: 28px;
			border-right: 1px solid var(--vx-line-on-dark);
		}
		.vx-hero__stats > div:last-child {
			border-right: 0;
			margin-right: 0;
			padding-right: 0;
		}
		.vx-hero__stats dt {
			font-family: var(--vx-font-display);
			font-size: 1.15rem;
			font-weight: 600;
			color: #fff;
			margin: 0 0 4px;
		}
		.vx-hero__stats dd {
			margin: 0;
			font-size: 0.78rem;
			color: var(--vx-muted-on-dark);
		}

		.vx .vx-hero__badge {
			position: absolute;
			right: var(--vx-gutter);
			bottom: clamp(32px, 5vw, 64px);
			display: grid;
			gap: 2px;
			padding: 18px 24px;
			border-radius: var(--vx-radius);
			background: rgba(20, 20, 22, 0.6);
			backdrop-filter: blur(14px);
			-webkit-backdrop-filter: blur(14px);
			border: 1px solid var(--vx-line-on-dark);
			color: #fff;
			transition: transform 0.3s var(--vx-ease), border-color 0.3s var(--vx-ease);
		}
		.vx .vx-hero__badge:hover {
			transform: translateY(-3px);
			border-color: var(--vx-gold);
			color: #fff;
		}
		.vx-hero__badge-label {
			font-size: 0.68rem;
			font-weight: 600;
			letter-spacing: 0.22em;
			text-transform: uppercase;
			color: var(--vx-gold);
		}
		.vx-hero__badge-price {
			font-family: var(--vx-font-display);
			font-size: 1.6rem;
			font-weight: 700;
			line-height: 1.15;
		}
		.vx-hero__badge-price .woocommerce-Price-amount {
			color: #fff;
		}
		.vx-hero__badge-name {
			font-size: 0.78rem;
			color: var(--vx-muted-on-dark);
		}

		/* Short laptop screens: tighter vertical spacing so the hero fits the first view */
		@media (max-height: 780px) and (min-width: 901px) {
			.vx-hero__inner {
				padding-top: 32px;
				padding-bottom: 32px;
			}
			.vx-hero .vx-eyebrow {
				margin-bottom: 12px;
			}
			.vx-hero .vx-hero__title {
				margin-bottom: 16px;
			}
			.vx-hero .vx-hero__lead {
				margin-bottom: 24px;
			}
			.vx-hero__actions {
				margin-bottom: 28px;
			}
			.vx-hero__stats {
				padding-top: 18px;
			}
		}

		/* Tablet and phone: text on top, the bats photo shown in full underneath */
		@media (max-width: 900px) {
			.vx-hero {
				display: flex;
				flex-direction: column;
				align-items: stretch;
				min-height: 0;
			}
			.vx-hero::before {
				display: none;
			}
			.vx-hero__bg {
				position: relative;
				order: 2;
				z-index: 0;
				height: auto;
				aspect-ratio: 4 / 3;
				object-position: 78% center;
				-webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 22%);
				mask-image: linear-gradient(180deg, transparent 0%, #000 22%);
				margin-top: -40px;
			}
			.vx-hero__inner {
				order: 1;
				padding-bottom: 0;
			}
			.vx .vx-hero__badge {
				position: relative;
				right: auto;
				bottom: auto;
				display: inline-grid;
				margin-top: 28px;
			}
		}
		@media (max-width: 560px) {
			.vx-hero__actions .vx-btn {
				width: 100%;
			}
			.vx-hero__stats {
				grid-template-columns: repeat(3, 1fr);
			}
			.vx-hero__stats > div {
				padding-right: 12px;
				margin-right: 12px;
			}
			.vx-hero__stats dt {
				font-size: 0.92rem;
			}
			.vx-hero__stats dd {
				font-size: 0.7rem;
				line-height: 1.4;
			}
		}
	</style>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_hero_section', 'valence_hero_section_shortcode' );
