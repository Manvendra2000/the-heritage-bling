<?php
/**
 * Title: Header
 * Slug: the-heritage-bling/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Heritage Bling storefront navbar with Home, Shop All, Shop by Category, Shop by Style, Shop by Material, and About Us.
 *
 * @package The_Heritage_Bling
 */

$hb_data            = function_exists( 'the_heritage_bling_site_data' ) ? the_heritage_bling_site_data() : array();
$hb_home_url        = home_url( '/' );
$hb_shop_url        = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$hb_cat_hub_url     = home_url( '/shop-by-category/' );
$hb_style_hub_url   = home_url( '/shop-by-style/' );
$hb_mat_hub_url     = home_url( '/shop-by-material/' );
$hb_about_url       = home_url( '/#about' );
$hb_instagram_url   = isset( $hb_data['instagram_url'] ) ? $hb_data['instagram_url'] : 'https://www.instagram.com/theheritagebling/';
$hb_insta_handle    = isset( $hb_data['instagram_handle'] ) ? $hb_data['instagram_handle'] : '@theheritagebling';

$hb_categories = function_exists( 'the_heritage_bling_get_primary_categories' ) ? the_heritage_bling_get_primary_categories( false ) : array();
$hb_styles     = function_exists( 'the_heritage_bling_get_style_collections' ) ? the_heritage_bling_get_style_collections( true ) : array();
$hb_materials  = function_exists( 'the_heritage_bling_get_material_collections' ) ? the_heritage_bling_get_material_collections() : array();
?>
<!-- wp:group {"align":"full","className":"hb-site-header-wrapper","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hb-site-header-wrapper">
	<!-- wp:html -->
	<div class="hb-announcement">
		Handcrafted Jaipur, Silver, Oxidised &amp; Contemporary Jewellery &nbsp;&bull;&nbsp; Free India shipping above &#8377;3,000 &nbsp;&bull;&nbsp; <a href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $hb_insta_handle ); ?></a>
	</div>
	<!-- /wp:html -->

	<!-- wp:group {"tagName":"header","className":"hb-site-header","layout":{"type":"default"}} -->
	<header class="wp-block-group hb-site-header">
		<!-- wp:group {"className":"hb-header-inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group hb-header-inner">
			<!-- wp:html -->
			<a class="hb-brand-link" href="<?php echo esc_url( $hb_home_url ); ?>">Heritage Bling</a>
			<!-- /wp:html -->

			<!-- wp:group {"className":"hb-nav-cluster","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
			<div class="wp-block-group hb-nav-cluster">
				<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap"}} -->
					<!-- wp:navigation-link {"label":"Home","url":"<?php echo esc_url( $hb_home_url ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Shop All","url":"<?php echo esc_url( $hb_shop_url ); ?>","kind":"custom","isTopLevelLink":true} /-->

					<!-- wp:navigation-submenu {"label":"Shop by Category","url":"<?php echo esc_url( $hb_cat_hub_url ); ?>","kind":"custom","isTopLevelLink":true} -->
						<?php foreach ( $hb_categories as $category ) : ?>
							<!-- wp:navigation-link {"label":"<?php echo esc_attr( $category['name'] ); ?>","url":"<?php echo esc_url( $category['url'] ); ?>","kind":"custom","isTopLevelLink":false} /-->
						<?php endforeach; ?>
					<!-- /wp:navigation-submenu -->

					<!-- wp:navigation-submenu {"label":"Shop by Style","url":"<?php echo esc_url( $hb_style_hub_url ); ?>","kind":"custom","isTopLevelLink":true} -->
						<?php foreach ( $hb_styles as $style ) : ?>
							<!-- wp:navigation-link {"label":"<?php echo esc_attr( $style['name'] ); ?>","url":"<?php echo esc_url( $style['url'] ); ?>","kind":"custom","isTopLevelLink":false} /-->
						<?php endforeach; ?>
					<!-- /wp:navigation-submenu -->

					<!-- wp:navigation-submenu {"label":"Shop by Material","url":"<?php echo esc_url( $hb_mat_hub_url ); ?>","kind":"custom","isTopLevelLink":true} -->
						<?php foreach ( $hb_materials as $material ) : ?>
							<!-- wp:navigation-link {"label":"<?php echo esc_attr( $material['name'] ); ?>","url":"<?php echo esc_url( $material['url'] ); ?>","kind":"custom","isTopLevelLink":false} /-->
						<?php endforeach; ?>
					<!-- /wp:navigation-submenu -->

					<!-- wp:navigation-link {"label":"About Us","url":"<?php echo esc_url( $hb_about_url ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- /wp:navigation -->

				<!-- wp:html -->
				<div class="hb-header-actions">
					<button type="button" class="hb-search-toggle" data-hb-search-open aria-expanded="false" aria-controls="hb-header-search-panel" aria-label="Search products" title="Search products">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="11" cy="11" r="8"></circle>
							<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
						</svg>
					</button>

					<a class="hb-insta-link" href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram <?php echo esc_attr( $hb_insta_handle ); ?>" title="<?php echo esc_attr( $hb_insta_handle ); ?>">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
							<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
							<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
						</svg>
					</a>
				</div>
				<!-- /wp:html -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:html -->
		<div class="hb-header-search-panel" id="hb-header-search-panel" hidden>
			<div class="hb-header-search-inner">
				<form role="search" method="get" action="<?php echo esc_url( $hb_home_url ); ?>" class="hb-header-search-form">
					<input type="hidden" name="post_type" value="product" />
					<label for="hb-header-search-input" class="hb-sr-only">Search jewellery</label>
					<input
						id="hb-header-search-input"
						type="search"
						name="s"
						value="<?php echo esc_attr( get_search_query() ); ?>"
						placeholder="Search rings, jhumkas, Jaipur, 925 silver&hellip;"
						autocomplete="off"
					/>
					<button type="submit" class="hb-btn-primary hb-search-submit">Search</button>
					<button type="button" class="hb-search-close" data-hb-search-close aria-label="Close search">&times;</button>
				</form>
			</div>
		</div>
		<!-- /wp:html -->
	</header>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
