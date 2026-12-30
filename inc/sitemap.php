<?php
/**
 * Custom WordPress XML Sitemap provider for Heritage Bling curated Style & Material collections.
 *
 * Ensures /wp-sitemap.xml discovers /shop-by-style/<slug>/ and /shop-by-material/<slug>/
 * alongside standard WordPress sitemaps.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Sitemaps_Provider' ) ) {
	/**
	 * Sitemap provider for custom Shop-by-Style and Shop-by-Material rewrite routes.
	 */
	class The_Heritage_Bling_Collections_Sitemap_Provider extends WP_Sitemaps_Provider {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->name        = 'hbcollections';
			$this->object_type = 'hbcollection';
		}

		/**
		 * Returns the URL list for the requested sitemap page.
		 *
		 * @param int    $page_num       Page number.
		 * @param string $object_subtype Optional subtype.
		 * @return array<int, array<string, string>>
		 */
		public function get_url_list( $page_num, $object_subtype = '' ) {
			if ( 1 !== (int) $page_num ) {
				return array();
			}

			$urls = array();

			// Curated Style collection landing pages.
			if ( function_exists( 'the_heritage_bling_get_style_collections' ) ) {
				foreach ( the_heritage_bling_get_style_collections( false ) as $style ) {
					$urls[] = array(
						'loc' => $style['url'],
					);
				}
			}

			// Curated Material & Oxidised Finish landing pages.
			if ( function_exists( 'the_heritage_bling_get_material_collections' ) ) {
				foreach ( the_heritage_bling_get_material_collections() as $material ) {
					$urls[] = array(
						'loc' => $material['url'],
					);
				}
			}

			return $urls;
		}

		/**
		 * Returns max pages for this provider.
		 *
		 * @param string $object_subtype Optional subtype.
		 * @return int
		 */
		public function get_max_num_pages( $object_subtype = '' ) {
			return 1;
		}
	}
}

/**
 * Registers the Heritage Bling collections sitemap provider with WordPress core sitemaps.
 *
 * @return void
 */
function the_heritage_bling_register_sitemap_provider() {
	if ( function_exists( 'wp_register_sitemap_provider' ) && class_exists( 'The_Heritage_Bling_Collections_Sitemap_Provider' ) ) {
		wp_register_sitemap_provider( 'hbcollections', new The_Heritage_Bling_Collections_Sitemap_Provider() );
	}
}
add_action( 'wp_sitemaps_init', 'the_heritage_bling_register_sitemap_provider' );
