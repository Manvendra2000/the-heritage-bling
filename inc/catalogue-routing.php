<?php
/**
 * Curated collection routing, attribute filtering, canonical term links,
 * 301 redirects, and dynamic faceted counting for The Heritage Bling.
 *
 * Supports three independent discovery paths backed by a single WooCommerce catalogue:
 * - /product-category/<slug>/         (Category)
 * - /shop-by-style/<slug>/            (pa_style attribute)
 * - /shop-by-material/<slug>/         (pa_material attribute, plus pa_finish=oxidised)
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers clean SEO rewrite rules for Style and Material collections.
 *
 * @return void
 */
function the_heritage_bling_register_collection_rewrites() {
	add_rewrite_rule(
		'^shop-by-style/([^/]+)/page/([0-9]+)/?$',
		'index.php?post_type=product&hb_collection_type=style&hb_collection_slug=$matches[1]&paged=$matches[2]',
		'top'
	);
	add_rewrite_rule(
		'^shop-by-style/([^/]+)/?$',
		'index.php?post_type=product&hb_collection_type=style&hb_collection_slug=$matches[1]',
		'top'
	);
	add_rewrite_rule(
		'^shop-by-material/([^/]+)/page/([0-9]+)/?$',
		'index.php?post_type=product&hb_collection_type=material&hb_collection_slug=$matches[1]&paged=$matches[2]',
		'top'
	);
	add_rewrite_rule(
		'^shop-by-material/([^/]+)/?$',
		'index.php?post_type=product&hb_collection_type=material&hb_collection_slug=$matches[1]',
		'top'
	);
}
add_action( 'init', 'the_heritage_bling_register_collection_rewrites', 10 );

/**
 * Registers custom query vars for collection routes and category filtering.
 *
 * @param string[] $vars Existing public query vars.
 * @return string[]
 */
function the_heritage_bling_register_query_vars( $vars ) {
	$vars[] = 'hb_collection_type';
	$vars[] = 'hb_collection_slug';
	$vars[] = 'filter_cat';
	return $vars;
}
add_filter( 'query_vars', 'the_heritage_bling_register_query_vars' );

/**
 * Ensures WooCommerce attribute filters always query authoritative term relationships
 * (avoiding stale results when the async attribute lookup table lags after imports or bulk edits).
 *
 * @return bool
 */
function the_heritage_bling_disable_stale_lookup_clauses() {
	return false;
}
add_filter( 'woocommerce_enable_post_clause_filtering', 'the_heritage_bling_disable_stale_lookup_clauses', 20 );

/**
 * Default WooCommerce layered nav multi-select within a single attribute to OR.
 * Across different attributes, WooCommerce combines filters using AND.
 *
 * @return string
 */
function the_heritage_bling_default_filter_query_type() {
	return 'or';
}
add_filter( 'woocommerce_layered_nav_default_query_type', 'the_heritage_bling_default_filter_query_type' );

/**
 * Resolves the active curated collection context (if viewing /shop-by-style/... or /shop-by-material/...).
 *
 * @return array<string, mixed>|null
 */
function the_heritage_bling_get_active_collection_context() {
	$type = sanitize_key( (string) get_query_var( 'hb_collection_type' ) );
	$slug = sanitize_title( (string) get_query_var( 'hb_collection_slug' ) );

	if ( ! $type || ! $slug ) {
		return null;
	}

	if ( 'style' === $type ) {
		if ( ! taxonomy_exists( 'pa_style' ) ) {
			return null;
		}
		$term = get_term_by( 'slug', $slug, 'pa_style' );
		if ( ! $term instanceof WP_Term ) {
			return null;
		}
		$meta = the_heritage_bling_get_term_default_meta( 'pa_style', $slug );
		return array(
			'type'        => 'style',
			'taxonomy'    => 'pa_style',
			'term'        => $term,
			'slug'        => $slug,
			'eyebrow'     => 'Shop by Style',
			'hub_label'   => 'Shop by Style',
			'hub_url'     => home_url( '/shop-by-style/' ),
			'title'       => $term->name,
			'description' => ! empty( $term->description ) ? $term->description : ( $meta ? $meta['description'] : '' ),
			'url'         => home_url( '/shop-by-style/' . $slug . '/' ),
			'image_url'   => the_heritage_bling_term_image_url( $term, $meta && ! empty( $meta['image'] ) ? $meta['image'] : 'assets/images/jewelry/hero-jewelry.jpg' ),
		);
	}

	if ( 'material' === $type ) {
		// Oxidised Jewellery intentionally maps to pa_finish = oxidised (Finish, not Material).
		if ( 'oxidised-jewellery' === $slug || 'oxidised' === $slug ) {
			if ( ! taxonomy_exists( 'pa_finish' ) ) {
				return null;
			}
			$term = get_term_by( 'slug', 'oxidised', 'pa_finish' );
			if ( ! $term instanceof WP_Term ) {
				return null;
			}
			$meta = the_heritage_bling_get_term_default_meta( 'pa_finish', 'oxidised' );
			return array(
				'type'        => 'material',
				'taxonomy'    => 'pa_finish',
				'term'        => $term,
				'slug'        => 'oxidised-jewellery',
				'eyebrow'     => 'Shop by Finish',
				'hub_label'   => 'Shop by Material',
				'hub_url'     => home_url( '/shop-by-material/' ),
				'title'       => 'Oxidised Jewellery',
				'description' => ! empty( $term->description ) ? $term->description : ( $meta ? $meta['description'] : '' ),
				'url'         => home_url( '/shop-by-material/oxidised-jewellery/' ),
				'image_url'   => the_heritage_bling_term_image_url( $term, 'assets/images/jewelry/oxidised-jewellery.jpg' ),
			);
		}

		if ( ! taxonomy_exists( 'pa_material' ) ) {
			return null;
		}
		$term = get_term_by( 'slug', $slug, 'pa_material' );
		if ( ! $term instanceof WP_Term ) {
			return null;
		}
		$meta = the_heritage_bling_get_term_default_meta( 'pa_material', $slug );
		return array(
			'type'        => 'material',
			'taxonomy'    => 'pa_material',
			'term'        => $term,
			'slug'        => $slug,
			'eyebrow'     => 'Shop by Material',
			'hub_label'   => 'Shop by Material',
			'hub_url'     => home_url( '/shop-by-material/' ),
			'title'       => $term->name,
			'description' => ! empty( $term->description ) ? $term->description : ( $meta ? $meta['description'] : '' ),
			'url'         => home_url( '/shop-by-material/' . $slug . '/' ),
			'image_url'   => the_heritage_bling_term_image_url( $term, $meta && ! empty( $meta['image'] ) ? $meta['image'] : 'assets/images/jewelry/hero-jewelry.jpg' ),
		);
	}

	return null;
}

/**
 * Returns the clean canonical base URL for the current product listing (without filter/sort params).
 *
 * @return string
 */
function the_heritage_bling_get_archive_base_url() {
	$collection = the_heritage_bling_get_active_collection_context();
	if ( $collection ) {
		return $collection['url'];
	}

	if ( is_tax( 'product_cat' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}

	if ( is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			return $shop_url;
		}
	}

	return home_url( '/shop/' );
}

/**
 * Canonicalizes attribute term links to our clean SEO collection URLs.
 *
 * @param string  $termlink Generated term link.
 * @param WP_Term $term     Term object.
 * @param string  $taxonomy Taxonomy slug.
 * @return string
 */
function the_heritage_bling_filter_term_link( $termlink, $term, $taxonomy ) {
	if ( 'pa_style' === $taxonomy ) {
		return home_url( '/shop-by-style/' . $term->slug . '/' );
	}
	if ( 'pa_material' === $taxonomy ) {
		return home_url( '/shop-by-material/' . $term->slug . '/' );
	}
	if ( 'pa_finish' === $taxonomy && 'oxidised' === $term->slug ) {
		return home_url( '/shop-by-material/oxidised-jewellery/' );
	}
	return $termlink;
}
add_filter( 'term_link', 'the_heritage_bling_filter_term_link', 10, 3 );

/**
 * Handles 301 redirects for duplicate raw attribute archives and legacy category slugs.
 *
 * @return void
 */
function the_heritage_bling_handle_collection_redirects() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	// Preserve query string (filters, sorting) when redirecting where appropriate.
	$type = sanitize_key( (string) get_query_var( 'hb_collection_type' ) );
	$slug = sanitize_title( (string) get_query_var( 'hb_collection_slug' ) );

	// Canonicalize /shop-by-material/oxidised/ -> /shop-by-material/oxidised-jewellery/.
	if ( 'material' === $type && 'oxidised' === $slug ) {
		wp_safe_redirect( home_url( '/shop-by-material/oxidised-jewellery/' ), 301 );
		exit;
	}

	// Redirect raw WooCommerce attribute archives to their clean collection landing pages.
	if ( is_tax( 'pa_style' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			wp_safe_redirect( home_url( '/shop-by-style/' . $term->slug . '/' ), 301 );
			exit;
		}
	}

	if ( is_tax( 'pa_material' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			wp_safe_redirect( home_url( '/shop-by-material/' . $term->slug . '/' ), 301 );
			exit;
		}
	}

	if ( is_tax( 'pa_finish', 'oxidised' ) ) {
		wp_safe_redirect( home_url( '/shop-by-material/oxidised-jewellery/' ), 301 );
		exit;
	}

	// Redirect legacy theme category URLs ONLY if no real product_cat exists with that slug.
	if ( is_404() && isset( $_SERVER['REQUEST_URI'] ) ) {
		$request_path = wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
		$legacy_map   = array(
			'/product-category/sterling-silver/'    => '/shop-by-material/925-sterling-silver/',
			'/product-category/german-silver/'      => '/shop-by-material/german-silver/',
			'/product-category/oxidised-jewellery/' => '/shop-by-material/oxidised-jewellery/',
			'/product-category/fashion-jewellery/'  => '/shop/',
		);

		$normalized = trailingslashit( (string) $request_path );
		if ( isset( $legacy_map[ $normalized ] ) ) {
			$legacy_slug = basename( untrailingslashit( $normalized ) );
			if ( ! get_term_by( 'slug', $legacy_slug, 'product_cat' ) ) {
				wp_safe_redirect( home_url( $legacy_map[ $normalized ] ), 301 );
				exit;
			}
		}
	}
}
add_action( 'template_redirect', 'the_heritage_bling_handle_collection_redirects', 1 );

/**
 * Parses all active user-selected filter parameters from $_GET.
 *
 * @return array<string, string[]> Map of taxonomy => selected slugs.
 */
function the_heritage_bling_get_active_filters() {
	$filters   = array();
	$attr_keys = array( 'material', 'finish', 'style', 'stone' );

	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	foreach ( $attr_keys as $attr_key ) {
		$param = 'filter_' . $attr_key;
		$tax   = 'pa_' . $attr_key;
		if ( ! taxonomy_exists( $tax ) || empty( $_GET[ $param ] ) || ! is_string( $_GET[ $param ] ) ) {
			continue;
		}
		$raw   = explode( ',', wp_unslash( $_GET[ $param ] ) );
		$slugs = array_values( array_unique( array_filter( array_map( 'sanitize_title', $raw ) ) ) );
		if ( ! empty( $slugs ) ) {
			$filters[ $tax ] = $slugs;
		}
	}

	if ( ! is_tax( 'product_cat' ) && taxonomy_exists( 'product_cat' ) && ! empty( $_GET['filter_cat'] ) && is_string( $_GET['filter_cat'] ) ) {
		$raw   = explode( ',', wp_unslash( $_GET['filter_cat'] ) );
		$slugs = array_values( array_unique( array_filter( array_map( 'sanitize_title', $raw ) ) ) );
		if ( ! empty( $slugs ) ) {
			$filters['product_cat'] = $slugs;
		}
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	return $filters;
}

/**
 * Checks whether the current listing URL has any filter or sorting query params.
 *
 * @return bool
 */
function the_heritage_bling_has_filter_or_sort_params() {
	if ( ! empty( the_heritage_bling_get_active_filters() ) ) {
		return true;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( ! empty( $_GET['orderby'] ) || ! empty( $_GET['min_price'] ) || ! empty( $_GET['max_price'] ) ) {
		return true;
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
	return false;
}

/**
 * Builds the base scope tax_query clause for the current archive/collection.
 *
 * @return array<int, array<string, mixed>>
 */
function the_heritage_bling_get_base_scope_tax_query() {
	$clauses    = array();
	$collection = the_heritage_bling_get_active_collection_context();

	if ( $collection && isset( $collection['term'] ) && $collection['term'] instanceof WP_Term ) {
		$clauses[] = array(
			'taxonomy' => $collection['taxonomy'],
			'field'    => 'slug',
			'terms'    => array( $collection['term']->slug ),
			'operator' => 'IN',
		);
		return $clauses;
	}

	if ( is_tax( 'product_cat' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$clauses[] = array(
				'taxonomy'         => 'product_cat',
				'field'            => 'term_id',
				'terms'            => array( (int) $term->term_id ),
				'include_children' => true,
			);
		}
		return $clauses;
	}

	if ( is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$clauses[] = array(
				'taxonomy' => $term->taxonomy,
				'field'    => 'term_id',
				'terms'    => array( (int) $term->term_id ),
			);
		}
	}

	return $clauses;
}

/**
 * Applies curated Style / Material collection scope and category filter to the main product query.
 *
 * @param WP_Query $query Main WP_Query instance.
 * @return void
 */
function the_heritage_bling_modify_product_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$collection_type = sanitize_key( (string) $query->get( 'hb_collection_type' ) );
	$collection_slug = sanitize_title( (string) $query->get( 'hb_collection_slug' ) );

	if ( $collection_type && $collection_slug ) {
		$collection = the_heritage_bling_get_active_collection_context();

		if ( ! $collection ) {
			$query->set_404();
			status_header( 404 );
			return;
		}

		// Ensure WooCommerce treats this as a product archive query (sorting, pagination, notices).
		$query->is_archive           = true;
		$query->is_post_type_archive = true;
		$query->is_home              = false;
		$query->set( 'post_type', 'product' );

		$tax_query = $query->get( 'tax_query' );
		if ( ! is_array( $tax_query ) ) {
			$tax_query = array();
		}
		$tax_query[] = array(
			'taxonomy' => $collection['taxonomy'],
			'field'    => 'slug',
			'terms'    => array( $collection['term']->slug ),
			'operator' => 'IN',
		);
		$query->set( 'tax_query', $tax_query );

		// Apply WooCommerce catalog ordering & layered nav filters cleanly.
		if ( function_exists( 'WC' ) && WC()->query ) {
			WC()->query->product_query( $query );
		}
	}

	// Apply multi-category and global attribute filters authoritatively via tax_query
	// (OR within each attribute/category, AND across different filter groups).
	$is_wc_listing = $query->is_post_type_archive( 'product' ) || $query->is_tax( 'product_cat' ) || $query->is_tax( get_object_taxonomies( 'product' ) );
	if ( $is_wc_listing ) {
		$active_filters = the_heritage_bling_get_active_filters();
		if ( ! empty( $active_filters ) ) {
			$tax_query = $query->get( 'tax_query' );
			if ( ! is_array( $tax_query ) ) {
				$tax_query = array();
			}
			foreach ( $active_filters as $filter_tax => $filter_slugs ) {
				if ( 'product_cat' === $filter_tax && $query->is_tax( 'product_cat' ) ) {
					continue;
				}
				// Avoid adding a duplicate clause if WC_Query already injected the exact same filter.
				$already_added = false;
				foreach ( $tax_query as $existing_clause ) {
					if (
						is_array( $existing_clause ) &&
						isset( $existing_clause['taxonomy'], $existing_clause['terms'] ) &&
						$existing_clause['taxonomy'] === $filter_tax &&
						(array) $existing_clause['terms'] === $filter_slugs
					) {
						$already_added = true;
						break;
					}
				}
				if ( $already_added ) {
					continue;
				}
				$tax_query[] = array(
					'taxonomy'         => $filter_tax,
					'field'            => 'slug',
					'terms'            => $filter_slugs,
					'operator'         => 'IN',
					'include_children' => ( 'product_cat' === $filter_tax ),
				);
			}
			$query->set( 'tax_query', $tax_query );
		}
	}
}
add_action( 'pre_get_posts', 'the_heritage_bling_modify_product_query', 20 );

/**
 * Ensures WooCommerce's is_shop() / archive product template applies cleanly to custom collection routes.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function the_heritage_bling_collection_template_loader( $template ) {
	if ( get_query_var( 'hb_collection_type' ) && get_query_var( 'hb_collection_slug' ) && ! is_404() ) {
		$archive_block = locate_block_template( $template, 'archive-product', array( 'archive-product.html' ) );
		if ( $archive_block ) {
			return $archive_block;
		}
	}
	return $template;
}
add_filter( 'template_include', 'the_heritage_bling_collection_template_loader', 99 );

/**
 * Returns dynamic faceted filter groups with live counts scoped to the current listing.
 *
 * Counts are cross-filtered: each facet counts matching products given the base scope
 * plus all OTHER currently active filter groups.
 *
 * @return array<int, array<string, mixed>>
 */
function the_heritage_bling_get_filter_facets() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$active_filters = the_heritage_bling_get_active_filters();
	$base_clauses   = the_heritage_bling_get_base_scope_tax_query();
	$is_cat_archive = is_tax( 'product_cat' );

	// Exclude catalog-hidden products just like WooCommerce's storefront queries.
	$visibility_clause = array();
	if ( taxonomy_exists( 'product_visibility' ) ) {
		$visibility_clause[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'exclude-from-catalog' ),
			'operator' => 'NOT IN',
		);
	}

	$facet_definitions = array();

	if ( ! $is_cat_archive ) {
		$facet_definitions[] = array(
			'param'       => 'filter_cat',
			'taxonomy'    => 'product_cat',
			'label'       => 'Category',
			'parent_only' => true,
		);
	}

	// Load all global attributes dynamically from WooCommerce in preferred order.
	$preferred_order = array( 'material', 'finish', 'style', 'stone' );
	$wc_attrs        = function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : array();
	$attrs_by_name   = array();

	foreach ( $wc_attrs as $attr ) {
		$attrs_by_name[ $attr->attribute_name ] = $attr;
	}

	$ordered_names = array_values( array_unique( array_merge( $preferred_order, array_keys( $attrs_by_name ) ) ) );
	foreach ( $ordered_names as $attr_name ) {
		if ( ! isset( $attrs_by_name[ $attr_name ] ) ) {
			continue;
		}
		$attr     = $attrs_by_name[ $attr_name ];
		$taxonomy = wc_attribute_taxonomy_name( $attr_name );
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		$facet_definitions[] = array(
			'param'       => 'filter_' . $attr_name,
			'taxonomy'    => $taxonomy,
			'label'       => $attr->attribute_label,
			'parent_only' => false,
		);
	}

	$facets = array();

	foreach ( $facet_definitions as $facet_def ) {
		$taxonomy = $facet_def['taxonomy'];
		$selected = isset( $active_filters[ $taxonomy ] ) ? $active_filters[ $taxonomy ] : array();

		// Build product ID set matching base scope + all OTHER active filter dimensions.
		$tax_query = array_merge( array( 'relation' => 'AND' ), $base_clauses, $visibility_clause );
		foreach ( $active_filters as $other_tax => $other_slugs ) {
			if ( $other_tax === $taxonomy ) {
				continue;
			}
			$tax_query[] = array(
				'taxonomy'         => $other_tax,
				'field'            => 'slug',
				'terms'            => $other_slugs,
				'operator'         => 'IN',
				'include_children' => ( 'product_cat' === $other_tax ),
			);
		}

		$product_ids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'tax_query'      => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			)
		);

		$term_args = array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
		);
		if ( ! empty( $facet_def['parent_only'] ) ) {
			$term_args['parent'] = 0;
		}
		$all_terms = get_terms( $term_args );
		if ( is_wp_error( $all_terms ) || empty( $all_terms ) ) {
			continue;
		}

		// Map term counts from the scoped product ID set.
		$counts_by_term_id = array();
		if ( ! empty( $product_ids ) ) {
			$assigned = wp_get_object_terms(
				$product_ids,
				$taxonomy,
				array( 'fields' => 'all_with_object_id' )
			);
			if ( ! is_wp_error( $assigned ) ) {
				$seen_pairs = array();
				foreach ( $assigned as $rel ) {
					$term_id = (int) $rel->term_id;

					// Roll subcategory assignments up to their top-level parent for the Category facet.
					if ( ! empty( $facet_def['parent_only'] ) && (int) $rel->parent > 0 ) {
						$ancestors = get_ancestors( $term_id, 'product_cat', 'taxonomy' );
						if ( ! empty( $ancestors ) ) {
							$term_id = (int) end( $ancestors );
						}
					}

					$pair_key = $term_id . ':' . (int) $rel->object_id;
					if ( isset( $seen_pairs[ $pair_key ] ) ) {
						continue;
					}
					$seen_pairs[ $pair_key ] = true;
					$counts_by_term_id[ $term_id ] = isset( $counts_by_term_id[ $term_id ] ) ? $counts_by_term_id[ $term_id ] + 1 : 1;
				}
			}
		}

		$options = array();
		foreach ( $all_terms as $term ) {
			if ( 'product_cat' === $taxonomy && 'uncategorized' === $term->slug ) {
				continue;
			}
			$count       = isset( $counts_by_term_id[ (int) $term->term_id ] ) ? $counts_by_term_id[ (int) $term->term_id ] : 0;
			$is_selected = in_array( $term->slug, $selected, true );

			// Dynamically show only terms relevant to the current listing (always keeping active selections visible).
			if ( 0 === $count && ! $is_selected ) {
				continue;
			}

			$options[] = array(
				'term_id'  => (int) $term->term_id,
				'name'     => $term->name,
				'slug'     => $term->slug,
				'count'    => $count,
				'selected' => $is_selected,
			);
		}

		if ( ! empty( $options ) ) {
			$facets[] = array(
				'param'    => $facet_def['param'],
				'taxonomy' => $taxonomy,
				'label'    => $facet_def['label'],
				'options'  => $options,
				'selected' => $selected,
			);
		}
	}

	return $facets;
}

/**
 * Builds a URL toggling a single filter value while resetting pagination to page 1.
 *
 * @param string $param Param name (e.g. filter_material).
 * @param string $slug  Term slug to add or remove.
 * @return string
 */
function the_heritage_bling_toggle_filter_url( $param, $slug ) {
	$base_url = the_heritage_bling_get_archive_base_url();
	$args     = array();

	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	foreach ( $_GET as $key => $val ) {
		if ( ! is_string( $val ) ) {
			continue;
		}
		$clean_key = sanitize_key( $key );
		if ( in_array( $clean_key, array( 'paged', 'product-page', 'add-to-cart' ), true ) ) {
			continue;
		}
		$args[ $clean_key ] = sanitize_text_field( wp_unslash( $val ) );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	$current = isset( $args[ $param ] ) ? array_filter( array_map( 'sanitize_title', explode( ',', $args[ $param ] ) ) ) : array();
	if ( in_array( $slug, $current, true ) ) {
		$current = array_values( array_diff( $current, array( $slug ) ) );
	} else {
		$current[] = $slug;
	}

	if ( empty( $current ) ) {
		unset( $args[ $param ] );
	} else {
		$args[ $param ] = implode( ',', $current );
	}

	return empty( $args ) ? $base_url : add_query_arg( $args, $base_url );
}
