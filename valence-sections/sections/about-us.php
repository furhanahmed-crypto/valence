<?php
/**
 * Section:   ABOUT – About Us (whole page)
 * Shortcode: [premium_bat_about]
 * Used on:   About Us (#357)
 * Content:   data/about-us.php   Styles: assets/css/about-us.css
 * From:      WPCode snippet #356 "About Us Shortcode" (redesigned Dec 2026)
 *
 * Four bands in one shortcode, so the page needs no Elementor changes:
 * page banner (components/page-banner.php, the page's only <h1>), story, journey steps and philosophy.
 * The philosophy band is also its own shortcode, [valence_philosophy], used on the homepage.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function premium_bat_about_us_shortcode() {
	$data       = valence_data( 'about-us' );
	$story      = $data['story'];
	$journey    = $data['journey'];
	$image      = $story['image'];

	ob_start();
	?>
	<?php echo valence_page_banner( $data['banner'] ); // phpcs:ignore ?>

	<section class="vx vx-bleed vx-section vx-section--paper vx-about-story">
		<?php echo valence_floats( 'about-story' ); // phpcs:ignore ?>
		<div class="vx-container vx-about-story__inner">
			<div data-reveal-stagger>
				<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $story['eyebrow'] ); ?></p>
				<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $story['heading'] ); ?></h2>
				<?php foreach ( $story['paragraphs'] as $paragraph ) : ?>
					<p class="vx-about-story__text" data-reveal="blur"><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
			</div>
			<figure class="vx-mat vx-about-story__media" data-reveal="card">
				<img
					src="<?php echo esc_url( $image['src'] ); ?>"
					width="<?php echo esc_attr( $image['width'] ); ?>" height="<?php echo esc_attr( $image['height'] ); ?>"
					alt="<?php echo esc_attr( $image['alt'] ); ?>"
					loading="lazy">
				<figcaption><?php echo esc_html( $image['caption'] ); ?></figcaption>
			</figure>
		</div>
	</section>

	<section class="vx vx-bleed vx-section vx-about-journey">
		<?php echo valence_floats( 'about-journey' ); // phpcs:ignore ?>
		<div class="vx-container">
			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $journey['eyebrow'] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $journey['heading'] ); ?></h2>
				</div>
			</div>
			<ol class="vx-about-journey__steps" data-reveal-stagger>
				<?php foreach ( $journey['steps'] as $index => $step ) : ?>
					<li data-reveal="card">
						<span class="vx-about-journey__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
						<h3><?php echo esc_html( $step[0] ); ?></h3>
						<p><?php echo esc_html( $step[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<?php echo valence_philosophy(); // phpcs:ignore ?>
	<?php
	return ob_get_clean();
}
add_shortcode( 'premium_bat_about', 'premium_bat_about_us_shortcode' );

/**
 * [valence_philosophy]: the "Our philosophy" closing band. Ends About Us and the homepage,
 * right above the footer's "Made for you" band. Content: data/about-us.php ('philosophy').
 *
 * @return string
 */
function valence_philosophy() {
	$philosophy = valence_data( 'about-us' )['philosophy'];
	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--dark vx-section--dark-2 vx-stadium vx-stadium--floodlights vx-closing">
		<?php echo valence_floats( 'about-philosophy' ); // phpcs:ignore ?>
		<div class="vx-container vx-closing__inner" data-reveal-stagger>
			<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $philosophy['eyebrow'] ); ?></p>
			<blockquote class="vx-closing__title" data-reveal-text="words"><?php echo esc_html( $philosophy['quote'] ); ?></blockquote>
			<div class="vx-closing__actions" data-reveal>
				<a href="<?php echo esc_url( $philosophy['primary_action'][1] ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $philosophy['primary_action'][0] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></a>
				<a href="<?php echo esc_url( $philosophy['secondary_action'][1] ); ?>" class="vx-btn vx-btn--ghost-light"><?php echo esc_html( $philosophy['secondary_action'][0] ); ?></a>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_philosophy', 'valence_philosophy' );
