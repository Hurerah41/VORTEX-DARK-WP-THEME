<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main" style="padding-top: 16rem; padding-bottom: 10rem;">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container' ); ?> style="max-width: 90rem;">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="entry-header" style="margin-bottom: 4rem;">
				<div class="entry-meta" style="font-size: 1.4rem; color: var(--text-secondary); margin-bottom: 2rem; display: flex; gap: 2rem; align-items: center;">
					<span class="entry-date"><?php hq_posted_on(); ?></span>
					<span class="entry-author"><?php hq_posted_by(); ?></span>
					<span class="entry-reading-time"><?php echo esc_html( hq_reading_time() ); ?></span>
				</div>
				<h1 class="hero-h1" style="font-size: clamp(3.2rem, 5.5vw, 6rem); margin-bottom: 2.4rem; line-height: 1.15;"><?php the_title(); ?></h1>
				
				<?php
				$categories = get_the_category();
				if ( ! empty( $categories ) ) :
					?>
					<div class="hero-tags" style="margin-bottom: 0;">
						<?php foreach ( $categories as $category ) : ?>
							<span class="hero-tag" style="font-size: 1.2rem;"><?php echo esc_html( $category->name ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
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

			<!-- Tags -->
			<?php if ( has_tag() ) : ?>
				<div class="post-tags" style="padding: 2.4rem 0; border-top: 1px solid rgba(255,255,255,0.08); border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 6rem; display: flex; gap: 1.2rem; align-items: center; flex-wrap: wrap;">
					<span style="font-size: 1.4rem; font-weight: 600; color: var(--text-secondary);"><?php esc_html_e( 'Tags:', 'hqstudios' ); ?></span>
					<?php the_tags( '', ' ' ); ?>
				</div>
			<?php endif; ?>

			<!-- Post Navigation -->
			<nav class="navigation post-navigation" style="margin-bottom: 6rem; padding: 4rem 0; border-top: 1px solid rgba(255,255,255,0.08); border-bottom: 1px solid rgba(255,255,255,0.08);">
				<h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'hqstudios' ); ?></h2>
				<div class="nav-links" style="display: flex; justify-content: space-between; gap: 4rem;">
					<?php
					$prev_post = get_previous_post();
					$next_post = get_next_post();
					?>
					
					<div class="nav-previous" style="flex: 1;">
						<?php if ( ! empty( $prev_post ) ) : ?>
							<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" style="display: flex; flex-direction: column; gap: 0.8rem;">
								<span style="font-size: 1.2rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);"><?php esc_html_e( 'Previous Article', 'hqstudios' ); ?></span>
								<span style="font-size: 1.6rem; font-weight: 700; color: #fff; transition: color 0.3s ease;" onmouseover="this.style.color='var(--accent-green)'" onmouseout="this.style.color='#fff'"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></span>
							</a>
						<?php endif; ?>
					</div>

					<div class="nav-next" style="flex: 1; text-align: right;">
						<?php if ( ! empty( $next_post ) ) : ?>
							<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" style="display: flex; flex-direction: column; gap: 0.8rem;">
								<span style="font-size: 1.2rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);"><?php esc_html_e( 'Next Article', 'hqstudios' ); ?></span>
								<span style="font-size: 1.6rem; font-weight: 700; color: #fff; transition: color 0.3s ease;" onmouseover="this.style.color='var(--accent-green)'" onmouseout="this.style.color='#fff'"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</nav>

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
