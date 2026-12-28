<?php
/**
 * Title: Heritage Bling Shop by Category
 * Slug: the-heritage-bling/hb-home-collections
 * Categories: featured, gallery
 * Description: Eight primary jewellery categories backed dynamically by WooCommerce product_cat.
 *
 * @package The_Heritage_Bling
 */

$hb_categories = function_exists( 'the_heritage_bling_get_primary_categories' ) ? the_heritage_bling_get_primary_categories( false ) : array();
?>
<!-- wp:html -->
<section id="shop-by-category" class="hb-section hb-collections-section">
	<span id="collections" class="hb-anchor-alias" aria-hidden="true"></span>
	<div class="hb-container">
		<div class="hb-section-header">
			<div>
				<span class="hb-eyebrow">Shop by Category</span>
				<h2 class="hb-heading hb-section-title">What Are You Looking For?</h2>
			</div>
			<div class="hb-section-header-right">
				<p class="hb-section-subtitle">
					Explore all eight primary jewellery silhouettes—from everyday rings and jhumkas to chokers, kadas, hairpins, and royal bajubands.
				</p>
				<a class="hb-text-link" href="<?php echo esc_url( home_url( '/shop-by-category/' ) ); ?>">View all categories &rarr;</a>
			</div>
		</div>

		<div class="hb-category-grid">
			<?php foreach ( $hb_categories as $category ) : ?>
				<a class="hb-collection-card hb-category-card" href="<?php echo esc_url( $category['url'] ); ?>">
					<div class="hb-collection-thumb">
						<img src="<?php echo esc_url( $category['image_url'] ); ?>" alt="<?php echo esc_attr( $category['name'] ); ?> jewellery collection" loading="lazy" />
					</div>
					<div class="hb-collection-body">
						<span class="hb-collection-tagline"><?php echo esc_html( $category['tagline'] ); ?></span>
						<h3 class="hb-collection-title"><?php echo esc_html( $category['name'] ); ?></h3>
						<p class="hb-collection-desc"><?php echo esc_html( $category['description'] ); ?></p>
						<span class="hb-collection-cta">Explore <?php echo esc_html( $category['name'] ); ?> &rarr;</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:html -->
