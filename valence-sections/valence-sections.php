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

/*
 * Load every file in /sections automatically.
 * Files starting with "_" (like _template.php) are skipped.
 */
foreach ( glob( VALENCE_SECTIONS_DIR . 'sections/*.php' ) as $valence_section_file ) {
	if ( strpos( basename( $valence_section_file ), '_' ) === 0 ) {
		continue;
	}
	require_once $valence_section_file;
}
