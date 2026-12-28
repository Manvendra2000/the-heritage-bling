<?php
/**
 * Title: Heritage Bling Shop by Style
 * Slug: the-heritage-bling/hb-home-styles
 * Categories: featured, gallery
 * Description: Six curated style collections (Jaipur, Rajputi, Kundan, Polki, Turkish, Korean) backed by pa_style.
 *
 * @package The_Heritage_Bling
 */

$hb_styles = function_exists( 'the_heritage_bling_get_style_collections' ) ? the_heritage_bling_get_style_collections( true ) : array();
?>
<!-- wp:html -->
<section id="shop-by-style" class="hb-section hb-styles-section">
	<div class="hb-container">
		<div class="hb-section-header">
			<div>
				<span class="hb-eyebrow">Shop by Style</span>
				<h2 class="hb-heading hb-section-title">Curated Design Aesthetics</h2>
			</div>
			<div class="hb-section-header-right">
				<p class="hb-section-subtitle">
					Each style brings together rings, earrings, necklaces, bangles, and more from the same central catalogue.
				</p>
				<a class="hb-text-link" href="<?php echo esc_url( home_url( '/shop-by-style/' ) ); ?>">Explore all styles &rarr;</a>
			</div>
		</div>

		<div class="hb-styles-grid">
			<?php foreach ( $hb_styles as $style ) : ?>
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
</section>
<!-- /wp:html -->
