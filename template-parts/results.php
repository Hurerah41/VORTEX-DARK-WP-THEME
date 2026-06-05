<?php
/**
 * Template part for displaying the results section
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- ========== RESULTS ========== -->
<section class="results reveal" id="results">
	<div class="container">
		<div class="results-top">
			<p class="section-label"><?php esc_html_e( 'Results', 'hqstudios' ); ?></p>
			<div>
				<h2 class="results-title">
					<?php printf( 
						/* translators: %s: italicized agency name. */
						esc_html__( '%s is your perfect choice in terms of', 'hqstudios' ), 
						'<em>' . esc_html__( 'HQ Studios', 'hqstudios' ) . '</em>'
					); ?>
				</h2>
				<div class="results-list">
					<div class="results-list-item">
						<span class="decor">{/}</span> 
						<?php esc_html_e( 'AI-first approach with immediate results', 'hqstudios' ); ?>
					</div>
					<div class="results-list-item">
						<span class="decor">{/}</span> 
						<?php esc_html_e( 'Guaranteed on-time deliverables', 'hqstudios' ); ?>
					</div>
					<div class="results-list-item">
						<span class="decor">{/}</span> 
						<?php esc_html_e( 'Flexible collaboration & fixed monthly rate', 'hqstudios' ); ?>
					</div>
				</div>
			</div>
		</div>
		<div class="results-grid">
			<div class="result-card">
				<div class="float-img float-img-1"></div>
				<div class="float-img float-img-2"></div>
				<p class="result-title">+170%</p>
				<p class="result-label"><?php esc_html_e( 'Automation Efficiency', 'hqstudios' ); ?></p>
				<p class="result-sublabel"><?php esc_html_e( 'Intelligent workflows that eliminate bottlenecks', 'hqstudios' ); ?></p>
			</div>
			<div class="result-card">
				<div class="float-img float-img-1"></div>
				<div class="float-img float-img-2"></div>
				<p class="result-title">4.5×</p>
				<p class="result-label"><?php esc_html_e( 'Revenue Growth After Implementation', 'hqstudios' ); ?></p>
				<p class="result-sublabel"><?php esc_html_e( 'Solutions that scale business impact', 'hqstudios' ); ?></p>
			</div>
			<div class="result-card">
				<div class="float-img float-img-1"></div>
				<div class="float-img float-img-2"></div>
				<p class="result-title">-37%</p>
				<p class="result-label"><?php esc_html_e( 'Operational Costs Reduced', 'hqstudios' ); ?></p>
				<p class="result-sublabel"><?php esc_html_e( 'Smarter systems, fewer resources, bigger results', 'hqstudios' ); ?></p>
			</div>
		</div>
	</div>
</section>
