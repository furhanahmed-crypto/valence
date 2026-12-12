<?php
/**
 * Section:   HOME – Hero
 * Shortcode: [valence_hero_section]
 * Used on:   Home (#95)
 * Content:   data/home-hero.php   Styles: assets/css/home-hero.css
 * From:      WPCode snippet #623 "hero-section snippet" (redesigned Dec 2026)
 *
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
	$data     = valence_data( 'home-hero' );
	$bg       = $data['background'];
	$cheapest = valence_hero_cheapest_product();
	$bat      = $cheapest ? valence_split_bat_name( $cheapest->get_name() ) : null;
	// Text that circles the badge, e.g. "SOAR · GRADE 5 · ENGLISH WILLOW · HAND-CARVED IN HYDERABAD · "
	$ring_text = $bat ? strtoupper( trim( $bat['model'] . ' · ' . $bat['grade'], ' ·' ) . ' · ' . $data['badge_ring'] . ' · ' ) : '';

	ob_start();
	?>
	<section class="vx vx-bleed vx-hero">
		<img
			class="vx-hero__bg"
			src="<?php echo esc_url( valence_asset_url( $bg['src'] ) ); ?>"
			srcset="<?php echo esc_attr( valence_asset_url( $bg['small'] ) . ' 900w, ' . valence_asset_url( $bg['src'] ) . ' ' . $bg['width'] . 'w' ); ?>"
			sizes="100vw"
			width="<?php echo esc_attr( $bg['width'] ); ?>" height="<?php echo esc_attr( $bg['height'] ); ?>"
			alt="<?php echo esc_attr( $bg['alt'] ); ?>"
			fetchpriority="high">

		<div class="vx-container vx-hero__inner">
			<div class="vx-hero__copy" data-reveal-stagger>
				<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
				<h1 class="vx-h1 vx-hero__title" data-reveal-text data-hero-titles="<?php echo esc_attr( wp_json_encode( $data['titles'] ) ); ?>">
					<?php echo esc_html( $data['titles'][0][0] ); ?>
					<span class="vx-gold"><?php echo esc_html( $data['titles'][0][1] ); ?></span>
				</h1>
				<p class="vx-lead vx-hero__lead" data-reveal="blur"><?php echo esc_html( $data['lead'] ); ?></p>

				<div class="vx-hero__actions" data-reveal>
					<a href="<?php echo esc_url( $data['primary_action'][1] ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['primary_action'][0] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( $data['secondary_action'][1] ); ?>" class="vx-btn vx-btn--ghost-light"><?php echo esc_html( $data['secondary_action'][0] ); ?></a>
				</div>

				<dl class="vx-stats" data-reveal>
					<?php foreach ( $data['stats'] as $stat ) : ?>
						<div><dt><?php echo esc_html( $stat[0] ); ?></dt><dd><?php echo esc_html( $stat[1] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			</div>

			<?php if ( $cheapest ) : ?>
				<a class="vx-hero__badge" data-reveal="card" style="--reveal-delay: 700ms" href="<?php echo esc_url( $cheapest->get_permalink() ); ?>"
					aria-label="<?php echo esc_attr( $data['badge_label'] . ' ' . wp_strip_all_tags( wc_price( $cheapest->get_price(), array( 'decimals' => 0 ) ) ) . ', ' . $cheapest->get_name() ); ?>">
					<svg class="vx-hero__badge-ring" viewBox="0 0 200 200" aria-hidden="true">
						<path id="vx-hero-badge-circle" d="M100 100m-82 0a82 82 0 1 1 164 0a82 82 0 1 1-164 0" fill="none"/>
						<text><textPath href="#vx-hero-badge-circle" textLength="512" lengthAdjust="spacing"><?php echo esc_html( $ring_text ); ?></textPath></text>
					</svg>
					<span class="vx-hero__badge-core" aria-hidden="true">
						<span class="vx-hero__badge-label"><?php echo esc_html( $data['badge_label'] ); ?></span>
						<span class="vx-hero__badge-price"><?php echo wp_kses_post( wc_price( $cheapest->get_price(), array( 'decimals' => 0 ) ) ); ?></span>
					</span>
				</a>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_hero_section', 'valence_hero_section_shortcode' );
