<?php
/**
 * Section:   HOME – Reviews
 * Shortcode: [testimonials_section]
 * Used on:   Home (#95)
 * Content:   data/home-reviews.php   Styles: assets/css/home-reviews.css   Script: assets/js/home-reviews.js
 * From:      WPCode snippet #274 "Testimonials Shortcode" (redesigned Dec 2026)
 *
 * Swipeable review cards (native scroll-snap) with previous/next buttons.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function custom_testimonials_section_shortcode() {
	$data = valence_data( 'home-reviews' );

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-reviews" data-vx-reviews>
		<?php echo valence_floats( 'home-reviews' ); // phpcs:ignore ?>
		<div class="vx-container">

			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['heading'] ); ?></h2>
				</div>
				<div class="vx-reviews__nav" data-reveal="blur">
					<button type="button" class="vx-btn vx-btn--outline vx-btn--icon vx-reviews__btn vx-reviews__btn--prev" data-vx-dir="-1" aria-label="Previous review"><?php echo valence_icon( 'chevron' ); // phpcs:ignore ?></button>
					<button type="button" class="vx-btn vx-btn--outline vx-btn--icon vx-reviews__btn" data-vx-dir="1" aria-label="Next review"><?php echo valence_icon( 'chevron' ); // phpcs:ignore ?></button>
				</div>
			</div>

			<div class="vx-reviews__track" data-reveal="card" tabindex="0" aria-label="<?php echo esc_attr( $data['track_label'] ); ?>">
				<?php foreach ( $data['reviews'] as $review ) : ?>
					<figure class="vx-reviews__card">
						<span class="vx-reviews__mark" aria-hidden="true">&ldquo;</span>
						<blockquote><p><?php echo esc_html( $review['quote'] ); ?></p></blockquote>
						<figcaption>
							<span class="vx-reviews__avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $review['name'], 0, 1 ) ); ?></span>
							<span>
								<strong><?php echo esc_html( $review['name'] ); ?></strong>
								<span class="vx-reviews__bat"><?php echo esc_html( $review['bat'] . ' · ' . $review['grade'] ); ?></span>
							</span>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'testimonials_section', 'custom_testimonials_section_shortcode' );
