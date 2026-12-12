<?php
/**
 * Component: Article page
 * Styles:    assets/css/article.css
 *
 * A text page: the page banner (its <h1>), one readable column of HTML, and an optional
 * closing band with two links. Used by the guide, legal, SEO landing and Our Story pages;
 * the blog uses the same .vx-prose column.
 *
 *   echo valence_article( array(
 *       'banner' => array( 'eyebrow' => …, 'title' => …, 'lead' => … ),
 *       'body'   => '<p>…</p><h2>…</h2>…',              // trusted HTML from a data file
 *       'cta'    => array( 'eyebrow' => …, 'heading' => …,  // optional
 *                          'primary' => array( label, url ), 'secondary' => array( label, url ) ),
 *   ) );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Closing band: centred line and two links on surface-2, right above the footer.
 *
 * @param array $cta eyebrow, heading, primary [ label, url ], secondary [ label, url ].
 * @return string
 */
function valence_closing( $cta ) {
	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--dark vx-section--dark-2 vx-stadium vx-stadium--floodlights vx-closing">
		<?php echo valence_floats( 'closing' ); // phpcs:ignore ?>
		<div class="vx-container vx-closing__inner" data-reveal-stagger>
			<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $cta['eyebrow'] ); ?></p>
			<h2 class="vx-closing__title" data-reveal-text><?php echo esc_html( $cta['heading'] ); ?></h2>
			<div class="vx-closing__actions" data-reveal>
				<a href="<?php echo esc_url( $cta['primary'][1] ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $cta['primary'][0] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></a>
				<?php if ( ! empty( $cta['secondary'] ) ) : ?>
					<a href="<?php echo esc_url( $cta['secondary'][1] ); ?>" class="vx-btn vx-btn--ghost-light"><?php echo esc_html( $cta['secondary'][0] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * Markup for an article page.
 *
 * @param array $page banner, body and optional cta.
 * @return string
 */
function valence_article( $page ) {
	$html  = valence_page_banner( $page['banner'] );
	$html .= '<section class="vx vx-bleed vx-section vx-article"><div class="vx-container">'
		. '<article class="vx-prose" data-reveal="blur">' . wp_kses_post( $page['body'] ) . '</article>'
		. '</div></section>';
	if ( ! empty( $page['cta'] ) ) {
		$html .= valence_closing( $page['cta'] );
	}
	return $html;
}
