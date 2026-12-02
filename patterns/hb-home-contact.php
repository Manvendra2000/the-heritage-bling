<?php
/**
 * Title: Heritage Bling Contact Section
 * Slug: the-heritage-bling/hb-home-contact
 * Categories: contact, featured
 * Description: Contact and Instagram direct inquiry block for Heritage Bling.
 *
 * @package The_Heritage_Bling
 */

$hb_instagram_url = 'https://www.instagram.com/theheritagebling/';
?>
<!-- wp:html -->
<section id="contact" class="hb-section hb-contact-section">
	<div class="hb-container">
		<div class="hb-contact-card">
			<div>
				<span class="hb-eyebrow">Get In Touch</span>
				<h2 class="hb-heading" style="font-size:clamp(1.8rem,2.8vw,2.4rem);">Visit, Style &amp; Custom Orders</h2>
				<p style="color:var(--hb-muted);line-height:1.75;margin:0 0 1.75rem;">
					Looking for bridal gifting, festive curation, or custom sizing across our Sterling Silver, German Silver, Oxidised, or Fashion Jewellery collections? Reach out directly on Instagram or by email.
				</p>
				<a class="hb-btn-primary" href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">
					Message @theheritagebling
				</a>
			</div>

			<ul class="hb-contact-list">
				<li>
					<strong>Instagram</strong>
					<a href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--hb-charcoal);font-weight:600;text-decoration:none;">
						@theheritagebling
					</a>
				</li>
				<li>
					<strong>Email Inquiries</strong>
					<span>hello@heritagebling.com</span>
				</li>
				<li>
					<strong>Studio Hours</strong>
					<span>Monday &ndash; Saturday, 10:30 AM &ndash; 7:30 PM IST</span>
				</li>
			</ul>
		</div>
	</div>
</section>
<!-- /wp:html -->
