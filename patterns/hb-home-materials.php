<?php
/**
 * Title: Heritage Bling Shop by Material
 * Slug: the-heritage-bling/hb-home-materials
 * Categories: featured, gallery
 * Description: Curated listings for 925 Sterling Silver, German Silver, Brass, and Oxidised Jewellery finish.
 *
 * @package The_Heritage_Bling
 */

$hb_materials = function_exists( 'the_heritage_bling_get_material_collections' ) ? the_heritage_bling_get_material_collections() : array();
?>
<!-- wp:html -->
<section id="shop-by-material" class="hb-section hb-materials-section">
	<div class="hb-container">
		<div class="hb-section-header">
			<div>
				<span class="hb-eyebrow">Shop by Material &amp; Finish</span>
				<h2 class="hb-heading hb-section-title">Choose Your Metal &amp; Sheen</h2>
			</div>
			<div class="hb-section-header-right">
				<p class="hb-section-subtitle">
					Browse directly by attribute—fine 925 sterling silver, German silver, brass, and antique oxidised finish—with zero duplicate products.
				</p>
				<a class="hb-text-link" href="<?php echo esc_url( home_url( '/shop-by-material/' ) ); ?>">View material guide &rarr;</a>
			</div>
		</div>

		<div class="hb-materials-grid">
			<?php foreach ( $hb_materials as $item ) : ?>
				<a class="hb-collection-card hb-material-card" href="<?php echo esc_url( $item['url'] ); ?>">
					<div class="hb-collection-thumb">
						<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?> collection" loading="lazy" />
					</div>
					<div class="hb-collection-body">
						<span class="hb-collection-tagline"><?php echo esc_html( $item['tagline'] ); ?></span>
						<h3 class="hb-collection-title"><?php echo esc_html( $item['name'] ); ?></h3>
						<p class="hb-collection-desc"><?php echo esc_html( $item['description'] ); ?></p>
						<span class="hb-collection-cta">Browse Collection &rarr;</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:html -->
