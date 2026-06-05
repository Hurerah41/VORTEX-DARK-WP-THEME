<?php
/**
 * Template part for displaying the FAQ section
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- ========== FAQ ========== -->
<section class="faq reveal" id="faq">
	<div class="container">
		<div class="faq-header">
			<p class="section-label"><?php esc_html_e( 'FAQ', 'hqstudios' ); ?></p>
			<h2 class="section-title">
				<?php printf( 
					/* translators: %s: italicized word. */
					esc_html__( 'Frequently asked %s', 'hqstudios' ), 
					'<em>' . esc_html__( 'questions', 'hqstudios' ) . '</em>'
				); ?>
			</h2>
		</div>
		<div class="faq-list">
			<div class="faq-item">
				<div class="faq-question">
					<span class="faq-question-text"><?php esc_html_e( 'What industries do you work with?', 'hqstudios' ); ?></span>
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">
					<div class="faq-answer-inner">
						<?php esc_html_e( 'We specialize in SaaS, fintech, e-commerce, and tech startups, but our AI automation solutions are adaptable to virtually any industry. Whether you\'re a healthcare platform, an education tech company, or a B2B service provider, we tailor our approach to your specific domain and challenges.', 'hqstudios' ); ?>
					</div>
				</div>
			</div>

			<div class="faq-item">
				<div class="faq-question">
					<span class="faq-question-text"><?php esc_html_e( 'How long does a typical project take?', 'hqstudios' ); ?></span>
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">
					<div class="faq-answer-inner">
						<?php esc_html_e( 'Most projects range from 4 to 12 weeks depending on complexity and scope. During our discovery phase, we provide clear timelines with defined milestones. MVP projects typically take 4–6 weeks, while comprehensive platform builds may extend to 12+ weeks.', 'hqstudios' ); ?>
					</div>
				</div>
			</div>

			<div class="faq-item">
				<div class="faq-question">
					<span class="faq-question-text"><?php esc_html_e( 'Do you offer ongoing support after launch?', 'hqstudios' ); ?></span>
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">
					<div class="faq-answer-inner">
						<?php esc_html_e( 'Yes, we provide comprehensive post-launch support including maintenance, performance optimization, and scaling assistance through flexible retainer packages. We also offer dedicated team extension services for long-term partnerships.', 'hqstudios' ); ?>
					</div>
				</div>
			</div>

			<div class="faq-item">
				<div class="faq-question">
					<span class="faq-question-text"><?php esc_html_e( 'What makes your AI automation different?', 'hqstudios' ); ?></span>
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">
					<div class="faq-answer-inner">
						<?php esc_html_e( 'We build custom AI solutions tailored to your specific workflows and business processes — not one-size-fits-all tools. Our team combines deep machine learning expertise with practical business understanding to create automation systems that deliver measurable ROI from day one.', 'hqstudios' ); ?>
					</div>
				</div>
			</div>

			<div class="faq-item">
				<div class="faq-question">
					<span class="faq-question-text"><?php esc_html_e( 'How do you handle project communication?', 'hqstudios' ); ?></span>
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">
					<div class="faq-answer-inner">
						<?php esc_html_e( 'We follow an agile methodology with weekly sprints, regular check-ins, and dedicated project managers for each engagement. You\'ll have direct access to your team via Slack, and we provide detailed progress reports and demos at every milestone.', 'hqstudios' ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
