<?php
/**
 * Template part for displaying the call-to-action (CTA) section banner
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- ========== CTA ========== -->
<section class="cta-section reveal">
	<div class="container">
		<div class="cta-card">
			<div class="cta-content">
				<h2 class="cta-heading"><?php esc_html_e( 'Ready to transform your business with AI?', 'hqstudios' ); ?></h2>
				<p class="cta-desc"><?php esc_html_e( 'Let\'s build intelligent solutions that scale your operations and drive growth. Book a free consultation today.', 'hqstudios' ); ?></p>
				<div class="cta-buttons">
					<a href="#contact" class="btn-primary">
						<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
						<span class="btn-text"><?php esc_html_e( 'Book a Consultation', 'hqstudios' ); ?></span>
					</a>
					<a href="#cases" class="btn-primary is-outline">
						<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
						<span class="btn-text"><?php esc_html_e( 'View Our Work', 'hqstudios' ); ?></span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
