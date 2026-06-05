<?php
/**
 * The template for displaying search forms
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 1.2rem; width: 100%;">
	<label style="flex-grow: 1;">
		<span class="screen-reader-text"><?php echo esc_html_x( 'Search for:', 'label', 'hqstudios' ); ?></span>
		<input type="search" class="search-field form-input" style="width: 100%;" placeholder="<?php echo esc_attr_x( 'Search articles & insights...', 'placeholder', 'hqstudios' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	</label>
	<button type="submit" class="btn-primary" style="flex-shrink: 0;">
		<span class="btn-arrow" style="width: 4.8rem;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></span>
		<span class="btn-text" style="padding: 1.4rem 2rem;"><?php echo esc_html_x( 'Search', 'submit button', 'hqstudios' ); ?></span>
	</button>
</form>
