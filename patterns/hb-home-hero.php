<?php
/**
 * Title: Heritage Bling Hero
 * Slug: the-heritage-bling/hb-home-hero
 * Categories: featured, banner
 * Description: Editorial luxury hero section for Heritage Bling jewellery store.
 *
 * @package The_Heritage_Bling
 */

$hb_hero_img = get_stylesheet_directory_uri() . '/assets/images/jewelry/hero-jewelry.jpg';
$hb_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>
<!-- wp:html -->
<section id="home" class="hb-hero">
	<div class="hb-hero-grid">
		<div>
			<span class="hb-eyebrow">Heritage Bling &bull; Handcrafted Jewellery</span>
			<h1 class="hb-heading hb-hero-title">Adornments Steeped in Heritage &amp; Grace</h1>
			<p class="hb-hero-copy">
				Discover handcrafted jewellery across eight signature categories—from Jaipur and Rajputi heritage to Kundan, Polki, Turkish, and Korean-inspired designs in 925 sterling silver, German silver, brass, and oxidised finishes.
			</p>
			<div class="hb-hero-actions">
				<a class="hb-btn-primary" href="#shop-by-category">Shop by Category</a>
				<a class="hb-btn-secondary" href="<?php echo esc_url( $hb_shop_url ); ?>">Shop All Jewellery</a>
			</div>
		</div>

		<div class="hb-hero-media">
			<img src="<?php echo esc_url( $hb_hero_img ); ?>" alt="Handcrafted silver and heritage jewellery curated by Heritage Bling" loading="eager" />
		</div>
	</div>
</section>
<!-- /wp:html -->
