<?php
/**
 * Section:   PAGE – Section Name
 * Shortcode: [shortcode_name]
 * Used on:   Page name (#ID)
 * From:      WPCode snippet #ID (deactivated after move)
 *
 * Copy this file, rename it (e.g. home-hero.php), drop the leading "_".
 * Paste the snippet code below. Keep the shortcode name exactly the same.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'shortcode_name', 'valence_shortcode_name' );

function valence_shortcode_name( $atts ) {
	ob_start();
	?>
	<section class="valence-shortcode-name">
		<!-- HTML / CSS / JS here -->
	</section>
	<?php
	return ob_get_clean();
}
