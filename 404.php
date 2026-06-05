<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main" style="padding-top: 18rem; min-height: 90vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
	<div class="hero-bg" style="opacity: 0.5;">
		<div class="hero-orb hero-orb-1" style="width: 50rem; height: 50rem; top: 10%; left: 10%;"></div>
		<div class="hero-orb hero-orb-2" style="width: 40rem; height: 40rem; bottom: 10%; right: 10%;"></div>
	</div>
	
	<div class="container" style="position: relative; z-index: 1; text-align: center;">
		<p class="section-label" style="color: var(--accent-green); font-size: 1.6rem; letter-spacing: 0.3em; margin-bottom: 2rem;"><?php esc_html_e( '404 Error', 'hqstudios' ); ?></p>
		
		<h1 class="hero-h1" style="font-size: clamp(6rem, 15vw, 15rem); line-height: 0.9; margin-bottom: 3.2rem; font-weight: 900; background: linear-gradient(180deg, #fff 0%, rgba(255, 255, 255, 0.2) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
			<?php esc_html_e( 'Lost.', 'hqstudios' ); ?>
		</h1>
		
		<p class="about-desc" style="max-width: 56rem; margin: 0 auto 4rem; font-size: 1.8rem; line-height: 1.6;">
			<?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'hqstudios' ); ?>
		</p>
		
		<div style="max-width: 45rem; margin: 0 auto 4rem;">
			<?php get_search_form(); ?>
		</div>
		
		<div style="display: flex; gap: 1.6rem; justify-content: center;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">
				<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
				<span class="btn-text"><?php esc_html_e( 'Go Back Home', 'hqstudios' ); ?></span>
			</a>
		</div>
	</div>
</main>

<?php
get_footer();
