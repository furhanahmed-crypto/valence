<?php
/**
 * Section:   SHOP – Shop by Grade
 * Shortcode: [product_list_shortcode]  (attributes: count, title, order)
 * Used on:   Home (#95), English Willow Bats (#164)
 * From:      WPCode snippet #108 "English Willow Cricket Bats Shop by Grade" (redesigned Dec 2026)
 *
 * Product grid sorted by price. The title is an <h2> on the homepage (the hero has the <h1>)
 * and stays the <h1> on the English Willow Bats page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Split "VALENCE VICEROY (Grade 1)" into model "Viceroy" and grade "Grade 1".
 *
 * @param string $name Product name.
 * @return array{model: string, grade: string}
 */
function valence_split_bat_name( $name ) {
	if ( preg_match( '/^(?:valence\s+)?(.+?)\s*\((.+)\)\s*$/i', $name, $parts ) ) {
		return array(
			'model' => ucwords( strtolower( $parts[1] ) ),
			'grade' => $parts[2],
		);
	}
	return array(
		'model' => $name,
		'grade' => '',
	);
}

function valance_product_list_shortcode_fn( $atts ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'count' => 9,
			'title' => 'English Willow Cricket Bats Shop by Grade',
			'order' => 'DESC',
		),
		$atts
	);

	$products = new WP_Query(
		array(
			'post_type'      => 'product',
			'posts_per_page' => intval( $atts['count'] ),
			'post_status'    => 'publish',
			'meta_key'       => '_price',
			'orderby'        => 'meta_value_num',
			'order'          => 'ASC' === strtoupper( $atts['order'] ) ? 'ASC' : 'DESC',
		)
	);

	$heading_tag = is_front_page() ? 'h2' : 'h1';
	$arrow       = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-grades">
		<div class="vx-container">

			<div class="vx-head vx-reveal">
				<div class="vx-head__text">
					<p class="vx-eyebrow">Shop by grade</p>
					<?php if ( ! empty( $atts['title'] ) ) : ?>
						<<?php echo $heading_tag; // phpcs:ignore ?> class="vx-h2"><?php echo esc_html( $atts['title'] ); ?></<?php echo $heading_tag; // phpcs:ignore ?>>
					<?php endif; ?>
					<p class="vx-lead">
						Six English willow bats, from Grade 5 to Player Edition. Not sure which suits you?
						Read our <a href="/beginners-bat-guide/" class="vx-grades__guide">beginner's bat guide</a>.
					</p>
				</div>
				<?php if ( is_front_page() ) : ?>
					<a href="/shop/bats/english-willow/" class="vx-link">All English willow bats</a>
				<?php endif; ?>
			</div>

			<div class="vx-grades__grid">
				<?php
				while ( $products->have_posts() ) :
					$products->the_post();
					$product = wc_get_product( get_the_ID() );
					if ( ! $product || ! $product->is_visible() ) {
						continue;
					}
					$name = valence_split_bat_name( $product->get_name() );
					?>
					<a href="<?php the_permalink(); ?>" class="vx-grades__card vx-reveal">
						<div class="vx-grades__img">
							<?php if ( $name['grade'] ) : ?>
								<span class="vx-grades__chip"><?php echo esc_html( $name['grade'] ); ?></span>
							<?php endif; ?>
							<?php if ( $product->is_on_sale() ) : ?>
								<span class="vx-grades__sale">Sale</span>
							<?php endif; ?>
							<?php echo $product->get_image( 'woocommerce_single', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?>
						</div>
						<div class="vx-grades__info">
							<div>
								<p class="vx-grades__brand">Valence</p>
								<h3 class="vx-grades__model"><?php echo esc_html( $name['model'] ); ?></h3>
							</div>
							<div class="vx-grades__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
						</div>
						<span class="vx-grades__cta">View bat <?php echo $arrow; // phpcs:ignore ?></span>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>

		</div>
	</section>

	<style>
		.vx-grades {
			background: #fff;
		}
		.vx .vx-grades__guide {
			color: var(--vx-text);
			border-bottom: 1px solid var(--vx-gold);
		}
		.vx-grades__grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: clamp(16px, 2.4vw, 28px);
		}
		.vx .vx-grades__card {
			display: flex;
			flex-direction: column;
			border-radius: 18px;
			background: var(--vx-paper);
			border: 1px solid var(--vx-line);
			overflow: hidden;
			color: var(--vx-text);
			transition: transform 0.4s var(--vx-ease), box-shadow 0.4s var(--vx-ease), border-color 0.4s var(--vx-ease);
		}
		.vx .vx-grades__card:hover {
			transform: translateY(-6px);
			border-color: rgba(201, 162, 90, 0.6);
			box-shadow: 0 30px 60px -30px rgba(23, 23, 26, 0.35);
			color: var(--vx-text);
		}
		.vx-grades__img {
			position: relative;
			aspect-ratio: 4 / 4.4;
			background: radial-gradient(70% 70% at 50% 40%, #fff, var(--vx-ivory));
			overflow: hidden;
		}
		.vx-grades__img img {
			width: 100%;
			height: 100%;
			object-fit: contain;
			padding: 8%;
			mix-blend-mode: multiply;
			transition: transform 0.6s var(--vx-ease);
		}
		.vx-grades__card:hover .vx-grades__img img {
			transform: scale(1.05);
		}
		.vx-grades__chip,
		.vx-grades__sale {
			position: absolute;
			top: 16px;
			z-index: 1;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 0.68rem;
			font-weight: 600;
			letter-spacing: 0.14em;
			text-transform: uppercase;
		}
		.vx-grades__chip {
			left: 16px;
			background: var(--vx-ink);
			color: #fff;
		}
		.vx-grades__sale {
			right: 16px;
			background: var(--vx-gold);
			color: var(--vx-ink);
		}
		.vx-grades__info {
			display: flex;
			align-items: flex-end;
			justify-content: space-between;
			gap: 12px;
			padding: 22px 24px 8px;
		}
		.vx-grades__brand {
			margin: 0 0 2px;
			font-size: 0.68rem;
			font-weight: 600;
			letter-spacing: 0.22em;
			text-transform: uppercase;
			color: var(--vx-muted);
		}
		.vx .vx-grades__model {
			margin: 0;
			font-family: var(--vx-font-display);
			font-size: 1.45rem;
			font-weight: 700;
			line-height: 1.2;
			color: var(--vx-text);
			text-transform: none;
		}
		.vx-grades__price {
			text-align: right;
			font-size: 1rem;
			font-weight: 600;
			color: var(--vx-text);
			white-space: nowrap;
		}
		.vx-grades__price del {
			display: block;
			font-size: 0.8rem;
			font-weight: 400;
			color: var(--vx-muted);
		}
		.vx-grades__price ins {
			text-decoration: none;
		}
		.vx-grades__cta {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin: 10px 24px 24px;
			font-size: 0.74rem;
			font-weight: 600;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			color: var(--vx-muted);
			transition: color 0.3s var(--vx-ease);
		}
		.vx-grades__cta svg {
			width: 15px;
			height: 15px;
			transition: transform 0.3s var(--vx-ease);
		}
		.vx-grades__card:hover .vx-grades__cta {
			color: var(--vx-gold);
		}
		.vx-grades__card:hover .vx-grades__cta svg {
			transform: translateX(4px);
		}

		@media (max-width: 1000px) {
			.vx-grades__grid {
				grid-template-columns: repeat(2, 1fr);
			}
		}
		@media (max-width: 560px) {
			.vx-grades__grid {
				gap: 12px;
			}
			.vx-grades__chip {
				top: 10px;
				left: 10px;
				padding: 4px 9px;
				font-size: 0.6rem;
				letter-spacing: 0.08em;
			}
			.vx-grades__info {
				flex-direction: column;
				align-items: flex-start;
				gap: 4px;
				padding: 14px 14px 4px;
			}
			.vx .vx-grades__model {
				font-size: 1.1rem;
			}
			.vx-grades__price {
				text-align: left;
				font-size: 0.88rem;
			}
			.vx-grades__cta {
				margin: 6px 14px 16px;
				font-size: 0.66rem;
			}
		}
	</style>
	<?php
	return ob_get_clean();
}
add_shortcode( 'product_list_shortcode', 'valance_product_list_shortcode_fn' );
