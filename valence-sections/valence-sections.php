<?php
/**
 * Plugin Name: Valence Sections
 * Description: All Valence site sections as shortcodes. Code in /sections, content in /data, styles and scripts in /assets.
 * Version:     1.0.0
 * Author:      Digi Carotene
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VALENCE_SECTIONS_DIR', plugin_dir_path( __FILE__ ) );
define( 'VALENCE_SECTIONS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Content for a section (or the brand), from data/<name>.php.
 * Each data file returns an array; text, links and images live there, not in the section code.
 *
 * @param string $name File name without .php, e.g. 'brand' or 'home-hero'.
 * @return array
 */
function valence_data( $name ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = VALENCE_SECTIONS_DIR . "data/{$name}.php";
		$cache[ $name ] = array();
		try {
			$cache[ $name ] = is_readable( $file ) ? require $file : array();
		} catch ( \Throwable $error ) {
			error_log( "Valence Sections: data/{$name}.php failed (" . $error->getMessage() . ' on line ' . $error->getLine() . ').' );
		}
	}
	return $cache[ $name ];
}

/**
 * Public URL of a file in assets/, e.g. valence_asset_url( 'images/logo-white.png' ).
 *
 * @param string $path Path inside assets/.
 * @return string
 */
function valence_asset_url( $path ) {
	return VALENCE_SECTIONS_URL . 'assets/' . ltrim( $path, '/' );
}

/**
 * Inline SVG icon used across sections.
 *
 * @param string $name  'arrow', 'chevron' (pointing right) or 'chevron-down'.
 * @param string $class Optional class on the <svg>.
 * @return string
 */
function valence_icon( $name, $class = '' ) {
	$paths = array(
		'arrow'        => 'M5 12h14M13 6l6 6-6 6',
		'chevron'      => 'M9 6l6 6-6 6',
		'chevron-down' => 'M6 9l6 6 6-6',
		'check'        => 'M5 12.5l4.5 4.5L19 7.5',
		'plus'         => 'M12 5v14M5 12h14',
		'minus'        => 'M5 12h14',
		'close'        => 'M6 6l12 12M18 6L6 18',
		'zoom'         => 'M10.5 4a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13zM15.5 15.5L20 20M10.5 8v5M8 10.5h5',
		'chat'         => 'M4 19.5l1.3-3.9A7.5 7.5 0 1 1 8.4 18.7L4 19.5z',
		'sound-on'     => 'M4 9.5h3.5L12 5.5v13l-4.5-4H4zM15.5 9a4 4 0 0 1 0 6M18 6.5a7.5 7.5 0 0 1 0 11',
		'sound-off'    => 'M4 9.5h3.5L12 5.5v13l-4.5-4H4zM16 9.5l5 5M21 9.5l-5 5',
		'external'     => 'M14 5h5v5M19 5l-8 8M17 14v5H5V7h5',
	);
	$class_attr = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return '<svg' . $class_attr . ' viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="' . $paths[ $name ] . '"/></svg>';
}

/**
 * Split a product name like "VALENCE VICEROY (Grade 1)" into model "Viceroy" and grade "Grade 1".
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

/**
 * Front-end assets on every page:
 * - fonts, the shared design system (assets/valence.css) and reveal animations (assets/motion.css, motion.js)
 * - one stylesheet / script per section: assets/css/<section>.css and assets/js/<section>.js,
 *   named like the section file, picked up automatically.
 * Each file's modified time is its version, so browsers fetch edits straight away.
 */
function valence_sections_enqueue_assets() {
	wp_enqueue_style(
		'valence-fonts',
		'https://fonts.googleapis.com/css2?family=Merriweather:wght@400..700&family=Inter:wght@400..800&family=Cormorant+Garamond:ital,wght@1,300..700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'valence-design', VALENCE_SECTIONS_URL . 'assets/valence.css', array( 'valence-fonts' ), filemtime( VALENCE_SECTIONS_DIR . 'assets/valence.css' ) );
	wp_enqueue_style( 'valence-motion', VALENCE_SECTIONS_URL . 'assets/motion.css', array( 'valence-design' ), filemtime( VALENCE_SECTIONS_DIR . 'assets/motion.css' ) );
	wp_enqueue_script( 'valence-motion', VALENCE_SECTIONS_URL . 'assets/motion.js', array(), filemtime( VALENCE_SECTIONS_DIR . 'assets/motion.js' ), true );

	foreach ( glob( VALENCE_SECTIONS_DIR . 'assets/css/*.css' ) as $file ) {
		$name = basename( $file, '.css' );
		wp_enqueue_style( "valence-{$name}", VALENCE_SECTIONS_URL . "assets/css/{$name}.css", array( 'valence-design' ), filemtime( $file ) );
	}
	foreach ( glob( VALENCE_SECTIONS_DIR . 'assets/js/*.js' ) as $file ) {
		$name = basename( $file, '.js' );
		wp_enqueue_script( "valence-{$name}", VALENCE_SECTIONS_URL . "assets/js/{$name}.js", array(), filemtime( $file ), true );
	}
}
// Late priority: our styles must load after the theme's, Elementor's and WooCommerce's to win ties.
add_action( 'wp_enqueue_scripts', 'valence_sections_enqueue_assets', 999 );

/**
 * Turn on reveal animations before the page paints (so nothing flashes, then hides).
 * Skipped for visitors who prefer reduced motion. Fail-safe: if assets/motion.js has not
 * loaded within 3 seconds, the class is removed and everything simply shows.
 */
function valence_sections_motion_flag() {
	?>
	<script>
		(function (root) {
			if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
			root.classList.add('vx-motion');
			setTimeout(function () { if (!window.vxMotionReady) { root.classList.remove('vx-motion'); } }, 3000);
		})(document.documentElement);
	</script>
	<?php
}
add_action( 'wp_head', 'valence_sections_motion_flag', 1 );

/**
 * Load one section file inside its own function scope,
 * so its top-level variables never leak into WordPress globals.
 *
 * @param string $file Absolute path to the section file.
 */
function valence_sections_load_file( $file ) {
	try {
		require_once $file;
	} catch ( \Throwable $error ) {
		// A broken file (e.g. a typo after an edit) is skipped and logged instead of taking the site down
		error_log( 'Valence Sections: skipped ' . basename( $file ) . ' (' . $error->getMessage() . ' on line ' . $error->getLine() . ').' );
	}
}

/**
 * True if a top-level function in the file is already declared,
 * e.g. because the old WPCode snippet is still active. Loading the
 * file then would crash the site with "Cannot redeclare".
 *
 * @param string $file Absolute path to the section file.
 * @return string Name of the clashing function, or '' if none.
 */
function valence_sections_find_clash( $file ) {
	preg_match_all( '/^function\s+([a-zA-Z0-9_]+)\s*\(/m', file_get_contents( $file ), $matches );
	foreach ( $matches[1] as $function_name ) {
		if ( function_exists( $function_name ) ) {
			return $function_name;
		}
	}
	return '';
}

/**
 * Load every file in /sections. Files starting with "_" are skipped.
 *
 * Runs on plugins_loaded at priority 6: right after WPCode runs its
 * snippets (priority 5), so behaviour stays identical after the move.
 * A file whose functions already exist is skipped (and logged),
 * so an old WPCode snippet left active never takes the site down.
 */
function valence_sections_load_all() {
	// Shared components (e.g. the page banner) first: sections call them.
	foreach ( glob( VALENCE_SECTIONS_DIR . 'components/*.php' ) as $file ) {
		valence_sections_load_file( $file );
	}
	foreach ( glob( VALENCE_SECTIONS_DIR . 'sections/*.php' ) as $file ) {
		if ( strpos( basename( $file ), '_' ) === 0 ) {
			continue;
		}
		$clash = valence_sections_find_clash( $file );
		if ( $clash ) {
			error_log( 'Valence Sections: skipped ' . basename( $file ) . " ({$clash}() already exists; turn off its WPCode snippet)." );
			continue;
		}
		valence_sections_load_file( $file );
	}
}
add_action( 'plugins_loaded', 'valence_sections_load_all', 6 );

/**
 * Registers the clean "va_" shortcode names from data/shortcodes.php as aliases of the originals,
 * so [va_home_hero] and [valence_hero_section] render the same section. An original that is missing
 * (its file was skipped) is left out.
 */
function valence_sections_register_va_shortcodes() {
	global $shortcode_tags;
	foreach ( valence_data( 'shortcodes' ) as $va_name => $original ) {
		if ( isset( $shortcode_tags[ $original ] ) ) {
			add_shortcode( $va_name, $shortcode_tags[ $original ] );
		}
	}
}
add_action( 'init', 'valence_sections_register_va_shortcodes', 20 );
