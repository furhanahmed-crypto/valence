<?php
/**
 * Content for SHOP – Product Page (sections/shop-product-page.php).
 * Product name, price, photos, description and attributes come from WooCommerce;
 * the page <h1> comes from the product SEO config (sections/shop-product-seo.php).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'eyebrow'      => 'English willow', // shown when the product name has no grade
	'tax_note'     => 'Inclusive of all taxes',
	'save_label'   => 'Save',
	'in_stock'     => 'In stock, ready to ship',
	'out_of_stock' => 'Out of stock',
	'add_label'    => 'Add to cart',
	'adding_label' => 'Adding…',
	'added_label'  => 'Added to cart',
	'error_label'  => 'Could not add. Try again',
	'buy_label'    => 'Buy now',
	'chat_label'   => 'Order on WhatsApp',
	'chat_message' => 'Hi, I want to buy: %s %s', // product name, link
	'zoom_label'   => 'Zoom image',
	// Round badge on the main photo (components/ball-badge.php); the grade goes in front of the ring text
	'ball'         => array(
		'ring'  => 'English willow · Hand-carved in Hyderabad',
		'label' => 'Valence',
	),
	'specs'        => 'Specifications',

	// Short reasons to trust, under the buttons
	'trust'        => array(
		'Hand-picked English willow',
		'Shaped and pressed in Hyderabad',
		'Secure payment by Razorpay',
	),

	// Description band
	'story'        => array( 'The bat', 'About the %s' ), // %s = model name

	// Ask a question (sent to the site admin email)
	'ask'          => array(
		'title'   => 'Ask a question about this bat',
		'name'    => 'Your name',
		'email'   => 'Your email',
		'message' => 'Your question',
		'submit'  => 'Send question',
		'sent'    => 'Thank you. We will reply by email soon.',
		'failed'  => 'Could not send. Please try again or call us.',
	),

	// You may also like
	'related'      => array(
		'eyebrow' => 'Keep exploring',
		'heading' => 'You may also like',
		'link'    => array( 'All English willow bats', '/shop/bats/english-willow/' ),
		'count'   => 3,
	),
);
