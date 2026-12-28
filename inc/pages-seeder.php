<?php
/**
 * Idempotent seeder for Heritage Bling information and policy pages.
 *
 * Creates standard editable WordPress pages (e.g. /privacy-policy/, /faqs/)
 * once per seed version so content can be edited in WP Admin afterwards
 * without being overwritten.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Current seed version. Bump only when adding new pages.
 */
define( 'THE_HERITAGE_BLING_PAGES_SEED_VERSION', '1.0.0' );

/**
 * Returns the definitions for all 9 storefront pages.
 *
 * @return array<int, array<string, string>>
 */
function the_heritage_bling_get_page_definitions() {
	$data = the_heritage_bling_site_data();

	$wa_url          = esc_url( $data['whatsapp_url'] );
	$wa_num          = esc_html( $data['whatsapp_display'] );
	$email           = esc_html( $data['email'] );
	$email_href      = esc_url( 'mailto:' . $data['email'] );
	$calendly_url    = esc_url( $data['calendly_url'] );
	$maps_url        = esc_url( $data['google_maps_url'] );
	$gstin           = esc_html( $data['gstin'] );
	$owner           = esc_html( $data['owner'] );
	$hours           = esc_html( $data['support_hours'] );
	$address_jaipur  = esc_html( $data['address_jaipur'] );
	$address_kota    = esc_html( $data['address_kota'] );

	$shipping_url     = esc_url( home_url( '/shipping-policy/' ) );
	$returns_url      = esc_url( home_url( '/return-exchange-refund-policy/' ) );
	$cancellation_url = esc_url( home_url( '/order-cancellation-modification-policy/' ) );
	$damage_url       = esc_url( home_url( '/damage-product-variation-policy/' ) );
	$rto_url          = esc_url( home_url( '/rto-policy/' ) );

	return array(
		array(
			'slug'    => 'contact-us',
			'title'   => 'Contact Us',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p class="hb-policy-lead">For any questions or queries, whether you&rsquo;re already a customer or a potential customer, feel free to reach out to our friendly and knowledgeable customer support team.</p>

	<div class="hb-contact-details-grid">
		<div class="hb-detail-card">
			<h3>WhatsApp (Messages Only)</h3>
			<p><a href="{$wa_url}" target="_blank" rel="noopener noreferrer">{$wa_num}</a></p>
			<p class="hb-detail-note">Voice calls to this number are not available. Please include the item link or photo for faster help.</p>
		</div>

		<div class="hb-detail-card">
			<h3>Email</h3>
			<p><a href="{$email_href}">{$email}</a></p>
			<p class="hb-detail-note">Support Timing: {$hours}</p>
		</div>

		<div class="hb-detail-card">
			<h3>Business Details</h3>
			<p><strong>Business Owner:</strong> {$owner}</p>
			<p><strong>GSTIN:</strong> {$gstin}</p>
		</div>

		<div class="hb-detail-card">
			<h3>Video Call &amp; Reviews</h3>
			<p><a href="{$calendly_url}" target="_blank" rel="noopener noreferrer">Book a 30-minute Video Call &rarr;</a></p>
			<p><a href="{$maps_url}" target="_blank" rel="noopener noreferrer">Find us &amp; review on Google Maps &rarr;</a></p>
		</div>
	</div>

	<h2>Our Locations</h2>
	<ul class="hb-policy-list">
		<li><strong>Jaipur:</strong> {$address_jaipur}</li>
		<li><strong>Kota:</strong> {$address_kota}</li>
	</ul>

	<p class="hb-policy-callout"><em>Note:</em> We prefer that you message us on WhatsApp with the item you have a query about. For any custom query, use the contact form below.</p>
</div>
<!-- /wp:html -->

<!-- wp:shortcode -->
[hb_contact_form]
<!-- /wp:shortcode -->

<!-- wp:html -->
<div class="hb-policy-doc hb-policy-followup">
	<p>Please note that during public holidays, our response may take longer than usual. We will always respond as soon as possible.</p>
	<p><strong>Grievance Officer:</strong> {$owner}, <a href="{$email_href}">{$email}</a>. We acknowledge complaints within 48 hours and aim to resolve them within one month.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'shipping-policy',
			'title'   => 'Shipping Policy',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p><strong>Where we ship from.</strong> All orders are packed and dispatched from our Kota workshop and store.</p>

	<p><strong>Processing time.</strong> Ready-stock orders are dispatched within 1&ndash;3 business days of payment confirmation. Made-to-order or custom pieces take 7&ndash;15 business days, and we will confirm the timeline on WhatsApp.</p>

	<p><strong>Delivery within India.</strong> Delivery usually takes 4&ndash;7 business days after dispatch. Remote locations may take longer.</p>

	<p><strong>International shipping.</strong> We ship to most countries. International orders usually arrive in 7&ndash;15 business days after dispatch. Delivery time depends on the courier and customs clearance.</p>

	<p><strong>Customs, duties and taxes.</strong> For international orders, import duties, customs charges and local taxes are set by the destination country and are the buyer&rsquo;s responsibility. We cannot predict or control these charges. A parcel that is refused or left uncollected because of duties cannot be refunded.</p>

	<p><strong>Shipping charges.</strong> India: free shipping on orders above &#8377;3,000; a flat charge of &#8377;80 applies below that. International: calculated at checkout based on weight and destination.</p>

	<p><strong>Courier partners.</strong> We ship through trusted courier and postal partners, chosen per order for the best speed and safety for your location.</p>

	<p><strong>Tracking.</strong> Once your order is dispatched you will receive the tracking details by email and WhatsApp.</p>

	<p><strong>Address accuracy.</strong> Please enter a complete and correct address and a working phone number. We are not responsible for delays or non-delivery caused by incorrect details (see our <a href="{$rto_url}">RTO Policy</a>).</p>

	<p><strong>Delays.</strong> Weather, strikes, festival rush and courier issues can cause delays outside our control. If your order is delayed, message us on <a href="{$wa_url}" target="_blank" rel="noopener noreferrer">WhatsApp</a> and we will follow up with the courier.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'return-exchange-refund-policy',
			'title'   => 'Return, Exchange & Refund Policy',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p class="hb-policy-lead">We pack each piece carefully and inspect it before dispatch. Because jewellery is a personal, hygiene-sensitive item, returns are limited as described below.</p>

	<h2>What we accept</h2>
	<ul class="hb-policy-list">
		<li>A damaged or defective item</li>
		<li>A wrong item sent (different from what you ordered)</li>
		<li>A missing item from a set</li>
	</ul>

	<p><strong>How to claim.</strong> Within <strong>48 hours of delivery</strong>, message us on WhatsApp (<a href="{$wa_url}" target="_blank" rel="noopener noreferrer">{$wa_num}</a>) or email <a href="{$email_href}">{$email}</a> with your order number, photos of the item, and a <strong>clear unboxing video</strong> that shows the parcel being opened from the sealed condition. Claims without an unboxing video may not be accepted.</p>

	<p><strong>What we do.</strong> After we verify your claim, we will offer a replacement (subject to stock), an exchange for another piece of equal value, or a refund. If the order was prepaid, the refund goes to the original payment method within 5&ndash;7 business days of approval.</p>

	<h2>Not eligible for return or exchange</h2>
	<ul class="hb-policy-list">
		<li>Change of mind, or the item not suiting you</li>
		<li>Slight colour variation from photos (see <a href="{$damage_url}">Damage &amp; Product Variation Policy</a>)</li>
		<li>Items worn, altered or damaged after delivery</li>
		<li>Customised or made-to-order pieces</li>
		<li>Items bought in a sale marked &ldquo;non-returnable&rdquo;</li>
		<li>International orders, except for damage or wrong items reported within 48 hours as above</li>
	</ul>

	<p><strong>Condition of returns.</strong> Items must be unused, in original packaging with all tags, boxes and accessories. Please do not ship anything back until we approve the claim and send you instructions.</p>

	<p><strong>Return shipping.</strong> If the error is ours (damaged, wrong or missing item), we bear the return and reshipping cost. In all other approved cases, the customer pays shipping.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'order-cancellation-modification-policy',
			'title'   => 'Order Cancellation & Modification Policy',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p><strong>Cancellation.</strong> You can cancel an order before it is dispatched. Message us on <a href="{$wa_url}" target="_blank" rel="noopener noreferrer">WhatsApp</a> or email <a href="{$email_href}">{$email}</a> with your order number as soon as possible. Once an order has been dispatched, it cannot be cancelled; the <a href="{$returns_url}">return policy</a> then applies.</p>

	<p><strong>Refund on cancellation.</strong> Prepaid orders cancelled before dispatch are refunded to the original payment method within 5&ndash;7 business days. Payment-gateway charges, if any, may be deducted.</p>

	<p><strong>Modifying an order.</strong> Changes to address, phone number or product can be made only before dispatch and are subject to stock availability. Contact us on <a href="{$wa_url}" target="_blank" rel="noopener noreferrer">WhatsApp</a> with your order number.</p>

	<p><strong>Made-to-order and custom pieces.</strong> These cannot be cancelled once production has started.</p>

	<p><strong>Our right to cancel.</strong> We may cancel an order if an item is out of stock, a pricing error occurred, or payment could not be verified. In that case you will receive a full refund.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'damage-product-variation-policy',
			'title'   => 'Damage & Product Variation Policy',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p><strong>Damage in transit.</strong> Report any damage within 48 hours of delivery with photos and a complete unboxing video, as described in the <a href="{$returns_url}">Return, Exchange &amp; Refund Policy</a>.</p>

	<p><strong>Natural variation.</strong> Our jewellery is crafted and finished by hand, so each piece can differ slightly in size, stone placement, shade or finish. Small variations are a mark of handcrafted work and are not considered defects.</p>

	<p><strong>Colour differences.</strong> Colours may look slightly different on your screen depending on your device, lighting and display settings. We try to photograph pieces as true to life as possible.</p>

	<p><strong>Artificial jewellery.</strong> Our pieces are fashion and imitation jewellery. Stones such as American Diamond, Moissanite-style and Kundan-style stones are not natural gemstones unless the product page clearly states otherwise.</p>

	<p><strong>Care instructions.</strong> To keep your jewellery beautiful, keep it away from water, perfume, sweat and chemicals. Wear it last and remove it first. Store each piece separately in the pouch or box provided, away from moisture.</p>

	<p><strong>Wear and tear.</strong> Damage from normal wear, rough use, water or chemicals is not covered.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'rto-policy',
			'title'   => 'RTO (Return to Origin) Policy',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p class="hb-policy-lead">An order becomes RTO when a parcel is returned to us undelivered. This happens if the address is incomplete or wrong, the customer cannot be reached, the parcel is refused, or an international parcel is not cleared or collected.</p>

	<h2>If your parcel returns to us</h2>
	<ul class="hb-policy-list">
		<li>We will contact you on WhatsApp and email to confirm the address.</li>
		<li>We can reship the order once you pay the new shipping charge.</li>
		<li>If you prefer a refund, we refund the order value after deducting the forward and return shipping charges and any payment-gateway fees.</li>
		<li>For international orders, customs duties, storage fees and return charges levied by the courier or destination country are deducted.</li>
	</ul>

	<p class="hb-policy-callout">If we do not hear from you within 15 days of the parcel returning to us, the order may be treated as closed, and a refund will be issued after the deductions above.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'privacy-policy',
			'title'   => 'Privacy Policy',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p class="hb-policy-lead">The Heritage Bling (&ldquo;we&rdquo;, &ldquo;us&rdquo;) respects your privacy. This policy explains what information we collect and how we use it, in line with applicable Indian law, including the Digital Personal Data Protection Act, 2023.</p>

	<p><strong>Information we collect.</strong> Name, email, phone number, billing and shipping address, order details, and technical data such as IP address, browser and pages visited. We do <strong>not</strong> store your card, UPI or banking details; payments are processed by our payment partner.</p>

	<p><strong>How we use it.</strong> To process and deliver orders, send order updates, answer your queries, prevent fraud, improve our website, and, only if you agree, send offers and new-collection updates. You can opt out at any time.</p>

	<p><strong>Who we share it with.</strong> Only with those needed to serve you: courier and shipping partners, our payment gateway, and our website and email service providers. We never sell your personal data.</p>

	<p><strong>Cookies.</strong> Our website uses cookies to keep your cart, remember your preferences and understand site traffic. You can disable cookies in your browser, though some features may not work.</p>

	<p><strong>Data security.</strong> We use reasonable technical and organisational measures, including secure HTTPS connections, to protect your data. No online system is completely secure, but we work to protect your information.</p>

	<p><strong>Your rights.</strong> You may ask us to access, correct or delete your personal data, or withdraw your consent, by emailing <a href="{$email_href}">{$email}</a>.</p>

	<p><strong>Retention.</strong> We keep order and tax records for as long as the law requires.</p>

	<p><strong>Children.</strong> Our website is not directed at children under 18.</p>

	<p><strong>Changes.</strong> We may update this policy; the latest version will always be on this page. Last updated: 27 December 2026.</p>

	<p><strong>Contact.</strong> {$owner}, <a href="{$email_href}">{$email}</a>.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'terms-and-conditions',
			'title'   => 'Terms & Conditions',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p class="hb-policy-lead">By using theheritagebling.com you agree to these terms. The site is operated by The Heritage Bling, [proprietorship/firm name], proprietor {$owner}, GSTIN {$gstin}.</p>

	<p><strong>Products and pricing.</strong> We try to display accurate descriptions, photos and prices. Prices are in Indian Rupees (INR) and include applicable GST unless stated. We may correct errors in price or description and cancel an affected order with a full refund.</p>

	<p><strong>Orders.</strong> Placing an order is an offer to buy. We accept it when we confirm dispatch. We may refuse or cancel an order for stock, pricing or fraud reasons.</p>

	<p><strong>Payment.</strong> We accept online payments only (UPI, cards, net banking and wallets through our payment partner). <strong>Cash on delivery is not available.</strong></p>

	<p><strong>Shipping, returns and cancellations.</strong> These are governed by our <a href="{$shipping_url}">Shipping</a>, <a href="{$returns_url}">Return &amp; Exchange</a>, <a href="{$cancellation_url}">Cancellation</a>, <a href="{$damage_url}">Damage &amp; Variation</a> and <a href="{$rto_url}">RTO</a> policies, which form part of these terms.</p>

	<p><strong>Product nature.</strong> Our items are artificial/imitation jewellery. They are not hallmarked and do not contain precious metals or natural gemstones unless stated on the product page.</p>

	<p><strong>Intellectual property.</strong> All photos, designs, logos and text on this site belong to The Heritage Bling. Please do not copy or reuse them without written permission.</p>

	<p><strong>User conduct.</strong> Do not misuse the site, attempt unauthorised access, or provide false information.</p>

	<p><strong>Liability.</strong> To the extent allowed by law, our liability is limited to the value of the product purchased. We are not liable for indirect losses or for delays caused by couriers, customs or events beyond our control.</p>

	<p><strong>Governing law.</strong> These terms are governed by the laws of India. Disputes are subject to the courts at [Kota / Jaipur], Rajasthan.</p>

	<p><strong>Contact.</strong> <a href="{$email_href}">{$email}</a> | WhatsApp <a href="{$wa_url}" target="_blank" rel="noopener noreferrer">{$wa_num}</a>.</p>
</div>
<!-- /wp:html -->
HTML,
		),
		array(
			'slug'    => 'faqs',
			'title'   => 'FAQs',
			'content' => <<<HTML
<!-- wp:html -->
<div class="hb-policy-doc">
	<p class="hb-policy-lead">Quick answers to the most common questions about ordering, shipping, jewellery care, and custom pieces.</p>

	<div class="hb-faq-list">
		<details class="hb-faq-item" open>
			<summary>Do you offer Cash on Delivery?</summary>
			<p>No. We accept prepaid orders only, via UPI, cards and net banking.</p>
		</details>

		<details class="hb-faq-item">
			<summary>How long does delivery take?</summary>
			<p>4&ndash;7 business days in India and 7&ndash;15 business days internationally, after dispatch.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Do you ship internationally?</summary>
			<p>Yes. Import duties and taxes are paid by the buyer.</p>
		</details>

		<details class="hb-faq-item">
			<summary>How do I track my order?</summary>
			<p>We send tracking details on email and WhatsApp once your order ships.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Can I return or exchange my order?</summary>
			<p>Only for damaged, wrong or missing items, reported within 48 hours with an unboxing video. See our <a href="{$returns_url}">Return Policy</a>.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Can I cancel my order?</summary>
			<p>Yes, before dispatch. Message us on <a href="{$wa_url}" target="_blank" rel="noopener noreferrer">WhatsApp</a>.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Is your jewellery real gold or diamond?</summary>
			<p>No. Our collection is high-quality artificial jewellery.</p>
		</details>

		<details class="hb-faq-item">
			<summary>How do I care for my jewellery?</summary>
			<p>Keep it dry, away from perfume and chemicals, and store it in the box or pouch.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Can I see a piece before buying?</summary>
			<p>Yes. Message us on <a href="{$wa_url}" target="_blank" rel="noopener noreferrer">WhatsApp</a> for more photos or videos, or <a href="{$calendly_url}" target="_blank" rel="noopener noreferrer">book a video call</a>. You are also welcome to visit our Kota store.</p>
		</details>

		<details class="hb-faq-item">
			<summary>Do you take custom orders?</summary>
			<p>Yes. Contact us with your requirement on <a href="{$wa_url}" target="_blank" rel="noopener noreferrer">WhatsApp</a>.</p>
		</details>
	</div>
</div>
<!-- /wp:html -->
HTML,
		),
	);
}

/**
 * Ensures the 9 storefront pages exist in WordPress without overwriting manual edits.
 *
 * @return void
 */
function the_heritage_bling_seed_pages() {
	$installed_version = get_option( 'the_heritage_bling_pages_seed_version' );
	if ( THE_HERITAGE_BLING_PAGES_SEED_VERSION === $installed_version ) {
		return;
	}

	$pages = the_heritage_bling_get_page_definitions();

	// Avoid stripping trusted HTML tags (such as <details>/<summary>) when seeding on init.
	$was_filtered = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $was_filtered ) {
		kses_remove_filters();
	}

	foreach ( $pages as $page_def ) {
		$existing = get_page_by_path( $page_def['slug'], OBJECT, 'page' );

		if ( $existing instanceof WP_Post ) {
			// Replace WordPress's untouched default Privacy Policy draft if present.
			if (
				'privacy-policy' === $page_def['slug'] &&
				'draft' === $existing->post_status &&
				( empty( trim( $existing->post_content ) ) || false !== strpos( $existing->post_content, 'Suggested text:' ) )
			) {
				wp_update_post(
					array(
						'ID'           => $existing->ID,
						'post_title'   => $page_def['title'],
						'post_content' => $page_def['content'],
						'post_status'  => 'publish',
					)
				);
				update_option( 'wp_page_for_privacy_policy', $existing->ID );
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_name'    => $page_def['slug'],
				'post_title'   => $page_def['title'],
				'post_content' => $page_def['content'],
				'post_status'  => 'publish',
				'post_author'  => 1,
			),
			true
		);

		if ( ! is_wp_error( $page_id ) && 'privacy-policy' === $page_def['slug'] ) {
			update_option( 'wp_page_for_privacy_policy', (int) $page_id );
		}
	}

	if ( $was_filtered ) {
		kses_init_filters();
	}

	update_option( 'the_heritage_bling_pages_seed_version', THE_HERITAGE_BLING_PAGES_SEED_VERSION );
}
add_action( 'init', 'the_heritage_bling_seed_pages', 20 );
add_action( 'after_switch_theme', 'the_heritage_bling_seed_pages' );
