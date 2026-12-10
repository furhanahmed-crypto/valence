<?php
/**
 * Section:   HOME – Happy Customers
 * Shortcode: [happy_customers]  (attribute: title)
 * Used on:   Home (#95)
 * Content:   data/home-happy-customers.php   Styles: assets/css/home-happy-customers.css
 * From:      WPCode snippet #332 "happy customers shortcode" (redesigned Dec 2026)
 *
 * A slow, endless strip of customer photos. Pauses on hover; stands still
 * for visitors who turn off motion.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function happy_customers_carousel_shortcode( $atts ) {
	$data = valence_data( 'home-happy-customers' );
	$atts = shortcode_atts( array( 'title' => $data['title'] ), $atts );

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--dark vx-customers">
		<?php echo valence_floats( 'home-happy-customers' ); // phpcs:ignore ?>
		<div class="vx-container">
			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $atts['title'] ); ?></h2>
				</div>
				<p class="vx-lead vx-customers__note" data-reveal="blur"><?php echo esc_html( $data['note'] ); ?></p>
			</div>
		</div>

		<div class="vx-customers__strip" data-reveal="fade" aria-label="<?php echo esc_attr( $data['strip_label'] ); ?>">
			<div class="vx-customers__track">
				<?php
				// Printed twice so the strip loops without a gap; the copy is hidden from screen readers.
				foreach ( array( false, true ) as $is_copy ) :
					foreach ( $data['photos'] as $index => $photo ) :
						?>
						<figure class="vx-customers__photo" <?php echo $is_copy ? 'aria-hidden="true"' : ''; ?>>
							<img src="<?php echo esc_url( $photo ); ?>" width="960" height="1280" loading="lazy"
								alt="<?php echo $is_copy ? '' : esc_attr( sprintf( $data['photo_alt'], $index + 1 ) ); ?>">
						</figure>
						<?php
					endforeach;
				endforeach;
				?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'happy_customers', 'happy_customers_carousel_shortcode' );
