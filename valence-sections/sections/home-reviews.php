<?php
/**
 * Section:   HOME – Testimonials
 * Shortcode: [testimonials_section]
 * Used on:   Home (#95)
 * From:      WPCode snippet #274 "Testimonials Shortcode" (redesigned Dec 2026)
 *
 * Swipeable review cards (native scroll-snap) with previous/next buttons.
 * To add a review, add a row to $reviews.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function custom_testimonials_section_shortcode() {
	$reviews = array(
		array( 'Rohan Mehta', 'Spectre', 'Grade 3', 'The Valence SPECTRE is all about timing and control. The pickup is incredibly light, and it feels like an extension of my hands. Perfect for players who rely on placement.' ),
		array( 'Karthik Reddy', 'Aura', 'Grade 2', 'I switched to the Valence AURA recently, and the difference is clear. It has that perfect mix of power and control. Response is consistently solid across the face.' ),
		array( 'Vivek Nair', 'Soar', 'Grade 5', "The Valence SOAR is ideal for building your game. It's lightweight and very forgiving. I'd highly recommend it for players wanting to improve technique." ),
		array( 'Arjun Sharma', 'Viceroy', 'Grade 1', 'The VICEROY is pure class. The grain structure is impeccable and the ping off the middle is unlike anything else. A premium bat for the elite level.' ),
		array( 'David Abraham', 'Sirius', 'Player Edition', 'Playing with the SIRIUS Player Edition feels like a cheat code. The balance is so refined that even heavy blades feel light in the hands.' ),
		array( 'Siddharth K.', 'Alpha', 'Grade 4', "For a Grade 4 bat, the ALPHA punches way above its weight. It's durable, has a massive sweet spot, and is perfect for hard-hitting sessions." ),
	);

	$chevron = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-reviews" data-vx-reviews>
		<div class="vx-container">

			<div class="vx-head vx-reveal">
				<div class="vx-head__text">
					<p class="vx-eyebrow">Reviews</p>
					<h2 class="vx-h2">Trusted by serious players</h2>
				</div>
				<div class="vx-reviews__nav">
					<button type="button" class="vx-reviews__btn vx-reviews__btn--prev" data-vx-dir="-1" aria-label="Previous review"><?php echo $chevron; // phpcs:ignore ?></button>
					<button type="button" class="vx-reviews__btn" data-vx-dir="1" aria-label="Next review"><?php echo $chevron; // phpcs:ignore ?></button>
				</div>
			</div>

			<div class="vx-reviews__track" tabindex="0" aria-label="Customer reviews">
				<?php foreach ( $reviews as $review ) : ?>
					<figure class="vx-reviews__card">
						<span class="vx-reviews__mark" aria-hidden="true">&ldquo;</span>
						<blockquote><p><?php echo esc_html( $review[3] ); ?></p></blockquote>
						<figcaption>
							<span class="vx-reviews__avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $review[0], 0, 1 ) ); ?></span>
							<span>
								<strong><?php echo esc_html( $review[0] ); ?></strong>
								<span class="vx-reviews__bat"><?php echo esc_html( $review[1] . ' · ' . $review[2] ); ?></span>
							</span>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>

		</div>
	</section>

	<style>
		.vx-reviews__nav {
			display: flex;
			gap: 10px;
		}
		.vx .vx-reviews__btn {
			display: grid;
			place-items: center;
			width: 52px;
			height: 52px;
			padding: 0;
			border-radius: 50%;
			border: 1px solid var(--vx-line);
			background: #fff;
			color: var(--vx-text);
			cursor: pointer;
			transition: background-color 0.3s var(--vx-ease), color 0.3s var(--vx-ease), border-color 0.3s var(--vx-ease);
		}
		.vx .vx-reviews__btn:hover {
			background: var(--vx-ink);
			border-color: var(--vx-ink);
			color: #fff;
		}
		.vx .vx-reviews__btn:disabled {
			opacity: 0.35;
			cursor: default;
			background: #fff;
			color: var(--vx-text);
			border-color: var(--vx-line);
		}
		.vx-reviews__btn svg {
			width: 18px;
			height: 18px;
		}
		.vx-reviews__btn--prev svg {
			transform: rotate(180deg);
		}
		.vx-reviews__track {
			display: grid;
			grid-auto-flow: column;
			grid-auto-columns: calc((100% - 2 * 24px) / 3);
			gap: 24px;
			overflow-x: auto;
			scroll-snap-type: x mandatory;
			scroll-behavior: smooth;
			scrollbar-width: none;
			padding-bottom: 4px;
			outline: none;
		}
		.vx-reviews__track::-webkit-scrollbar {
			display: none;
		}
		.vx-reviews__card {
			position: relative;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			gap: 32px;
			margin: 0;
			padding: 40px 34px 32px;
			border-radius: 18px;
			background: #fff;
			border: 1px solid var(--vx-line);
			scroll-snap-align: start;
		}
		.vx-reviews__mark {
			position: absolute;
			top: 6px;
			right: 26px;
			font-family: var(--vx-font-display);
			font-size: 6rem;
			line-height: 1;
			color: var(--vx-gold);
			opacity: 0.35;
		}
		.vx-reviews__card blockquote {
			margin: 0;
			padding: 0;
			border: 0;
		}
		.vx-reviews__card blockquote p {
			margin: 0;
			font-size: 1rem;
			line-height: 1.75;
			color: var(--vx-text);
			font-style: normal;
		}
		.vx .vx-reviews__card figcaption {
			font-style: normal;
			display: flex;
			align-items: center;
			gap: 14px;
			padding-top: 22px;
			border-top: 1px solid var(--vx-line);
		}
		.vx-reviews__avatar {
			display: grid;
			place-items: center;
			width: 44px;
			height: 44px;
			border-radius: 50%;
			background: var(--vx-ink);
			color: var(--vx-gold);
			font-family: var(--vx-font-display);
			font-weight: 700;
		}
		.vx-reviews__card strong {
			display: block;
			font-size: 0.95rem;
			font-weight: 600;
		}
		.vx-reviews__bat {
			font-size: 0.72rem;
			font-weight: 600;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			color: var(--vx-muted);
		}

		@media (max-width: 1000px) {
			.vx-reviews__track {
				grid-auto-columns: calc((100% - 24px) / 2);
			}
		}
		@media (max-width: 640px) {
			.vx-reviews__track {
				grid-auto-columns: 86%;
			}
			.vx-reviews__nav {
				display: none;
			}
		}
	</style>

	<script>
		(function () {
			document.querySelectorAll('[data-vx-reviews]').forEach(function (section) {
				var track = section.querySelector('.vx-reviews__track');
				var buttons = section.querySelectorAll('[data-vx-dir]');

				function updateButtons() {
					var maxScroll = track.scrollWidth - track.clientWidth - 2;
					buttons[0].disabled = track.scrollLeft <= 2;
					buttons[1].disabled = track.scrollLeft >= maxScroll;
				}

				buttons.forEach(function (button) {
					button.addEventListener('click', function () {
						var card = track.querySelector('.vx-reviews__card');
						var step = card.offsetWidth + parseFloat(getComputedStyle(track).columnGap || 0);
						track.scrollBy({ left: step * Number(button.dataset.vxDir), behavior: 'smooth' });
					});
				});

				track.addEventListener('scroll', updateButtons, { passive: true });
				updateButtons();
			});
		})();
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'testimonials_section', 'custom_testimonials_section_shortcode' );
