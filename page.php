<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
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

<main id="primary" class="site-main" style="padding-top: 16rem; padding-bottom: 10rem; min-height: 80vh;">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container' ); ?> style="max-width: 90rem;">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="entry-header" style="margin-bottom: 4rem;">
				<h1 class="hero-h1" style="font-size: clamp(3.2rem, 5.5vw, 6rem); line-height: 1.15;"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="post-thumbnail" style="border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 6rem; border: 1px solid rgba(255, 255, 255, 0.08);">
					<?php the_post_thumbnail( 'large', array( 'style' => 'width:100%; height:auto; display:block;' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content" style="font-size: 1.8rem; line-height: 1.7; color: rgba(255,255,255,0.85); margin-bottom: 6rem;">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'hqstudios' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<!-- Comments -->
			<?php
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
			?>

		<?php endwhile; ?>
	</article>
</main>

<?php
get_footer();
