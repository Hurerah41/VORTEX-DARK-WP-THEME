<?php
/**
 * Template part for displaying the blog/insights section
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
);

$blog_query = new WP_Query( $args );
?>

<!-- ========== BLOG ========== -->
<section class="blog reveal" id="blog">
	<div class="container">
		<div class="blog-header">
			<div>
				<p class="section-label"><?php esc_html_e( 'Insights', 'hqstudios' ); ?></p>
				<h2 class="section-title">
					<?php printf( 
						/* translators: %s: italicized word. */
						esc_html__( 'Latest from our %s', 'hqstudios' ), 
						'<em>' . esc_html__( 'blog', 'hqstudios' ) . '</em>'
					); ?>
				</h2>
			</div>
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn-primary is-dark">
				<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
				<span class="btn-text"><?php esc_html_e( 'View all articles', 'hqstudios' ); ?></span>
			</a>
		</div>

		<div class="blog-grid">
			<?php
			if ( $blog_query->have_posts() ) :
				$index = 0;
				while ( $blog_query->have_posts() ) : $blog_query->the_post();
					$index++;
					// Set loop index to map fallback gradient classes
					set_query_var( 'hq_loop_index', $index );
					get_template_part( 'template-parts/content-card' );
				endwhile;
				wp_reset_postdata();
			else :
				// Mock Fallback Cards if there are no posts in the database yet
				?>
				<!-- Mock Post 1 -->
				<div class="blog-card" onclick="window.location.hash='#contact'">
					<div class="blog-card-img blog-card-img-1">
						<div class="blog-card-img-inner"></div>
						<div class="blog-card-tags">
							<span class="blog-card-tag"><?php esc_html_e( 'AI', 'hqstudios' ); ?></span>
							<span class="blog-card-tag"><?php esc_html_e( 'Automation', 'hqstudios' ); ?></span>
						</div>
					</div>
					<div class="blog-card-body">
						<h3 class="blog-card-title"><?php esc_html_e( 'How AI Automation Is Reshaping Business Operations in 2024', 'hqstudios' ); ?></h3>
						<p class="blog-card-date"><?php esc_html_e( 'Nov 15, 2024', 'hqstudios' ); ?></p>
					</div>
				</div>

				<!-- Mock Post 2 -->
				<div class="blog-card" onclick="window.location.hash='#contact'">
					<div class="blog-card-img blog-card-img-2">
						<div class="blog-card-img-inner"></div>
						<div class="blog-card-tags">
							<span class="blog-card-tag"><?php esc_html_e( 'Design', 'hqstudios' ); ?></span>
							<span class="blog-card-tag"><?php esc_html_e( 'SaaS', 'hqstudios' ); ?></span>
						</div>
					</div>
					<div class="blog-card-body">
						<h3 class="blog-card-title"><?php esc_html_e( 'The Ultimate Guide to Premium SaaS Interface Design', 'hqstudios' ); ?></h3>
						<p class="blog-card-date"><?php esc_html_e( 'Oct 28, 2024', 'hqstudios' ); ?></p>
					</div>
				</div>

				<!-- Mock Post 3 -->
				<div class="blog-card" onclick="window.location.hash='#contact'">
					<div class="blog-card-img blog-card-img-3">
						<div class="blog-card-img-inner"></div>
						<div class="blog-card-tags">
							<span class="blog-card-tag"><?php esc_html_e( 'Strategy', 'hqstudios' ); ?></span>
							<span class="blog-card-tag"><?php esc_html_e( 'Growth', 'hqstudios' ); ?></span>
						</div>
					</div>
					<div class="blog-card-body">
						<h3 class="blog-card-title"><?php esc_html_e( '5 Digital Transformation Strategies Every Startup Needs', 'hqstudios' ); ?></h3>
						<p class="blog-card-date"><?php esc_html_e( 'Oct 12, 2024', 'hqstudios' ); ?></p>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
