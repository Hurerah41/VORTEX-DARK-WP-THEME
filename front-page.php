<?php
/**
 * The front page template file
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/results' );
get_template_part( 'template-parts/services' );
get_template_part( 'template-parts/cases' );
get_template_part( 'template-parts/about' );
get_template_part( 'template-parts/blog-section' );
get_template_part( 'template-parts/faq' );
get_template_part( 'template-parts/contact' );
get_template_part( 'template-parts/cta' );

get_footer();
