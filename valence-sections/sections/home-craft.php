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

/**
 * The sky behind the cut-out bats, ported from the essentia hero: two layers of tiny painted
 * stars drifting very slowly, a few dozen tiny stars twinkling (opacity only), and a handful of
 * brighter glints with a hairline cross, placed in the margins so they never sit behind the bats.
 * Everything is seeded, so the markup is identical on every load.
 *
 * @return string
 */
function valence_craft_stars() {
	$rand = static function ( $min, $max ) {
		return $min + ( mt_rand() / mt_getrandmax() ) * ( $max - $min );
	};
	mt_srand( 11 );

	// Painted fields: [ tile w, tile h, stars, radius min/max, alpha min/max ]
	$fields = array(
		'far'  => array( 233, 211, 22, 0.6, 1.0, 35, 65 ),
		'near' => array( 317, 289, 9, 0.9, 1.5, 55, 90 ),
	);
	$html = '<span class="vx-craft__sky" aria-hidden="true">';
	foreach ( $fields as $depth => $f ) {
		$dots = array();
		for ( $i = 0; $i < $f[2]; $i++ ) {
			$dots[] = sprintf(
				'radial-gradient(%1$.1fpx %1$.1fpx at %2$.1f%% %3$.1f%%, color-mix(in srgb, var(--vx-gold) %4$d%%, transparent), transparent)',
				$rand( $f[3], $f[4] ),
				$rand( 0, 100 ),
				$rand( 0, 100 ),
				(int) $rand( $f[5], $f[6] )
			);
		}
		$html .= sprintf(
			'<span class="vx-craft__field vx-craft__field--%s" style="%s"></span>',
			esc_attr( $depth ),
			esc_attr( 'background-image:' . implode( ',', $dots ) . ';background-size:' . $f[0] . 'px ' . $f[1] . 'px' )
		);
	}

	// Twinkling stars: tiny, opacity only, never in sync
	for ( $i = 0; $i < 24; $i++ ) {
		$html .= sprintf(
			'<i class="vx-craft__twinkle" style="%s"></i>',
			esc_attr(
				sprintf(
					'--x:%.1f%%;--y:%.1f%%;--s:%.1fpx;--t:%.1fs;--d:-%.1fs;--low:%.2f',
					$rand( 2, 98 ),
					$rand( 2, 96 ),
					$rand( 1.6, 2.8 ),
					$rand( 4.5, 11 ),
					$rand( 0, 11 ),
					$rand( 0.12, 0.4 )
				)
			)
		);
	}
	mt_srand();

	// Glints: [ left %, top %, size px, cycle s, delay s ], in the frame's margins
	$glints = array( array( 9, 11, 13, 13, 2 ), array( 31, 6, 9, 15, 5 ), array( 72, 9, 12, 19, 13 ), array( 92, 24, 10, 14, 7 ), array( 7, 56, 10, 17, 9 ), array( 93, 62, 11, 21, 16 ) );
	foreach ( $glints as $g ) {
		$html .= sprintf( '<i class="vx-craft__glint" style="%s"></i>', esc_attr( sprintf( '--x:%d%%;--y:%d%%;--s:%dpx;--t:%ds;--d:-%ds', $g[0], $g[1], $g[2], $g[3], $g[4] ) ) );
	}
	return $html . '</span>';
}

function vas_h1_banner_section_shortcode() {
	$data  = valence_data( 'home-craft' );
	$image = $data['image'];

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--dark vx-stadium vx-stadium--night vx-craft">
		<?php echo valence_floats( 'home-craft' ); // phpcs:ignore ?>
		<div class="vx-container vx-craft__inner">

			<figure class="vx-craft__media" data-reveal="card">
				<div class="vx-craft__frame">
					<div class="vx-craft__stage">
						<?php echo valence_craft_stars(); // phpcs:ignore ?>
						<img
							src="<?php echo esc_url( valence_asset_url( $image['src'] ) ); ?>"
							width="<?php echo esc_attr( $image['width'] ); ?>" height="<?php echo esc_attr( $image['height'] ); ?>"
							alt="<?php echo esc_attr( $image['alt'] ); ?>"
							loading="lazy">
					</div>
					<figcaption>
						<?php
						echo valence_ball_badge( // phpcs:ignore
							array(
								'ring'  => $data['ball']['ring'],
								'label' => $data['ball']['label'],
								'value' => $data['ball']['value'],
								'aria'  => $image['caption'],
								'class' => 'vx-craft__ball',
							)
						);
						?>
					</figcaption>
				</div>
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
					<a href="<?php echo esc_url( $data['primary_action'][1] ); ?>" class="vx-btn vx-btn--gold"><?php echo esc_html( $data['primary_action'][0] ); ?></a>
					<a href="<?php echo esc_url( $data['secondary_action'][1] ); ?>" class="vx-link"><?php echo esc_html( $data['secondary_action'][0] ); ?></a>
				</div>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'vas_home_intro', 'vas_h1_banner_section_shortcode' );
