<?php
/**
 * Content for HOME – Reels (sections/home-reels.php).
 * Videos live in assets/videos/reels/<id>.mp4 with a poster frame <id>.jpg.
 * Prepare each one on a Mac (no installs needed):
 *   avconvert --source raw.mp4 --output <id>.mp4 --preset Preset1280x720 --start 0 --duration 15
 *   qlmanage -t -s 720 -o . <id>.mp4 && sips -s format jpeg <id>.mp4.png --out <id>.jpg
 * A reel whose video file is missing is skipped; with none, the section shows nothing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'eyebrow'      => 'Behind the craft',
	'heading'      => 'Inside the workshop',
	'lead'         => 'From fresh English willow clefts to the bat in your hands: a look at how every Valence Asta bat is made.',
	'follow_label' => 'Follow on Instagram',
	// Sound controls on each reel (all start muted)
	'sound'        => array(
		'on'     => 'Turn sound on',
		'off'    => 'Turn sound off',
		'volume' => 'Volume',
		'watch'  => 'Watch %s on Instagram', // %s = reel title
	),
	'video_dir'    => 'videos/reels',

	// id: the Instagram reel code (also the file name); title: short caption under the video
	'reels'        => array(
		array( 'id' => 'DfuMjUTTMXs', 'title' => 'English willow, hand-picked' ),
		array( 'id' => 'DgKcSrmTTRL', 'title' => 'Our Jubilee Hills studio' ),
		array( 'id' => 'DgfYfpjT0i-', 'title' => 'The craft, explained' ),
		array( 'id' => 'Df7NMyJTVCI', 'title' => 'Pressed for performance' ),
		array( 'id' => 'DfSMSOAzThm', 'title' => 'Ready for the crease' ),
	),
);
