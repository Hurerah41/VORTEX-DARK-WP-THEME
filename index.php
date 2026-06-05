<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main" style="padding-top: 16rem; min-height: 80vh;">
	<div class="container">
		<header class="blog-header" style="margin-bottom: 6rem;">
			<div>
				<p class="section-label"><?php esc_html_e( 'Insights', 'hqstudios' ); ?></p>
				<h1 class="section-title">
					<?php 
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} else {
						esc_html_e( 'Latest Articles', 'hqstudios' );
					}
					?>
				</h1>
			</div>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="blog-grid">
				<?php
				$index = 0;
				while ( have_posts() ) :
					the_post();
					$index++;
					set_query_var( 'hq_loop_index', $index );
					get_template_part( 'template-parts/content-card' );
				endwhile;
				?>
			</div>

			<?php hq_pagination(); ?>

		<?php else : ?>
			<?php get_template_part( 'template-parts/content-none' ); ?>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
