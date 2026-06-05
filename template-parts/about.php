<?php
/**
 * Template part for displaying the about section
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- ========== ABOUT ========== -->
<section class="about reveal" id="about">
	<div class="about-bg"></div>
	<div class="container about-inner">
		<h2 class="about-heading">
			<?php printf( 
				/* translators: %s: italicized word. */
				esc_html__( 'AI-powered digital solutions that fuel %s', 'hqstudios' ), 
				'<em>' . esc_html__( 'growth', 'hqstudios' ) . '</em>'
			); ?>
		</h2>
		<div class="about-right">
			<p class="about-desc"><?php esc_html_e( 'For over 5 years, we have delivered 120+ digital solutions for startups, SaaS companies, and scaling brands. Our team combines deep technical expertise with premium design to create products that drive real business impact.', 'hqstudios' ); ?></p>
			<div class="about-stats">
				<div class="about-stat">
					<p class="about-stat-num"><?php esc_html_e( '120+', 'hqstudios' ); ?></p>
					<p class="about-stat-label"><?php esc_html_e( 'Projects Delivered', 'hqstudios' ); ?></p>
				</div>
				<div class="about-stat">
					<p class="about-stat-num"><?php esc_html_e( '50+', 'hqstudios' ); ?></p>
					<p class="about-stat-label"><?php esc_html_e( 'Automation Systems', 'hqstudios' ); ?></p>
				</div>
				<div class="about-stat">
					<p class="about-stat-num"><?php esc_html_e( '98%', 'hqstudios' ); ?></p>
					<p class="about-stat-label"><?php esc_html_e( 'Client Satisfaction', 'hqstudios' ); ?></p>
				</div>
				<div class="about-stat">
					<p class="about-stat-num"><?php esc_html_e( '5+', 'hqstudios' ); ?></p>
					<p class="about-stat-label"><?php esc_html_e( 'Years Experience', 'hqstudios' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>
