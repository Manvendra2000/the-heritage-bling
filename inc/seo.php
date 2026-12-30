<?php
/**
 * Lightweight, conflict-free SEO layer for The Heritage Bling.
 *
 * Auto-yields metadata/canonical output if Yoast SEO, Rank Math, or AIOSEO is installed.
 * Adds editable SEO Title and Meta Description fields in WP Admin for product categories
 * and global attribute terms, outputs accurate canonicals, prevents indexing of thin
 * filtered parameter URLs, and adds BreadcrumbList JSON-LD schema.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns true when a dedicated SEO plugin is active.
 *
 * @return bool
 */
function the_heritage_bling_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Taxonomies that receive editable SEO title/description fields in WP Admin.
 *
 * @return string[]
 */
function the_heritage_bling_seo_taxonomies() {
	return array( 'product_cat', 'pa_material', 'pa_finish', 'pa_style', 'pa_stone' );
}

/**
 * Registers SEO meta fields on WooCommerce category and attribute edit forms.
 *
 * @return void
 */
function the_heritage_bling_register_seo_term_fields() {
	foreach ( the_heritage_bling_seo_taxonomies() as $taxonomy ) {
		add_action( $taxonomy . '_edit_form_fields', 'the_heritage_bling_render_term_seo_fields', 20, 2 );
		add_action( 'edited_' . $taxonomy, 'the_heritage_bling_save_term_seo_fields', 10, 2 );
	}
}
add_action( 'init', 'the_heritage_bling_register_seo_term_fields', 40 );

/**
 * Renders SEO Title and Meta Description inputs on term edit screens.
 *
 * @param WP_Term $term     Term object.
 * @param string  $taxonomy Taxonomy slug.
 * @return void
 */
function the_heritage_bling_render_term_seo_fields( $term, $taxonomy ) {
	$seo_title = (string) get_term_meta( $term->term_id, '_hb_seo_title', true );
	$seo_desc  = (string) get_term_meta( $term->term_id, '_hb_seo_description', true );
	wp_nonce_field( 'hb_save_term_seo_' . $term->term_id, 'hb_term_seo_nonce' );
	?>
	<tr class="form-field">
		<th scope="row"><label for="hb-seo-title">SEO Title</label></th>
		<td>
			<input name="hb_seo_title" id="hb-seo-title" type="text" value="<?php echo esc_attr( $seo_title ); ?>" class="large-text" />
			<p class="description">Optional custom &lt;title&gt; for search engines (recommended 50&ndash;65 characters).</p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="hb-seo-description">SEO Meta Description</label></th>
		<td>
			<textarea name="hb_seo_description" id="hb-seo-description" rows="3" class="large-text"><?php echo esc_textarea( $seo_desc ); ?></textarea>
			<p class="description">Optional meta description shown in search snippets (recommended 120&ndash;160 characters).</p>
		</td>
	</tr>
	<?php
}

/**
 * Saves SEO Title and Meta Description on term update.
 *
 * @param int $term_id Term ID.
 * @param int $tt_id   Term taxonomy ID.
 * @return void
 */
function the_heritage_bling_save_term_seo_fields( $term_id, $tt_id ) {
	if (
		! isset( $_POST['hb_term_seo_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hb_term_seo_nonce'] ) ), 'hb_save_term_seo_' . $term_id )
	) {
		return;
	}

	if ( ! current_user_can( 'manage_product_terms' ) && ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( isset( $_POST['hb_seo_title'] ) ) {
		update_term_meta( $term_id, '_hb_seo_title', sanitize_text_field( wp_unslash( $_POST['hb_seo_title'] ) ) );
	}
	if ( isset( $_POST['hb_seo_description'] ) ) {
		update_term_meta( $term_id, '_hb_seo_description', sanitize_textarea_field( wp_unslash( $_POST['hb_seo_description'] ) ) );
	}
}

/**
 * Computes SEO title, meta description, canonical URL, and robots policy for the current view.
 *
 * @return array<string, string>
 */
function the_heritage_bling_get_current_seo_meta() {
	$collection = function_exists( 'the_heritage_bling_get_active_collection_context' )
		? the_heritage_bling_get_active_collection_context()
		: null;

	$seo_title   = '';
	$seo_desc    = '';
	$canonical   = '';
	$robots      = '';
	$og_image    = get_stylesheet_directory_uri() . '/assets/images/jewelry/hero-jewelry.jpg';
	$is_filtered = function_exists( 'the_heritage_bling_has_filter_or_sort_params' ) && the_heritage_bling_has_filter_or_sort_params();

	if ( $collection && isset( $collection['term'] ) && $collection['term'] instanceof WP_Term ) {
		$term      = $collection['term'];
		$seo_title = (string) get_term_meta( $term->term_id, '_hb_seo_title', true );
		$seo_desc  = (string) get_term_meta( $term->term_id, '_hb_seo_description', true );
		if ( ! $seo_title ) {
			$seo_title = $collection['title'] . ' | The Heritage Bling';
		}
		if ( ! $seo_desc ) {
			$seo_desc = wp_strip_all_tags( $collection['description'] );
		}
		$canonical = $collection['url'];
		$og_image  = $collection['image_url'];
		if ( $is_filtered ) {
			$robots = 'noindex, follow';
		}
	} elseif ( is_tax( the_heritage_bling_seo_taxonomies() ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$seo_title = (string) get_term_meta( $term->term_id, '_hb_seo_title', true );
			$seo_desc  = (string) get_term_meta( $term->term_id, '_hb_seo_description', true );
			if ( ! $seo_title ) {
				$seo_title = $term->name . ' Jewellery | The Heritage Bling';
			}
			if ( ! $seo_desc && ! empty( $term->description ) ) {
				$seo_desc = wp_strip_all_tags( $term->description );
			}
			$link      = get_term_link( $term );
			$canonical = is_wp_error( $link ) ? '' : $link;
			$meta_def  = function_exists( 'the_heritage_bling_get_term_default_meta' ) ? the_heritage_bling_get_term_default_meta( $term->taxonomy, $term->slug ) : null;
			$og_image  = the_heritage_bling_term_image_url( $term, $meta_def && ! empty( $meta_def['image'] ) ? $meta_def['image'] : 'assets/images/jewelry/hero-jewelry.jpg' );
			if ( $is_filtered ) {
				$robots = 'noindex, follow';
			}
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$seo_title = 'Shop All Jewellery – Handcrafted Indian & Modern | The Heritage Bling';
		$seo_desc  = 'Browse the complete Heritage Bling jewellery catalogue. Filter rings, earrings, necklaces, bracelets, anklets, bangles, hairpins, and armlets by material, finish, style, and stone.';
		$canonical = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
		if ( $is_filtered ) {
			$robots = 'noindex, follow';
		}
	} elseif ( is_singular( 'page' ) ) {
		$post_id   = get_queried_object_id();
		$seo_title = (string) get_post_meta( $post_id, '_hb_seo_title', true );
		$seo_desc  = (string) get_post_meta( $post_id, '_hb_seo_description', true );
		$canonical = get_permalink( $post_id );
	} elseif ( is_front_page() || is_home() ) {
		$seo_title = 'The Heritage Bling – Handcrafted Jaipur, Silver & Heritage Jewellery';
		$seo_desc  = 'Discover handcrafted rings, earrings, necklaces, bracelets, anklets, bangles, hairpins, and armlets across 925 sterling silver, German silver, brass, and oxidised finishes.';
		$canonical = home_url( '/' );
	} elseif ( is_search() ) {
		$robots = 'noindex, follow';
	}

	return array(
		'title'       => trim( $seo_title ),
		'description' => trim( wp_trim_words( $seo_desc, 30, '…' ) ),
		'canonical'   => $canonical,
		'robots'      => $robots,
		'og_image'    => $og_image,
	);
}

/**
 * Overrides the document <title> when custom SEO title is configured.
 *
 * @param string $title Existing title.
 * @return string
 */
function the_heritage_bling_filter_document_title( $title ) {
	if ( the_heritage_bling_has_seo_plugin() ) {
		return $title;
	}
	$meta = the_heritage_bling_get_current_seo_meta();
	return ! empty( $meta['title'] ) ? $meta['title'] : $title;
}
add_filter( 'pre_get_document_title', 'the_heritage_bling_filter_document_title', 20 );

/**
 * Replaces core robots tag on filtered product archives to avoid thin duplicate indexing.
 *
 * @param array<string, bool|string> $robots Robots directives.
 * @return array<string, bool|string>
 */
function the_heritage_bling_filter_wp_robots( $robots ) {
	if ( the_heritage_bling_has_seo_plugin() ) {
		return $robots;
	}
	$meta = the_heritage_bling_get_current_seo_meta();
	if ( 'noindex, follow' === $meta['robots'] ) {
		unset( $robots['index'], $robots['nofollow'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'the_heritage_bling_filter_wp_robots', 20 );

/**
 * Outputs meta description, canonical URL, OpenGraph metadata, and BreadcrumbList schema.
 *
 * @return void
 */
function the_heritage_bling_output_seo_head() {
	if ( the_heritage_bling_has_seo_plugin() ) {
		return;
	}

	$meta = the_heritage_bling_get_current_seo_meta();

	if ( ! empty( $meta['description'] ) ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $meta['description'] ) );
	}

	if ( ! empty( $meta['canonical'] ) ) {
		// Remove default core rel_canonical on singular pages to avoid duplicate tags.
		if ( is_singular() ) {
			remove_action( 'wp_head', 'rel_canonical' );
		}
		printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( $meta['canonical'] ) );
	}

	if ( ! empty( $meta['title'] ) ) {
		printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $meta['title'] ) );
		printf( '<meta property="og:type" content="%s" />' . "\n", is_singular( 'product' ) ? 'product' : 'website' );
	}
	if ( ! empty( $meta['description'] ) ) {
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $meta['description'] ) );
	}
	if ( ! empty( $meta['canonical'] ) ) {
		printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $meta['canonical'] ) );
	}
	if ( ! empty( $meta['og_image'] ) ) {
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $meta['og_image'] ) );
	}

	// BreadcrumbList JSON-LD on product category, style, and material archives.
	$crumbs     = array();
	$collection = function_exists( 'the_heritage_bling_get_active_collection_context' )
		? the_heritage_bling_get_active_collection_context()
		: null;

	if ( $collection ) {
		$crumbs = array(
			array( 'name' => 'Home', 'url' => home_url( '/' ) ),
			array( 'name' => $collection['hub_label'], 'url' => $collection['hub_url'] ),
			array( 'name' => $collection['title'], 'url' => $collection['url'] ),
		);
	} elseif ( is_tax( 'product_cat' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$crumbs[] = array( 'name' => 'Home', 'url' => home_url( '/' ) );
			$crumbs[] = array( 'name' => 'Shop by Category', 'url' => home_url( '/shop-by-category/' ) );
			$ancestors = array_reverse( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$anc = get_term( $ancestor_id, 'product_cat' );
				if ( $anc instanceof WP_Term ) {
					$link = get_term_link( $anc );
					if ( ! is_wp_error( $link ) ) {
						$crumbs[] = array( 'name' => $anc->name, 'url' => $link );
					}
				}
			}
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$crumbs[] = array( 'name' => $term->name, 'url' => $link );
			}
		}
	}

	if ( ! empty( $crumbs ) ) {
		$items = array();
		foreach ( $crumbs as $index => $crumb ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $crumb['name'],
				'item'     => $crumb['url'],
			);
		}
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}

	// JewelryStore / Organization schema on the homepage.
	if ( ( is_front_page() || is_home() ) && function_exists( 'the_heritage_bling_site_data' ) ) {
		$site_data = the_heritage_bling_site_data();
		$org       = array(
			'@context'                  => 'https://schema.org',
			'@type'                     => 'JewelryStore',
			'name'                      => 'The Heritage Bling',
			'url'                       => home_url( '/' ),
			'email'                     => $site_data['email'],
			'telephone'                 => '+91-' . $site_data['whatsapp_display'],
			'image'                     => get_stylesheet_directory_uri() . '/assets/images/jewelry/hero-jewelry.jpg',
			'sameAs'                    => array_values(
				array_filter(
					array(
						$site_data['instagram_url'],
						$site_data['google_maps_url'],
					)
				)
			),
			'address'                   => array(
				array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => 'HN-1, Balakund, Rangbari, Main Road',
					'addressLocality' => 'Kota',
					'addressRegion'   => 'Rajasthan',
					'postalCode'      => '324009',
					'addressCountry'  => 'IN',
				),
				array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => '106, Kanak Vrinda Heights, Mansarovar',
					'addressLocality' => 'Jaipur',
					'addressRegion'   => 'Rajasthan',
					'postalCode'      => '302020',
					'addressCountry'  => 'IN',
				),
			),
			'openingHoursSpecification' => array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
				'opens'     => '11:00',
				'closes'    => '20:00',
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'the_heritage_bling_output_seo_head', 5 );
