<?php
/**
 * Section:   SHOP – Custom Bat Builder
 * Shortcode: [valance_custom_bat]
 * Used on:   Custom Bat Builder (#57)
 * Content:   data/shop-custom-bat-builder.php   Styles: assets/css/shop-custom-bat-builder.css
 * Script:    assets/js/shop-custom-bat-builder.js (steps, live summary, submit)
 * From:      WPCode snippet #56 "Custom Bat Page" (redesigned Dec 2026)
 *
 * Page banner, then a 10-step form beside a live build summary. "Pay securely" sends the
 * choices to the server, which checks every value against the data file, works out the price
 * itself, puts the chosen model in the cart at that price with the full spec, and the visitor
 * goes on to the normal WooCommerce checkout (Razorpay).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bats a custom build can start from, dearest first.
 *
 * @return WC_Product[]
 */
function valence_custom_bat_models() {
	$models = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => -1,
		)
	);
	usort( $models, fn( $a, $b ) => (float) $b->get_price() <=> (float) $a->get_price() );
	return $models;
}

/**
 * "₹1,300" from 1300.
 *
 * @param float $amount Rupees.
 * @return string
 */
function valence_inr( $amount ) {
	return '₹' . number_format( (float) $amount );
}

/**
 * One choice card: a radio button with its label, text and price.
 *
 * @param string $name   Input name.
 * @param array  $option [ value, label, description, price ] (+ optional 'image').
 * @param array  $labels Shared labels.
 * @return string
 */
function valence_custom_bat_choice( $name, $option, $labels ) {
	ob_start();
	?>
	<label class="vx-choice">
		<input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $option[0] ); ?>" data-label="<?php echo esc_attr( $option[1] ); ?>" data-price="<?php echo esc_attr( $option[3] ); ?>" required>
		<span class="vx-choice__card">
			<?php if ( ! empty( $option['image'] ) ) : ?>
				<img class="vx-choice__img" src="<?php echo esc_url( $option['image'] ); ?>" width="300" height="300" alt="" loading="lazy">
			<?php endif; ?>
			<span class="vx-choice__title"><?php echo esc_html( $option[1] ); ?></span>
			<span class="vx-choice__text"><?php echo esc_html( $option[2] ); ?></span>
			<span class="vx-choice__price"><?php echo esc_html( $option[3] > 0 ? '+ ' . valence_inr( $option[3] ) : $labels['included'] ); ?></span>
			<span class="vx-choice__tick"><?php echo valence_icon( 'check' ); // phpcs:ignore ?></span>
		</span>
	</label>
	<?php
	return ob_get_clean();
}

/**
 * [valance_custom_bat]
 *
 * @return string
 */
function valence_custom_bat_builder() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}
	$data   = valence_data( 'shop-custom-bat-builder' );
	$labels = $data['labels'];
	$count  = count( $data['steps'] ) + 2; // model + option steps + details
	$step   = 1;

	ob_start();
	echo valence_page_banner( $data['banner'] ); // phpcs:ignore
	?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-builder-section">
		<?php echo valence_floats( 'custom-bat' ); // phpcs:ignore ?>
		<form class="vx-container vx-builder" data-builder novalidate
			data-ajax-url="<?php echo esc_url( WC_AJAX::get_endpoint( 'valence_custom_bat' ) ); ?>"
			data-labels="<?php echo esc_attr( wp_json_encode( $labels ) ); ?>">
			<?php wp_nonce_field( 'valence_custom_bat', 'nonce' ); ?>

			<div class="vx-builder__steps">
				<fieldset class="vx-builder__step" data-step="<?php echo esc_attr( $step ); ?>" data-label="<?php echo esc_attr( $labels['model'] ); ?>">
					<legend class="vx-builder__head">
						<span class="vx-eyebrow"><?php echo esc_html( sprintf( $labels['step'], $step, $count ) ); ?></span>
						<span class="vx-builder__title"><?php echo esc_html( $data['model_step']['title'] ); ?></span>
					</legend>
					<p class="vx-builder__desc"><?php echo esc_html( $data['model_step']['desc'] ); ?></p>
					<div class="vx-builder__grid vx-builder__grid--models">
						<?php foreach ( valence_custom_bat_models() as $product ) : ?>
							<?php
							$name   = valence_split_bat_name( $product->get_name() );
							$cutout = valence_bat_cutout_url( $product );
							?>
							<label class="vx-choice vx-choice--model">
								<input type="radio" name="model" value="<?php echo esc_attr( $product->get_id() ); ?>" data-label="<?php echo esc_attr( $name['model'] . ( $name['grade'] ? ' · ' . $name['grade'] : '' ) ); ?>" data-price="<?php echo esc_attr( $product->get_price() ); ?>" required>
								<span class="vx-choice__card">
									<span class="vx-choice__media">
										<?php if ( $cutout ) : ?>
											<img src="<?php echo esc_url( $cutout ); ?>" width="800" height="1000" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy">
										<?php else : ?>
											<?php echo $product->get_image( 'woocommerce_single', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?>
										<?php endif; ?>
									</span>
									<?php if ( $name['grade'] ) : ?>
										<span class="vx-choice__grade"><?php echo esc_html( $name['grade'] ); ?></span>
									<?php endif; ?>
									<span class="vx-choice__title"><?php echo esc_html( $name['model'] ); ?></span>
									<span class="vx-choice__price"><?php echo esc_html( valence_inr( $product->get_price() ) ); ?></span>
									<span class="vx-choice__tick"><?php echo valence_icon( 'check' ); // phpcs:ignore ?></span>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<?php foreach ( $data['steps'] as $key => $config ) : ?>
					<?php ++$step; ?>
					<fieldset class="vx-builder__step" data-step="<?php echo esc_attr( $step ); ?>" data-label="<?php echo esc_attr( $config['label'] ); ?>" hidden>
						<legend class="vx-builder__head">
							<span class="vx-eyebrow"><?php echo esc_html( sprintf( $labels['step'], $step, $count ) ); ?></span>
							<span class="vx-builder__title"><?php echo esc_html( $config['title'] ); ?></span>
						</legend>
						<p class="vx-builder__desc"><?php echo esc_html( $config['desc'] ); ?></p>
						<div class="vx-builder__grid vx-builder__grid--<?php echo count( $config['options'] ); ?>">
							<?php foreach ( $config['options'] as $option ) : ?>
								<?php echo valence_custom_bat_choice( $key, $option, $labels ); // phpcs:ignore ?>
							<?php endforeach; ?>
						</div>
					</fieldset>
				<?php endforeach; ?>

				<fieldset class="vx-builder__step" data-step="<?php echo esc_attr( $count ); ?>" data-details hidden>
					<legend class="vx-builder__head">
						<span class="vx-eyebrow"><?php echo esc_html( sprintf( $labels['step'], $count, $count ) ); ?></span>
						<span class="vx-builder__title"><?php echo esc_html( $data['details_step']['title'] ); ?></span>
					</legend>
					<p class="vx-builder__desc"><?php echo esc_html( $data['details_step']['desc'] ); ?></p>
					<div class="vx-builder__fields">
						<?php foreach ( $data['measurements'] as $key => $measure ) : ?>
							<label class="vx-field vx-field--third"><span><?php echo esc_html( $measure[0] ); ?></span>
								<select name="<?php echo esc_attr( $key ); ?>" required>
									<option value=""><?php echo esc_html( $labels['select'] ); ?></option>
									<?php foreach ( $measure[1] as $choice ) : ?>
										<option><?php echo esc_html( $choice ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						<?php endforeach; ?>
						<label class="vx-field"><span><?php echo esc_html( $data['fields']['fname'] ); ?></span><input type="text" name="fname" autocomplete="given-name" required></label>
						<label class="vx-field"><span><?php echo esc_html( $data['fields']['lname'] ); ?></span><input type="text" name="lname" autocomplete="family-name" required></label>
						<label class="vx-field"><span><?php echo esc_html( $data['fields']['email'] ); ?></span><input type="email" name="email" autocomplete="email" required></label>
						<label class="vx-field"><span><?php echo esc_html( $data['fields']['phone'] ); ?></span><input type="tel" name="phone" autocomplete="tel" required></label>
						<label class="vx-field vx-field--wide" data-engrave hidden><span><?php echo esc_html( $data['fields']['engrave_text'] ); ?></span><input type="text" name="engrave_text" maxlength="30"></label>
						<label class="vx-field vx-field--wide"><span><?php echo esc_html( $data['fields']['notes'] ); ?></span><textarea name="notes" rows="3"></textarea></label>
					</div>
				</fieldset>

				<div class="vx-builder__nav">
					<button type="button" class="vx-btn vx-btn--outline" data-back hidden><?php echo esc_html( $labels['back'] ); ?></button>
					<button type="button" class="vx-btn vx-btn--dark" data-next disabled><?php echo esc_html( $labels['next'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></button>
					<button type="submit" class="vx-btn vx-btn--gold" data-pay hidden><?php echo esc_html( $labels['pay'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></button>
					<p class="vx-builder__status" role="alert" data-status></p>
				</div>
			</div>

			<aside class="vx-build-summary" aria-live="polite">
				<p class="vx-eyebrow"><?php echo esc_html( $labels['summary'] ); ?></p>
				<div class="vx-build-summary__bar"><span data-progress></span></div>
				<p class="vx-build-summary__empty" data-empty><?php echo esc_html( $labels['empty'] ); ?></p>
				<dl class="vx-build-summary__rows" data-rows></dl>
				<div class="vx-build-summary__total">
					<span><?php echo esc_html( $labels['total'] ); ?></span>
					<strong data-total>₹0</strong>
				</div>
				<p class="vx-build-summary__note"><?php echo esc_html( $labels['tax_note'] ); ?></p>
			</aside>
		</form>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valance_custom_bat', 'valence_custom_bat_builder' );

/**
 * Checks a submitted build against the data file and prices it on the server.
 *
 * @param array $input Unslashed POST data.
 * @return array|WP_Error [ product, total, spec ] or the reason it was refused.
 */
function valence_custom_bat_quote( $input ) {
	$data    = valence_data( 'shop-custom-bat-builder' );
	$product = wc_get_product( absint( $input['model'] ?? 0 ) );
	if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return new WP_Error( 'model', 'Unknown model' );
	}

	$total = (float) $product->get_price();
	$spec  = array( 'model' => $product->get_name() );

	foreach ( $data['steps'] as $key => $config ) {
		$value  = (string) ( $input[ $key ] ?? '' );
		$chosen = array_filter( $config['options'], fn( $option ) => $option[0] === $value );
		if ( ! $chosen ) {
			return new WP_Error( $key, 'Missing ' . $key );
		}
		$option        = reset( $chosen );
		$total        += (float) $option[3];
		$spec[ $key ]  = $option[1];
	}

	foreach ( $data['measurements'] as $key => $measure ) {
		$value = sanitize_text_field( $input[ $key ] ?? '' );
		if ( ! in_array( $value, $measure[1], true ) ) {
			return new WP_Error( $key, 'Missing ' . $key );
		}
		$spec[ $key ] = $value;
	}

	foreach ( array( 'fname', 'lname', 'phone', 'engrave_text' ) as $key ) {
		$spec[ $key ] = sanitize_text_field( $input[ $key ] ?? '' );
	}
	$spec['email'] = sanitize_email( $input['email'] ?? '' );
	$spec['notes'] = sanitize_textarea_field( $input['notes'] ?? '' );

	if ( ! $spec['fname'] || ! $spec['lname'] || ! $spec['phone'] || ! is_email( $spec['email'] ) ) {
		return new WP_Error( 'details', 'Missing contact details' );
	}
	if ( 'name-engraving' === ( $input['engraving'] ?? '' ) && ! $spec['engrave_text'] ) {
		return new WP_Error( 'engrave_text', 'Missing engraving name' );
	}

	return array( $product, $total, $spec );
}

/**
 * wc-ajax: price the build, put it in the cart and return the checkout address.
 */
function valence_custom_bat_to_cart() {
	check_ajax_referer( 'valence_custom_bat', 'nonce' );

	$quote = valence_custom_bat_quote( wp_unslash( $_POST ) );
	if ( is_wp_error( $quote ) ) {
		wp_send_json_error( array( 'field' => $quote->get_error_code() ), 400 );
	}
	list( $product, $total, $spec ) = $quote;

	// One custom build at a time: replace any earlier one
	foreach ( WC()->cart->get_cart() as $key => $item ) {
		if ( isset( $item['vcb_spec'] ) ) {
			WC()->cart->remove_cart_item( $key );
		}
	}

	$added = WC()->cart->add_to_cart( $product->get_id(), 1, 0, array(), array( 'vcb_price' => $total, 'vcb_spec' => $spec ) );
	if ( ! $added ) {
		error_log( 'valence_custom_bat: add_to_cart failed for product ' . $product->get_id() ); // phpcs:ignore
		wp_send_json_error( array( 'field' => 'cart' ), 500 );
	}
	wp_send_json_success( array( 'url' => wc_get_checkout_url() ) );
}
// WooCommerce's front-end endpoint (?wc-ajax=valence_custom_bat): lighter than admin-ajax.php
add_action( 'wc_ajax_valence_custom_bat', 'valence_custom_bat_to_cart' );

/**
 * Spec rows shown in the cart, at checkout and saved on the order: [ spec key => label ].
 */
const VALENCE_CUSTOM_BAT_SPEC = array(
	'model'        => 'Model',
	'handle'       => 'Handle Type',
	'profile'      => 'Profile',
	'toe'          => 'Toe',
	'spine'        => 'Spine',
	'knocking'     => 'Knocking',
	'scuff'        => 'Scuff Sheet',
	'grip'         => 'Extra Grip',
	'engraving'    => 'Engraving',
	'engrave_text' => 'Engraved Name',
	'weight'       => 'Weight',
	'size'         => 'Bat Size',
	'handle_size'  => 'Handle Size',
);

// The cart line costs the server-worked total
add_action(
	'woocommerce_before_calculate_totals',
	function ( $cart ) {
		foreach ( $cart->get_cart() as $item ) {
			if ( isset( $item['vcb_price'] ) ) {
				$item['data']->set_price( (float) $item['vcb_price'] );
			}
		}
	}
);

// Show the spec under the bat in the cart and at checkout
add_filter(
	'woocommerce_get_item_data',
	function ( $rows, $item ) {
		foreach ( VALENCE_CUSTOM_BAT_SPEC as $key => $label ) {
			if ( ! empty( $item['vcb_spec'][ $key ] ) && 'model' !== $key ) {
				$rows[] = array( 'key' => $label, 'value' => $item['vcb_spec'][ $key ] );
			}
		}
		return $rows;
	},
	10,
	2
);

// Save the spec and contact details on the order
add_action(
	'woocommerce_checkout_create_order_line_item',
	function ( $item, $cart_key, $values ) {
		if ( ! isset( $values['vcb_spec'] ) ) {
			return;
		}
		$labels = VALENCE_CUSTOM_BAT_SPEC + array(
			'fname' => 'First Name',
			'lname' => 'Last Name',
			'email' => 'Email',
			'phone' => 'Phone',
			'notes' => 'Notes',
		);
		foreach ( $labels as $key => $label ) {
			if ( ! empty( $values['vcb_spec'][ $key ] ) ) {
				$item->add_meta_data( $label, $values['vcb_spec'][ $key ], true );
			}
		}
		$item->add_meta_data( 'Build Price', valence_inr( $values['vcb_price'] ), true );
	},
	10,
	3
);
