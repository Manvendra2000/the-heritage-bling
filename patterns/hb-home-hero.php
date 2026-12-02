<?php
/**
 * Title: Heritage Bling Hero
 * Slug: the-heritage-bling/hb-home-hero
 * Categories: featured, banner
 * Description: Editorial luxury hero section for Heritage Bling jewellery store.
 *
 * @package The_Heritage_Bling
 */

$hb_hero_img      = get_stylesheet_directory_uri() . '/assets/images/jewelry/hero-jewelry.jpg';
$hb_instagram_url = 'https://www.instagram.com/theheritagebling/';
?>
<!-- wp:html -->
<section id="home" class="hb-hero">
	<div class="hb-hero-grid">
		<div>
			<span class="hb-eyebrow">Heritage Bling &bull; Handcrafted Jewellery</span>
			<h1 class="hb-heading hb-hero-title">Adornments Steeped in Heritage &amp; Grace</h1>
			<p class="hb-hero-copy">
				Discover curated jewellery across Sterling Silver, German Silver, Oxidised Jewellery, and Fashion Jewellery—crafted for everyday elegance and unforgettable celebrations.
			</p>
			<div class="hb-hero-actions">
				<a class="hb-btn-primary" href="#collections">Explore Collections</a>
				<a class="hb-btn-secondary" href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">Shop @theheritagebling</a>
			</div>
		</div>

		<div class="hb-hero-media">
			<img src="<?php echo esc_url( $hb_hero_img ); ?>" alt="Handcrafted silver and heritage jewellery curated by Heritage Bling" loading="eager" />
		</div>
	</div>
</section>
<!-- /wp:html -->
