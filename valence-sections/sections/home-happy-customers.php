<?php
/**
 * Section:   HOME – Happy Customers
 * Shortcode: [happy_customers]  (attribute: title)
 * Used on:   Home (#95)
 * From:      WPCode snippet #332 "happy customers shortcode" (redesigned Dec 2026)
 *
 * A slow, endless strip of customer photos. Pauses on hover; stands still
 * for visitors who turn off motion.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VALENCE_CUSTOMER_PHOTO_COUNT = 12;

function happy_customers_carousel_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'title' => 'Picked up by players across Hyderabad',
		),
		$atts
	);

	$photos = array();
	for ( $number = 1; $number <= VALENCE_CUSTOMER_PHOTO_COUNT; $number++ ) {
		$photos[] = "/wp-content/uploads/2026/06/happy-customer-img-{$number}.jpeg";
	}

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--dark vx-customers">
		<div class="vx-container">
			<div class="vx-head vx-reveal">
				<div class="vx-head__text">
					<p class="vx-eyebrow">Happy customers</p>
					<h2 class="vx-h2"><?php echo esc_html( $atts['title'] ); ?></h2>
				</div>
				<p class="vx-lead vx-customers__note">Every bat is collected from, or shipped out of, our Jubilee Hills workshop.</p>
			</div>
		</div>

		<div class="vx-customers__strip" aria-label="Photos of Valence Asta customers with their bats">
			<div class="vx-customers__track">
				<?php
				// The list is printed twice so the strip loops without a gap; the copy is hidden from screen readers.
				foreach ( array( false, true ) as $is_copy ) :
					foreach ( $photos as $index => $photo ) :
						?>
						<figure class="vx-customers__photo" <?php echo $is_copy ? 'aria-hidden="true"' : ''; ?>>
							<img src="<?php echo esc_url( $photo ); ?>" width="960" height="1280" loading="lazy"
								alt="<?php echo $is_copy ? '' : esc_attr( sprintf( 'Valence Asta customer %d with a new English willow bat', $index + 1 ) ); ?>">
						</figure>
						<?php
					endforeach;
				endforeach;
				?>
			</div>
		</div>
	</section>

	<style>
		.vx-customers {
			overflow: hidden;
		}
		.vx-customers__note {
			max-width: 360px;
			font-size: 0.92rem;
		}
		.vx-customers__strip {
			-webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
			mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
		}
		.vx-customers__track {
			display: flex;
			gap: 20px;
			width: max-content;
			animation: vx-customers-scroll 70s linear infinite;
		}
		.vx-customers__strip:hover .vx-customers__track {
			animation-play-state: paused;
		}
		.vx-customers__photo {
			margin: 0;
			width: clamp(200px, 20vw, 280px);
			aspect-ratio: 3 / 4;
			border-radius: 18px;
			overflow: hidden;
			flex-shrink: 0;
			box-shadow: 0 0 0 1px var(--vx-line-on-dark);
		}
		.vx-customers__photo img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			filter: saturate(0.85);
			transition: filter 0.5s var(--vx-ease), transform 0.8s var(--vx-ease);
		}
		.vx-customers__photo:hover img {
			filter: saturate(1.1);
			transform: scale(1.04);
		}
		@keyframes vx-customers-scroll {
			to {
				transform: translateX(calc(-50% - 10px));
			}
		}
		@media (prefers-reduced-motion: reduce) {
			.vx-customers__track {
				width: auto;
				overflow-x: auto;
				padding: 0 var(--vx-gutter);
				scroll-snap-type: x mandatory;
			}
			.vx-customers__photo {
				scroll-snap-align: start;
			}
			.vx-customers__photo[aria-hidden="true"] {
				display: none;
			}
		}
	</style>
	<?php
	return ob_get_clean();
}
add_shortcode( 'happy_customers', 'happy_customers_carousel_shortcode' );
