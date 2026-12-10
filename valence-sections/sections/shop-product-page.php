<?php
/**
 * Section:   SHOP – Product Page
 * Shortcode: [a2_woo_product_page]
 * Used on:   Elementor Single Product template #39 (every product)
 * From:      WPCode snippet #31 "Product Details Page Shortcode"
 */


/**
 * A2 WooCommerce Product Page shortcode
 *
 * — Full-bleed layout
 * — “You may also like” = 4 latest updated products (excludes current)
 * — Recently viewed section removed (no cookie tracking)
 * — Product H1 dynamically comes from A2 Product SEO configuration
 *
 * Usage:
 * [a2_woo_product_page]
 * [a2_woo_product_page product_id="123"]
 *
 * Drop into Code Snippets (run everywhere) or child theme functions.php.
 *
 * IMPORTANT:
 * Keep the separate A2 Product SEO Manager snippet active.
 * The SEO Manager contains the product-specific SEO/H1 configuration.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * ---------------------------------------------------------
 * PRODUCT IMAGE SIZE
 * ---------------------------------------------------------
 */

function a2_product_page_image_size() {
	return apply_filters( 'a2_product_page_image_size', 'large' );
}


/**
 * ---------------------------------------------------------
 * LATEST PRODUCT IDS
 * ---------------------------------------------------------
 *
 * Gets latest modified published products.
 *
 * @param int $exclude_product_id Current product ID.
 * @param int $limit              Number of products.
 * @return int[]
 */

function a2_get_latest_product_ids( $exclude_product_id, $limit = 4 ) {

	$ids = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => absint( $limit ),
			'exclude'  => array( absint( $exclude_product_id ) ),
			'orderby'  => 'modified',
			'order'    => 'DESC',
			'return'   => 'ids',
		)
	);

	return is_array( $ids )
		? array_values( array_map( 'absint', $ids ) )
		: array();
}


/**
 * ---------------------------------------------------------
 * GET PRODUCT H1
 * ---------------------------------------------------------
 *
 * Uses the H1 from the A2 Product SEO Manager.
 *
 * Example:
 *
 * WooCommerce product name:
 * Valence Soar (Grade 5)
 *
 * SEO configuration H1:
 * Valence Soar Grade 5 English Willow Cricket Bat
 *
 * If no SEO configuration exists for the product,
 * the normal WooCommerce product name is used.
 *
 * @param WC_Product $product WooCommerce product.
 * @return string
 */

function a2_get_product_display_h1( $product ) {

	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return '';
	}

	$default_h1 = $product->get_name();

	/*
	 * The SEO Manager snippet contains:
	 *
	 * a2_product_seo_config()
	 *
	 * If the SEO Manager is not active, simply fall back
	 * to the normal WooCommerce product name.
	 */
	if ( ! function_exists( 'a2_product_seo_config' ) ) {
		return $default_h1;
	}

	$seo_config = a2_product_seo_config();

	if ( ! is_array( $seo_config ) ) {
		return $default_h1;
	}

	$product_slug = $product->get_slug();

	if (
		empty( $product_slug ) ||
		empty( $seo_config[ $product_slug ] ) ||
		empty( $seo_config[ $product_slug ]['h1'] )
	) {
		return $default_h1;
	}

	return sanitize_text_field( $seo_config[ $product_slug ]['h1'] );
}


/**
 * ---------------------------------------------------------
 * PRODUCT PAGE SHORTCODE
 * ---------------------------------------------------------
 */

function a2_woo_product_page_shortcode( $atts ) {

	if ( ! function_exists( 'wc_get_product' ) ) {
		return '<p>WooCommerce is not active.</p>';
	}

	$atts = shortcode_atts(
		array(
			'product_id' => get_queried_object_id()
				? get_queried_object_id()
				: get_the_ID(),
		),
		$atts,
		'a2_woo_product_page'
	);

	$product_id = absint( $atts['product_id'] );
	$product    = wc_get_product( $product_id );

	if ( ! $product ) {
		return '<p>Product not found.</p>';
	}

	$img_size = a2_product_page_image_size();

	/**
	 * Product information
	 */
	$product_name      = $product->get_name();
	$display_h1        = a2_get_product_display_h1( $product );
	$regular_price     = $product->get_regular_price();
	$sale_price        = $product->get_sale_price();
	$description       = $product->get_description();
	$short_description = $product->get_short_description();
	$stock_status      = $product->get_stock_status();


	/**
	 * Savings
	 */
	$savings = '';

	if ( $sale_price && $regular_price ) {

		$save_amount = (float) $regular_price - (float) $sale_price;

		$savings = 'Save ' . wc_price( $save_amount );
	}


	/**
	 * Product images
	 */
	$image_id    = $product->get_image_id();
	$gallery_ids = $product->get_gallery_image_ids();

	$main_image = $image_id
		? wp_get_attachment_image_url( $image_id, 'full' )
		: wc_placeholder_img_src( 'full' );


	/**
	 * Product attributes
	 */
	$attributes = $product->get_attributes();


	/**
	 * Custom product feature sections
	 */
	$feature_sections = get_post_meta(
		$product_id,
		'_a2_feature_sections',
		true
	);


	/**
	 * Related products
	 */
	$related_ids = a2_get_latest_product_ids(
		$product_id,
		4
	);


	/**
	 * Product URL
	 */
	$permalink = get_permalink( $product_id );


	/**
	 * Buy now URL
	 */
	$buy_now_url = add_query_arg(
		'add-to-cart',
		$product_id,
		wc_get_checkout_url()
	);


	/**
	 * WhatsApp
	 */
	$wa_msg = rawurlencode(
		'Hi, I want to buy: ' . $product_name . ' — ' . $permalink
	);

	$whatsapp_url =
		'https://web.whatsapp.com/send?phone=919849476365&text=' . $wa_msg;


	ob_start();
	?>

	<style>

	.a2-product-page.a2-full-bleed {
		position: relative;
		left: 50%;
		right: 50%;
		margin-left: -50vw;
		margin-right: -50vw;
		width: 100vw;
		max-width: 100vw;
		box-sizing: border-box;
		padding-left: clamp(16px, 3.5vw, 48px);
		padding-right: clamp(16px, 3.5vw, 48px);
		overflow-x: clip;
	}

	.a2-product-page .a2-product-shell {
		max-width: min(1520px, 100%);
		margin-left: auto;
		margin-right: auto;
	}

	.a2-product-page .a2-product-container {
		display: grid;
		grid-template-columns:
			minmax(280px, 1fr)
			minmax(320px, 1fr);
		gap: clamp(20px, 3vw, 48px);
		align-items: start;
	}

	@media (max-width: 900px) {

		.a2-product-page .a2-product-container {
			grid-template-columns: 1fr;
		}
	}

	.a2-product-page .a2-product-actions-desktop {
		display: flex;
		flex-direction: column;
		gap: 12px;
		align-items: stretch;
		max-width: 100%;
	}

	.a2-product-page .a2-product-actions-desktop .a2-btn {
		width: 100%;
		box-sizing: border-box;
		text-align: center;
		display: block;
	}

	.a2-product-page .a2-gallery-main {
		position: relative;
		aspect-ratio: 4 / 5;
		background: #fff;
		border: 1px solid #eee;
		border-radius: 4px;
		overflow: hidden;
		cursor: zoom-in;
	}

	.a2-product-page .a2-gallery-main img {
		width: 100%;
		height: 100%;
		object-fit: contain;
		display: block;
	}

	.a2-product-page .a2-gallery-thumbs {
		display: flex;
		flex-wrap: wrap;
		gap: 8px;
		margin-top: 10px;
	}

	.a2-product-page .a2-thumb {
		width: 72px;
		height: 72px;
		border: 2px solid transparent;
		cursor: pointer;
		border-radius: 4px;
		overflow: hidden;
		background: #fff;
	}

	.a2-product-page .a2-thumb img {
		width: 100%;
		height: 100%;
		object-fit: contain;
	}

	.a2-product-page .a2-thumb.active {
		border-color: #111;
	}

	.a2-product-page .a2-question-section {
		margin: 24px 0;
	}

	.a2-product-page .a2-question-toggle {
		width: 100%;
		text-align: center;
		padding: 14px 16px;
		border: 0;
		border-radius: 4px;
		background: #fce4ec;
		color: #880e4f;
		font-weight: 700;
		cursor: pointer;
		transition:
			background-color .2s ease,
			color .2s ease,
			box-shadow .2s ease;
	}

	.a2-product-page .a2-question-toggle:hover,
	.a2-product-page .a2-question-toggle:focus {
		background: #f8bbd0 !important;
		color: #4a0f2f !important;
		box-shadow: inset 0 0 0 1px rgba(136,14,79,.25);
		outline: none;
	}

	.a2-product-page .a2-related-products {
		margin: 24px 0;
		border-radius: 8px;
		padding:
			clamp(28px, 3vw, 44px)
			clamp(12px, 2vw, 24px);
		background: #fafafa;
	}

	.a2-product-page .a2-section-title {
		text-align: center;
		margin: 0 0 clamp(18px, 2vw, 28px);
		font-size: clamp(1.25rem, 2.5vw, 1.6rem);
	}

	.a2-product-page .a2-related-products .a2-products-slider {
		display: grid;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		gap: clamp(18px, 2vw, 28px);
		width: 100%;
		max-width: min(1480px, 100%);
		margin: 0 auto;
		align-items: stretch;
	}

	@media (max-width: 1100px) {

		.a2-product-page .a2-related-products .a2-products-slider {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
	}

	@media (max-width: 520px) {

		.a2-product-page .a2-related-products .a2-products-slider {
			grid-template-columns: 1fr;
		}
	}

	.a2-product-page .a2-related-product {
		position: relative;
		border: 1px solid #e8e8e8;
		border-radius: 8px;
		padding: 18px 16px 20px;
		background: #fff;
		box-shadow: 0 8px 24px rgba(0,0,0,.05);
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		gap: 12px;
		min-width: 0;
	}

	.a2-product-page .a2-sale-badge {
		position: absolute;
		top: 14px;
		right: 14px;
		left: auto;
		background: #111;
		color: #fff;
		font-size: 11px;
		padding: 4px 8px;
		line-height: 1;
		z-index: 2;
	}

	.a2-product-page .a2-related-image {
		display: block;
		width: 100%;
		aspect-ratio: 4 / 5;
		background: #fafafa;
		border-radius: 4px;
		overflow: hidden;
	}

	.a2-product-page .a2-related-image img {
		width: 100%;
		height: 100%;
		object-fit: contain;
		display: block;
	}

	.a2-product-page .a2-related-title {
		font-size: clamp(0.9rem, 1.15vw, 1rem);
		line-height: 1.35;
		margin: 4px 0 0;
		max-width: 100%;
	}

	.a2-product-page .a2-related-title a {
		color: #111;
		text-decoration: none;
	}

	.a2-product-page .a2-related-title a:hover {
		text-decoration: underline;
	}

	.a2-product-page .a2-related-price {
		display: flex;
		flex-wrap: wrap;
		align-items: baseline;
		justify-content: center;
		gap: 8px;
	}

	.a2-product-page .a2-add-to-cart-small {
		width: 100%;
		margin-top: auto;
		padding: 14px;
		background: #111;
		color: #fff;
		border: 0;
		border-radius: 4px;
		font-weight: 700;
		cursor: pointer;
	}

	.a2-product-page .a2-add-to-cart-small:hover {
		opacity: 0.92;
	}

	.a2-lightbox {
		position: fixed;
		inset: 0;
		z-index: 99999;
		background: rgba(0,0,0,.85);
		display: none;
		align-items: center;
		justify-content: center;
		padding: 24px;
	}

	.a2-lightbox.is-open {
		display: flex;
	}

	.a2-lightbox-backdrop {
		position: absolute;
		inset: 0;
	}

	.a2-lightbox-stage {
		position: relative;
		z-index: 2;
		max-width: min(96vw, 1200px);
		max-height: 86vh;
		overflow: auto;
		cursor: grab;
		border-radius: 6px;
		background: #111;
	}

	.a2-lightbox-stage:active {
		cursor: grabbing;
	}

	.a2-lightbox-img {
		transform-origin: center center;
		transition: transform .08s ease-out;
		max-width: none;
		width: auto;
		height: auto;
		max-height: 86vh;
		display: block;
		margin: 0 auto;
		user-select: none;
	}

	.a2-lightbox-close {
		position: absolute;
		top: 14px;
		right: 16px;
		z-index: 3;
		border: 0;
		background: rgba(255,255,255,.12);
		color: #fff;
		width: 44px;
		height: 44px;
		border-radius: 999px;
		font-size: 28px;
		line-height: 1;
		cursor: pointer;
	}

	.a2-lightbox-close:hover {
		background: rgba(255,255,255,.22);
	}

	.a2-lightbox-hint {
		position: absolute;
		left: 50%;
		bottom: 18px;
		transform: translateX(-50%);
		z-index: 3;
		color: rgba(255,255,255,.75);
		font-size: 13px;
		pointer-events: none;
		text-align: center;
		max-width: 90vw;
	}

	.a2-lightbox-tools {
		position: absolute;
		left: 16px;
		top: 50%;
		transform: translateY(-50%);
		z-index: 3;
		display: flex;
		flex-direction: column;
		gap: 10px;
	}

	.a2-lightbox-tools button {
		width: 44px;
		height: 44px;
		border-radius: 10px;
		border: 0;
		background: rgba(255,255,255,.12);
		color: #fff;
		font-size: 22px;
		cursor: pointer;
	}

	.a2-lightbox-tools button:hover {
		background: rgba(255,255,255,.22);
	}

	@media (max-width: 640px) {

		.a2-lightbox-tools {
			top: auto;
			bottom: 18px;
			left: 50%;
			transform: translateX(-50%);
			flex-direction: row;
		}
	}

	</style>


	<div class="a2-product-page a2-full-bleed">

		<div class="a2-product-shell">

			<div class="a2-product-container">

				<div class="a2-product-gallery-wrapper">

					<div class="a2-product-gallery">

						<div
							class="a2-gallery-main"
							id="a2-gallery-main"
							role="button"
							tabindex="0"
							aria-label="Open product image zoom"
						>

							<img
								id="a2-main-image"
								src="<?php echo esc_url( $main_image ); ?>"
								alt="<?php echo esc_attr( $display_h1 ); ?>"
								data-full="<?php echo esc_url( $main_image ); ?>"
							>

						</div>


						<div class="a2-gallery-thumbs">

							<?php

							$thumb_url = $image_id
								? wp_get_attachment_image_url(
									$image_id,
									'thumbnail'
								)
								: wc_placeholder_img_src(
									'thumbnail'
								);

							?>

							<div
								class="a2-thumb active"
								data-image="<?php echo esc_url( $main_image ); ?>"
							>

								<img
									src="<?php echo esc_url( $thumb_url ); ?>"
									alt=""
								>

							</div>


							<?php foreach ( $gallery_ids as $gallery_id ) : ?>

								<?php

								$gallery_url =
									wp_get_attachment_image_url(
										$gallery_id,
										'full'
									);

								$gallery_thumb =
									wp_get_attachment_image_url(
										$gallery_id,
										'thumbnail'
									);

								?>

								<div
									class="a2-thumb"
									data-image="<?php echo esc_url( $gallery_url ); ?>"
								>

									<img
										src="<?php echo esc_url( $gallery_thumb ); ?>"
										alt=""
									>

								</div>

							<?php endforeach; ?>

						</div>

					</div>

				</div>


				<div class="a2-product-content-wrapper">

					<div class="a2-product-content">

						<div class="a2-breadcrumb">

							<?php

							$categories = get_the_terms(
								$product_id,
								'product_cat'
							);

							echo '<a href="' .
								esc_url( home_url( '/' ) ) .
								'">Home</a>';

							if (
								$categories &&
								! is_wp_error( $categories )
							) {

								foreach ( $categories as $category ) {

									echo ' / <a href="' .
										esc_url(
											get_term_link( $category )
										) .
										'">' .
										esc_html( $category->name ) .
										'</a>';
								}
							}

							?>

						</div>


						<!--
							DYNAMIC SEO H1

							This comes from:
							a2_product_seo_config()

							Example:
							Valence Soar Grade 5 English Willow Cricket Bat
						-->

						<h1 class="a2-product-title">
							<?php echo esc_html( $display_h1 ); ?>
						</h1>


						<div class="a2-product-price-section">

							<div class="a2-price-row">

								<?php if ( $regular_price && $sale_price ) : ?>

									<span class="a2-price-label">
										MRP
									</span>

									<span class="a2-price-current">
										<?php
										echo wp_kses_post(
											wc_price( $sale_price )
										);
										?>
									</span>

									<span class="a2-price-original">
										<?php
										echo wp_kses_post(
											wc_price( $regular_price )
										);
										?>
									</span>

								<?php else : ?>

									<span class="a2-price-label">
										MRP
									</span>

									<span class="a2-price-current">
										<?php
										echo wp_kses_post(
											wc_price(
												$regular_price
													? $regular_price
													: $product->get_price()
											)
										);
										?>
									</span>

								<?php endif; ?>

							</div>


							<?php if ( $savings ) : ?>

								<div class="a2-price-save">
									<?php echo wp_kses_post( $savings ); ?>
								</div>

							<?php endif; ?>


							<div class="a2-price-tax">
								Inclusive of all taxes
							</div>

						</div>


						<?php if ( ! empty( $attributes ) ) : ?>

							<?php foreach ( $attributes as $attribute ) : ?>

								<div class="a2-product-options">

									<h3 class="a2-option-label">
										<?php
										echo esc_html(
											wc_attribute_label(
												$attribute->get_name()
											)
										);
										?>
									</h3>


									<div class="a2-option-buttons">

										<?php

										$options = $attribute->get_options();
										$first   = true;

										foreach ( $options as $option ) {

											$label = '';

											if (
												$attribute->is_taxonomy()
											) {

												$term = get_term( $option );

												$label =
													(
														$term &&
														! is_wp_error( $term )
													)
														? $term->name
														: '';

											} else {

												$label = (string) $option;
											}


											if ( ! $label ) {
												continue;
											}


											$active_class =
												$first
													? 'active'
													: '';


											echo '<button type="button" class="a2-option-btn ' .
												esc_attr( $active_class ) .
												'">' .
												esc_html( $label ) .
												'</button>';


											$first = false;
										}

										?>

									</div>

								</div>

							<?php endforeach; ?>

						<?php endif; ?>


						<div class="a2-stock-status">

							<?php if ( 'instock' === $stock_status ) : ?>

								<span class="a2-stock-icon">
									●
								</span>

								In stock, ready to ship

							<?php else : ?>

								<span
									class="a2-stock-icon"
									style="color:#d32f2f;"
								>
									●
								</span>

								Out of stock

							<?php endif; ?>

						</div>


						<div class="a2-product-actions-desktop">

							<button
								type="button"
								class="a2-btn a2-btn-add-cart"
								data-product-id="<?php echo esc_attr( $product_id ); ?>"
							>
								ADD TO CART
							</button>


							<a
								href="<?php echo esc_url( $buy_now_url ); ?>"
								class="a2-btn a2-btn-buy-now"
							>
								BUY IT NOW
							</a>


							<a
								href="<?php echo esc_url( $whatsapp_url ); ?>"
								class="a2-btn a2-btn-whatsapp"
								target="_blank"
								rel="noopener noreferrer"
							>

								<span
									class="a2-whatsapp-icon"
									aria-hidden="true"
								>
									📱
								</span>

								BUY ON WHATSAPP

							</a>

						</div>


						<?php

						$made_in_india = get_post_meta(
							$product_id,
							'_a2_made_in_india',
							true
						);

						if ( $made_in_india ) :

						?>

							<div class="a2-badge">

								<strong>
									<?php echo esc_html( $made_in_india ); ?>
								</strong>

							</div>

						<?php endif; ?>


						<?php if ( $short_description ) : ?>

							<div class="a2-product-short-description">

								<?php
								echo wp_kses_post(
									$short_description
								);
								?>

							</div>

						<?php endif; ?>


						<?php if ( $description ) : ?>

							<div class="a2-product-description">

								<?php
								echo wp_kses_post(
									$description
								);
								?>

							</div>

						<?php endif; ?>

					</div>

				</div>

			</div>

		</div>


		<?php if ( ! empty( $feature_sections ) && is_array( $feature_sections ) ) : ?>

			<div class="a2-product-features">

				<?php

				$section_count = 0;

				foreach ( $feature_sections as $section ) :

					++$section_count;

					$layout =
						( 1 === $section_count % 2 )
							? 'a2-feature-layout-left'
							: 'a2-feature-layout-right';

					$sec_img =
						isset( $section['image'] )
							? $section['image']
							: '';

					$sec_title =
						isset( $section['title'] )
							? $section['title']
							: '';

					$sec_body =
						isset( $section['content'] )
							? $section['content']
							: '';


					if (
						! $sec_img ||
						! $sec_title ||
						! $sec_body
					) {
						continue;
					}


					$sec_image_url =
						wp_get_attachment_image_url(
							$sec_img,
							'large'
						);

				?>

					<div
						class="a2-feature-section <?php echo esc_attr( $layout ); ?>"
					>

						<div class="a2-feature-image">

							<img
								src="<?php echo esc_url( $sec_image_url ); ?>"
								alt="<?php echo esc_attr( $sec_title ); ?>"
							>

						</div>


						<div class="a2-feature-content">

							<h2>
								<?php echo esc_html( $sec_title ); ?>
							</h2>

							<p>
								<?php echo wp_kses_post( $sec_body ); ?>
							</p>

						</div>

					</div>

				<?php endforeach; ?>

			</div>

		<?php endif; ?>


		<?php

		$luxury_features = get_post_meta(
			$product_id,
			'_a2_luxury_features',
			true
		);

		if (
			! empty( $luxury_features ) &&
			is_array( $luxury_features )
		) :

		?>

			<div class="a2-luxury-section">

				<h2>
					Luxury Finish Designed to elevate your cricketing
					presence on and off the field
				</h2>


				<div class="a2-luxury-features">

					<?php foreach ( $luxury_features as $feature ) : ?>

						<div class="a2-luxury-item">

							<div class="a2-luxury-icon">

								<?php
								echo esc_html(
									isset( $feature['icon'] )
										? $feature['icon']
										: ''
								);
								?>

							</div>


							<div class="a2-luxury-text">

								<strong>

									<?php
									echo esc_html(
										isset( $feature['text'] )
											? $feature['text']
											: ''
									);
									?>

								</strong>

							</div>

						</div>

					<?php endforeach; ?>

				</div>

			</div>

		<?php endif; ?>


		<div class="a2-question-section">

			<button
				type="button"
				class="a2-question-toggle"
			>

				ASK A QUESTION

				<span
					class="a2-toggle-icon"
					aria-hidden="true"
				>
					▼
				</span>

			</button>


			<div
				class="a2-question-content"
				style="display:none;"
			>

				<form class="a2-question-form">

					<?php
					wp_nonce_field(
						'a2_submit_question',
						'a2_question_nonce'
					);
					?>


					<input
						type="hidden"
						name="product_id"
						value="<?php echo esc_attr( $product_id ); ?>"
					>


					<input
						type="text"
						name="customer_name"
						placeholder="Your Name"
						required
					>


					<input
						type="email"
						name="customer_email"
						placeholder="Your Email"
						required
					>


					<textarea
						name="question"
						placeholder="Your Question"
						rows="4"
						required
					></textarea>


					<button
						type="submit"
						class="a2-btn a2-btn-submit"
					>
						Submit Question
					</button>

				</form>

			</div>

		</div>


		<?php if ( ! empty( $related_ids ) ) : ?>

			<div class="a2-related-products">

				<h2 class="a2-section-title">
					You may also like
				</h2>


				<div class="a2-products-slider">

					<?php foreach ( $related_ids as $related_id ) : ?>

						<?php

						$related_product =
							wc_get_product( $related_id );


						if ( ! $related_product ) {
							continue;
						}


						$related_name =
							$related_product->get_name();

						$related_regular =
							$related_product->get_regular_price();

						$related_sale =
							$related_product->get_sale_price();

						$related_img_id =
							$related_product->get_image_id();

						$related_image =
							$related_img_id
								? wp_get_attachment_image_url(
									$related_img_id,
									$img_size
								)
								: wc_placeholder_img_src(
									$img_size
								);

						$related_link =
							get_permalink( $related_id );


						$related_savings = '';

						if (
							$related_sale &&
							$related_regular
						) {

							$save_amt =
								(float) $related_regular -
								(float) $related_sale;

							$related_savings =
								'Save ' .
								wc_price( $save_amt );
						}

						?>


						<div class="a2-related-product">

							<?php if ( $related_sale ) : ?>

								<span class="a2-sale-badge">
									Sale
								</span>

							<?php endif; ?>


							<a
								href="<?php echo esc_url( $related_link ); ?>"
								class="a2-related-image"
							>

								<img
									src="<?php echo esc_url( $related_image ); ?>"
									alt="<?php echo esc_attr( $related_name ); ?>"
								>

							</a>


							<h3 class="a2-related-title">

								<a
									href="<?php echo esc_url( $related_link ); ?>"
								>

									<?php
									echo esc_html(
										$related_name
									);
									?>

								</a>

							</h3>


							<div class="a2-related-price">

								<span class="a2-price-label">
									MRP
								</span>


								<?php if ( $related_sale ) : ?>

									<span class="a2-price-current">

										<?php
										echo wp_kses_post(
											wc_price(
												$related_sale
											)
										);
										?>

									</span>


									<span class="a2-price-original">

										<?php
										echo wp_kses_post(
											wc_price(
												$related_regular
											)
										);
										?>

									</span>

								<?php else : ?>

									<span class="a2-price-current">

										<?php
										echo wp_kses_post(
											wc_price(
												$related_regular
													? $related_regular
													: $related_product->get_price()
											)
										);
										?>

									</span>

								<?php endif; ?>

							</div>


							<?php if ( $related_savings ) : ?>

								<div class="a2-price-save">

									<?php
									echo wp_kses_post(
										$related_savings
									);
									?>

								</div>

							<?php endif; ?>


							<button
								type="button"
								class="a2-add-to-cart-small"
								data-product-id="<?php echo esc_attr( $related_id ); ?>"
							>
								ADD TO CART
							</button>

						</div>

					<?php endforeach; ?>

				</div>

			</div>

		<?php endif; ?>


		<div class="a2-fixed-cta-bar">

			<div class="a2-cta-price">

				<?php if ( $sale_price && $regular_price ) : ?>

					<span class="a2-cta-price-current">

						MRP

						<?php
						echo wp_kses_post(
							wc_price( $sale_price )
						);
						?>

					</span>


					<span class="a2-cta-price-original">

						<?php
						echo wp_kses_post(
							wc_price( $regular_price )
						);
						?>

					</span>

				<?php else : ?>

					<span class="a2-cta-price-current">

						MRP

						<?php
						echo wp_kses_post(
							wc_price(
								$regular_price
									? $regular_price
									: $product->get_price()
							)
						);
						?>

					</span>

				<?php endif; ?>

			</div>


			<div class="a2-cta-buttons">

				<button
					type="button"
					class="a2-cta-btn a2-cta-add-cart"
					data-product-id="<?php echo esc_attr( $product_id ); ?>"
				>
					ADD TO CART
				</button>


				<a
					href="<?php echo esc_url( $buy_now_url ); ?>"
					class="a2-cta-btn a2-cta-buy-now"
				>
					BUY NOW
				</a>

			</div>

		</div>


		<div
			class="a2-lightbox"
			id="a2-lightbox"
			aria-hidden="true"
		>

			<div
				class="a2-lightbox-backdrop"
				data-a2-lightbox-close="1"
			></div>


			<button
				type="button"
				class="a2-lightbox-close"
				aria-label="Close image viewer"
				data-a2-lightbox-close="1"
			>
				&times;
			</button>


			<div class="a2-lightbox-tools">

				<button
					type="button"
					class="a2-zoom-in"
					aria-label="Zoom in"
				>
					+
				</button>


				<button
					type="button"
					class="a2-zoom-out"
					aria-label="Zoom out"
				>
					−
				</button>

			</div>


			<div
				class="a2-lightbox-stage"
				id="a2-lightbox-stage"
			>

				<img
					class="a2-lightbox-img"
					id="a2-lightbox-img"
					src=""
					alt=""
				>

			</div>


			<div class="a2-lightbox-hint">
				Scroll to zoom · Drag to pan when zoomed
			</div>

		</div>

	</div>


	<script>

	jQuery(function($) {

		var minZoom = 1;
		var maxZoom = 4;
		var zoom = 1;

		var $lb = $('#a2-lightbox');
		var $lbImg = $('#a2-lightbox-img');
		var $stage = $('#a2-lightbox-stage');


		function getFullSrc() {

			var $m = $('#a2-main-image');

			return (
				$m.attr('data-full') ||
				$m.attr('src')
			);
		}


		function openLightbox() {

			zoom = 1;

			$lbImg.css(
				'transform',
				'scale(' + zoom + ')'
			);

			$lbImg.attr(
				'src',
				getFullSrc()
			);

			$lb
				.addClass('is-open')
				.attr('aria-hidden', 'false');

			$('body').css(
				'overflow',
				'hidden'
			);
		}


		function closeLightbox() {

			$lb
				.removeClass('is-open')
				.attr('aria-hidden', 'true');

			$('body').css(
				'overflow',
				''
			);
		}


		function setZoom(next) {

			zoom = Math.min(
				maxZoom,
				Math.max(minZoom, next)
			);

			$lbImg.css(
				'transform',
				'scale(' + zoom + ')'
			);
		}


		$('#a2-gallery-main, #a2-main-image')
			.on('click keydown', function(e) {

				if (
					e.type === 'keydown' &&
					e.key !== 'Enter' &&
					e.key !== ' '
				) {
					return;
				}

				if (e.type === 'keydown') {
					e.preventDefault();
				}

				openLightbox();
			});


		$(document).on(
			'click',
			'[data-a2-lightbox-close="1"]',
			function() {
				closeLightbox();
			}
		);


		$(document).on(
			'keydown',
			function(e) {

				if (
					e.key === 'Escape' &&
					$lb.hasClass('is-open')
				) {
					closeLightbox();
				}
			}
		);


		$lb.on(
			'wheel',
			function(e) {

				if (!$lb.hasClass('is-open')) {
					return;
				}

				e.preventDefault();

				var delta =
					e.originalEvent.deltaY;

				setZoom(
					zoom +
					(
						delta < 0
							? 0.12
							: -0.12
					)
				);
			}
		);


		$('.a2-zoom-in').on(
			'click',
			function() {
				setZoom(zoom + 0.25);
			}
		);


		$('.a2-zoom-out').on(
			'click',
			function() {
				setZoom(zoom - 0.25);
			}
		);


		$('.a2-thumb').on(
			'click',
			function() {

				var newImage =
					$(this).data('image');

				$('#a2-main-image')
					.attr('src', newImage)
					.attr('data-full', newImage);

				$('.a2-thumb')
					.removeClass('active');

				$(this)
					.addClass('active');
			}
		);


		$('.a2-question-toggle').on(
			'click',
			function() {

				$('.a2-question-content')
					.slideToggle();

				$(this)
					.find('.a2-toggle-icon')
					.toggleClass('rotated');
			}
		);


		var dragging = false;
		var startX = 0;
		var startY = 0;
		var scrollLeft = 0;
		var scrollTop = 0;


		$stage.on(
			'mousedown',
			function(e) {

				if (zoom <= 1) {
					return;
				}

				dragging = true;

				startX =
					e.pageX -
					$stage.offset().left;

				startY =
					e.pageY -
					$stage.offset().top;

				scrollLeft =
					$stage.scrollLeft();

				scrollTop =
					$stage.scrollTop();
			}
		);


		$(window).on(
			'mouseup',
			function() {
				dragging = false;
			}
		);


		$stage.on(
			'mousemove',
			function(e) {

				if (!dragging) {
					return;
				}

				e.preventDefault();

				var x =
					e.pageX -
					$stage.offset().left;

				var y =
					e.pageY -
					$stage.offset().top;

				var walkX =
					x - startX;

				var walkY =
					y - startY;

				$stage.scrollLeft(
					scrollLeft - walkX
				);

				$stage.scrollTop(
					scrollTop - walkY
				);
			}
		);


		$(document)
			.off(
				'click.a2atc',
				'.a2-btn-add-cart, .a2-cta-add-cart, .a2-add-to-cart-small'
			)
			.on(
				'click.a2atc',
				'.a2-btn-add-cart, .a2-cta-add-cart, .a2-add-to-cart-small',
				function(e) {

					e.preventDefault();
					e.stopImmediatePropagation();

					var $button = $(this);


					if (
						$button.data('a2-loading')
					) {
						return;
					}


					$button.data(
						'a2-loading',
						1
					);


					var productId =
						$button.data(
							'product-id'
						);

					var originalText =
						$button.text();


					$button
						.addClass('loading')
						.text('ADDING...');


					$.ajax({

						url:
							wc_add_to_cart_params.ajax_url,

						type:
							'POST',

						data: {

							action:
								'woocommerce_ajax_add_to_cart',

							product_id:
								productId,

							quantity:
								1
						},


						success:
							function(response) {

								$button.removeData(
									'a2-loading'
								);


								if (
									response &&
									response.error
								) {

									alert(
										response.error
									);

									$button
										.text(originalText)
										.removeClass('loading');

								} else {

									$button
										.text('ADDED!')
										.removeClass('loading');


									$(document.body)
										.trigger(
											'wc_fragment_refresh'
										);


									setTimeout(
										function() {

											$button.text(
												originalText
											);

										},
										2000
									);
								}
							},


						error:
							function() {

								$button.removeData(
									'a2-loading'
								);

								$button
									.text('ERROR')
									.removeClass('loading');


								setTimeout(
									function() {

										$button.text(
											originalText
										);

									},
									2000
								);
							}
					});
				}
			);


		$('.a2-question-form').on(
			'submit',
			function(e) {

				e.preventDefault();

				var $form = $(this);


				$.ajax({

					url:
						'<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',

					type:
						'POST',

					data:
						$form.serialize() +
						'&action=a2_submit_question',


					success:
						function(response) {

							if (
								response &&
								response.success
							) {

								alert(
									'Your question has been submitted!'
								);

								$form[0].reset();

								$('.a2-question-content')
									.slideUp();

							} else {

								alert(
									'Could not submit. Please try again.'
								);
							}
						},


					error:
						function() {

							alert(
								'Could not submit. Please try again.'
							);
						}
				});
			}
		);

	});

	</script>

	<?php

	return ob_get_clean();
}


add_shortcode(
	'a2_woo_product_page',
	'a2_woo_product_page_shortcode'
);


/**
 * ---------------------------------------------------------
 * AJAX ADD TO CART
 * ---------------------------------------------------------
 */

add_action(
	'wp_ajax_woocommerce_ajax_add_to_cart',
	'a2_ajax_add_to_cart'
);

add_action(
	'wp_ajax_nopriv_woocommerce_ajax_add_to_cart',
	'a2_ajax_add_to_cart'
);


function a2_ajax_add_to_cart() {

	if ( ! function_exists( 'WC' ) ) {

		wp_send_json_error(
			array(
				'error' => 'WooCommerce not available',
			)
		);
	}


	$product_id =
		apply_filters(
			'woocommerce_add_to_cart_product_id',
			absint(
				$_POST['product_id'] ?? 0
			)
		);


	$quantity =
		empty( $_POST['quantity'] )
			? 1
			: wc_stock_amount(
				wp_unslash(
					$_POST['quantity']
				)
			);


	$passed_validation =
		apply_filters(
			'woocommerce_add_to_cart_validation',
			true,
			$product_id,
			$quantity
		);


	if (
		$passed_validation &&
		WC()->cart->add_to_cart(
			$product_id,
			$quantity
		)
	) {

		do_action(
			'woocommerce_ajax_added_to_cart',
			$product_id
		);


		wp_send_json_success(
			array(
				'fragments' =>
					apply_filters(
						'woocommerce_add_to_cart_fragments',
						array()
					),
			)
		);
	}


	$notices =
		function_exists( 'wc_get_notices' )
			? wc_get_notices( 'error' )
			: array();


	$msg =
		'Could not add product to cart';


	if (
		! empty( $notices ) &&
		isset( $notices[0]['notice'] )
	) {

		$msg =
			wp_strip_all_tags(
				$notices[0]['notice']
			);
	}


	wp_send_json_error(
		array(
			'error' => $msg,
		)
	);
}


/**
 * ---------------------------------------------------------
 * AJAX PRODUCT QUESTION
 * ---------------------------------------------------------
 */

add_action(
	'wp_ajax_a2_submit_question',
	'a2_submit_question'
);

add_action(
	'wp_ajax_nopriv_a2_submit_question',
	'a2_submit_question'
);


function a2_submit_question() {

	check_ajax_referer(
		'a2_submit_question',
		'a2_question_nonce'
	);


	$product_id =
		absint(
			$_POST['product_id'] ?? 0
		);


	$name =
		sanitize_text_field(
			wp_unslash(
				$_POST['customer_name'] ?? ''
			)
		);


	$email =
		sanitize_email(
			wp_unslash(
				$_POST['customer_email'] ?? ''
			)
		);


	$question =
		sanitize_textarea_field(
			wp_unslash(
				$_POST['question'] ?? ''
			)
		);


	if (
		! $product_id ||
		! $name ||
		! is_email( $email ) ||
		! $question
	) {

		wp_send_json_error();
	}


	$to =
		get_option(
			'admin_email'
		);


	$subject =
		'Product Question: ' .
		get_the_title(
			$product_id
		);


	$message =
		"Name: {$name}\n" .
		"Email: {$email}\n\n" .
		"Question:\n{$question}\n\n" .
		"Product: " .
		get_permalink(
			$product_id
		);


	wp_mail(
		$to,
		$subject,
		$message
	);


	wp_send_json_success();
}
