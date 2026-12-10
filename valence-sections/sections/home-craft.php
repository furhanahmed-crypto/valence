<?php
/**
 * Section:   HOME – Intro (The Craft)
 * Shortcode: [vas_home_intro]
 * Used on:   Home (#95)
 * From:      WPCode snippet #596 "Home Intro Section" (redesigned Dec 2026)
 *
 * Was a second hero with a second <h1>. Now an <h2> "how your bat is made" section;
 * the hero holds the page's only <h1>.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vas_h1_banner_section_shortcode() {
	$steps = array(
		array( 'Cleft chosen in England', 'Every English willow cleft is graded and handpicked for straight grains and a clean face.' ),
		array( 'Hand-carved in Hyderabad', 'Our craftsmen shape the profile, edges and spine by hand in our Jubilee Hills workshop.' ),
		array( 'Tuned to how you play', 'Weight, pickup, handle and balance are set to your style, not to a factory average.' ),
		array( 'Looked after for life', 'Repairs, handle replacement and weight balancing at the same workshop that made it.' ),
	);

	ob_start();
	?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-craft">
		<div class="vx-container vx-craft__inner">

			<figure class="vx-craft__media vx-reveal">
				<img
					src="/wp-content/uploads/2026/06/happy-customer-img-12.jpeg"
					width="960" height="1280"
					alt="A young cricketer with his handcrafted Valence Asta English willow bat at the Hyderabad workshop"
					loading="lazy">
				<figcaption>Picked up from the workshop, Hyderabad</figcaption>
			</figure>

			<div class="vx-craft__copy vx-reveal">
				<p class="vx-eyebrow">The craft</p>
				<h2 class="vx-h2">Handcrafted English willow cricket bats, custom-built in Hyderabad</h2>
				<p class="vx-lead vx-craft__lead">
					From grain structure and balance to pickup and weight, every bat is individually
					hand-carved by our master craftsmen to match your playing style.
				</p>

				<ol class="vx-craft__steps">
					<?php foreach ( $steps as $index => $step ) : ?>
						<li>
							<span class="vx-craft__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<div>
								<h3><?php echo esc_html( $step[0] ); ?></h3>
								<p><?php echo esc_html( $step[1] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>

				<div class="vx-craft__actions">
					<a href="/custom-bat/" class="vx-btn vx-btn--dark">Start your custom bat</a>
					<a href="/services/" class="vx-link">Our services</a>
				</div>
			</div>

		</div>
	</section>

	<style>
		.vx-craft__inner {
			display: grid;
			grid-template-columns: 0.85fr 1.15fr;
			gap: clamp(40px, 7vw, 100px);
			align-items: center;
		}
		.vx-craft__media {
			position: relative;
			margin: 0;
			isolation: isolate;
		}
		.vx-craft__media img {
			width: 100%;
			aspect-ratio: 4 / 5;
			object-fit: cover;
			border-radius: 22px;
		}
		.vx-craft__media::after {
			content: '';
			position: absolute;
			inset: 18px -18px -18px 18px;
			border: 1px solid var(--vx-gold);
			border-radius: 22px;
			z-index: -1;
		}
		.vx-craft__media figcaption {
			margin-top: 30px;
			font-size: 0.72rem;
			letter-spacing: 0.18em;
			text-transform: uppercase;
			color: var(--vx-muted);
		}
		.vx-craft__copy .vx-h2 {
			margin-bottom: 20px;
		}
		.vx-craft__lead {
			margin-bottom: 40px;
		}
		.vx-craft__steps {
			list-style: none;
			margin: 0 0 40px;
			padding: 0;
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 28px 36px;
		}
		.vx-craft__steps li {
			display: flex;
			gap: 16px;
			padding-top: 20px;
			border-top: 1px solid var(--vx-line);
		}
		.vx-craft__num {
			font-family: var(--vx-font-display);
			font-size: 0.95rem;
			font-weight: 600;
			color: var(--vx-gold);
			line-height: 1.6;
		}
		.vx .vx-craft__steps h3 {
			margin: 0 0 6px;
			font-family: var(--vx-font-body);
			font-size: 0.98rem;
			font-weight: 600;
			color: var(--vx-text);
			text-transform: none;
			letter-spacing: 0;
		}
		.vx-craft__steps p {
			margin: 0;
			font-size: 0.88rem;
			line-height: 1.65;
			color: var(--vx-muted);
		}
		.vx-craft__actions {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 28px;
		}

		@media (max-width: 900px) {
			.vx-craft__inner {
				grid-template-columns: 1fr;
			}
			.vx-craft__media {
				max-width: 440px;
				width: calc(100% - 18px);
			}
		}
		@media (max-width: 560px) {
			.vx-craft__steps {
				grid-template-columns: 1fr;
			}
		}
	</style>
	<?php
	return ob_get_clean();
}
add_shortcode( 'vas_home_intro', 'vas_h1_banner_section_shortcode' );
