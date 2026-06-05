<?php
/**
 * The template for displaying archive pages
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

<main id="primary" class="site-main" style="padding-top: 16rem; min-height: 80vh; padding-bottom: 10rem;">
	<div class="container">
		<header class="archive-header" style="margin-bottom: 6rem;">
			<p class="section-label"><?php esc_html_e( 'Archive', 'hqstudios' ); ?></p>
			<?php
			the_archive_title( '<h1 class="section-title" style="margin-bottom: 2rem;">', '</h1>' );
			the_archive_description( '<div class="archive-description about-desc" style="max-width: 70rem;">', '</div>' );
			?>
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
