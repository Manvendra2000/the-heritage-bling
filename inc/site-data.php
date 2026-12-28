<?php
/**
 * Centralized Heritage Bling business details and external links.
 *
 * Update social URLs, phone number, email, or booking links in this single file
 * and they will update across the footer, contact page, and floating buttons.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns centralized contact details and social links for Heritage Bling.
 *
 * @return array<string, string>
 */
function the_heritage_bling_site_data() {
	$whatsapp_digits = '918949514845';
	$whatsapp_msg    = rawurlencode( "Hi! I'm interested in Heritage Bling jewellery. Can you guide me?" );

	return array(
		'brand_name'       => 'Heritage Bling',
		'owner'            => 'Neelam Rathore',
		'email'            => 'theheritagebling@gmail.com',
		'whatsapp_display' => '8949514845',
		'whatsapp_digits'  => $whatsapp_digits,
		'whatsapp_url'     => 'https://wa.me/' . $whatsapp_digits . '?text=' . $whatsapp_msg,
		'calendly_url'     => 'https://calendly.com/theheritagebling/30min',
		'instagram_url'    => 'https://www.instagram.com/theheritagebling/',
		'instagram_handle' => '@theheritagebling',
		'facebook_url'     => 'https://facebook.com',
		'google_maps_url'  => 'https://maps.app.goo.gl/kk5un4q5JHWb7g8CA',
		'gstin'            => '08DHMPR4877L1Z9',
		'support_hours'    => 'Monday – Saturday, 11:00 am – 8:00 pm',
		'address_jaipur'   => '106, Kanak Vrinda Heights, Mansarovar, Jaipur 302020',
		'address_kota'     => 'HN-1, Balakund, Rangbari, Main Road, Kota 324009',
	);
}

/**
 * Returns a permalink for a page slug, falling back to a clean root-relative URL.
 *
 * @param string $slug Page slug without leading or trailing slashes.
 * @return string
 */
function the_heritage_bling_page_url( $slug ) {
	$slug = trim( (string) $slug, '/' );
	$page = get_page_by_path( $slug, OBJECT, 'page' );

	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		$permalink = get_permalink( $page );
		if ( $permalink ) {
			return $permalink;
		}
	}

	return home_url( '/' . $slug . '/' );
}
