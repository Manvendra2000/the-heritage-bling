<?php
/**
 * Lightweight, plugin-free Contact Us form shortcode and handler.
 *
 * Renders via [hb_contact_form] and submits through admin-post.php.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the Heritage Bling contact form.
 *
 * @return string
 */
function the_heritage_bling_contact_form_shortcode() {
	$status = isset( $_GET['hb_contact'] ) ? sanitize_key( wp_unslash( $_GET['hb_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$action = admin_url( 'admin-post.php' );

	ob_start();
	?>
	<div class="hb-contact-form-wrap" id="hb-contact-form">
		<?php if ( 'sent' === $status ) : ?>
			<div class="hb-form-notice is-success" role="status">
				Thank you for reaching out! We have received your message and will reply soon. For faster help, feel free to message us on WhatsApp.
			</div>
		<?php elseif ( 'invalid' === $status ) : ?>
			<div class="hb-form-notice is-error" role="alert">
				Please fill in your name, a valid email address, and your message before submitting.
			</div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="hb-form-notice is-error" role="alert">
				We could not send your message right now. Please try again or reach us directly on WhatsApp or email.
			</div>
		<?php endif; ?>

		<form class="hb-contact-form" method="post" action="<?php echo esc_url( $action ); ?>">
			<input type="hidden" name="action" value="hb_contact_submit" />
			<input type="hidden" name="hb_redirect" value="<?php echo esc_url( get_permalink() ); ?>" />
			<?php wp_nonce_field( 'hb_contact_submit', 'hb_contact_nonce' ); ?>

			<div class="hb-form-hp" aria-hidden="true">
				<label for="hb-contact-website">Leave this field empty</label>
				<input id="hb-contact-website" type="text" name="hb_website" tabindex="-1" autocomplete="off" />
			</div>

			<div class="hb-form-grid">
				<div class="hb-form-field">
					<label for="hb-contact-name">Name <span aria-hidden="true">*</span></label>
					<input id="hb-contact-name" type="text" name="hb_name" required placeholder="Your full name" />
				</div>

				<div class="hb-form-field">
					<label for="hb-contact-email">Email <span aria-hidden="true">*</span></label>
					<input id="hb-contact-email" type="email" name="hb_email" required placeholder="you@example.com" />
				</div>

				<div class="hb-form-field">
					<label for="hb-contact-phone">Phone / WhatsApp</label>
					<input id="hb-contact-phone" type="tel" name="hb_phone" placeholder="+91 98XXXXXXXX" />
				</div>

				<div class="hb-form-field">
					<label for="hb-contact-product">Product link or code</label>
					<input id="hb-contact-product" type="text" name="hb_product" placeholder="Paste link or SKU (optional)" />
				</div>
			</div>

			<div class="hb-form-field">
				<label for="hb-contact-message">Message <span aria-hidden="true">*</span></label>
				<textarea id="hb-contact-message" name="hb_message" rows="5" required placeholder="Tell us how we can help you..."></textarea>
			</div>

			<button type="submit" class="hb-btn-primary">Send Message</button>
		</form>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'hb_contact_form', 'the_heritage_bling_contact_form_shortcode' );

/**
 * Handles contact form submissions via admin-post.php.
 *
 * @return void
 */
function the_heritage_bling_handle_contact_submit() {
	$fallback_url = the_heritage_bling_page_url( 'contact-us' );
	$redirect_raw = isset( $_POST['hb_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['hb_redirect'] ) ) : '';
	$redirect_url = $redirect_raw ? wp_validate_redirect( $redirect_raw, $fallback_url ) : $fallback_url;

	if (
		! isset( $_POST['hb_contact_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hb_contact_nonce'] ) ), 'hb_contact_submit' )
	) {
		wp_safe_redirect( add_query_arg( 'hb_contact', 'error', $redirect_url ) . '#hb-contact-form' );
		exit;
	}

	// Silent honeypot check for spam bots.
	if ( ! empty( $_POST['hb_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'hb_contact', 'sent', $redirect_url ) . '#hb-contact-form' );
		exit;
	}

	$name    = isset( $_POST['hb_name'] ) ? sanitize_text_field( wp_unslash( $_POST['hb_name'] ) ) : '';
	$email   = isset( $_POST['hb_email'] ) ? sanitize_email( wp_unslash( $_POST['hb_email'] ) ) : '';
	$phone   = isset( $_POST['hb_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['hb_phone'] ) ) : '';
	$product = isset( $_POST['hb_product'] ) ? sanitize_text_field( wp_unslash( $_POST['hb_product'] ) ) : '';
	$message = isset( $_POST['hb_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hb_message'] ) ) : '';

	if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
		wp_safe_redirect( add_query_arg( 'hb_contact', 'invalid', $redirect_url ) . '#hb-contact-form' );
		exit;
	}

	$site_data = the_heritage_bling_site_data();
	$to        = $site_data['email'];
	$subject   = sprintf( '[Heritage Bling Inquiry] Message from %s', $name );
	$headers   = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	);

	$body_lines = array(
		'New inquiry submitted from the Heritage Bling website:',
		'',
		'Name: ' . $name,
		'Email: ' . $email,
		'Phone / WhatsApp: ' . ( $phone ? $phone : 'Not provided' ),
		'Product link or code: ' . ( $product ? $product : 'Not provided' ),
		'',
		'Message:',
		$message,
	);

	$sent = wp_mail( $to, $subject, implode( "\n", $body_lines ), $headers );

	wp_safe_redirect( add_query_arg( 'hb_contact', $sent ? 'sent' : 'error', $redirect_url ) . '#hb-contact-form' );
	exit;
}
add_action( 'admin_post_hb_contact_submit', 'the_heritage_bling_handle_contact_submit' );
add_action( 'admin_post_nopriv_hb_contact_submit', 'the_heritage_bling_handle_contact_submit' );
