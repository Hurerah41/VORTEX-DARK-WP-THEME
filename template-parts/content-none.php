<?php
/**
 * Template part for displaying a message when no posts are found
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="no-results not-found" style="padding: 10rem 0; text-align: center;">
	<h2 class="section-title" style="margin-bottom: 2.4rem;">
		<?php esc_html_e( 'Nothing Found', 'hqstudios' ); ?>
	</h2>
	
	<p class="about-desc" style="max-width: 56rem; margin: 0 auto 4rem;">
		<?php
		if ( is_search() ) {
			esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'hqstudios' );
		} else {
			esc_html_e( 'It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'hqstudios' );
		}
		?>
	</p>
	
	<div style="max-width: 45rem; margin: 0 auto 4rem;">
		<?php get_search_form(); ?>
	</div>
	
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary is-dark">
		<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
		<span class="btn-text"><?php esc_html_e( 'Return Home', 'hqstudios' ); ?></span>
	</a>
</div>
