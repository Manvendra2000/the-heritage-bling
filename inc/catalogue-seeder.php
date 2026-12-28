<?php
/**
 * Idempotent provisioning for Heritage Bling categories, WooCommerce global attributes,
 * default SEO term metadata, and Shop-by hub pages.
 *
 * Never deletes or duplicates existing terms, never overwrites manual WP Admin edits,
 * and never assigns attributes to products automatically.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'THE_HERITAGE_BLING_CATALOGUE_SEED_VERSION', '1.0.0' );

/**
 * Ensures a taxonomy term exists without overwriting customized term data.
 *
 * @param string               $taxonomy Taxonomy slug.
 * @param array<string, mixed> $def      Term definition array.
 * @param int                  $parent   Optional parent term ID.
 * @return int Term ID or 0 on failure.
 */
function the_heritage_bling_ensure_term( $taxonomy, $def, $parent = 0 ) {
	$existing = get_term_by( 'slug', $def['slug'], $taxonomy );

	if ( $existing instanceof WP_Term ) {
		$term_id = (int) $existing->term_id;

		// Populate empty description only — preserve any manual edits.
		if ( empty( trim( $existing->description ) ) && ! empty( $def['description'] ) ) {
			wp_update_term(
				$term_id,
				$taxonomy,
				array( 'description' => $def['description'] )
			);
		}
	} else {
		$inserted = wp_insert_term(
			$def['name'],
			$taxonomy,
			array(
				'slug'        => $def['slug'],
				'description' => isset( $def['description'] ) ? $def['description'] : '',
				'parent'      => (int) $parent,
			)
		);

		if ( is_wp_error( $inserted ) ) {
			if ( isset( $inserted->error_data['term_exists'] ) ) {
				$term_id = (int) $inserted->error_data['term_exists'];
			} else {
				return 0;
			}
		} else {
			$term_id = (int) $inserted['term_id'];
		}
	}

	// Populate empty SEO term meta only.
	if ( $term_id > 0 ) {
		if ( ! empty( $def['seo_title'] ) && '' === (string) get_term_meta( $term_id, '_hb_seo_title', true ) ) {
			update_term_meta( $term_id, '_hb_seo_title', $def['seo_title'] );
		}
		if ( ! empty( $def['seo_description'] ) && '' === (string) get_term_meta( $term_id, '_hb_seo_description', true ) ) {
			update_term_meta( $term_id, '_hb_seo_description', $def['seo_description'] );
		}
	}

	return $term_id;
}

/**
 * Ensures the 3 Shop-by hub pages exist as editable WordPress pages.
 *
 * @return void
 */
function the_heritage_bling_seed_hub_pages() {
	$hub_pages = array(
		array(
			'slug'    => 'shop-by-category',
			'title'   => 'Shop by Category',
			'content' => '<!-- wp:shortcode -->[hb_shop_by_category show_intro="1" show_subcategories="1"]<!-- /wp:shortcode -->',
			'seo_t'   => 'Shop Jewellery by Category | The Heritage Bling',
			'seo_d'   => 'Browse all 8 Heritage Bling jewellery categories: Rings, Earrings, Necklaces, Bracelets, Anklets, Bangles, Hairpins, and Armlets.',
		),
		array(
			'slug'    => 'shop-by-style',
			'title'   => 'Shop by Style',
			'content' => '<!-- wp:shortcode -->[hb_shop_by_style show_intro="1" show_all="1"]<!-- /wp:shortcode -->',
			'seo_t'   => 'Shop Jewellery by Style – Jaipur, Rajputi, Kundan & More | The Heritage Bling',
			'seo_d'   => 'Explore curated jewellery styles across categories: Jaipur, Rajputi, Kundan, Polki, Turkish, Korean, Traditional Indian, and Contemporary designs.',
		),
		array(
			'slug'    => 'shop-by-material',
			'title'   => 'Shop by Material',
			'content' => '<!-- wp:shortcode -->[hb_shop_by_material show_intro="1"]<!-- /wp:shortcode -->',
			'seo_t'   => 'Shop Jewellery by Material & Finish | The Heritage Bling',
			'seo_d'   => 'Discover handcrafted jewellery across 925 Sterling Silver, German Silver, Brass, and antique Oxidised Jewellery finishes.',
		),
	);

	foreach ( $hub_pages as $hub ) {
		$existing = get_page_by_path( $hub['slug'], OBJECT, 'page' );
		if ( $existing instanceof WP_Post ) {
			$page_id = (int) $existing->ID;
		} else {
			$inserted = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_name'    => $hub['slug'],
					'post_title'   => $hub['title'],
					'post_content' => $hub['content'],
					'post_status'  => 'publish',
					'post_author'  => 1,
				),
				true
			);
			$page_id = is_wp_error( $inserted ) ? 0 : (int) $inserted;
		}

		if ( $page_id > 0 ) {
			if ( '' === (string) get_post_meta( $page_id, '_hb_seo_title', true ) ) {
				update_post_meta( $page_id, '_hb_seo_title', $hub['seo_t'] );
			}
			if ( '' === (string) get_post_meta( $page_id, '_hb_seo_description', true ) ) {
				update_post_meta( $page_id, '_hb_seo_description', $hub['seo_d'] );
			}
		}
	}
}

/**
 * Seeds categories, subcategories, WooCommerce global attributes, attribute terms,
 * and hub pages idempotently.
 *
 * @param bool $force Force re-running even if seed version matches.
 * @return void
 */
function the_heritage_bling_seed_catalogue( $force = false ) {
	if ( ! class_exists( 'WooCommerce' ) || ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}

	if ( ! $force && THE_HERITAGE_BLING_CATALOGUE_SEED_VERSION === get_option( 'the_heritage_bling_catalogue_seed_version' ) ) {
		return;
	}

	// 1. Seed 8 primary categories and their subcategories.
	$menu_order = 1;
	foreach ( the_heritage_bling_category_definitions() as $cat_def ) {
		$parent_id = the_heritage_bling_ensure_term( 'product_cat', $cat_def, 0 );
		if ( $parent_id > 0 ) {
			if ( '' === (string) get_term_meta( $parent_id, 'order', true ) ) {
				update_term_meta( $parent_id, 'order', $menu_order );
			}
			++$menu_order;

			$child_order = 1;
			foreach ( $cat_def['children'] as $child_def ) {
				$child_id = the_heritage_bling_ensure_term( 'product_cat', $child_def, $parent_id );
				if ( $child_id > 0 && '' === (string) get_term_meta( $child_id, 'order', true ) ) {
					update_term_meta( $child_id, 'order', $child_order );
				}
				++$child_order;
			}
		}
	}

	// 2. Seed 4 WooCommerce global product attributes and their terms.
	$attributes_created = false;
	foreach ( the_heritage_bling_attribute_definitions() as $slug => $attr_def ) {
		$tax_name = wc_attribute_taxonomy_name( $slug );

		if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
			$result = wc_create_attribute(
				array(
					'name'         => $attr_def['label'],
					'slug'         => $slug,
					'type'         => 'select',
					'order_by'     => 'menu_order',
					'has_archives' => true,
				)
			);
			if ( ! is_wp_error( $result ) ) {
				$attributes_created = true;
			}
		}

		// Register taxonomy immediately for current request if WooCommerce hasn't yet.
		if ( ! taxonomy_exists( $tax_name ) ) {
			register_taxonomy(
				$tax_name,
				array( 'product' ),
				array(
					'hierarchical' => false,
					'label'        => $attr_def['label'],
					'show_ui'      => true,
					'query_var'    => true,
					'rewrite'      => array( 'slug' => $slug ),
				)
			);
		}

		$term_order = 1;
		foreach ( $attr_def['terms'] as $term_def ) {
			$term_id = the_heritage_bling_ensure_term( $tax_name, $term_def, 0 );
			if ( $term_id > 0 && '' === (string) get_term_meta( $term_id, 'order', true ) ) {
				update_term_meta( $term_id, 'order', $term_order );
			}
			++$term_order;
		}
	}

	if ( $attributes_created ) {
		delete_transient( 'wc_attribute_taxonomies' );
		if ( class_exists( 'WC_Cache_Helper' ) ) {
			WC_Cache_Helper::invalidate_cache_group( 'woocommerce-attributes' );
		}
	}

	// 3. Seed Shop-by hub pages.
	the_heritage_bling_seed_hub_pages();

	// 4. Register rewrite rules and flush once.
	if ( function_exists( 'the_heritage_bling_register_collection_rewrites' ) ) {
		the_heritage_bling_register_collection_rewrites();
	}
	flush_rewrite_rules( false );

	update_option( 'the_heritage_bling_catalogue_seed_version', THE_HERITAGE_BLING_CATALOGUE_SEED_VERSION );
}
add_action( 'init', 'the_heritage_bling_seed_catalogue', 30 );
add_action( 'after_switch_theme', static function () {
	the_heritage_bling_seed_catalogue( true );
}, 30 );
