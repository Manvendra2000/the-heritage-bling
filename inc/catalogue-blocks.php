<?php
/**
 * Dynamic blocks and shortcodes for The Heritage Bling jewellery catalogue.
 *
 * Provides:
 * - [hb_shop_by_category] shortcode
 * - [hb_shop_by_style] shortcode
 * - [hb_shop_by_material] shortcode
 * - the-heritage-bling/archive-catalog dynamic block (category, style, material, and shop archives)
 * - Single-product attribute specification strip (Material, Finish, Style, Stone)
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers dynamic archive block and shop-by shortcodes.
 *
 * @return void
 */
function the_heritage_bling_register_catalogue_blocks() {
	register_block_type(
		'the-heritage-bling/archive-catalog',
		array(
			'api_version'     => 2,
			'title'           => 'Heritage Bling Catalogue Archive',
			'category'        => 'woocommerce',
			'render_callback' => 'the_heritage_bling_render_archive_catalog',
		)
	);

	add_shortcode( 'hb_shop_by_category', 'the_heritage_bling_shortcode_categories' );
	add_shortcode( 'hb_shop_by_style', 'the_heritage_bling_shortcode_styles' );
	add_shortcode( 'hb_shop_by_material', 'the_heritage_bling_shortcode_materials' );
}
add_action( 'init', 'the_heritage_bling_register_catalogue_blocks', 25 );

/**
 * Renders the 8 primary jewellery category cards.
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string
 */
function the_heritage_bling_shortcode_categories( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'show_intro'         => '0',
			'show_subcategories' => '0',
		),
		is_array( $atts ) ? $atts : array(),
		'hb_shop_by_category'
	);

	$categories = the_heritage_bling_get_primary_categories( false );
	ob_start();
	?>
	<div class="hb-hub-wrap">
		<?php if ( '1' === $atts['show_intro'] ) : ?>
			<p class="hb-hub-intro">
				Explore all eight Heritage Bling jewellery categories—from everyday rings and jhumkas to regal chokers, kadas, hairpins, and Rajasthani bajubands. Every piece is connected to our central catalogue and filterable by material, finish, style, and stone.
			</p>
		<?php endif; ?>

		<div class="hb-category-grid">
			<?php foreach ( $categories as $category ) : ?>
				<div class="hb-collection-card hb-category-card">
					<a class="hb-card-link-area" href="<?php echo esc_url( $category['url'] ); ?>">
						<div class="hb-collection-thumb">
							<img src="<?php echo esc_url( $category['image_url'] ); ?>" alt="<?php echo esc_attr( $category['name'] ); ?> jewellery collection" loading="lazy" />
						</div>
						<div class="hb-collection-body">
							<span class="hb-collection-tagline"><?php echo esc_html( $category['tagline'] ); ?></span>
							<h3 class="hb-collection-title"><?php echo esc_html( $category['name'] ); ?></h3>
							<p class="hb-collection-desc"><?php echo esc_html( $category['description'] ); ?></p>
							<span class="hb-collection-cta">
								<?php if ( $category['count'] > 0 ) : ?>
									Explore <?php echo esc_html( (string) $category['count'] ); ?> <?php echo esc_html( 1 === $category['count'] ? 'Piece' : 'Pieces' ); ?> &rarr;
								<?php else : ?>
									View Collection &rarr;
								<?php endif; ?>
							</span>
						</div>
					</a>
					<?php if ( '1' === $atts['show_subcategories'] && ! empty( $category['children'] ) ) : ?>
						<div class="hb-card-sublinks">
							<?php foreach ( $category['children'] as $child ) : ?>
								<a href="<?php echo esc_url( $child['url'] ); ?>"><?php echo esc_html( $child['name'] ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Renders the visual Style collection cards.
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string
 */
function the_heritage_bling_shortcode_styles( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'show_intro' => '0',
			'show_all'   => '0',
		),
		is_array( $atts ) ? $atts : array(),
		'hb_shop_by_style'
	);

	$styles = the_heritage_bling_get_style_collections( '1' !== $atts['show_all'] );
	ob_start();
	?>
	<div class="hb-hub-wrap">
		<?php if ( '1' === $atts['show_intro'] ) : ?>
			<p class="hb-hub-intro">
				Discover jewellery curated by design aesthetic across rings, earrings, necklaces, bracelets, bangles, anklets, hairpins, and armlets. Regional names such as Jaipur, Turkish, and Korean reflect design inspiration rather than manufacturing origin.
			</p>
		<?php endif; ?>

		<div class="hb-styles-grid">
			<?php foreach ( $styles as $style ) : ?>
				<a class="hb-style-card" href="<?php echo esc_url( $style['url'] ); ?>">
					<div class="hb-style-thumb">
						<img src="<?php echo esc_url( $style['image_url'] ); ?>" alt="<?php echo esc_attr( $style['name'] ); ?> style jewellery" loading="lazy" />
					</div>
					<div class="hb-style-body">
						<span class="hb-collection-tagline"><?php echo esc_html( $style['tagline'] ); ?></span>
						<h3 class="hb-collection-title"><?php echo esc_html( $style['name'] ); ?></h3>
						<p class="hb-collection-desc"><?php echo esc_html( $style['description'] ); ?></p>
						<span class="hb-collection-cta">Shop Style &rarr;</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Renders the 4 Shop by Material collection cards.
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string
 */
function the_heritage_bling_shortcode_materials( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'show_intro' => '0',
		),
		is_array( $atts ) ? $atts : array(),
		'hb_shop_by_material'
	);

	$materials = the_heritage_bling_get_material_collections();
	ob_start();
	?>
	<div class="hb-hub-wrap">
		<?php if ( '1' === $atts['show_intro'] ) : ?>
			<p class="hb-hub-intro">
				Shop directly by base metal and signature finish without duplicate listings. Fine 925 Sterling Silver, German Silver, and Brass represent distinct materials, while Oxidised Jewellery curates pieces crafted with an antique oxidised finish across base metals.
			</p>
		<?php endif; ?>

		<div class="hb-materials-grid">
			<?php foreach ( $materials as $item ) : ?>
				<a class="hb-collection-card hb-material-card" href="<?php echo esc_url( $item['url'] ); ?>">
					<div class="hb-collection-thumb">
						<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?> collection" loading="lazy" />
					</div>
					<div class="hb-collection-body">
						<span class="hb-collection-tagline"><?php echo esc_html( $item['tagline'] ); ?></span>
						<h3 class="hb-collection-title"><?php echo esc_html( $item['name'] ); ?></h3>
						<p class="hb-collection-desc"><?php echo esc_html( $item['description'] ); ?></p>
						<span class="hb-collection-cta">Browse Pieces &rarr;</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Builds structured breadcrumbs and hero context for the current product archive.
 *
 * @return array<string, mixed>
 */
function the_heritage_bling_get_archive_hero_data() {
	$collection = the_heritage_bling_get_active_collection_context();

	$data = array(
		'eyebrow'     => 'Heritage Bling Catalogue',
		'title'       => 'Shop All Jewellery',
		'description' => 'Browse our handcrafted jewellery across all categories. Filter dynamically by material, finish, style, and stone to find pieces curated for your occasion.',
		'breadcrumbs' => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Shop All', 'url' => '' ),
		),
		'subcategories' => array(),
	);

	if ( $collection ) {
		$data['eyebrow']     = $collection['eyebrow'];
		$data['title']       = $collection['title'];
		$data['description'] = $collection['description'];
		$data['breadcrumbs'] = array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => $collection['hub_label'], 'url' => $collection['hub_url'] ),
			array( 'label' => $collection['title'], 'url' => '' ),
		);
		return $data;
	}

	if ( is_tax( 'product_cat' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$meta_def            = the_heritage_bling_get_term_default_meta( 'product_cat', $term->slug );
			$data['eyebrow']     = 'Shop by Category';
			$data['title']       = $term->name;
			$data['description'] = ! empty( $term->description ) ? $term->description : ( $meta_def ? $meta_def['description'] : '' );

			$crumbs = array(
				array( 'label' => 'Home', 'url' => home_url( '/' ) ),
				array( 'label' => 'Shop by Category', 'url' => home_url( '/shop-by-category/' ) ),
			);

			$ancestors = array_reverse( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$anc = get_term( $ancestor_id, 'product_cat' );
				if ( $anc instanceof WP_Term ) {
					$link = get_term_link( $anc );
					if ( ! is_wp_error( $link ) ) {
						$crumbs[] = array( 'label' => $anc->name, 'url' => $link );
					}
				}
			}
			$crumbs[]            = array( 'label' => $term->name, 'url' => '' );
			$data['breadcrumbs'] = $crumbs;

			// Show sibling pills on subcategory pages or child pills on parent category pages (non-empty only).
			$pill_parent_id = ( 0 === (int) $term->parent ) ? (int) $term->term_id : (int) $term->parent;
			$children       = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'parent'     => $pill_parent_id,
					'hide_empty' => true,
				)
			);
			if ( ! is_wp_error( $children ) && ! empty( $children ) ) {
				if ( (int) $term->parent > 0 ) {
					$parent_term = get_term( (int) $term->parent, 'product_cat' );
					if ( $parent_term instanceof WP_Term ) {
						$parent_link = get_term_link( $parent_term );
						if ( ! is_wp_error( $parent_link ) ) {
							$data['subcategories'][] = array(
								'name'   => 'All ' . $parent_term->name,
								'url'    => $parent_link,
								'active' => false,
							);
						}
					}
				}
				foreach ( $children as $child ) {
					$child_link = get_term_link( $child );
					if ( ! is_wp_error( $child_link ) ) {
						$data['subcategories'][] = array(
							'name'   => $child->name,
							'url'    => $child_link,
							'active' => ( (int) $child->term_id === (int) $term->term_id ),
						);
					}
				}
			}
		}
		return $data;
	}

	if ( is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$tax_obj             = get_taxonomy( $term->taxonomy );
			$data['eyebrow']     = $tax_obj ? $tax_obj->labels->singular_name : 'Collection';
			$data['title']       = $term->name;
			$data['description'] = $term->description;
			$data['breadcrumbs'] = array(
				array( 'label' => 'Home', 'url' => home_url( '/' ) ),
				array( 'label' => 'Shop All', 'url' => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ),
				array( 'label' => $term->name, 'url' => '' ),
			);
		}
		return $data;
	}

	if ( is_search() ) {
		$data['eyebrow']     = 'Search Results';
		$data['title']       = sprintf( 'Search: "%s"', get_search_query() );
		$data['description'] = 'Refine your search results using material, finish, style, and stone filters below.';
	}

	return $data;
}

/**
 * Renders the complete Heritage Bling WooCommerce archive experience with AJAX-ready filtering.
 *
 * @return string
 */
function the_heritage_bling_render_archive_catalog() {
	global $wp_query;

	$hero           = the_heritage_bling_get_archive_hero_data();
	$facets         = the_heritage_bling_get_filter_facets();
	$active_filters = the_heritage_bling_get_active_filters();
	$base_url       = the_heritage_bling_get_archive_base_url();
	$total_found    = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;

	// Build active filter pill chips.
	$active_chips = array();
	foreach ( $facets as $facet ) {
		foreach ( $facet['options'] as $opt ) {
			if ( $opt['selected'] ) {
				$active_chips[] = array(
					'group'      => $facet['label'],
					'label'      => $opt['name'],
					'remove_url' => the_heritage_bling_toggle_filter_url( $facet['param'], $opt['slug'] ),
				);
			}
		}
	}
	$active_count = count( $active_chips );

	// Current ordering param for preserving state in forms & pagination.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$current_orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) : '';

	$orderby_options = array(
		'menu_order' => 'Featured',
		'popularity' => 'Popularity',
		'date'       => 'Latest',
		'price'      => 'Price: Low to High',
		'price-desc' => 'Price: High to Low',
	);

	// Preserve active params on pagination.
	$pagination_args = array();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	foreach ( $_GET as $k => $v ) {
		if ( ! is_string( $v ) ) {
			continue;
		}
		$clean_k = sanitize_key( $k );
		if ( in_array( $clean_k, array( 'paged', 'product-page', 'add-to-cart' ), true ) ) {
			continue;
		}
		if ( 0 === strpos( $clean_k, 'filter_' ) || 'orderby' === $clean_k || 's' === $clean_k || 'post_type' === $clean_k ) {
			$pagination_args[ $clean_k ] = sanitize_text_field( wp_unslash( $v ) );
		}
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	$collection = the_heritage_bling_get_active_collection_context();
	$categories = the_heritage_bling_get_primary_categories( false );
	$styles     = the_heritage_bling_get_style_collections( true );
	$materials  = the_heritage_bling_get_material_collections();

	ob_start();
	?>
	<div class="hb-archive-shell" data-hb-archive data-base-url="<?php echo esc_url( $base_url ); ?>">
		<section class="hb-archive-hero">
			<div class="hb-container">
				<nav class="hb-breadcrumbs" aria-label="Breadcrumb">
					<?php foreach ( $hero['breadcrumbs'] as $index => $crumb ) : ?>
						<?php if ( $index > 0 ) : ?>
							<span class="hb-crumb-sep" aria-hidden="true">/</span>
						<?php endif; ?>
						<?php if ( ! empty( $crumb['url'] ) ) : ?>
							<a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a>
						<?php else : ?>
							<span aria-current="page"><?php echo esc_html( $crumb['label'] ); ?></span>
						<?php endif; ?>
					<?php endforeach; ?>
				</nav>

				<span class="hb-eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></span>
				<h1 class="hb-heading hb-archive-title"><?php echo esc_html( $hero['title'] ); ?></h1>
				<?php if ( ! empty( $hero['description'] ) ) : ?>
					<p class="hb-archive-desc"><?php echo esc_html( wp_strip_all_tags( $hero['description'] ) ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $hero['subcategories'] ) ) : ?>
					<div class="hb-collection-pills" aria-label="Subcategories">
						<?php foreach ( $hero['subcategories'] as $pill ) : ?>
							<a class="hb-collection-pill <?php echo $pill['active'] ? 'is-active' : ''; ?>" href="<?php echo esc_url( $pill['url'] ); ?>">
								<?php echo esc_html( $pill['name'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<section class="hb-archive-body">
			<div class="hb-container">
				<div class="hb-catalog-layout">
					<!-- Mobile Filter Drawer Backdrop -->
					<div class="hb-filter-backdrop" data-hb-filter-close hidden></div>

					<!-- Sidebar / Mobile Drawer Filters -->
					<aside class="hb-filter-panel" id="hb-filter-panel" aria-label="Product Filters">
						<div class="hb-filter-panel-head">
							<h2>Filters<?php echo $active_count > 0 ? ' (' . esc_html( (string) $active_count ) . ')' : ''; ?></h2>
							<div class="hb-filter-head-actions">
								<?php if ( $active_count > 0 ) : ?>
									<a class="hb-filter-clear-link" href="<?php echo esc_url( $base_url ); ?>" data-hb-ajax-link>Clear all</a>
								<?php endif; ?>
								<button type="button" class="hb-filter-close-btn" data-hb-filter-close aria-label="Close filters">&times;</button>
							</div>
						</div>

						<?php if ( ! empty( $facets ) ) : ?>
							<form class="hb-filter-form" method="get" action="<?php echo esc_url( $base_url ); ?>" data-hb-filter-form>
								<?php if ( $current_orderby ) : ?>
									<input type="hidden" name="orderby" value="<?php echo esc_attr( $current_orderby ); ?>" />
								<?php endif; ?>

								<?php foreach ( $facets as $facet ) : ?>
									<details class="hb-filter-group" open>
										<summary class="hb-filter-group-title">
											<span><?php echo esc_html( $facet['label'] ); ?></span>
											<?php if ( ! empty( $facet['selected'] ) ) : ?>
												<span class="hb-filter-group-badge"><?php echo esc_html( (string) count( $facet['selected'] ) ); ?></span>
											<?php endif; ?>
										</summary>

										<div class="hb-filter-options">
											<?php foreach ( $facet['options'] as $opt ) : ?>
												<?php $input_id = 'hb-f-' . sanitize_html_class( $facet['param'] . '-' . $opt['slug'] ); ?>
												<label class="hb-filter-option <?php echo $opt['selected'] ? 'is-checked' : ''; ?>" for="<?php echo esc_attr( $input_id ); ?>">
													<input
														id="<?php echo esc_attr( $input_id ); ?>"
														type="checkbox"
														name="<?php echo esc_attr( $facet['param'] ); ?>[]"
														value="<?php echo esc_attr( $opt['slug'] ); ?>"
														data-hb-filter-param="<?php echo esc_attr( $facet['param'] ); ?>"
														<?php checked( $opt['selected'] ); ?>
													/>
													<span class="hb-filter-option-name"><?php echo esc_html( $opt['name'] ); ?></span>
													<span class="hb-filter-option-count"><?php echo esc_html( (string) $opt['count'] ); ?></span>
												</label>
											<?php endforeach; ?>
										</div>
									</details>
								<?php endforeach; ?>

								<noscript>
									<button type="submit" class="hb-btn-primary hb-filter-apply-noscript">Apply Filters</button>
								</noscript>
							</form>
						<?php else : ?>
							<p class="hb-filter-empty-note">
								Filter options for Material, Finish, Style, and Stone appear automatically as products in this collection are tagged.
							</p>
						<?php endif; ?>
					</aside>

					<!-- Main Results Area -->
					<div class="hb-catalog-results" id="hb-catalog-results" aria-live="polite">
						<div class="hb-catalog-toolbar">
							<div class="hb-toolbar-left">
								<button type="button" class="hb-mobile-filter-trigger" data-hb-filter-open aria-controls="hb-filter-panel" aria-expanded="false">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="4" y1="6" x2="20" y2="6"></line>
										<line x1="7" y1="12" x2="17" y2="12"></line>
										<line x1="10" y1="18" x2="14" y2="18"></line>
									</svg>
									<span>Filters<?php echo $active_count > 0 ? ' (' . esc_html( (string) $active_count ) . ')' : ''; ?></span>
								</button>

								<p class="hb-result-count">
									<?php
									if ( 0 === $total_found ) {
										echo 'No products found';
									} elseif ( 1 === $total_found ) {
										echo 'Showing 1 piece';
									} else {
										$paged    = max( 1, (int) get_query_var( 'paged' ) );
										$per_page = max( 1, (int) $wp_query->get( 'posts_per_page' ) );
										$first    = ( $paged - 1 ) * $per_page + 1;
										$last     = min( $total_found, $paged * $per_page );
										if ( $total_found <= $per_page ) {
											printf( 'Showing all %d pieces', esc_html( (string) $total_found ) );
										} else {
											printf( 'Showing %d&ndash;%d of %d pieces', esc_html( (string) $first ), esc_html( (string) $last ), esc_html( (string) $total_found ) );
										}
									}
									?>
								</p>
							</div>

							<form class="hb-sort-form" method="get" action="<?php echo esc_url( $base_url ); ?>" data-hb-sort-form>
								<?php foreach ( $pagination_args as $arg_key => $arg_val ) : ?>
									<?php if ( 'orderby' !== $arg_key ) : ?>
										<input type="hidden" name="<?php echo esc_attr( $arg_key ); ?>" value="<?php echo esc_attr( $arg_val ); ?>" />
									<?php endif; ?>
								<?php endforeach; ?>
								<label for="hb-orderby-select" class="hb-sr-only">Sort products</label>
								<select id="hb-orderby-select" name="orderby" class="hb-sort-select" data-hb-sort-select>
									<?php foreach ( $orderby_options as $val => $label ) : ?>
										<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $current_orderby ? $current_orderby : 'menu_order', $val ); ?>>
											Sort: <?php echo esc_html( $label ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</form>
						</div>

						<div id="hb-active-filters" class="hb-active-filters">
							<?php if ( ! empty( $active_chips ) ) : ?>
								<?php foreach ( $active_chips as $chip ) : ?>
									<a class="hb-active-chip" href="<?php echo esc_url( $chip['remove_url'] ); ?>" data-hb-ajax-link>
										<span><?php echo esc_html( $chip['group'] . ': ' . $chip['label'] ); ?></span>
										<span class="hb-chip-x" aria-hidden="true">&times;</span>
									</a>
								<?php endforeach; ?>
								<a class="hb-active-clear-all" href="<?php echo esc_url( $base_url ); ?>" data-hb-ajax-link>Clear all filters</a>
							<?php endif; ?>
						</div>

						<?php if ( function_exists( 'woocommerce_output_all_notices' ) ) : ?>
							<div class="hb-wc-notices"><?php woocommerce_output_all_notices(); ?></div>
						<?php endif; ?>

						<?php if ( have_posts() ) : ?>
							<div class="hb-archive-grid">
								<?php
								if ( function_exists( 'wc_setup_loop' ) ) {
									wc_setup_loop(
										array(
											'columns' => 3,
											'total'   => $total_found,
										)
									);
								}
								if ( function_exists( 'woocommerce_product_loop_start' ) ) {
									woocommerce_product_loop_start( true );
								} else {
									echo '<ul class="products columns-3">';
								}

								while ( have_posts() ) :
									the_post();
									if ( function_exists( 'wc_get_template_part' ) ) {
										wc_get_template_part( 'content', 'product' );
									}
								endwhile;

								if ( function_exists( 'woocommerce_product_loop_end' ) ) {
									woocommerce_product_loop_end( true );
								} else {
									echo '</ul>';
								}
								?>
							</div>

							<?php
							$total_pages = isset( $wp_query->max_num_pages ) ? (int) $wp_query->max_num_pages : 1;
							if ( $total_pages > 1 ) :
								$current_page = max( 1, (int) get_query_var( 'paged' ) );
								$page_base    = trailingslashit( $base_url ) . 'page/%#%/';
								$links        = paginate_links(
									array(
										'base'      => $page_base,
										'format'    => '',
										'current'   => $current_page,
										'total'     => $total_pages,
										'type'      => 'list',
										'prev_text' => '&larr; Previous',
										'next_text' => 'Next &rarr;',
										'add_args'  => $pagination_args,
									)
								);
								if ( $links ) :
									?>
									<nav class="hb-pagination" aria-label="Product pagination">
										<?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</nav>
									<?php
								endif;
							endif;
							?>
						<?php else : ?>
							<div class="hb-empty-state">
								<?php if ( ! empty( $active_filters ) ) : ?>
									<h2>No pieces match those filters</h2>
									<p>Try removing one or more filters to explore more jewellery in this collection.</p>
									<div class="hb-empty-actions">
										<a class="hb-btn-primary" href="<?php echo esc_url( $base_url ); ?>" data-hb-ajax-link>Clear All Filters</a>
									</div>
								<?php else : ?>
									<h2>This collection is being curated</h2>
									<p>New handcrafted pieces are being added soon. Meanwhile, explore our full catalogue or message us on WhatsApp for custom styling and previews.</p>
									<div class="hb-empty-actions">
										<a class="hb-btn-primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Shop All Jewellery</a>
										<a class="hb-btn-secondary" href="<?php echo esc_url( home_url( '/shop-by-style/' ) ); ?>">Explore by Style</a>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- Internal SEO Cross-Links between Category, Style, and Material -->
				<div class="hb-archive-crosslinks">
					<?php if ( is_tax( 'product_cat' ) ) : ?>
						<div>
							<h3>Explore by Style</h3>
							<div class="hb-crosslink-pills">
								<?php foreach ( $styles as $st ) : ?>
									<a href="<?php echo esc_url( $st['url'] ); ?>"><?php echo esc_html( $st['name'] ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
						<div>
							<h3>Explore by Material &amp; Finish</h3>
							<div class="hb-crosslink-pills">
								<?php foreach ( $materials as $mat ) : ?>
									<a href="<?php echo esc_url( $mat['url'] ); ?>"><?php echo esc_html( $mat['name'] ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php else : ?>
						<div>
							<h3>Browse by Category</h3>
							<div class="hb-crosslink-pills">
								<?php foreach ( $categories as $cat ) : ?>
									<a href="<?php echo esc_url( $cat['url'] ); ?>"><?php echo esc_html( $cat['name'] ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
						<div>
							<h3><?php echo ( $collection && 'style' === $collection['type'] ) ? 'Explore Other Styles' : 'Explore by Style'; ?></h3>
							<div class="hb-crosslink-pills">
								<?php foreach ( $styles as $st ) : ?>
									<?php if ( $collection && 'style' === $collection['type'] && $st['slug'] === $collection['slug'] ) : ?>
										<?php continue; ?>
									<?php endif; ?>
									<a href="<?php echo esc_url( $st['url'] ); ?>"><?php echo esc_html( $st['name'] ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	</div>
	<?php
	wp_reset_postdata();
	return (string) ob_get_clean();
}

/**
 * Adds clickable jewellery specification chips (Material, Finish, Style, Stone)
 * on single product pages, linking directly to the curated SEO collection pages.
 *
 * @return void
 */
function the_heritage_bling_single_product_specs() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$tax_labels = array(
		'pa_material' => 'Material',
		'pa_finish'   => 'Finish',
		'pa_style'    => 'Style / Design',
		'pa_stone'    => 'Stone / Embellishment',
	);

	$rows = array();
	foreach ( $tax_labels as $tax => $label ) {
		if ( ! taxonomy_exists( $tax ) ) {
			continue;
		}
		$terms = wp_get_post_terms( $product->get_id(), $tax );
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			continue;
		}
		$links = array();
		foreach ( $terms as $term ) {
			$url     = get_term_link( $term );
			$links[] = is_wp_error( $url )
				? esc_html( $term->name )
				: sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $term->name ) );
		}
		$rows[] = array(
			'label' => $label,
			'html'  => implode( ', ', $links ),
		);
	}

	if ( empty( $rows ) ) {
		return;
	}
	?>
	<div class="hb-product-specs">
		<h3>Jewellery Details</h3>
		<dl>
			<?php foreach ( $rows as $row ) : ?>
				<div>
					<dt><?php echo esc_html( $row['label'] ); ?></dt>
					<dd><?php echo $row['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'the_heritage_bling_single_product_specs', 45 );

/**
 * Builds the "Inquire on WhatsApp" button markup for a given product.
 *
 * @param WC_Product $product Product object.
 * @return string
 */
function the_heritage_bling_get_product_whatsapp_button_html( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}

	$data    = function_exists( 'the_heritage_bling_site_data' ) ? the_heritage_bling_site_data() : array();
	$digits  = isset( $data['whatsapp_digits'] ) ? $data['whatsapp_digits'] : '918949514845';
	$message = sprintf(
		"Hi! I'm interested in \"%s\" (%s). Can you share more details?",
		$product->get_name(),
		get_permalink( $product->get_id() )
	);
	$wa_href = 'https://wa.me/' . $digits . '?text=' . rawurlencode( $message );

	ob_start();
	?>
	<div class="hb-product-whatsapp-wrap">
		<a class="hb-btn-whatsapp-product" href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener noreferrer">
			<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
				<path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.07 21.8h-.01a9.86 9.86 0 0 1-5.03-1.38l-.36-.21-3.76.98 1-3.66-.23-.37a9.88 9.88 0 0 1-1.52-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.89-9.88 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35z"></path>
			</svg>
			<span>Inquire on WhatsApp</span>
		</a>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Builds the Care, Shipping & Returns accordion markup for single product pages.
 *
 * @return string
 */
function the_heritage_bling_get_product_care_accordion_html() {
	$shipping_url = function_exists( 'the_heritage_bling_page_url' ) ? the_heritage_bling_page_url( 'shipping-policy' ) : home_url( '/shipping-policy/' );
	$returns_url  = function_exists( 'the_heritage_bling_page_url' ) ? the_heritage_bling_page_url( 'return-exchange-refund-policy' ) : home_url( '/return-exchange-refund-policy/' );

	ob_start();
	?>
	<div class="hb-product-care-accordion">
		<details class="hb-faq-item">
			<summary>Jewellery Care</summary>
			<p>Keep your jewellery away from water, perfume, sweat, and chemicals. Wear it last and remove it first. Store each piece separately in the pouch or box provided, away from moisture.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Shipping &amp; Dispatch</summary>
			<p>Ready-stock orders ship from our Kota workshop within 1&ndash;3 business days. India delivery takes 4&ndash;7 business days (free above &#8377;3,000; &#8377;80 flat below). International delivery takes 7&ndash;15 business days. <a href="<?php echo esc_url( $shipping_url ); ?>">Read Shipping Policy</a>.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Returns &amp; Unboxing Policy</summary>
			<p>Replacements, exchanges, or refunds are accepted within 48 hours of delivery for damaged, defective, wrong, or missing items with a clear unboxing video from the sealed parcel. <a href="<?php echo esc_url( $returns_url ); ?>">Read Return Policy</a>.</p>
		</details>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Appends "Inquire on WhatsApp" and the Care & Shipping accordion directly below
 * the Add to Cart block on single product pages.
 *
 * Works with WooCommerce's blockified single-product.html template (and avoids duplicating
 * on Related Products loops).
 *
 * @param string        $block_content Rendered block HTML.
 * @param array         $block         Parsed block array.
 * @param WP_Block|null $instance      Block instance.
 * @return string
 */
function the_heritage_bling_append_whatsapp_to_add_to_cart_block( $block_content, $block, $instance = null ) {
	if ( is_admin() || ! function_exists( 'is_product' ) || ! is_product() ) {
		return $block_content;
	}

	static $rendered_for_main_product = false;
	if ( $rendered_for_main_product ) {
		return $block_content;
	}

	$main_product_id = get_queried_object_id();
	$block_post_id   = ( $instance instanceof WP_Block && isset( $instance->context['postId'] ) )
		? (int) $instance->context['postId']
		: $main_product_id;

	if ( ! $main_product_id || $block_post_id !== $main_product_id ) {
		return $block_content;
	}

	$product = wc_get_product( $main_product_id );
	if ( ! $product instanceof WC_Product ) {
		return $block_content;
	}

	$rendered_for_main_product = true;
	return $block_content
		. the_heritage_bling_get_product_whatsapp_button_html( $product )
		. the_heritage_bling_get_product_care_accordion_html();
}
add_filter( 'render_block_woocommerce/add-to-cart-form', 'the_heritage_bling_append_whatsapp_to_add_to_cart_block', 10, 3 );
add_filter( 'render_block_woocommerce/add-to-cart-with-options', 'the_heritage_bling_append_whatsapp_to_add_to_cart_block', 10, 3 );
