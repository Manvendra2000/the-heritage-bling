<?php
/**
 * Title: Footer
 * Slug: the-heritage-bling/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Heritage Bling storefront footer with policies, help links, contact details, social icons, and floating WhatsApp/video call buttons.
 *
 * @package The_Heritage_Bling
 */

$hb_data = function_exists( 'the_heritage_bling_site_data' ) ? the_heritage_bling_site_data() : array();
$hb_url  = function_exists( 'the_heritage_bling_page_url' ) ? 'the_heritage_bling_page_url' : null;

$hb_page_link = static function ( $slug ) use ( $hb_url ) {
	return $hb_url ? $hb_url( $slug ) : home_url( '/' . trim( $slug, '/' ) . '/' );
};

$hb_instagram_url = isset( $hb_data['instagram_url'] ) ? $hb_data['instagram_url'] : 'https://www.instagram.com/theheritagebling/';
$hb_facebook_url  = isset( $hb_data['facebook_url'] ) ? $hb_data['facebook_url'] : 'https://facebook.com';
$hb_maps_url      = isset( $hb_data['google_maps_url'] ) ? $hb_data['google_maps_url'] : 'https://maps.app.goo.gl/kk5un4q5JHWb7g8CA';
$hb_whatsapp_url  = isset( $hb_data['whatsapp_url'] ) ? $hb_data['whatsapp_url'] : 'https://wa.me/918949514845';
$hb_whatsapp_num  = isset( $hb_data['whatsapp_display'] ) ? $hb_data['whatsapp_display'] : '8949514845';
$hb_email         = isset( $hb_data['email'] ) ? $hb_data['email'] : 'theheritagebling@gmail.com';
$hb_calendly_url  = isset( $hb_data['calendly_url'] ) ? $hb_data['calendly_url'] : 'https://calendly.com/theheritagebling/30min';
$hb_gstin               = isset( $hb_data['gstin'] ) ? $hb_data['gstin'] : '08DHMPR4877L1Z9';
$hb_hours               = isset( $hb_data['support_hours'] ) ? $hb_data['support_hours'] : 'Monday – Saturday, 11:00 am – 8:00 pm';
$hb_footer_show_contact = isset( $hb_footer_show_contact ) ? (bool) $hb_footer_show_contact : true;
$hb_footer_grid_class   = $hb_footer_show_contact ? 'hb-footer-grid' : 'hb-footer-grid hb-footer-grid--compact';
?>
<!-- wp:group {"align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull">
	<!-- wp:html -->
	<footer class="hb-site-footer">
		<div class="<?php echo esc_attr( $hb_footer_grid_class ); ?>">
			<div class="hb-footer-brand">
				<a class="hb-brand-link hb-footer-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Heritage Bling</a>
				<p class="hb-footer-about">
					Curated Sterling Silver, German Silver, Oxidised Jewellery, and Fashion Jewellery crafted for timeless everyday style and festive moments.
				</p>

				<div class="hb-footer-socials" aria-label="Social media and reviews">
					<a href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram @theheritagebling" title="Instagram">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
							<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
							<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
						</svg>
					</a>
					<a href="<?php echo esc_url( $hb_facebook_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
						<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.7V4.9c-.3 0-1.4-.1-2.6-.1-2.5 0-4.3 1.5-4.3 4.4V11H7.2v3h2.7v8h3.6z"></path>
						</svg>
					</a>
					<a href="<?php echo esc_url( $hb_maps_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Review us on Google Maps" title="Find us on Google Maps">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
							<circle cx="12" cy="10" r="3"></circle>
						</svg>
					</a>
				</div>
			</div>

			<div>
				<h3 class="hb-footer-heading">Need Help</h3>
				<ul class="hb-footer-links">
					<li><a href="<?php echo esc_url( $hb_page_link( 'faqs' ) ); ?>">FAQs</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'return-exchange-refund-policy' ) ); ?>">Returns &amp; Exchanges</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'contact-us' ) ); ?>">Contact Us</a></li>
					<li><a href="<?php echo esc_url( $hb_calendly_url ); ?>" target="_blank" rel="noopener noreferrer">Book a Video Call</a></li>
					<li><a href="<?php echo esc_url( $hb_maps_url ); ?>" target="_blank" rel="noopener noreferrer">Review Us on Google</a></li>
				</ul>
			</div>

			<div>
				<h3 class="hb-footer-heading">Policies</h3>
				<ul class="hb-footer-links">
					<li><a href="<?php echo esc_url( $hb_page_link( 'shipping-policy' ) ); ?>">Shipping Policy</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'return-exchange-refund-policy' ) ); ?>">Return, Exchange &amp; Refund</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'order-cancellation-modification-policy' ) ); ?>">Cancellation &amp; Modification</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'damage-product-variation-policy' ) ); ?>">Damage &amp; Product Variation</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'rto-policy' ) ); ?>">RTO Policy</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'privacy-policy' ) ); ?>">Privacy Policy</a></li>
					<li><a href="<?php echo esc_url( $hb_page_link( 'terms-and-conditions' ) ); ?>">Terms &amp; Conditions</a></li>
				</ul>
			</div>

			<?php if ( $hb_footer_show_contact ) : ?>
			<div>
				<h3 class="hb-footer-heading">Contact Us</h3>
				<ul class="hb-footer-links hb-footer-contact-list">
					<li>
						<span>WhatsApp Us:</span>
						<a href="<?php echo esc_url( $hb_whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer" class="hb-footer-inline-link"><?php echo esc_html( $hb_whatsapp_num ); ?></a>
					</li>
					<li class="hb-footer-note">Note: This number is for WhatsApp messages only. Voice calls are not available.</li>
					<li>
						<span>Email Us:</span>
						<a href="<?php echo esc_url( 'mailto:' . $hb_email ); ?>" class="hb-footer-inline-link"><?php echo esc_html( $hb_email ); ?></a>
					</li>
					<li class="hb-footer-note">Timing: <?php echo esc_html( $hb_hours ); ?></li>
					<li class="hb-footer-gst">GSTIN: <?php echo esc_html( $hb_gstin ); ?></li>
				</ul>
			</div>
			<?php endif; ?>
		</div>

		<div class="hb-footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Heritage Bling. All rights reserved.</span>
			<div class="hb-footer-bottom-links">
				<a href="<?php echo esc_url( $hb_instagram_url ); ?>" target="_blank" rel="noopener noreferrer">@theheritagebling</a>
				<span aria-hidden="true">&middot;</span>
				<a href="<?php echo esc_url( $hb_maps_url ); ?>" target="_blank" rel="noopener noreferrer">Google Reviews</a>
			</div>
		</div>
	</footer>

	<div class="hb-floating-dock" aria-label="Quick contact actions">
		<a class="hb-float-whatsapp" href="<?php echo esc_url( $hb_whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
			<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
				<path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.07 21.8h-.01a9.86 9.86 0 0 1-5.03-1.38l-.36-.21-3.76.98 1-3.66-.23-.37a9.88 9.88 0 0 1-1.52-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.89-9.88 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35z"></path>
			</svg>
		</a>

		<a class="hb-float-video" href="<?php echo esc_url( $hb_calendly_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Book a 30-minute video call">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<polygon points="23 7 16 12 23 17 23 7"></polygon>
				<rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
			</svg>
			<span class="hb-float-video-copy">
				<small>Live Available</small>
				<strong>Book Video Call</strong>
			</span>
		</a>
	</div>
	<!-- /wp:html -->
</div>
<!-- /wp:group -->
