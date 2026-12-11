<?php
/**
 * Content for CONTACT – Contact Us page and the booking popup (sections/contact.php).
 * Address, phone, email and Instagram come from data/brand.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'banner'   => array(
		'eyebrow' => 'Contact',
		'title'   => 'Get In Touch',
		'lead'    => 'Questions about a bat, or ready to book a service? Our craftsmen will get back to you shortly.',
	),
	'info'     => array(
		'eyebrow'   => 'Visit or call',
		'heading'   => 'The Jubilee Hills workshop',
		'text'      => 'Walk in to see the willow and talk through your bat in person, or reach us on WhatsApp.',
		'address'   => 'Workshop',
		'phone'     => 'Call or WhatsApp',
		'email'     => 'Email',
		'instagram' => 'Instagram',
		'map'       => 'Open in Google Maps',
	),
	'form'     => array(
		'title'    => 'Send us a message',
		'name'     => 'Full name',
		'email'    => 'Email',
		'phone'    => 'Phone (optional)',
		'message'  => 'Your bat, the service you need or any questions',
		'submit'   => 'Send message',
		'sending'  => 'Sending…',
		'required' => 'Please add your name and a valid email.',
		'failed'   => 'Could not send. Please call or WhatsApp us instead.',
		'sent'     => 'Thank you. We have your message and will reply shortly.',
	),
	'popup'    => array(
		'title' => 'Book your service', // "Book <service name>" when opened from a service
		'close' => 'Close',
	),
	// ?service=<key> on any page opens the popup for that service
	'services' => array(
		'handle-replacement'    => 'Handle Replacement',
		'weight-balancing'      => 'Weight & Pickup Balancing',
		'repairs-refurbishment' => 'Repairs & Refurbishment',
	),
	// Emails
	'mail'     => array(
		'admin_subject' => 'New enquiry: %s',               // %s = form title
		'reply_subject' => 'We have your message, %s',      // %s = first name
		'reply_body'    => "Hi %1\$s,\n\nThank you for getting in touch with Valence Asta Sports. We have your message about \"%2\$s\" and will reply by phone or email shortly.\n\nValence Asta Sports\n%3\$s",
	),
);
