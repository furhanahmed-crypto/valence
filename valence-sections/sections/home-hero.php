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
			<div class="vx-hero__copy vx-reveal">
				<p class="vx-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></p>
				<h1 class="vx-h1 vx-hero__title">
					<?php echo esc_html( $data['title'] ); ?>
					<span class="vx-gold"><?php echo esc_html( $data['title_highlight'] ); ?></span>
				</h1>
				<p class="vx-lead vx-hero__lead"><?php echo esc_html( $data['lead'] ); ?></p>

				<div class="vx-hero__actions">
					<a href="<?php echo esc_url( $data['primary_action'][1] ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['primary_action'][0] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( $data['secondary_action'][1] ); ?>" class="vx-btn vx-btn--ghost-light"><?php echo esc_html( $data['secondary_action'][0] ); ?></a>
				</div>

				<dl class="vx-hero__stats">
					<?php foreach ( $data['stats'] as $stat ) : ?>
						<div><dt><?php echo esc_html( $stat[0] ); ?></dt><dd><?php echo esc_html( $stat[1] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			</div>

			<?php if ( $cheapest ) : ?>
				<a class="vx-hero__badge vx-reveal" href="<?php echo esc_url( $cheapest->get_permalink() ); ?>">
					<span class="vx-hero__badge-label"><?php echo esc_html( $data['badge_label'] ); ?></span>
					<span class="vx-hero__badge-price"><?php echo wp_kses_post( wc_price( $cheapest->get_price(), array( 'decimals' => 0 ) ) ); ?></span>
					<span class="vx-hero__badge-name"><?php echo esc_html( trim( $bat['model'] . ' · ' . $bat['grade'], ' ·' ) ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_hero_section', 'valence_hero_section_shortcode' );
