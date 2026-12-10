<?php
/**
 * Section:   HOME – Hero
 * Shortcode: [valence_hero_section]
 * Used on:   Home (#95)
 * From:      WPCode snippet #623 "hero-section snippet" (redesigned Dec 2026)
 *
 * The page's only <h1>. The "From" price badge shows the cheapest bat in the shop,
 * so it stays right when prices change.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VALENCE_HERO_IMAGE_DIR = '/wp-content/uploads/2026/10/valenve-hero-image-e1792065664174';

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
	$arrow    = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

	ob_start();
	?>
	<section class="vx vx-bleed vx-hero">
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

			<div class="vx-hero__media vx-reveal">
				<div class="vx-hero__frame">
					<img
						src="<?php echo esc_url( VALENCE_HERO_IMAGE_DIR . '-768x758.jpeg' ); ?>"
						srcset="<?php echo esc_attr( VALENCE_HERO_IMAGE_DIR . '-600x592.jpeg 600w, ' . VALENCE_HERO_IMAGE_DIR . '-768x758.jpeg 768w, ' . VALENCE_HERO_IMAGE_DIR . '.jpeg 940w' ); ?>"
						sizes="(max-width: 900px) 92vw, 560px"
						width="768" height="758"
						alt="The Valence Asta range of English willow cricket bats: Soar, Alpha, Spectre, Aura, Viceroy and Sirius"
						fetchpriority="high">
				</div>

				<?php if ( $cheapest ) : ?>
					<a class="vx-hero__badge" href="<?php echo esc_url( $cheapest->get_permalink() ); ?>">
						<span class="vx-hero__badge-label">From</span>
						<span class="vx-hero__badge-price"><?php echo wp_kses_post( wc_price( $cheapest->get_price() ) ); ?></span>
						<span class="vx-hero__badge-name"><?php echo esc_html( $cheapest->get_name() ); ?></span>
					</a>
				<?php endif; ?>

				<p class="vx-hero__workshop">Workshop &middot; Jubilee Hills, Hyderabad</p>
			</div>

		</div>
	</section>

	<style>
		.vx-hero {
			position: relative;
			overflow: hidden;
			background:
				radial-gradient(60% 70% at 85% 10%, rgba(201, 162, 90, 0.22), transparent 60%),
				radial-gradient(40% 50% at 0% 100%, rgba(201, 162, 90, 0.08), transparent 70%),
				var(--vx-ink);
			color: #fff;
			padding: clamp(56px, 8vw, 110px) 0 clamp(64px, 8vw, 120px);
		}
		.vx-hero__inner {
			display: grid;
			grid-template-columns: 1.05fr 0.95fr;
			gap: clamp(40px, 6vw, 88px);
			align-items: center;
		}
		.vx-hero__title {
			margin-bottom: 24px;
		}
		.vx-hero__title .vx-gold {
			display: block;
		}
		.vx-hero__lead {
			margin-bottom: 36px;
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
			gap: 0;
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

		.vx-hero__media {
			position: relative;
		}
		.vx-hero__frame {
			position: relative;
			border-radius: 22px;
			overflow: hidden;
			aspect-ratio: 1 / 1;
			box-shadow: 0 40px 80px -30px rgba(0, 0, 0, 0.8), 0 0 0 1px var(--vx-line-on-dark);
		}
		.vx-hero__frame img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			transform: scale(1.02);
			transition: transform 1.2s var(--vx-ease);
		}
		.vx-hero__media:hover .vx-hero__frame img {
			transform: scale(1.06);
		}
		.vx .vx-hero__badge {
			position: absolute;
			left: -28px;
			bottom: 56px;
			display: grid;
			gap: 2px;
			padding: 18px 24px;
			border-radius: var(--vx-radius);
			background: rgba(20, 20, 22, 0.82);
			backdrop-filter: blur(14px);
			-webkit-backdrop-filter: blur(14px);
			border: 1px solid var(--vx-line-on-dark);
			color: #fff;
			box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.6);
			transition: transform 0.3s var(--vx-ease);
		}
		.vx .vx-hero__badge:hover {
			transform: translateY(-3px);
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
			font-size: 1.7rem;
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
		.vx-hero__workshop {
			margin: 18px 0 0;
			text-align: right;
			font-size: 0.72rem;
			letter-spacing: 0.18em;
			text-transform: uppercase;
			color: var(--vx-muted-on-dark);
		}

		@media (max-width: 900px) {
			.vx-hero__inner {
				grid-template-columns: 1fr;
			}
			.vx-hero__media {
				max-width: 560px;
				width: 100%;
				margin: 0 auto;
			}
			.vx .vx-hero__badge {
				left: 16px;
				bottom: 60px;
				padding: 14px 18px;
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
			.vx-hero__workshop {
				text-align: left;
			}
		}
	</style>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_hero_section', 'valence_hero_section_shortcode' );
