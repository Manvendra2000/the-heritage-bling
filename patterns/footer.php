<?php
/**
 * Title: Footer
 * Slug: the-heritage-bling/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Heritage Bling storefront footer with navigation, collections, and Instagram handle.
 *
 * @package The_Heritage_Bling
 */

$hb_collections   = function_exists( 'the_heritage_bling_get_collections' ) ? the_heritage_bling_get_collections() : array();
$hb_instagram_url = 'https://www.instagram.com/theheritagebling/';
?>
<!-- wp:group {"align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull">
	<!-- wp:html -->
	<footer class="hb-site-footer">
		<div class="hb-footer-grid">
			<div>
				<p class="hb-brand-link" style="color:#ffffff;margin:0 0 0.85rem;display:inline-block;">Heritage Bling</p>
				<p style="margin:0;line-height:1.7;color:#cbc3b8;max-width:340px;">
					Curated Sterling Silver, German Silver, Oxidised Jewellery, and Fashion Jewellery crafted for timeless everyday style and festive moments.
				</p>
			</div>

			<div>
				<h3 class="hb-footer-heading">Navigate</h3>
				<ul class="hb-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#collections' ) ); ?>">Collection</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a></li>
				</ul>
			</div>

			<div>
				<h3 class="hb-footer-heading">Collections</h3>
				<ul class="hb-footer-links">
					<?php foreach ( $hb_collections as $collection ) : ?>
						<li><a href="<?php echo esc_url( $collection['url'] ); ?>"><?php echo esc_html( $collection['name'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h3 class="hb-footer-heading">Connect</h3>
				<ul class="hb-footer-links">
					<li>
						<a href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">
							Instagram: @theheritagebling
						</a>
					</li>
					<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Custom &amp; Bulk Inquiries</a></li>
				</ul>
			</div>
		</div>

		<div class="hb-footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Heritage Bling. All rights reserved.</span>
			<span>Instagram: <a href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">@theheritagebling</a></span>
		</div>
	</footer>
	<!-- /wp:html -->
</div>
<!-- /wp:group -->
