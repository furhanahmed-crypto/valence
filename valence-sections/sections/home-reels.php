<?php
/**
 * Section:   HOME – Reels
 * Shortcode: [valence_home_reels]
 * Used on:   Home (#95), below The Craft
 * Content:   data/home-reels.php   Styles: assets/css/home-reels.css   Script: assets/js/home-reels.js
 *
 * Five short workshop videos from Instagram, muted and looping, playing only while on screen.
 * Each has a sound button (and a volume slider once sound is on); turning one on mutes the others.
 * The caption opens the reel on Instagram.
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
	$sound     = $data['sound'];

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-stadium vx-stadium--evening vx-reels" data-vx-reels>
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
					<div class="vx-reels__card" data-reveal="card" data-reel>
						<video muted loop playsinline preload="none"
							poster="<?php echo esc_url( valence_asset_url( $base . '.jpg' ) ); ?>"
							src="<?php echo esc_url( valence_asset_url( $base . '.mp4' ) ); ?>"></video>
						<div class="vx-reels__sound">
							<input type="range" class="vx-reels__volume" min="0" max="1" step="0.05" value="0.8" aria-label="<?php echo esc_attr( $sound['volume'] . ': ' . $reel['title'] ); ?>" data-reel-volume hidden>
							<button type="button" class="vx-reels__mute" aria-pressed="false" data-reel-mute
								data-label-on="<?php echo esc_attr( $sound['on'] . ': ' . $reel['title'] ); ?>"
								data-label-off="<?php echo esc_attr( $sound['off'] . ': ' . $reel['title'] ); ?>"
								aria-label="<?php echo esc_attr( $sound['on'] . ': ' . $reel['title'] ); ?>">
								<?php echo valence_icon( 'sound-off', 'vx-reels__icon-off' ); // phpcs:ignore ?>
								<?php echo valence_icon( 'sound-on', 'vx-reels__icon-on' ); // phpcs:ignore ?>
							</button>
						</div>
						<a class="vx-reels__caption" target="_blank" rel="noopener noreferrer"
							href="<?php echo esc_url( 'https://www.instagram.com/reel/' . $reel['id'] . '/' ); ?>"
							aria-label="<?php echo esc_attr( sprintf( $sound['watch'], $reel['title'] ) ); ?>">
							<span><?php echo esc_html( $reel['title'] ); ?></span>
							<?php echo valence_icon( 'external' ); // phpcs:ignore ?>
						</a>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_home_reels', 'valence_home_reels_shortcode' );
