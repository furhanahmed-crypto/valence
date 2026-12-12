<?php
/**
 * Component: Ball badge
 * Styles:    assets/css/ball-badge.css
 *
 * The round black emblem first used for the hero's "From" price: a line of gold text circling the
 * edge (turning slowly) around a small label and a big value in the middle. Used on the hero,
 * The Craft image and the product page's main photo.
 *
 *   echo valence_ball_badge( array(
 *       'ring'  => 'SOAR · ALPHA · SPECTRE · ',   // circles the edge; end with a separator
 *       'label' => 'The range',                    // small gold caps
 *       'value' => '6 bats',                       // large; may hold price HTML
 *       'href'  => '',                             // makes it a link
 *       'aria'  => 'Accessible name',
 *       'tag'   => 'div',                          // 'span' inside a <button>
 *       'class' => 'vx-craft__ball',               // placement class
 *       'reveal_delay' => 700,                     // optional: card reveal on scroll, delay in ms
 *   ) );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param array $args See above.
 * @return string
 */
function valence_ball_badge( $args ) {
	$args = wp_parse_args(
		$args,
		array( 'ring' => '', 'label' => '', 'value' => '', 'href' => '', 'aria' => '', 'tag' => 'div', 'class' => '', 'reveal_delay' => null )
	);
	$tag  = $args['href'] ? 'a' : ( 'span' === $args['tag'] ? 'span' : 'div' );
	$path = wp_unique_id( 'vx-ball-ring-' );
	$name = $args['aria'] ? $args['aria'] : trim( $args['label'] . ' ' . wp_strip_all_tags( $args['value'] ) );

	ob_start();
	?>
	<<?php echo tag_escape( $tag ); ?> class="vx-ball <?php echo esc_attr( $args['class'] ); ?>"
		<?php if ( $args['href'] ) : ?>href="<?php echo esc_url( $args['href'] ); ?>"<?php else : ?>role="img"<?php endif; ?>
		aria-label="<?php echo esc_attr( $name ); ?>"
		<?php if ( null !== $args['reveal_delay'] ) : ?>data-reveal="card" style="--reveal-delay: <?php echo (int) $args['reveal_delay']; ?>ms"<?php endif; ?>>
		<svg class="vx-ball__ring" viewBox="0 0 200 200" aria-hidden="true">
			<path id="<?php echo esc_attr( $path ); ?>" d="M100 100m-82 0a82 82 0 1 1 164 0a82 82 0 1 1-164 0" fill="none"/>
			<text><textPath href="#<?php echo esc_attr( $path ); ?>" textLength="512" lengthAdjust="spacing"><?php echo esc_html( strtoupper( $args['ring'] ) ); ?></textPath></text>
		</svg>
		<span class="vx-ball__core" aria-hidden="true">
			<span class="vx-ball__label"><?php echo esc_html( $args['label'] ); ?></span>
			<span class="vx-ball__value"><?php echo wp_kses_post( $args['value'] ); ?></span>
		</span>
	</<?php echo tag_escape( $tag ); ?>>
	<?php
	return ob_get_clean();
}
