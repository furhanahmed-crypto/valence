<?php
/**
 * Section:   HOME – Marquee
 * Shortcode: [valence_home_marquee]
 * Used on:   Home (#95), right above the reels ("Inside the workshop")
 * Content:   data/home-marquee.php   Styles: assets/css/home-marquee.css
 * From:      ported from the eatrrite Marquee (Dec 2026)
 *
 * A gold band of phrases sliding right to left. The track holds two copies and slides by half,
 * so it loops without a jump; it pauses on hover and stands still for reduced motion.
 * Screen readers get the phrases once, as a list.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [valence_home_marquee]
 *
 * @return string
 */
function valence_home_marquee() {
	$data = valence_data( 'home-marquee' );
	if ( empty( $data['items'] ) ) {
		return '';
	}
	ob_start();
	?>
	<section class="vx vx-bleed vx-marquee" aria-label="<?php echo esc_attr( $data['label'] ); ?>">
		<div class="vx-marquee__track">
			<?php foreach ( array( false, true ) as $is_copy ) : ?>
				<ul class="vx-marquee__group"<?php echo $is_copy ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $data['items'] as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_home_marquee', 'valence_home_marquee' );
