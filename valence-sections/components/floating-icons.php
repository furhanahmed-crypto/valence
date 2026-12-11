<?php
/**
 * Component: Floating icons
 * Content:   data/floating-icons.php   Styles: assets/css/floating-icons.css
 *
 * Faint hand-drawn cricket icons (bat, ball, wicket) that drift slowly behind a section,
 * desktop only (ported from eatrrite's FloatingFood). Colour follows the section: ink on
 * light sections, gold on dark ones. Put it first inside a section:
 *
 *   <section class="vx vx-bleed vx-section ...">
 *       <?php echo valence_floats( 'home-craft' ); ?>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Line icons drawn on a 64x64 grid; stroke and colour come from CSS. */
const VALENCE_FLOAT_ICONS = array(
	'bat'    => '<rect x="29" y="3" width="6" height="19" rx="3"/><path d="M29 8h6M29 12h6M29 16h6"/><path d="M26 22h12c2.2 0 4 1.8 4 4v29a6 6 0 0 1-6 6h-8a6 6 0 0 1-6-6V26c0-2.2 1.8-4 4-4z"/><path d="M32 29v26"/>',
	// Test cricket ball: one raised seam (two close lines) across the middle, a stitch row on each side
	'ball'   => '<circle cx="32" cy="32" r="21"/><path d="M11.5 30c12 5.5 29 5.5 41 0M11.5 34c12 5.5 29 5.5 41 0"/><path d="M13 26.5c11.5 5 26.5 5 38 0M13 37.5c11.5 5 26.5 5 38 0" stroke-dasharray="1.6 3"/>',
	'wicket' => '<path d="M21 14v44M32 14v44M43 14v44"/><path d="M20 10.5h11M33 10.5h11"/><path d="M14 58h36"/>',
);

/**
 * Markup for one section's floating icons.
 *
 * @param string $set Key in data/floating-icons.php, usually the section name.
 * @return string
 */
function valence_floats( $set ) {
	$items = valence_data( 'floating-icons' )[ $set ] ?? array();
	if ( ! $items ) {
		return '';
	}

	$html = '<div class="vx-floats" aria-hidden="true">';
	foreach ( $items as $index => $item ) {
		$side  = 'right' === $item['side'] ? 'right' : 'left';
		$style = sprintf(
			'--offset:%s;--rotate:%sdeg;--float-duration:%ss;--float-delay:%ss',
			$item['offset'],
			(int) $item['rotate'],
			8.5 + $index * 0.5,
			'right' === $side ? 0.5 : 0
		);
		$html .= sprintf(
			'<span class="vx-float vx-float--%s" style="%s"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">%s</svg></span>',
			esc_attr( $side ),
			esc_attr( $style ),
			VALENCE_FLOAT_ICONS[ $item['icon'] ] ?? ''
		);
	}
	return $html . '</div>';
}
