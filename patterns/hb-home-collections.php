<?php
/**
 * Title: Heritage Bling Jewellery Collections
 * Slug: the-heritage-bling/hb-home-collections
 * Categories: featured, gallery
 * Description: Four signature jewellery collections grid for Sterling Silver, German Silver, Oxidised Jewellery, and Fashion Jewellery.
 *
 * @package The_Heritage_Bling
 */

$hb_collections = function_exists( 'the_heritage_bling_get_collections' ) ? the_heritage_bling_get_collections() : array();
?>
<!-- wp:html -->
<section id="collections" class="hb-section hb-collections-section">
	<div class="hb-container">
		<div class="hb-section-header">
			<div>
				<span class="hb-eyebrow">Curated Categories</span>
				<h2 class="hb-heading" style="font-size:clamp(1.9rem,3vw,2.6rem);margin-bottom:0;">Our Jewellery Collections</h2>
			</div>
			<p class="hb-section-subtitle">
				Explore four signature lines thoughtfully curated for refined silver purists, heritage craft lovers, and contemporary trendsetters.
			</p>
		</div>

		<div class="hb-collections-grid">
			<?php foreach ( $hb_collections as $collection ) : ?>
				<a class="hb-collection-card" href="<?php echo esc_url( $collection['url'] ); ?>">
					<div class="hb-collection-thumb">
						<img src="<?php echo esc_url( $collection['image_url'] ); ?>" alt="<?php echo esc_attr( $collection['name'] ); ?> jewellery collection" loading="lazy" />
					</div>
					<div class="hb-collection-body">
						<span class="hb-collection-tagline"><?php echo esc_html( $collection['tagline'] ); ?></span>
						<h3 class="hb-collection-title"><?php echo esc_html( $collection['name'] ); ?></h3>
						<p class="hb-collection-desc"><?php echo esc_html( $collection['description'] ); ?></p>
						<span class="hb-collection-cta">View Collection &rarr;</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:html -->
