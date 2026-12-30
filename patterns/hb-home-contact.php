<?php
/**
 * Title: Heritage Bling Contact Section
 * Slug: the-heritage-bling/hb-home-contact
 * Categories: contact, featured
 * Description: Contact and Instagram direct inquiry block for Heritage Bling.
 *
 * @package The_Heritage_Bling
 */

$hb_data          = function_exists( 'the_heritage_bling_site_data' ) ? the_heritage_bling_site_data() : array();
$hb_instagram_url = isset( $hb_data['instagram_url'] ) ? $hb_data['instagram_url'] : 'https://www.instagram.com/theheritagebling/';
$hb_whatsapp_url  = isset( $hb_data['whatsapp_url'] ) ? $hb_data['whatsapp_url'] : 'https://wa.me/918949514845';
$hb_whatsapp_num  = isset( $hb_data['whatsapp_display'] ) ? $hb_data['whatsapp_display'] : '8949514845';
$hb_email         = isset( $hb_data['email'] ) ? $hb_data['email'] : 'theheritagebling@gmail.com';
$hb_hours         = isset( $hb_data['support_hours'] ) ? $hb_data['support_hours'] : 'Monday – Saturday, 11:00 am – 8:00 pm';
$hb_gstin         = isset( $hb_data['gstin'] ) ? $hb_data['gstin'] : '08DHMPR4877L1Z9';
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
					<strong>WhatsApp (Messages Only)</strong>
					<a href="<?php echo esc_url( $hb_whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--hb-charcoal);font-weight:600;text-decoration:none;">
						<?php echo esc_html( $hb_whatsapp_num ); ?>
					</a>
				</li>
				<li>
					<strong>Email Inquiries</strong>
					<a href="<?php echo esc_url( 'mailto:' . $hb_email ); ?>" style="color:var(--hb-charcoal);text-decoration:none;">
						<?php echo esc_html( $hb_email ); ?>
					</a>
				</li>
				<!-- <li>
					<strong>Support Timing</strong>
					<span><?php echo esc_html( $hb_hours ); ?></span>
				</li> -->
				<li>
					<strong>GSTIN</strong>
					<span><?php echo esc_html( $hb_gstin ); ?></span>
				</li>
			</ul>
		</div>
	</div>
</section>
<!-- /wp:html -->
