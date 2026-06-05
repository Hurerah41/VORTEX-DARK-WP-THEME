<?php
/**
 * Template Name: Contact Page
 *
 * This is a dedicated template for displaying the contact page.
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/contact' );

get_footer();
