<?php
/**
 * Template part for displaying the contact section with AJAX form
 *
 * @package HQ_Studios
 */

$email     = get_theme_mod( 'hq_contact_email_display', 'hello@hqstudios.io' );
$phone     = get_theme_mod( 'hq_contact_phone_display', '+1 (555) 000-0000' );
$locations = get_theme_mod( 'hq_contact_locations_display', 'New York · London · Dubai' );
?>

<!-- ========== CONTACT ========== -->
<section class="contact reveal" id="contact">
	<div class="container contact-inner">
		<div class="contact-info">
			<h2 class="contact-heading">
				<?php printf( 
					/* translators: %s: italicized word. */
					esc_html__( 'Let\'s build something %s', 'hqstudios' ), 
					'<em style="font-style:italic;font-weight:400">' . esc_html__( 'incredible', 'hqstudios' ) . '</em>'
				); ?>
			</h2>
			<p class="contact-desc"><?php esc_html_e( 'Tell us about your project and we\'ll get back to you within 24 hours with a tailored proposal and timeline.', 'hqstudios' ); ?></p>
			
			<div class="contact-details">
				<?php if ( $email ) : ?>
					<div class="contact-detail">
						<div class="contact-detail-icon">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
						</div>
						<span class="contact-detail-text"><?php echo esc_html( $email ); ?></span>
					</div>
				<?php endif; ?>
				
				<?php if ( $phone ) : ?>
					<div class="contact-detail">
						<div class="contact-detail-icon">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
						</div>
						<span class="contact-detail-text"><?php echo esc_html( $phone ); ?></span>
					</div>
				<?php endif; ?>
				
				<?php if ( $locations ) : ?>
					<div class="contact-detail">
						<div class="contact-detail-icon">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</div>
						<span class="contact-detail-text"><?php echo esc_html( $locations ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<form class="contact-form" id="contactForm" method="POST">
			<!-- Anti-spam Honeypot Field -->
			<input type="text" name="hq_hp_field" style="display:none !important;" tabindex="-1" autocomplete="off" />

			<div class="form-row">
				<div class="form-group">
					<label class="form-label"><?php esc_html_e( 'Name', 'hqstudios' ); ?></label>
					<input class="form-input" name="name" type="text" placeholder="<?php esc_attr_e( 'Your name', 'hqstudios' ); ?>" required/>
				</div>
				<div class="form-group">
					<label class="form-label"><?php esc_html_e( 'Email', 'hqstudios' ); ?></label>
					<input class="form-input" name="email" type="email" placeholder="<?php esc_attr_e( 'your@email.com', 'hqstudios' ); ?>" required/>
				</div>
			</div>
			<div class="form-row">
				<div class="form-group">
					<label class="form-label"><?php esc_html_e( 'Company', 'hqstudios' ); ?></label>
					<input class="form-input" name="company" type="text" placeholder="<?php esc_attr_e( 'Company name', 'hqstudios' ); ?>"/>
				</div>
				<div class="form-group">
					<label class="form-label"><?php esc_html_e( 'Service', 'hqstudios' ); ?></label>
					<select class="form-select" name="service">
						<option value=""><?php esc_html_e( 'Select a service', 'hqstudios' ); ?></option>
						<option value="AI Automation"><?php esc_html_e( 'AI Automation', 'hqstudios' ); ?></option>
						<option value="Web Development"><?php esc_html_e( 'Web Development', 'hqstudios' ); ?></option>
						<option value="UI/UX Design"><?php esc_html_e( 'UI/UX Design', 'hqstudios' ); ?></option>
						<option value="Business Automation"><?php esc_html_e( 'Business Automation', 'hqstudios' ); ?></option>
						<option value="Branding Strategy"><?php esc_html_e( 'Branding Strategy', 'hqstudios' ); ?></option>
						<option value="Digital Marketing"><?php esc_html_e( 'Digital Marketing', 'hqstudios' ); ?></option>
						<option value="SEO"><?php esc_html_e( 'SEO', 'hqstudios' ); ?></option>
						<option value="AI Consultation"><?php esc_html_e( 'AI Consultation', 'hqstudios' ); ?></option>
					</select>
				</div>
			</div>
			<div class="form-row">
				<div class="form-group full">
					<label class="form-label"><?php esc_html_e( 'Budget Range', 'hqstudios' ); ?></label>
					<select class="form-select" name="budget">
						<option value=""><?php esc_html_e( 'Select budget range', 'hqstudios' ); ?></option>
						<option value="$5,000 – $10,000"><?php esc_html_e( '$5,000 – $10,000', 'hqstudios' ); ?></option>
						<option value="$10,000 – $25,000"><?php esc_html_e( '$10,000 – $25,000', 'hqstudios' ); ?></option>
						<option value="$25,000 – $50,000"><?php esc_html_e( '$25,000 – $50,000', 'hqstudios' ); ?></option>
						<option value="$50,000+"><?php esc_html_e( '$50,000+', 'hqstudios' ); ?></option>
					</select>
				</div>
			</div>
			<div class="form-row">
				<div class="form-group full">
					<label class="form-label"><?php esc_html_e( 'Message', 'hqstudios' ); ?></label>
					<textarea class="form-textarea" name="message" placeholder="<?php esc_attr_e( 'Tell us about your project...', 'hqstudios' ); ?>"></textarea>
				</div>
			</div>
			<div class="form-submit">
				<button type="submit" class="btn-primary">
					<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
					<span class="btn-text"><?php esc_html_e( 'Send Message', 'hqstudios' ); ?></span>
				</button>
			</div>
		</form>
	</div>
</section>
