<?php
/**
 * Content for SERVICES (sections/services.php): the Services page and the three service pages.
 * The overview cards and the "More services" row are built from the same 'items', so a price or
 * title changed here changes everywhere.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Services page (#370)
	'overview' => array(
		'banner' => array(
			'eyebrow' => 'Workshop services',
			'title'   => 'Cricket Bat Repair & Restoration Services',
			'lead'    => 'Extend the life and lift the performance of your favourite blade.',
			// [ value, label ]
			'stats'   => array(
				array( '3', 'Workshop services' ),
				array( '2–5 days', 'Typical turnaround' ),
				array( 'Hyderabad', 'Jubilee Hills workshop' ),
			),
		),
		'eyebrow' => 'What we do',
		'heading' => 'Choose a service',
		'lead'    => 'Every bat is handled by the same craftsmen who make ours, with the same English willow know-how.',
	),

	// Shared labels
	'card_action'  => 'View service',
	'from_label'   => 'From',
	'process'      => array( 'Our process', 'How we work on your bat' ),
	'pricing'      => 'Pricing',
	'book_label'   => 'Book this service',
	'chat_label'   => 'Ask on WhatsApp',
	'banner_eyebrow' => 'Services',
	'more'         => array( 'More services', 'Your bat may need these too', 'All services' ),

	// Closing band (Services page)
	'cta'          => array(
		'eyebrow' => 'Not sure what your bat needs?',
		'heading' => 'Bring it to the workshop, or send us a photo.',
		'book'    => 'Book a service',
		'chat'    => 'Chat on WhatsApp',
	),

	// One row per service page. 'slug' is the page address.
	'items'    => array(
		'bat-repair'         => array(
			'title'   => 'Repairs & Refurbishment',
			'summary' => 'From surface cracks and toe splits to sanding, oiling and a fresh anti-scuff sheet: tired blades made field-ready again.',
			'lead'    => 'Revitalise dry, cracked or damaged willow back to field-ready standards.',
			'from'    => '₹500',
			'intro'   => 'Repeated impact from a hard ball splinters and dries out the surface fibres of the willow. Surface cracks, toe damage and edge splits shorten a bat\'s life. Our repair and refurbishment seals those flaws and brings back the ping of your bat.',
			// [ title, text ]
			'steps'   => array(
				array( 'Structural bind & glue', 'Deep cracks and splits are filled with a flexible, high-grade wood adhesive worked into the grain, then clamped under tension.' ),
				array( 'Surface resurfacing', 'We sand away old scuffs, oil and dents to bring back the smooth, natural finish of the English willow.' ),
				array( 'Conditioning & protection', 'The clean blade is hand-buffed and wrapped in a heavy-duty anti-scuff sheet for long-term protection.' ),
			),
			// [ group title, [ [ item, price ], ... ] ]
			'prices'  => array(
				array(
					'Repairs & refurbishment',
					array(
						array( 'Minor crack or split (under 2 in)', '₹500' ),
						array( 'Major crack or split', '₹1,000' ),
						array( 'Full face repair', '₹1,500' ),
						array( 'Full refurbishment', '₹2,500' ),
					),
				),
				array(
					'New bat prep',
					array(
						array( 'Full knocking-in (by hand)', '₹1,000' ),
						array( 'Knock-in, oiling and scuff sheet', '₹1,300' ),
					),
				),
			),
			// [ label, value ]
			'details' => array(
				array( 'Turnaround', '3–5 business days' ),
			),
		),
		'handle-replacement' => array(
			'title'   => 'Handle Replacement',
			'summary' => 'Restore power and cut the sting. A new multi-piece cane handle, bound with thread, brings back the original flex and feel.',
			'lead'    => 'Restore strength, flex and shock absorption to your favourite blade.',
			'from'    => '₹300',
			'intro'   => 'A damaged or broken handle dulls your bat\'s ping and sends painful vibration into your hands. Rather than retiring a good piece of English willow, our replacement service restores the blade\'s strength and feel.',
			'steps'   => array(
				array( 'Precise extraction', 'We carefully bore out the old handle from the splice without harming the shoulders or the core of the blade.' ),
				array( 'Singapore cane selection', 'A new multi-piece treble-spring cane handle is chosen. Its rubber inserts absorb impact and add whip.' ),
				array( 'Alignment & binding', 'The handle is set in the splice with flexible epoxy, bound under tension with strong thread and finished with a new grip.' ),
			),
			'prices'  => array(
				array(
					'Handle & grip',
					array(
						array( 'Handle replacement', '₹1,500' ),
						array( 'New grip fitting', '₹300' ),
					),
				),
			),
			'details' => array(
				array( 'Turnaround', '3–5 business days' ),
				array( 'Materials', 'Singapore treble-spring cane' ),
			),
		),
		'weight-balancing'   => array(
			'title'   => 'Weight & Pickup Balancing',
			'summary' => 'A heavy bat need not feel heavy. We shave and contour the blade to cut weight while keeping the sweet spot and pickup.',
			'lead'    => 'Faster swing and lighter pickup, without losing spine height or edges.',
			'from'    => '₹2,000',
			'intro'   => 'Dead weight is a number; pickup is a feeling. A bat that feels light in the hands gives faster reactions and cleaner timing. We remove wood from chosen areas of the blade so it picks up noticeably lighter than the scale says.',
			'steps'   => array(
				array( 'Weight analysis', 'We weigh your bat, find its pickup point and talk through your stance and style to decide where weight should come off.' ),
				array( 'Precise shaving', 'With specialist planes we shave wood from non-critical areas, such as scallops behind the shoulders or a softer spine near the toe.' ),
				array( 'Sanding & protection', 'Once balanced, the blade is sanded with ever finer paper, hand-buffed and protected with a fresh sheet.' ),
			),
			'prices'  => array(
				array(
					'Weight balancing',
					array(
						array( 'Weight reduction (up to 100 g)', '₹2,000' ),
					),
				),
			),
			'details' => array(
				array( 'Turnaround', '2–4 business days' ),
				array( 'Techniques', 'Spine contouring, shoulder scallops' ),
				array( 'Includes', 'Balance check and re-sanding' ),
			),
		),
	),
);
