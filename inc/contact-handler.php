<?php
/**
 * Contact Form AJAX Handler and Processing
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle contact form AJAX submission
 */
function hq_handle_contact_submission() {
	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'hq_contact_form_nonce' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Security check failed. Please refresh the page and try again.', 'hqstudios' ) ) );
	}

	// Honeypot field check
	if ( ! empty( $_POST['hq_hp_field'] ) ) {
		// Silent block: return success so the bot thinks it succeeded
		wp_send_json_success( array( 'message' => esc_html__( 'Thank you! Your message has been sent successfully.', 'hqstudios' ) ) );
	}

	// Rate limiting (60 seconds transient based on IP address)
	$user_ip = preg_replace( '/[^0-9a-fA-F:.]/', '', $_SERVER['REMOTE_ADDR'] );
	$transient_name = 'hq_contact_limit_' . md5( $user_ip );
	
	if ( get_transient( $transient_name ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'You are submitting forms too quickly. Please wait a minute and try again.', 'hqstudios' ) ) );
	}

	// Validate & Sanitize Inputs
	$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$company = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$budget = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	// Basic validation
	if ( empty( $name ) || empty( $email ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Name and Email are required fields.', 'hqstudios' ) ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please provide a valid email address.', 'hqstudios' ) ) );
	}

	// Set rate limit transient for 60 seconds
	set_transient( $transient_name, true, 60 );

	// Prepare email parameters
	$to = get_theme_mod( 'hq_contact_recipient_email', get_option( 'admin_email' ) );
	$subject = sprintf( '[HQ Studios Contact] New Inquiry from %s', $name );
	
	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email )
	);

	// Construct HTML Email Body
	$email_content  = '<html><body>';
	$email_content .= '<h2>New Contact Form Inquiry</h2>';
	$email_content .= '<p><strong>Name:</strong> ' . esc_html( $name ) . '</p>';
	$email_content .= '<p><strong>Email:</strong> ' . esc_html( $email ) . '</p>';
	if ( ! empty( $company ) ) {
		$email_content .= '<p><strong>Company:</strong> ' . esc_html( $company ) . '</p>';
	}
	if ( ! empty( $service ) ) {
		$email_content .= '<p><strong>Service Requested:</strong> ' . esc_html( $service ) . '</p>';
	}
	if ( ! empty( $budget ) ) {
		$email_content .= '<p><strong>Budget Range:</strong> ' . esc_html( $budget ) . '</p>';
	}
	$email_content .= '<p><strong>Message:</strong><br/>' . nl2br( esc_html( $message ) ) . '</p>';
	$email_content .= '</body></html>';

	// Send Email
	$sent = wp_mail( $to, $subject, $email_content, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => esc_html__( 'Thank you! Your message has been sent successfully.', 'hqstudios' ) ) );
	} else {
		// Log error if mail fails and delete transient to allow retrying
		delete_transient( $transient_name );
		wp_send_json_error( array( 'message' => esc_html__( 'Failed to send message. Please try again or contact us directly at hello@hqstudios.io.', 'hqstudios' ) ) );
	}
}
add_action( 'wp_ajax_hq_submit_contact', 'hq_handle_contact_submission' );
add_action( 'wp_ajax_nopriv_hq_submit_contact', 'hq_handle_contact_submission' );
