<?php
/**
 * Section:   HOME – Reels
 * Shortcode: [valence_home_reels]
 * Used on:   Home (#95), below The Craft
 * Content:   data/home-reels.php   Styles: assets/css/home-reels.css   Script: assets/js/home-reels.js
 *
 * Five short workshop videos from Instagram, muted and looping, playing only while on screen.
 * Each card opens the reel on Instagram.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function valence_home_reels_shortcode() {
	$data  = valence_data( 'home-reels' );
	$brand = valence_data( 'brand' );

	// Keep only reels whose video file is present
	$reels = array_filter(
		$data['reels'],
		function ( $reel ) use ( $data ) {
			return file_exists( VALENCE_SECTIONS_DIR . 'assets/' . $data['video_dir'] . '/' . $reel['id'] . '.mp4' );
		}
	);
	if ( ! $reels ) {
		return '';
	}

	$instagram = $brand['social']['Instagram'];

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--dark vx-reels" data-vx-reels>
		<?php echo valence_floats( 'home-reels' ); // phpcs:ignore ?>
		<div class="vx-container">

			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['heading'] ); ?></h2>
					<p class="vx-lead" data-reveal="blur"><?php echo esc_html( $data['lead'] ); ?></p>
				</div>
				<a href="<?php echo esc_url( $instagram ); ?>" class="vx-btn vx-btn--ghost-light" target="_blank" rel="noopener noreferrer" data-reveal="blur"><?php echo esc_html( $data['follow_label'] ); ?></a>
			</div>

			<div class="vx-reels__row" data-reveal-stagger>
				<?php foreach ( $reels as $reel ) : ?>
					<?php $base = $data['video_dir'] . '/' . $reel['id']; ?>
					<a class="vx-reels__card" data-reveal="card" target="_blank" rel="noopener noreferrer"
						href="<?php echo esc_url( 'https://www.instagram.com/reel/' . $reel['id'] . '/' ); ?>"
						aria-label="<?php echo esc_attr( $reel['title'] . ' (opens on Instagram)' ); ?>">
						<video muted loop playsinline preload="none"
							poster="<?php echo esc_url( valence_asset_url( $base . '.jpg' ) ); ?>"
							src="<?php echo esc_url( valence_asset_url( $base . '.mp4' ) ); ?>"></video>
						<span class="vx-reels__caption"><?php echo esc_html( $reel['title'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_home_reels', 'valence_home_reels_shortcode' );
