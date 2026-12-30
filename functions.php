<?php
/**
 * The Heritage Bling child theme functions and definitions.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/site-data.php';
require_once get_stylesheet_directory() . '/inc/contact-form.php';
require_once get_stylesheet_directory() . '/inc/pages-seeder.php';
require_once get_stylesheet_directory() . '/inc/catalogue-config.php';
require_once get_stylesheet_directory() . '/inc/catalogue-seeder.php';
require_once get_stylesheet_directory() . '/inc/catalogue-routing.php';
require_once get_stylesheet_directory() . '/inc/catalogue-blocks.php';
require_once get_stylesheet_directory() . '/inc/seo.php';
require_once get_stylesheet_directory() . '/inc/sitemap.php';
require_once get_stylesheet_directory() . '/inc/admin-product-helpers.php';

/**
 * Registers theme supports for WooCommerce.
 *
 * @return void
 */
function the_heritage_bling_setup() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'the_heritage_bling_setup' );

/**
 * Enqueues child theme styles and progressive-enhancement catalogue filter scripts.
 *
 * @return void
 */
function the_heritage_bling_enqueue_styles() {
	$version     = wp_get_theme()->get( 'Version' );
	$css_path    = get_stylesheet_directory() . '/assets/css/heritage-bling.css';
	$css_version = file_exists( $css_path ) ? (string) filemtime( $css_path ) : $version;

	wp_enqueue_style(
		'the-heritage-bling-style',
		get_stylesheet_uri(),
		array( 'twentytwentyfive-style' ),
		$version
	);

	wp_enqueue_style(
		'the-heritage-bling-storefront',
		get_stylesheet_directory_uri() . '/assets/css/heritage-bling.css',
		array( 'twentytwentyfive-style', 'the-heritage-bling-style' ),
		$css_version
	);

	$search_js_path    = get_stylesheet_directory() . '/assets/js/header-search.js';
	$search_js_version = file_exists( $search_js_path ) ? (string) filemtime( $search_js_path ) : $version;
	wp_enqueue_script(
		'the-heritage-bling-header-search',
		get_stylesheet_directory_uri() . '/assets/js/header-search.js',
		array(),
		$search_js_version,
		true
	);

	$is_catalog_view = (
		( function_exists( 'is_shop' ) && is_shop() ) ||
		( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ||
		(bool) get_query_var( 'hb_collection_type' ) ||
		( is_search() && 'product' === get_query_var( 'post_type' ) )
	);

	if ( $is_catalog_view ) {
		$js_path    = get_stylesheet_directory() . '/assets/js/catalogue-filters.js';
		$js_version = file_exists( $js_path ) ? (string) filemtime( $js_path ) : $version;
		wp_enqueue_script(
			'the-heritage-bling-catalogue-filters',
			get_stylesheet_directory_uri() . '/assets/js/catalogue-filters.js',
			array(),
			$js_version,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'the_heritage_bling_enqueue_styles' );

/**
 * Hides paid flat-rate shipping once free shipping is available for the order.
 *
 * @param array<string, WC_Shipping_Rate> $rates Available shipping rates.
 * @return array<string, WC_Shipping_Rate>
 */
function the_heritage_bling_hide_flat_rate_when_free( $rates ) {
	$free = array();
	foreach ( $rates as $rate_id => $rate ) {
		if ( 'free_shipping' === $rate->get_method_id() ) {
			$free[ $rate_id ] = $rate;
		}
	}
	return ! empty( $free ) ? $free : $rates;
}
add_filter( 'woocommerce_package_rates', 'the_heritage_bling_hide_flat_rate_when_free', 100 );

/**
 * Backward-compatible wrapper returning the primary jewellery collections.
 *
 * @return array<int, array<string, mixed>>
 */
function the_heritage_bling_get_collections() {
	if ( function_exists( 'the_heritage_bling_get_primary_categories' ) ) {
		return the_heritage_bling_get_primary_categories( true );
	}
	return array();
}
