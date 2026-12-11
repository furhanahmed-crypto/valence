<?php
/**
 * Content for ACCOUNT – My Account (sections/account-page.php): the page banners.
 * Everything inside the account area (tabs, forms) is still written in the section file.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Visitor who is not signed in
	'guest'  => array(
		'eyebrow' => 'My account',
		'title'   => 'Sign In or Create an Account',
		'lead'    => 'Track orders, save bats to your wishlist and check out faster.',
	),
	// Signed-in customer
	'member' => array(
		'eyebrow' => 'My account',
		'title'   => 'Your Account',
		'lead'    => 'Orders, tracking, addresses and settings in one place.',
	),
);
