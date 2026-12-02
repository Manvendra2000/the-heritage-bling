<?php
/**
 * The Heritage Bling child theme functions and definitions.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme supports for WooCommerce.
 *
 * @return void
 */
function the_heritage_bling_setup() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'the_heritage_bling_setup' );

/**
 * Enqueues child theme and storefront stylesheets.
 *
 * @return void
 */
function the_heritage_bling_enqueue_styles() {
	$version = wp_get_theme()->get( 'Version' );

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
		$version
	);
}
add_action( 'wp_enqueue_scripts', 'the_heritage_bling_enqueue_styles' );

/**
 * Returns default metadata for the four signature Heritage Bling collections.
 *
 * @return array<int, array<string, string>>
 */
function the_heritage_bling_default_collections() {
	return array(
		array(
			'name'        => 'Sterling Silver',
			'slug'        => 'sterling-silver',
			'tagline'     => '925 Fine Silver',
			'description' => 'Timeless 925 sterling silver rings, chains, bracelets, and minimal everyday heirlooms.',
			'image'       => 'assets/images/jewelry/sterling-silver.jpg',
		),
		array(
			'name'        => 'German Silver',
			'slug'        => 'german-silver',
			'tagline'     => 'Artisan Heritage',
			'description' => 'Handcrafted German silver chokers, statement cuffs, and tribal-inspired silhouettes.',
			'image'       => 'assets/images/jewelry/german-silver.jpg',
		),
		array(
			'name'        => 'Oxidised Jewellery',
			'slug'        => 'oxidised-jewellery',
			'tagline'     => 'Antique Craft',
			'description' => 'Intricate antique-finish oxidised jhumkas, chandbalis, and bold ethnic sets.',
			'image'       => 'assets/images/jewelry/oxidised-jewellery.jpg',
		),
		array(
			'name'        => 'Fashion Jewellery',
			'slug'        => 'fashion-jewellery',
			'tagline'     => 'Modern Statement',
			'description' => 'Contemporary gold-toned and crystal-accented pieces curated for modern celebrations.',
			'image'       => 'assets/images/jewelry/fashion-jewellery.jpg',
		),
	);
}

/**
 * Builds a single formatted collection item from defaults and an optional WooCommerce term.
 *
 * @param array<string, string> $fallback Default collection fields.
 * @param WP_Term|null          $term     Optional product_cat term.
 * @return array<string, string>
 */
function the_heritage_bling_format_collection( $fallback, $term = null ) {
	$slug      = $term ? $term->slug : $fallback['slug'];
	$image_url = get_stylesheet_directory_uri() . '/' . ltrim( $fallback['image'], '/' );
	$url       = home_url( '/product-category/' . $slug . '/' );

	if ( $term ) {
		$term_link = get_term_link( $term );
		if ( ! is_wp_error( $term_link ) ) {
			$url = $term_link;
		}

		$thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
		if ( $thumb_id ) {
			$uploaded_url = wp_get_attachment_image_url( (int) $thumb_id, 'large' );
			if ( $uploaded_url ) {
				$image_url = $uploaded_url;
			}
		}
	}

	return array(
		'name'        => $term ? $term->name : $fallback['name'],
		'slug'        => $slug,
		'tagline'     => $fallback['tagline'],
		'description' => ( $term && ! empty( $term->description ) ) ? $term->description : $fallback['description'],
		'image_url'   => $image_url,
		'url'         => $url,
	);
}

/**
 * Returns collections backed by WooCommerce product_cat with fallback metadata.
 *
 * @return array<int, array<string, string>>
 */
function the_heritage_bling_get_collections() {
	$defaults      = the_heritage_bling_default_collections();
	$terms_by_slug = array();

	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);

		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( 'uncategorized' === $term->slug ) {
					continue;
				}
				$terms_by_slug[ $term->slug ] = $term;
			}
		}
	}

	$results = array();

	// Keep the four signature collections first, enriched with live WooCommerce category data when present.
	foreach ( $defaults as $item ) {
		$slug      = $item['slug'];
		$term      = isset( $terms_by_slug[ $slug ] ) ? $terms_by_slug[ $slug ] : null;
		$results[] = the_heritage_bling_format_collection( $item, $term );
		unset( $terms_by_slug[ $slug ] );
	}

	// Append any additional product categories created in WP Admin.
	foreach ( $terms_by_slug as $term ) {
		$results[] = the_heritage_bling_format_collection(
			array(
				'name'        => $term->name,
				'slug'        => $term->slug,
				'tagline'     => __( 'Signature Collection', 'the-heritage-bling' ),
				'description' => $term->description,
				'image'       => 'assets/images/jewelry/hero-jewelry.jpg',
			),
			$term
		);
	}

	return $results;
}
