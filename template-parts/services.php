<?php
/**
 * Template part for displaying the services section (light background)
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- ========== SERVICES (LIGHT BG) ========== -->
<section class="services reveal" id="services">
	<div class="container">
		<div class="services-top">
			<p class="section-label is-dark"><?php esc_html_e( 'Services', 'hqstudios' ); ?></p>
			<h2 class="section-title services-title">
				<?php printf( 
					/* translators: %s: italicized subtitle text. */
					esc_html__( 'AI Automation & Digital Solutions %s', 'hqstudios' ), 
					'<em>' . esc_html__( 'Services We Offer', 'hqstudios' ) . '</em>'
				); ?>
			</h2>
		</div>
		<div class="services-content">
			<!-- Column 1: AI & Automation -->
			<div class="services-category">
				<h3 class="services-category-title"><?php esc_html_e( 'AI & Automation', 'hqstudios' ); ?></h3>
				<div class="services-links">
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'AI Automation', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'Business Automation', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'AI Consultation', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'Process Optimization', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
				</div>
			</div>

			<!-- Column 2: Design -->
			<div class="services-category">
				<h3 class="services-category-title"><?php esc_html_e( 'Design', 'hqstudios' ); ?></h3>
				<div class="services-links">
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'UI/UX Design', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'Web Design', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'Mobile App Design', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'Branding Strategy', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
				</div>
			</div>

			<!-- Column 3: Development -->
			<div class="services-category">
				<h3 class="services-category-title"><?php esc_html_e( 'Development', 'hqstudios' ); ?></h3>
				<div class="services-links">
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'Web Development', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'MVP Development', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'API Integration', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'SEO Optimization', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
					<a href="#contact" class="service-link">
						<span class="service-link-text"><?php esc_html_e( 'Digital Marketing', 'hqstudios' ); ?></span>
						<span class="service-link-icon"><svg width="33" height="32" viewBox="0 0 33 32" fill="none"><path d="M11.336 21H21.336M21.336 11V21M21.336 21L11.336 11" stroke="#141515" stroke-width="1.6"/></svg></span>
					</a>
				</div>
			</div>
		</div>
		
		<div class="services-bottom">
			<div class="services-ceo">
				<div class="services-ceo-avatar"><?php esc_html_e( 'AK', 'hqstudios' ); ?></div>
				<div class="services-ceo-info">
					<p class="ceo-name"><?php esc_html_e( 'Ahmad Khan', 'hqstudios' ); ?></p>
					<p class="ceo-role"><?php esc_html_e( 'Founder & CEO', 'hqstudios' ); ?></p>
				</div>
			</div>
			<div class="services-bottom-right">
				<p class="services-bottom-text"><?php esc_html_e( 'Grow revenue and maximize ROI with our AI-powered digital solutions and automation services.', 'hqstudios' ); ?></p>
				<a href="#contact" class="btn-primary">
					<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
					<span class="btn-text"><?php esc_html_e( 'Book a Call', 'hqstudios' ); ?></span>
				</a>
			</div>
		</div>
	</div>
</section>
