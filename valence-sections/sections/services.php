<?php
/**
 * Section:   SERVICES – Services page and the three service pages
 * Shortcodes: [premium_bat_services]        Services (#370)
 *             [service_bat_repairs]         Bat Repair (#380)
 *             [service_handle_replacement]  Handle Replacement (#385)
 *             [service_weight_balancing]    Weight Balancing (#366)
 * Content:   data/services.php   Styles: assets/css/services.css
 * From:      WPCode snippets #369, #365, #363, #364 (redesigned Dec 2026)
 *
 * Every page opens with the page banner (the page's only <h1>). The service pages share one layout:
 * intro and process steps beside a pricing card, then cards for the other services.
 * "Book" buttons open the booking modal printed by sections/contact-form.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * onclick that opens the booking modal for a service.
 *
 * @param string $service Service name shown in the modal title ('' for the general title).
 * @return string Escaped attribute.
 */
function valence_service_book_attr( $service = '' ) {
	return 'onclick="' . esc_attr( 'window.valanceOpenBookingModal && window.valanceOpenBookingModal(' . wp_json_encode( $service ) . ')' ) . '"';
}

/**
 * Card linking to a service page.
 *
 * @param string $slug Page address.
 * @param array  $item Service row from the data file.
 * @param array  $data Whole data file (shared labels).
 * @param int    $num  Card number shown as 01, 02…
 * @return string
 */
function valence_service_card( $slug, $item, $data, $num ) {
	ob_start();
	?>
	<a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>" class="vx-service-card" data-reveal="card">
		<span class="vx-service-card__num"><?php echo esc_html( sprintf( '%02d', $num ) ); ?></span>
		<h3 class="vx-service-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
		<p class="vx-service-card__text"><?php echo esc_html( $item['summary'] ); ?></p>
		<span class="vx-service-card__foot">
			<span class="vx-service-card__price"><?php echo esc_html( $data['from_label'] ); ?> <strong><?php echo esc_html( $item['from'] ); ?></strong></span>
			<span class="vx-service-card__action"><?php echo esc_html( $data['card_action'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></span>
		</span>
	</a>
	<?php
	return ob_get_clean();
}

/**
 * [premium_bat_services]: banner, the service cards and a closing booking band.
 */
function valence_services_overview() {
	$data     = valence_data( 'services' );
	$overview = $data['overview'];
	$cta      = $data['cta'];
	$brand    = valence_data( 'brand' );
	$num      = 0;

	ob_start();
	echo valence_page_banner( $overview['banner'] ); // phpcs:ignore
	?>
	<section class="vx vx-bleed vx-section vx-section--paper vx-stadium vx-stadium--floodlights vx-services">
		<?php echo valence_floats( 'services-list' ); // phpcs:ignore ?>
		<div class="vx-container">
			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $overview['eyebrow'] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $overview['heading'] ); ?></h2>
					<p class="vx-lead" data-reveal="blur"><?php echo esc_html( $overview['lead'] ); ?></p>
				</div>
			</div>
			<div class="vx-services__grid" data-reveal-stagger>
				<?php foreach ( $data['items'] as $slug => $item ) : ?>
					<?php echo valence_service_card( $slug, $item, $data, ++$num ); // phpcs:ignore ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="vx vx-bleed vx-section vx-section--dark vx-section--dark-2 vx-stadium vx-stadium--floodlights vx-closing">
		<?php echo valence_floats( 'services-cta' ); // phpcs:ignore ?>
		<div class="vx-container vx-closing__inner" data-reveal-stagger>
			<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $cta['eyebrow'] ); ?></p>
			<h2 class="vx-closing__title" data-reveal-text><?php echo esc_html( $cta['heading'] ); ?></h2>
			<div class="vx-closing__actions" data-reveal>
				<button type="button" class="vx-btn vx-btn--gold" <?php echo valence_service_book_attr(); // phpcs:ignore ?>><?php echo esc_html( $cta['book'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></button>
				<a href="<?php echo esc_url( $brand['whatsapp'] ); ?>" class="vx-btn vx-btn--ghost-light" target="_blank" rel="noopener"><?php echo esc_html( $cta['chat'] ); ?></a>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'premium_bat_services', 'valence_services_overview' );

/**
 * One service page: banner, intro and process beside the pricing card, then the other services.
 *
 * @param string $slug Key in the data file's 'items'.
 * @return string
 */
function valence_service_page( $slug ) {
	$data  = valence_data( 'services' );
	$item  = $data['items'][ $slug ];
	$brand = valence_data( 'brand' );
	$num   = 0;

	$banner = array(
		'eyebrow' => $data['banner_eyebrow'],
		'title'   => $item['title'],
		'lead'    => $item['lead'],
		'stats'   => array(
			array( $item['from'], 'Starting price' ),
			array( $item['details'][0][1], $item['details'][0][0] ),
			array( 'Hyderabad', 'Jubilee Hills workshop' ),
		),
	);

	ob_start();
	echo valence_page_banner( $banner ); // phpcs:ignore
	?>
	<section class="vx vx-bleed vx-section vx-service">
		<?php echo valence_floats( 'services-process' ); // phpcs:ignore ?>
		<div class="vx-container vx-service__inner">
			<div>
				<div data-reveal-stagger>
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['process'][0] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['process'][1] ); ?></h2>
					<p class="vx-service__intro" data-reveal="blur"><?php echo esc_html( $item['intro'] ); ?></p>
				</div>
				<ol class="vx-service__steps" data-reveal-stagger>
					<?php foreach ( $item['steps'] as $index => $step ) : ?>
						<li data-reveal="card">
							<span class="vx-service__step-num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<div>
								<h3><?php echo esc_html( $step[0] ); ?></h3>
								<p><?php echo esc_html( $step[1] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>

			<aside class="vx-price-card" data-reveal="card" aria-label="<?php echo esc_attr( $data['pricing'] ); ?>">
				<p class="vx-eyebrow"><?php echo esc_html( $data['pricing'] ); ?></p>
				<?php foreach ( $item['prices'] as $group ) : ?>
					<h3 class="vx-price-card__group"><?php echo esc_html( $group[0] ); ?></h3>
					<dl class="vx-price-card__rows">
						<?php foreach ( $group[1] as $row ) : ?>
							<div><dt><?php echo esc_html( $row[0] ); ?></dt><dd><?php echo esc_html( $row[1] ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php endforeach; ?>
				<ul class="vx-price-card__details">
					<?php foreach ( $item['details'] as $detail ) : ?>
						<li><?php echo valence_icon( 'check' ); // phpcs:ignore ?><span><strong><?php echo esc_html( $detail[0] ); ?>:</strong> <?php echo esc_html( $detail[1] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<div class="vx-price-card__actions">
					<button type="button" class="vx-btn vx-btn--gold" <?php echo valence_service_book_attr( $item['title'] ); // phpcs:ignore ?>><?php echo esc_html( $data['book_label'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></button>
					<a href="<?php echo esc_url( $brand['whatsapp'] ); ?>" class="vx-btn vx-btn--outline" target="_blank" rel="noopener"><?php echo valence_icon( 'chat' ); // phpcs:ignore ?> <?php echo esc_html( $data['chat_label'] ); ?></a>
				</div>
			</aside>
		</div>
	</section>

	<section class="vx vx-bleed vx-section vx-section--paper vx-stadium vx-stadium--floodlights vx-services vx-services--more">
		<?php echo valence_floats( 'services-more' ); // phpcs:ignore ?>
		<div class="vx-container">
			<div class="vx-head" data-reveal-stagger>
				<div class="vx-head__text">
					<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $data['more'][0] ); ?></p>
					<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $data['more'][1] ); ?></h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="vx-link" data-reveal="blur"><?php echo esc_html( $data['more'][2] ); ?></a>
			</div>
			<div class="vx-services__grid" data-reveal-stagger>
				<?php foreach ( $data['items'] as $other_slug => $other ) : ?>
					<?php
					++$num;
					if ( $other_slug === $slug ) {
						continue;
					}
					echo valence_service_card( $other_slug, $other, $data, $num ); // phpcs:ignore
					?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

add_shortcode( 'service_bat_repairs', fn() => valence_service_page( 'bat-repair' ) );
add_shortcode( 'service_handle_replacement', fn() => valence_service_page( 'handle-replacement' ) );
add_shortcode( 'service_weight_balancing', fn() => valence_service_page( 'weight-balancing' ) );
