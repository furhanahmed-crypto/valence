<?php
/**
 * Plugin Name: Valence Sections
 * Description: All Valence site sections as shortcodes. One file per section in /sections.
 * Version:     1.0.0
 * Author:      Digi Carotene
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VALENCE_SECTIONS_DIR', plugin_dir_path( __FILE__ ) );
define( 'VALENCE_SECTIONS_URL', plugin_dir_url( __FILE__ ) );

// Brand logo (white, horizontal, 600x153). Original artwork: design-source/logo-white.png in the repo.
define( 'VALENCE_LOGO_URL', VALENCE_SECTIONS_URL . 'assets/images/logo-white.png' );

/**
 * Shared design system: fonts, assets/valence.css and assets/valence.js on every page.
 * The file's modified time is the version, so browsers pick up edits straight away.
 */
function valence_sections_enqueue_assets() {
	wp_enqueue_style(
		'valence-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Merriweather:ital,wght@0,300;0,400;0,700;1,400&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'valence-design',
		VALENCE_SECTIONS_URL . 'assets/valence.css',
		array( 'valence-fonts' ),
		filemtime( VALENCE_SECTIONS_DIR . 'assets/valence.css' )
	);
	wp_enqueue_script(
		'valence-design',
		VALENCE_SECTIONS_URL . 'assets/valence.js',
		array(),
		filemtime( VALENCE_SECTIONS_DIR . 'assets/valence.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'valence_sections_enqueue_assets' );

/**
 * Load one section file inside its own function scope,
 * so its top-level variables never leak into WordPress globals.
 *
 * @param string $file Absolute path to the section file.
 */
function valence_sections_load_file( $file ) {
	require_once $file;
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
