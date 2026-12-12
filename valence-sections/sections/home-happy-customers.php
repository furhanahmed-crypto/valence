<?php
/**
 * Section:   HOME – Happy Customers
 * Shortcode: [happy_customers]  (attribute: title)
 * Used on:   Home (#95)
 * Content:   data/home-happy-customers.php   Styles: assets/css/home-happy-customers.css
 * From:      WPCode snippet #332 "happy customers shortcode" (redesigned Dec 2026)
 *
 * Customer photos on a wheel arc that never stops: when it first comes into view it spins very fast,
 * then slows over 3 s to a steady marquee pace (1.5x the home marquee) and keeps turning. No controls;
 * it pauses while hovered. Images load eagerly so none pop in mid-spin.
 * Script: assets/js/home-happy-customers.js
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function happy_customers_carousel_shortcode( $atts ) {
	$data = valence_data( 'home-happy-customers' );
	$atts = shortcode_atts( array( 'title' => $data['title'] ), $atts );

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-stadium vx-stadium--floodlights vx-customers">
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

		<div class="vx-stack" data-vx-stack role="group" aria-label="<?php echo esc_attr( $data['strip_label'] ); ?>">
			<?php
			$count = count( $data['photos'] );
			foreach ( $data['photos'] as $index => $photo ) :
				// Starting place on the arc (photo 01 in front), so the wheel is laid out before the script runs
				$slot = $index > $count / 2 ? $index - $count : $index;
				?>
				<figure class="vx-stack__card<?php echo abs( $slot ) > 4.5 ? ' is-away' : ''; ?>" style="<?php echo esc_attr( '--s:' . $slot . ';--d:' . abs( $slot ) . ';z-index:' . ( 1000 + $slot * 100 ) ); ?>">
					<img src="<?php echo esc_url( $photo ); ?>" width="960" height="1280" loading="eager"
						alt="<?php echo esc_attr( sprintf( $data['photo_alt'], $index + 1 ) ); ?>">
				</figure>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'happy_customers', 'happy_customers_carousel_shortcode' );
