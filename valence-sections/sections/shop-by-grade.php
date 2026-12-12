<?php
/**
 * Section:   SHOP – Shop by Grade
 * Shortcode: [product_list_shortcode]  (attributes: count, title, order)
 * Used on:   Home (#95), English Willow Bats (#164)
 * Content:   data/shop-by-grade.php   Styles: assets/css/shop-by-grade.css
 * Cards:     components/bat-card.php
 * From:      WPCode snippet #108 "English Willow Cricket Bats Shop by Grade" (redesigned Dec 2026)
 *
 * WooCommerce bats sorted by price. On the homepage the title is the section's <h2>; on the
 * English Willow Bats page the title goes in the page banner (<h1>) and the grid gets its own <h2>.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function valance_product_list_shortcode_fn( $atts ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '';
	}

	$data = valence_data( 'shop-by-grade' );
	$atts = shortcode_atts(
		array(
			'count' => $data['count'],
			'title' => $data['title'],
			'order' => 'DESC',
		),
		$atts
	);

	$products = new WP_Query(
		array(
			'post_type'      => 'product',
			'posts_per_page' => intval( $atts['count'] ),
			'post_status'    => 'publish',
			'meta_key'       => '_price',
			'orderby'        => 'meta_value_num',
			'order'          => 'ASC' === strtoupper( $atts['order'] ) ? 'ASC' : 'DESC',
		)
	);

	$is_home = is_front_page();
	$heading = $is_home ? $atts['title'] : $data['inner_heading'];

	ob_start();
	// Inner pages open with the page banner, which holds the <h1>
	if ( ! $is_home ) {
		echo valence_page_banner( array_merge( $data['banner'], array( 'title' => $atts['title'] ) ) ); // phpcs:ignore
	}
	?>
	<section class="vx vx-bleed vx-section vx-grades<?php echo $is_home ? ' vx-section--dark' : ' vx-stadium vx-stadium--floodlights'; ?>">
		<?php echo valence_floats( 'shop-by-grade' ); // phpcs:ignore ?>
		<div class="vx-container">

			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
					<?php if ( $heading ) : ?>
						<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
					<p class="vx-lead" data-reveal="blur">
						<?php echo esc_html( $data['lead'] ); ?>
						<a href="<?php echo esc_url( $data['guide_link'][1] ); ?>" class="vx-grades__guide"><?php echo esc_html( $data['guide_link'][0] ); ?></a>.
					</p>
				</div>
				<?php if ( $is_home ) : ?>
					<a href="<?php echo esc_url( $data['all_bats_link'][1] ); ?>" class="vx-link" data-reveal="blur"><?php echo esc_html( $data['all_bats_link'][0] ); ?></a>
				<?php endif; ?>
			</div>

			<div class="vx-bat-grid" data-reveal-stagger>
				<?php
				while ( $products->have_posts() ) :
					$products->the_post();
					$product = wc_get_product( get_the_ID() );
					if ( $product && $product->is_visible() ) {
						echo valence_bat_card( $product ); // phpcs:ignore
					}
				endwhile;
				wp_reset_postdata();
				?>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'product_list_shortcode', 'valance_product_list_shortcode_fn' );
