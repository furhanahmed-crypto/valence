<?php
/**
 * Template for a new section. Copy to sections/<name>.php (no leading "_"), where <name> comes
 * from the section's heading, e.g. services-overview. Then create:
 *   data/<name>.php        the content (copy the example at the bottom of this file)
 *   assets/css/<name>.css  the styles (auto-loaded by name)
 *   assets/js/<name>.js    only if it needs JavaScript (auto-loaded by name)
 * Rules: docs/rules.md. Design: docs/design.md.
 *
 * Section:   AREA – Section Name
 * Shortcode: [shortcode_name]   (keep the existing tag if the page already uses one)
 * Used on:   Page name (#ID)
 * Content:   data/<name>.php   Styles: assets/css/<name>.css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function valence_shortcode_name() {
	$data = valence_data( '<name>' );

	ob_start();
	?>
	<?php // Inner pages open with the shared banner: echo valence_page_banner( $data['banner'] ); ?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-name">
		<div class="vx-container">
			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['eyebrow'] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['heading'] ); ?></h2>
					<p class="vx-lead" data-reveal="blur"><?php echo esc_html( $data['lead'] ); ?></p>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'shortcode_name', 'valence_shortcode_name' );

/*
 * Example data/<name>.php:
 *
 * <?php
 * if ( ! defined( 'ABSPATH' ) ) {
 *     exit;
 * }
 * return array(
 *     'eyebrow' => 'Services',
 *     'heading' => 'Section title',
 *     'lead'    => 'One or two sentences.',
 * );
 */
