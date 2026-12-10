<?php
/**
 * Section:   GLOBAL – Footer
 * Shortcode: [valence_footer]
 * Used on:   Elementor Footer template #266 (every page)
 * Content:   data/global-footer.php + data/brand.php   Styles: assets/css/global-footer.css
 * From:      WPCode snippet #279 "Footer shortcode" (redesigned Dec 2026)
 *
 * Call-to-action band, link columns, workshop address and the legal bar.
 * Also prints the contact form ([valance_contact_form]) once per page, as before.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VALENCE_SOCIAL_ICONS = array(
	'Instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
	'Facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
);

function valence_custom_footer_shortcode() {
	$data  = valence_data( 'global-footer' );
	$brand = valence_data( 'brand' );

	ob_start();
	?>
	<footer class="vx vx-bleed vxf">
		<div class="vx-container">

			<div class="vxf-cta" data-reveal-stagger>
				<div>
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['cta_eyebrow'] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['cta_heading'] ); ?></h2>
				</div>
				<div class="vxf-cta__actions" data-reveal>
					<a href="<?php echo esc_url( $data['cta_action'][1] ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['cta_action'][0] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_attr( $brand['phone']['link'] ); ?>" class="vx-btn vx-btn--ghost-light">Call <?php echo esc_html( $brand['phone']['display'] ); ?></a>
				</div>
			</div>

			<div class="vxf-grid" data-reveal-stagger>
				<div class="vxf-brand" data-reveal>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="vxf-logo" aria-label="<?php echo esc_attr( $brand['name'] . ', home' ); ?>">
						<img src="<?php echo esc_url( valence_asset_url( $brand['logo']['src'] ) ); ?>" alt="<?php echo esc_attr( $brand['name'] ); ?>" width="<?php echo esc_attr( $brand['logo']['width'] ); ?>" height="<?php echo esc_attr( $brand['logo']['height'] ); ?>" loading="lazy">
					</a>
					<p><?php echo esc_html( $brand['description'] ); ?></p>
					<div class="vxf-social">
						<?php foreach ( $brand['social'] as $network => $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $network ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><?php echo VALENCE_SOCIAL_ICONS[ $network ] ?? ''; // phpcs:ignore ?></svg>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<?php foreach ( $data['columns'] as $title => $links ) : ?>
					<div class="vxf-col" data-reveal>
						<h3 class="vxf-title"><?php echo esc_html( $title ); ?></h3>
						<ul>
							<?php foreach ( $links as $link ) : ?>
								<li><a href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>

				<div class="vxf-col" data-reveal>
					<h3 class="vxf-title"><?php echo esc_html( $data['visit_heading'] ); ?></h3>
					<address>
						<?php echo esc_html( $brand['legal_name'] ); ?><br>
						<?php echo implode( '<br>', array_map( 'esc_html', $brand['address'] ) ); // phpcs:ignore ?>
					</address>
					<ul class="vxf-contact">
						<li><a href="<?php echo esc_url( $brand['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $data['directions_text'] ); ?></a></li>
						<li><a href="<?php echo esc_attr( $brand['phone']['link'] ); ?>"><?php echo esc_html( $brand['phone']['display'] ); ?></a></li>
						<li><a href="<?php echo esc_attr( 'mailto:' . $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a></li>
					</ul>
				</div>
			</div>

			<div class="vxf-bottom" data-reveal="fade">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . $brand['name'] ); ?>. All rights reserved.</p>
				<nav aria-label="Legal">
					<?php foreach ( $data['legal_links'] as $link ) : ?>
						<a href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a>
					<?php endforeach; ?>
				</nav>
			</div>

		</div>
	</footer>
	<?php
	return ob_get_clean();
}
add_shortcode( 'valence_footer', 'valence_custom_footer_shortcode' );

// Print the contact form once on every page (opened from buttons around the site).
add_action(
	'wp_footer',
	function () {
		if ( shortcode_exists( 'valance_contact_form' ) ) {
			echo do_shortcode( '[valance_contact_form]' );
		}
	}
);
