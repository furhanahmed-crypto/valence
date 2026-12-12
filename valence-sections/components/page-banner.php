<?php
/**
 * Component: Page banner
 * Styles:    assets/css/page-banner.css
 *
 * The dark band that opens every inner page (first used on About Us): eyebrow,
 * the page's only <h1>, a one-line lead and an optional stats row, with reveal
 * animations built in. Call it at the top of a page's section:
 *
 *   echo valence_page_banner( $data['banner'] );
 *
 * where the data file holds:
 *   'banner' => array(
 *       'eyebrow' => 'About us',
 *       'title'   => 'About Valence Asta Sports',
 *       'lead'    => 'Forged for performance on the 22 yards.',
 *       'stats'   => array( array( '8+ yrs', 'Making cricket bats' ), ... ), // optional
 *   ),
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Markup for a page banner.
 *
 * @param array $banner eyebrow, title, lead and optional stats ([ value, label ] rows).
 * @return string
 */
function valence_page_banner( $banner ) {
	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--dark vx-stadium vx-stadium--floodlights vx-page-banner">
		<div class="vx-container" data-reveal-stagger>
			<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $banner['eyebrow'] ); ?></p>
			<h1 class="vx-h1" data-reveal-text><?php echo esc_html( $banner['title'] ); ?></h1>
			<?php if ( ! empty( $banner['lead'] ) ) : ?>
				<p class="vx-lead vx-page-banner__lead" data-reveal="blur"><?php echo esc_html( $banner['lead'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $banner['stats'] ) ) : ?>
				<dl class="vx-stats" data-reveal>
					<?php foreach ( $banner['stats'] as $stat ) : ?>
						<div><dt><?php echo esc_html( $stat[0] ); ?></dt><dd><?php echo esc_html( $stat[1] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
