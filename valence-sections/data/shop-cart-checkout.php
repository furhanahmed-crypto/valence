<?php
/**
 * Content for SHOP – Cart & Checkout (sections/shop-cart-checkout.php): the page banners.
 * The cart and checkout themselves are WooCommerce blocks.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'cart'     => array(
		'eyebrow' => 'Your cart',
		'title'   => 'Cart',
		'lead'    => 'Review your bats, then check out securely.',
	),
	'checkout' => array(
		'eyebrow' => 'Secure checkout',
		'title'   => 'Checkout',
		'lead'    => 'Payments are handled securely by Razorpay.',
	),
	'received' => array(
		'eyebrow' => 'Order received',
		'title'   => 'Thank You',
		'lead'    => 'Your order is in. We will email you as it moves from the workshop to your door.',
	),
);
