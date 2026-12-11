<?php
/**
 * Section:   CONTACT – Contact Us page and the booking popup
 * Shortcode: [valance_contact_form]   Contact Us (#477)
 * Also:      the booking popup, printed once on every page (wp_footer). Buttons open it with
 *            window.valanceOpenBookingModal( 'Service name' ); ?service=<key> opens it on load.
 * Content:   data/contact.php   Styles: assets/css/contact.css   Script: assets/js/contact.js
 * From:      WPCode snippet "Contact Form" (redesigned Dec 2026)
 *
 * One form markup serves the page and the popup. It posts to ?wc-ajax=valence_contact, which
 * emails the enquiry to the brand email and sends the visitor a short confirmation.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The enquiry form.
 *
 * @param string $title Heading, also sent as the enquiry subject.
 * @return string
 */
function valence_contact_form( $title ) {
	$form = valence_data( 'contact' )['form'];
	ob_start();
	?>
	<form class="vx-contact-form" data-contact-form novalidate
		data-url="<?php echo esc_url( WC_AJAX::get_endpoint( 'valence_contact' ) ); ?>"
		data-labels="<?php echo esc_attr( wp_json_encode( array_intersect_key( $form, array_flip( array( 'sending', 'required', 'failed', 'sent' ) ) ) ) ); ?>">
		<h2 class="vx-contact-form__title" data-contact-title><?php echo esc_html( $title ); ?></h2>
		<input type="hidden" name="subject" value="<?php echo esc_attr( $title ); ?>">
		<?php wp_nonce_field( 'valence_contact', 'nonce', false ); ?>
		<label class="vx-contact-form__trap" aria-hidden="true">Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
		<label class="vx-field"><span><?php echo esc_html( $form['name'] ); ?></span><input type="text" name="name" autocomplete="name" required></label>
		<label class="vx-field"><span><?php echo esc_html( $form['email'] ); ?></span><input type="email" name="email" autocomplete="email" required></label>
		<label class="vx-field vx-field--wide"><span><?php echo esc_html( $form['phone'] ); ?></span><input type="tel" name="phone" autocomplete="tel"></label>
		<label class="vx-field vx-field--wide"><span><?php echo esc_html( $form['message'] ); ?></span><textarea name="message" rows="4"></textarea></label>
		<div class="vx-contact-form__foot">
			<button type="submit" class="vx-btn vx-btn--gold"><?php echo esc_html( $form['submit'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></button>
			<p class="vx-contact-form__status" role="status" data-contact-status></p>
		</div>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * [valance_contact_form]: banner, then contact details beside the form.
 *
 * @return string
 */
function valence_contact_page() {
	$data  = valence_data( 'contact' );
	$info  = $data['info'];
	$brand = valence_data( 'brand' );
	ob_start();
	echo valence_page_banner( $data['banner'] ); // phpcs:ignore
	?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-contact">
		<?php echo valence_floats( 'contact' ); // phpcs:ignore ?>
		<div class="vx-container vx-contact__inner">
			<div class="vx-contact__info" data-reveal-stagger>
				<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $info['eyebrow'] ); ?></p>
				<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $info['heading'] ); ?></h2>
				<p class="vx-contact__text" data-reveal="blur"><?php echo esc_html( $info['text'] ); ?></p>
				<dl class="vx-contact__details" data-reveal>
					<div><dt><?php echo esc_html( $info['address'] ); ?></dt><dd><?php echo esc_html( implode( ', ', $brand['address'] ) ); ?><br><a href="<?php echo esc_url( $brand['maps_url'] ); ?>" class="vx-link" target="_blank" rel="noopener"><?php echo esc_html( $info['map'] ); ?></a></dd></div>
					<div><dt><?php echo esc_html( $info['phone'] ); ?></dt><dd><a href="<?php echo esc_url( $brand['phone']['link'] ); ?>"><?php echo esc_html( $brand['phone']['display'] ); ?></a> · <a href="<?php echo esc_url( $brand['whatsapp'] ); ?>" target="_blank" rel="noopener">WhatsApp</a></dd></div>
					<div><dt><?php echo esc_html( $info['email'] ); ?></dt><dd><a href="<?php echo esc_url( 'mailto:' . $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a></dd></div>
					<div><dt><?php echo esc_html( $info['instagram'] ); ?></dt><dd><a href="<?php echo esc_url( $brand['social']['Instagram'] ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( basename( untrailingslashit( $brand['social']['Instagram'] ) ) ); ?></a></dd></div>
				</dl>
			</div>
			<div class="vx-contact__card" data-reveal="card">
				<?php echo valence_contact_form( $data['form']['title'] ); // phpcs:ignore ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valance_contact_form', 'valence_contact_page' );

/**
 * The booking popup: a native <dialog> holding the same form. Printed once per page.
 */
function valence_booking_popup() {
	$data    = valence_data( 'contact' );
	$service = sanitize_key( wp_unslash( $_GET['service'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$title   = isset( $data['services'][ $service ] ) ? 'Book ' . $data['services'][ $service ] : $data['popup']['title'];
	?>
	<dialog class="vx vx-booking" id="vcf-booking-modal" data-booking data-default-title="<?php echo esc_attr( $data['popup']['title'] ); ?>"<?php echo isset( $data['services'][ $service ] ) ? ' data-open-on-load' : ''; ?>>
		<button type="button" class="vx-btn vx-btn--outline vx-btn--icon vx-booking__close" data-booking-close aria-label="<?php echo esc_attr( $data['popup']['close'] ); ?>"><?php echo valence_icon( 'close' ); // phpcs:ignore ?></button>
		<?php echo valence_contact_form( $title ); // phpcs:ignore ?>
	</dialog>
	<?php
}
add_action( 'wp_footer', 'valence_booking_popup' );

/**
 * wc-ajax: email the enquiry to the brand email and confirm to the visitor.
 */
function valence_contact_submit() {
	check_ajax_referer( 'valence_contact', 'nonce' );
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success(); // Bot filled the hidden field: pretend it worked
	}

	$data    = valence_data( 'contact' );
	$brand   = valence_data( 'brand' );
	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );

	if ( ! $name || ! is_email( $email ) ) {
		wp_send_json_error( null, 400 );
	}

	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$from = 'From: ' . $brand['name'] . ' <info@' . $host . '>';
	$sent = wp_mail(
		$brand['email'],
		sprintf( $data['mail']['admin_subject'], $subject ),
		"Name: {$name}\nEmail: {$email}\nPhone: " . ( $phone ? $phone : '-' ) . "\nAbout: {$subject}\n\n{$message}",
		array( $from, "Reply-To: {$name} <{$email}>" )
	);
	if ( ! $sent ) {
		error_log( 'valence_contact: wp_mail to the brand email failed' ); // phpcs:ignore
		wp_send_json_error( null, 500 );
	}

	$first = strtok( $name, ' ' );
	wp_mail(
		$email,
		sprintf( $data['mail']['reply_subject'], $first ),
		sprintf( $data['mail']['reply_body'], $first, $subject, $brand['phone']['display'] ),
		array( $from, 'Reply-To: ' . $brand['name'] . ' <' . $brand['email'] . '>' )
	);
	wp_send_json_success();
}
add_action( 'wc_ajax_valence_contact', 'valence_contact_submit' );
