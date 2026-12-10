<?php
/**
 * Section:   SHOP – Shop by Grade
 * Shortcode: [product_list_shortcode]  (attributes: count, title, order)
 * Used on:   Home (#95), English Willow Bats (#164)
 * Content:   data/shop-by-grade.php   Styles: assets/css/shop-by-grade.css
 * From:      WPCode snippet #108 "English Willow Cricket Bats Shop by Grade" (redesigned Dec 2026)
 *
 * WooCommerce bats sorted by price. The title is an <h2> on the homepage
 * (the hero has the <h1>) and the <h1> on the English Willow Bats page.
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

	$heading_tag = is_front_page() ? 'h2' : 'h1';

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-grades">
		<?php echo valence_floats( 'shop-by-grade' ); // phpcs:ignore ?>
		<div class="vx-container">

			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
					<?php if ( ! empty( $atts['title'] ) ) : ?>
						<<?php echo $heading_tag; // phpcs:ignore ?> class="vx-h2" data-reveal-text><?php echo esc_html( $atts['title'] ); ?></<?php echo $heading_tag; // phpcs:ignore ?>>
					<?php endif; ?>
					<p class="vx-lead" data-reveal="blur">
						<?php echo esc_html( $data['lead'] ); ?>
						<a href="<?php echo esc_url( $data['guide_link'][1] ); ?>" class="vx-grades__guide"><?php echo esc_html( $data['guide_link'][0] ); ?></a>.
					</p>
				</div>
				<?php if ( is_front_page() ) : ?>
					<a href="<?php echo esc_url( $data['all_bats_link'][1] ); ?>" class="vx-link" data-reveal="blur"><?php echo esc_html( $data['all_bats_link'][0] ); ?></a>
				<?php endif; ?>
			</div>

			<div class="vx-grades__grid" data-reveal-stagger>
				<?php
				while ( $products->have_posts() ) :
					$products->the_post();
					$product = wc_get_product( get_the_ID() );
					if ( ! $product || ! $product->is_visible() ) {
						continue;
					}
					$name = valence_split_bat_name( $product->get_name() );
					?>
					<a href="<?php the_permalink(); ?>" class="vx-grades__card" data-reveal="card">
						<div class="vx-grades__img">
							<?php if ( $name['grade'] ) : ?>
								<span class="vx-grades__chip"><?php echo esc_html( $name['grade'] ); ?></span>
							<?php endif; ?>
							<?php if ( $product->is_on_sale() ) : ?>
								<span class="vx-grades__sale"><?php echo esc_html( $data['sale_label'] ); ?></span>
							<?php endif; ?>
							<?php $cutout = $data['cutouts'] . '/' . $product->get_slug() . '.webp'; ?>
							<?php if ( file_exists( VALENCE_SECTIONS_DIR . 'assets/' . $cutout ) ) : ?>
								<img src="<?php echo esc_url( valence_asset_url( $cutout ) ); ?>" width="800" height="1000" loading="lazy" alt="<?php echo esc_attr( $product->get_name() ); ?>">
							<?php else : ?>
								<?php echo $product->get_image( 'woocommerce_single', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?>
							<?php endif; ?>
						</div>
						<div class="vx-grades__info">
							<div>
								<p class="vx-grades__brand"><?php echo esc_html( $data['card_brand'] ); ?></p>
								<h3 class="vx-grades__model"><?php echo esc_html( $name['model'] ); ?></h3>
							</div>
							<div class="vx-grades__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
						</div>
						<span class="vx-grades__cta"><?php echo esc_html( $data['card_action'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></span>
					</a>
					<?php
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
