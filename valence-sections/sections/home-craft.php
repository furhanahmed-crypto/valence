<?php
/**
 * Section:   HOME – The Craft
 * Shortcode: [vas_home_intro]
 * Used on:   Home (#95)
 * Content:   data/home-craft.php   Styles: assets/css/home-craft.css
 * From:      WPCode snippet #596 "Home Intro Section" (redesigned Dec 2026)
 *
 * "How your bat is made": photo, heading and four steps. Uses an <h2>;
 * the hero holds the page's only <h1>.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vas_h1_banner_section_shortcode() {
	$data  = valence_data( 'home-craft' );
	$image = $data['image'];

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-craft">
		<?php echo valence_floats( 'home-craft' ); // phpcs:ignore ?>
		<div class="vx-container vx-craft__inner">

			<figure class="vx-mat vx-craft__media" data-reveal="card">
				<img
					src="<?php echo esc_url( valence_asset_url( $image['src'] ) ); ?>"
					width="<?php echo esc_attr( $image['width'] ); ?>" height="<?php echo esc_attr( $image['height'] ); ?>"
					alt="<?php echo esc_attr( $image['alt'] ); ?>"
					loading="lazy">
				<figcaption><?php echo esc_html( $image['caption'] ); ?></figcaption>
			</figure>

			<div class="vx-craft__copy" data-reveal-stagger>
				<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
				<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['heading'] ); ?></h2>
				<p class="vx-lead vx-craft__lead" data-reveal="blur"><?php echo esc_html( $data['lead'] ); ?></p>

				<ol class="vx-craft__steps">
					<?php foreach ( $data['steps'] as $index => $step ) : ?>
						<li data-reveal>
							<span class="vx-craft__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<div>
								<h3><?php echo esc_html( $step[0] ); ?></h3>
								<p><?php echo esc_html( $step[1] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>

				<div class="vx-craft__actions" data-reveal>
					<a href="<?php echo esc_url( $data['primary_action'][1] ); ?>" class="vx-btn vx-btn--dark"><?php echo esc_html( $data['primary_action'][0] ); ?></a>
					<a href="<?php echo esc_url( $data['secondary_action'][1] ); ?>" class="vx-link"><?php echo esc_html( $data['secondary_action'][0] ); ?></a>
				</div>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'vas_home_intro', 'vas_h1_banner_section_shortcode' );
