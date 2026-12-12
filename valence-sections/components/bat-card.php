<?php
/**
 * Component: Bat card
 * Content:   data/bat-card.php   Styles: assets/css/bat-card.css
 *
 * A product card: transparent cutout (or the WooCommerce image), grade chip, sale chip,
 * model name and price, linking to the product. Lay cards out in a .vx-bat-grid:
 *
 *   <div class="vx-bat-grid" data-reveal-stagger><?php echo valence_bat_card( $product ); ?></div>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a bat's transparent cutout, or '' when it has none.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function valence_bat_cutout_url( $product ) {
	$path = valence_data( 'bat-card' )['cutouts'] . '/' . $product->get_slug() . '.webp';
	return file_exists( VALENCE_SECTIONS_DIR . 'assets/' . $path ) ? valence_asset_url( $path ) : '';
}

/**
 * Markup for one bat card.
 *
 * @param WC_Product $product Product.
 * @param string     $heading Tag for the model name (h3 inside a section with an h2).
 * @return string
 */
function valence_bat_card( $product, $heading = 'h3' ) {
	$data   = valence_data( 'bat-card' );
	$name   = valence_split_bat_name( $product->get_name() );
	$cutout = valence_bat_cutout_url( $product );

	ob_start();
	?>
	<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="vx-bat-card" data-reveal="card">
		<div class="vx-bat-card__img">
			<?php if ( $name['grade'] ) : ?>
				<span class="vx-bat-card__chip"><?php echo esc_html( $name['grade'] ); ?></span>
			<?php endif; ?>
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="vx-bat-card__sale"><?php echo esc_html( $data['sale'] ); ?></span>
			<?php endif; ?>
			<span class="vx-bat-card__mark" aria-hidden="true"><?php echo esc_html( $name['model'] ); ?></span>
			<?php if ( $cutout ) : ?>
				<img src="<?php echo esc_url( $cutout ); ?>" width="800" height="1000" loading="lazy" alt="<?php echo esc_attr( $product->get_name() ); ?>">
			<?php else : ?>
				<?php echo $product->get_image( 'woocommerce_single', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?>
			<?php endif; ?>
		</div>
		<div class="vx-bat-card__info">
			<p class="vx-bat-card__brand"><?php echo esc_html( $data['brand'] ); ?></p>
			<<?php echo tag_escape( $heading ); ?> class="vx-bat-card__model"><?php echo esc_html( $name['model'] ); ?></<?php echo tag_escape( $heading ); ?>>
			<div class="vx-bat-card__foot">
				<div class="vx-bat-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
				<span class="vx-bat-card__cta"><?php echo esc_html( $data['action'] ); ?> <span class="vx-bat-card__arrow"><?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></span></span>
			</div>
		</div>
	</a>
	<?php
	return ob_get_clean();
}

/**
 * WooCommerce's product grid blocks (e.g. "New in store" on the empty cart) show our bat card too,
 * so every product tile on the site looks the same. Keeps the block's <li> wrapper.
 *
 * @param string     $html    Block's own tile markup.
 * @param object     $data    Block data (unused).
 * @param WC_Product $product Product.
 * @return string
 */
function valence_bat_card_in_blocks( $html, $data, $product ) {
	return $product instanceof WC_Product ? '<li class="wc-block-grid__product vx">' . valence_bat_card( $product ) . '</li>' : $html;
}
add_filter( 'woocommerce_blocks_product_grid_item_html', 'valence_bat_card_in_blocks', 10, 3 );
