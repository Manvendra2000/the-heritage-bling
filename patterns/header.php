<?php
/**
 * Title: Header
 * Slug: the-heritage-bling/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Heritage Bling storefront navbar with Home, About, Collection, Contact, and Instagram handle.
 *
 * @package The_Heritage_Bling
 */

$hb_home_url        = home_url( '/' );
$hb_about_url       = home_url( '/#about' );
$hb_collections_url = home_url( '/#collections' );
$hb_contact_url     = home_url( '/#contact' );
$hb_instagram_url   = 'https://www.instagram.com/theheritagebling/';
$hb_collections     = function_exists( 'the_heritage_bling_get_collections' ) ? the_heritage_bling_get_collections() : array();
?>
<!-- wp:group {"align":"full","className":"hb-site-header-wrapper","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hb-site-header-wrapper">
	<!-- wp:html -->
	<div class="hb-announcement">
		Handcrafted Silver, Oxidised &amp; Fashion Jewellery &nbsp;&bull;&nbsp; Follow <a href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">@theheritagebling</a>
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
				<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} -->
					<!-- wp:navigation-link {"label":"Home","url":"<?php echo esc_url( $hb_home_url ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"About","url":"<?php echo esc_url( $hb_about_url ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-submenu {"label":"Collection","url":"<?php echo esc_url( $hb_collections_url ); ?>","kind":"custom","isTopLevelLink":true} -->
						<?php foreach ( $hb_collections as $collection ) : ?>
							<!-- wp:navigation-link {"label":"<?php echo esc_attr( $collection['name'] ); ?>","url":"<?php echo esc_url( $collection['url'] ); ?>","kind":"custom","isTopLevelLink":false} /-->
						<?php endforeach; ?>
					<!-- /wp:navigation-submenu -->
					<!-- wp:navigation-link {"label":"Contact","url":"<?php echo esc_url( $hb_contact_url ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- /wp:navigation -->

				<!-- wp:html -->
				<a class="hb-insta-link" href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram @theheritagebling">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
						<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
						<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
					</svg>
					<span>@theheritagebling</span>
				</a>
				<!-- /wp:html -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</header>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
