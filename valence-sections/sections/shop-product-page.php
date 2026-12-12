<?php
/**
 * Section:   SHOP – Product Page
 * Shortcode: [a2_woo_product_page]  (optional product_id="123")
 * Used on:   Elementor Single Product template #39 (every product)
 * Content:   data/shop-product-page.php   Styles: assets/css/shop-product-page.css
 * Script:    assets/js/shop-product-page.js (gallery, zoom, add to cart, question form)
 * From:      WPCode snippet #31 "Product Details Page Shortcode" (redesigned Dec 2026)
 *
 * Gallery beside the buy box, then the description with "Ask a question", then
 * "You may also like" (components/bat-card.php). Phones get a buy bar that appears once
 * the main buttons scroll away. The <h1> comes from the SEO config in shop-product-seo.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Page <h1>: the SEO config's h1 for this product, else the product name.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function valence_product_h1( $product ) {
	$config = function_exists( 'a2_product_seo_config' ) ? a2_product_seo_config() : array();
	$slug   = $product->get_slug();
	return empty( $config[ $slug ]['h1'] ) ? $product->get_name() : sanitize_text_field( $config[ $slug ]['h1'] );
}

/**
 * Price: current, crossed-out regular price and a "Save" chip when on sale.
 *
 * @param WC_Product $product Product.
 * @param array      $data    Content.
 * @return string
 */
function valence_product_price( $product, $data ) {
	$regular = (float) $product->get_regular_price();
	$current = (float) $product->get_price();
	$html    = '<span class="vx-product__now">' . wc_price( $current ) . '</span>';
	if ( $product->is_on_sale() && $regular > $current ) {
		$html .= '<del>' . wc_price( $regular ) . '</del>';
		$html .= '<span class="vx-product__save">' . esc_html( $data['save_label'] ) . ' ' . wc_price( $regular - $current ) . '</span>';
	}
	return $html;
}

/**
 * Attribute rows as [ label, "value · value" ].
 *
 * @param WC_Product $product Product.
 * @return array
 */
function valence_product_specs( $product ) {
	$rows = array();
	foreach ( $product->get_attributes() as $attribute ) {
		$values = $attribute->is_taxonomy()
			? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) )
			: $attribute->get_options();
		if ( $values ) {
			$rows[] = array( wc_attribute_label( $attribute->get_name() ), implode( ' · ', $values ) );
		}
	}
	return $rows;
}

/**
 * Gallery images as [ full, thumb ] URL pairs, main image (or its cutout) first.
 *
 * @param WC_Product $product Product.
 * @return array
 */
function valence_product_images( $product ) {
	$ids    = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
	$images = array();
	foreach ( $ids as $id ) {
		$images[] = array( wp_get_attachment_image_url( $id, 'full' ), wp_get_attachment_image_url( $id, 'woocommerce_gallery_thumbnail' ) );
	}
	if ( ! $images ) {
		return array( array( wc_placeholder_img_src( 'full' ), wc_placeholder_img_src() ) );
	}
	// The transparent cutout (components/bat-card.php) replaces the main photo's studio backdrop
	$cutout = valence_bat_cutout_url( $product );
	if ( $cutout ) {
		$images[0] = array( $cutout, $cutout );
	}
	return $images;
}

/**
 * [a2_woo_product_page]
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function valence_product_page( $atts ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	$atts    = shortcode_atts( array( 'product_id' => get_queried_object_id() ? get_queried_object_id() : get_the_ID() ), $atts );
	$product = wc_get_product( absint( $atts['product_id'] ) );
	if ( ! $product ) {
		return '';
	}

	$data     = valence_data( 'shop-product-page' );
	$brand    = valence_data( 'brand' );
	$id       = $product->get_id();
	$h1       = valence_product_h1( $product );
	$name     = valence_split_bat_name( $product->get_name() );
	$images   = valence_product_images( $product );
	$specs    = valence_product_specs( $product );
	$in_stock = $product->is_in_stock() && $product->is_purchasable();
	$buy_url  = add_query_arg( 'add-to-cart', $id, wc_get_checkout_url() );
	$chat_url = add_query_arg( 'text', rawurlencode( sprintf( $data['chat_message'], $product->get_name(), $product->get_permalink() ) ), $brand['whatsapp'] );
	$crumbs   = get_the_terms( $id, 'product_cat' );
	$related  = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => $data['related']['count'],
			'exclude' => array( $id ),
			'orderby' => 'modified',
			'order'   => 'DESC',
		)
	);
	$labels   = array(
		'adding' => $data['adding_label'],
		'added'  => $data['added_label'],
		'error'  => $data['error_label'],
		'sent'   => $data['ask']['sent'],
		'failed' => $data['ask']['failed'],
	);

	ob_start();
	?>
	<div class="vx vx-product-page"
		data-cart-url="<?php echo esc_url( WC_AJAX::get_endpoint( 'add_to_cart' ) ); ?>"
		data-ajax-url="<?php echo esc_url( WC_AJAX::get_endpoint( 'valence_product_question' ) ); ?>"
		data-labels="<?php echo esc_attr( wp_json_encode( $labels ) ); ?>">

		<section class="vx-bleed vx-section vx-product">
			<div class="vx-container vx-product__inner">

				<div class="vx-product__gallery" data-reveal="card">
					<button type="button" class="vx-product__stage" data-zoom aria-label="<?php echo esc_attr( $data['zoom_label'] ); ?>">
						<img src="<?php echo esc_url( $images[0][0] ); ?>" alt="<?php echo esc_attr( $h1 ); ?>" data-main fetchpriority="high">
						<span class="vx-product__zoom"><?php echo valence_icon( 'zoom' ); // phpcs:ignore ?></span>
						<?php
						echo valence_ball_badge( // phpcs:ignore
							array(
								'ring'  => trim( $name['grade'] . ' · ' . $data['ball']['ring'], ' ·' ) . ' · ',
								'label' => $data['ball']['label'],
								'value' => $name['model'],
								'tag'   => 'span', // inside the zoom button
								'class' => 'vx-product__ball',
							)
						);
						?>
					</button>
					<?php if ( count( $images ) > 1 ) : ?>
						<div class="vx-product__thumbs">
							<?php foreach ( $images as $index => $image ) : ?>
								<button type="button" class="vx-product__thumb<?php echo 0 === $index ? ' is-active' : ''; ?>" data-thumb="<?php echo esc_url( $image[0] ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Photo %d', $index + 1 ) ); ?>">
									<img src="<?php echo esc_url( $image[1] ); ?>" alt="" loading="lazy">
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="vx-product__info" data-reveal-stagger>
					<nav class="vx-product__crumbs" aria-label="Breadcrumb" data-reveal="blur">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
						<?php if ( $crumbs && ! is_wp_error( $crumbs ) ) : ?>
							<?php foreach ( $crumbs as $term ) : ?>
								<span aria-hidden="true">/</span><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
							<?php endforeach; ?>
						<?php endif; ?>
					</nav>
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $name['grade'] ? $name['grade'] : $data['eyebrow'] ); ?></p>
					<h1 class="vx-product__title" data-reveal-text><?php echo esc_html( $h1 ); ?></h1>
					<div class="vx-product__price" data-reveal><?php echo wp_kses_post( valence_product_price( $product, $data ) ); ?></div>
					<p class="vx-product__tax" data-reveal><?php echo esc_html( $data['tax_note'] ); ?></p>

					<?php if ( $product->get_short_description() ) : ?>
						<div class="vx-product__summary" data-reveal="blur"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
					<?php endif; ?>

					<?php if ( $specs ) : ?>
						<dl class="vx-product__specs" data-reveal aria-label="<?php echo esc_attr( $data['specs'] ); ?>">
							<?php foreach ( $specs as $spec ) : ?>
								<div><dt><?php echo esc_html( $spec[0] ); ?></dt><dd><?php echo esc_html( $spec[1] ); ?></dd></div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>

					<p class="vx-product__stock<?php echo $in_stock ? '' : ' is-out'; ?>" data-reveal><?php echo esc_html( $in_stock ? $data['in_stock'] : $data['out_of_stock'] ); ?></p>

					<div class="vx-product__actions" data-buy-actions data-reveal>
						<button type="button" class="vx-btn vx-btn--outline" data-add-to-cart="<?php echo esc_attr( $id ); ?>" <?php disabled( ! $in_stock ); ?>><?php echo esc_html( $data['add_label'] ); ?></button>
						<?php if ( $in_stock ) : ?>
							<a href="<?php echo esc_url( $buy_url ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['buy_label'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></a>
						<?php endif; ?>
					</div>
					<a href="<?php echo esc_url( $chat_url ); ?>" class="vx-link vx-product__chat" target="_blank" rel="noopener" data-reveal><?php echo valence_icon( 'chat' ); // phpcs:ignore ?> <?php echo esc_html( $data['chat_label'] ); ?></a>

					<ul class="vx-product__trust" data-reveal>
						<?php foreach ( $data['trust'] as $point ) : ?>
							<li><?php echo valence_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $point ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</section>

		<section class="vx-bleed vx-section vx-section--paper vx-product-story">
			<?php echo valence_floats( 'product-story' ); // phpcs:ignore ?>
			<div class="vx-container vx-product-story__inner">
				<?php if ( $product->get_description() ) : ?>
					<div data-reveal-stagger>
						<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['story'][0] ); ?></p>
						<h2 class="vx-h2" data-reveal-text><?php echo esc_html( sprintf( $data['story'][1], $name['model'] ) ); ?></h2>
						<div class="vx-product-story__text" data-reveal="blur"><?php echo wp_kses_post( wpautop( $product->get_description() ) ); ?></div>
					</div>
				<?php endif; ?>

				<details class="vx-ask" data-reveal="card">
					<summary><?php echo esc_html( $data['ask']['title'] ); ?> <?php echo valence_icon( 'plus' ); // phpcs:ignore ?></summary>
					<form class="vx-ask__form" data-ask>
						<?php wp_nonce_field( 'valence_product_question', 'nonce' ); ?>
						<input type="hidden" name="product_id" value="<?php echo esc_attr( $id ); ?>">
						<label><span><?php echo esc_html( $data['ask']['name'] ); ?></span><input type="text" name="customer_name" autocomplete="name" required></label>
						<label><span><?php echo esc_html( $data['ask']['email'] ); ?></span><input type="email" name="customer_email" autocomplete="email" required></label>
						<label class="vx-ask__wide"><span><?php echo esc_html( $data['ask']['message'] ); ?></span><textarea name="question" rows="4" required></textarea></label>
						<div class="vx-ask__foot vx-ask__wide">
							<button type="submit" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['ask']['submit'] ); ?></button>
							<p class="vx-ask__status" role="status"></p>
						</div>
					</form>
				</details>
			</div>
		</section>

		<?php if ( $related ) : ?>
			<section class="vx vx-bleed vx-section vx-stadium vx-stadium--night vx-product-related">
				<?php echo valence_floats( 'product-related' ); // phpcs:ignore ?>
				<div class="vx-container">
					<div class="vx-head" data-reveal-stagger>
						<div class="vx-head__text">
							<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['related']['eyebrow'] ); ?></p>
							<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['related']['heading'] ); ?></h2>
						</div>
						<a href="<?php echo esc_url( $data['related']['link'][1] ); ?>" class="vx-link" data-reveal="blur"><?php echo esc_html( $data['related']['link'][0] ); ?></a>
					</div>
					<div class="vx-bat-grid" data-reveal-stagger>
						<?php foreach ( $related as $item ) : ?>
							<?php echo valence_bat_card( $item ); // phpcs:ignore ?>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $in_stock ) : ?>
			<div class="vx-buy-bar" data-buy-bar>
				<div class="vx-buy-bar__price"><?php echo wc_price( $product->get_price() ); // phpcs:ignore ?></div>
				<button type="button" class="vx-btn vx-btn--ghost-light" data-add-to-cart="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $data['add_label'] ); ?></button>
				<a href="<?php echo esc_url( $buy_url ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['buy_label'] ); ?></a>
			</div>
		<?php endif; ?>

		<dialog class="vx-zoom" data-zoom-dialog aria-label="<?php echo esc_attr( $h1 ); ?>">
			<div class="vx-zoom__stage" data-zoom-stage><img src="" alt="<?php echo esc_attr( $h1 ); ?>" data-zoom-img></div>
			<div class="vx-zoom__tools">
				<button type="button" class="vx-btn vx-btn--ghost-light vx-btn--icon" data-zoom-step="-1" aria-label="Zoom out"><?php echo valence_icon( 'minus' ); // phpcs:ignore ?></button>
				<button type="button" class="vx-btn vx-btn--ghost-light vx-btn--icon" data-zoom-step="1" aria-label="Zoom in"><?php echo valence_icon( 'plus' ); // phpcs:ignore ?></button>
				<button type="button" class="vx-btn vx-btn--gold vx-btn--icon" data-zoom-close aria-label="Close"><?php echo valence_icon( 'close' ); // phpcs:ignore ?></button>
			</div>
		</dialog>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'a2_woo_product_page', 'valence_product_page' );

/**
 * wc-ajax: "Ask a question" form, emailed to the site admin.
 */
function valence_product_question() {
	check_ajax_referer( 'valence_product_question', 'nonce' );

	$product_id = absint( $_POST['product_id'] ?? 0 );
	$name       = sanitize_text_field( wp_unslash( $_POST['customer_name'] ?? '' ) );
	$email      = sanitize_email( wp_unslash( $_POST['customer_email'] ?? '' ) );
	$question   = sanitize_textarea_field( wp_unslash( $_POST['question'] ?? '' ) );

	if ( ! $product_id || ! $name || ! is_email( $email ) || ! $question ) {
		wp_send_json_error( null, 400 );
	}

	$sent = wp_mail(
		get_option( 'admin_email' ),
		'Product question: ' . get_the_title( $product_id ),
		"Name: {$name}\nEmail: {$email}\n\nQuestion:\n{$question}\n\nProduct: " . get_permalink( $product_id ),
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	if ( ! $sent ) {
		error_log( 'valence_product_question: wp_mail failed for product ' . $product_id ); // phpcs:ignore
		wp_send_json_error( null, 500 );
	}
	wp_send_json_success();
}
// WooCommerce's front-end endpoint (?wc-ajax=valence_product_question)
add_action( 'wc_ajax_valence_product_question', 'valence_product_question' );
