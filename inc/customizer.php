<?php
/**
 * Theme Customizer Settings
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function hq_customize_register( $wp_customize ) {

	// ==========================================
	// 1. PANEL: HQ STUDIOS THEME OPTIONS
	// ==========================================
	$wp_customize->add_panel( 'hq_theme_options_panel', array(
		'title'       => esc_html__( 'HQ Studios Options', 'hqstudios' ),
		'description' => esc_html__( 'Manage all text, CTA buttons, and options for the HQ Studios landing page.', 'hqstudios' ),
		'priority'    => 30,
	) );

	// ==========================================
	// SECTION: Hero Section Settings
	// ==========================================
	$wp_customize->add_section( 'hq_hero_section', array(
		'title'    => esc_html__( 'Hero Section', 'hqstudios' ),
		'panel'    => 'hq_theme_options_panel',
		'priority' => 10,
	) );

	// Hero Title (First Part)
	$wp_customize->add_setting( 'hq_hero_title_part_1', array(
		'default'           => 'We design and build digital products that drive AI-powered growth',
		'sanitize_callback' => 'wp_kses_post',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'hq_hero_title_part_1', array(
		'label'       => esc_html__( 'Hero Title', 'hqstudios' ),
		'description' => esc_html__( 'Enter the hero heading HTML. Use spans with classes "word-link is-purple", "word-link is-green", or "word-link is-cyan" for animated interactive words.', 'hqstudios' ),
		'section'     => 'hq_hero_section',
		'type'        => 'textarea',
	) );

	// Hero Subtitle
	$wp_customize->add_setting( 'hq_hero_subtitle', array(
		'default'           => 'We craft scalable digital products, intelligent automation systems, and premium user experiences for modern brands ready to scale.',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'hq_hero_subtitle', array(
		'label'   => esc_html__( 'Hero Subtitle', 'hqstudios' ),
		'section' => 'hq_hero_section',
		'type'    => 'textarea',
	) );

	// Hero Primary Button Text
	$wp_customize->add_setting( 'hq_hero_btn_primary_text', array(
		'default'           => 'Explore Solutions',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hq_hero_btn_primary_text', array(
		'label'   => esc_html__( 'Primary Button Text', 'hqstudios' ),
		'section' => 'hq_hero_section',
		'type'    => 'text',
	) );

	// Hero Primary Button Link
	$wp_customize->add_setting( 'hq_hero_btn_primary_link', array(
		'default'           => '#cases',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hq_hero_btn_primary_link', array(
		'label'   => esc_html__( 'Primary Button Link', 'hqstudios' ),
		'section' => 'hq_hero_section',
		'type'    => 'text',
	) );

	// Hero Secondary Button Text
	$wp_customize->add_setting( 'hq_hero_btn_secondary_text', array(
		'default'           => 'Book Consultation',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hq_hero_btn_secondary_text', array(
		'label'   => esc_html__( 'Secondary Button Text', 'hqstudios' ),
		'section' => 'hq_hero_section',
		'type'    => 'text',
	) );

	// Hero Secondary Button Link
	$wp_customize->add_setting( 'hq_hero_btn_secondary_link', array(
		'default'           => '#contact',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hq_hero_btn_secondary_link', array(
		'label'   => esc_html__( 'Secondary Button Link', 'hqstudios' ),
		'section' => 'hq_hero_section',
		'type'    => 'text',
	) );

	// Hero Tags List
	$wp_customize->add_setting( 'hq_hero_tags', array(
		'default'           => 'AI Automation, Web Development, UI/UX Design, Business Automation, Branding, Digital Marketing, SEO',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hq_hero_tags', array(
		'label'       => esc_html__( 'Hero Tags', 'hqstudios' ),
		'description' => esc_html__( 'Comma-separated list of tags to show in the Hero section.', 'hqstudios' ),
		'section'     => 'hq_hero_section',
		'type'        => 'text',
	) );

	// ==========================================
	// SECTION: Contact Information & AJAX Email
	// ==========================================
	$wp_customize->add_section( 'hq_contact_section', array(
		'title'    => esc_html__( 'Contact Information & Email', 'hqstudios' ),
		'panel'    => 'hq_theme_options_panel',
		'priority' => 20,
	) );

	// Recipient Email for AJAX Form
	$wp_customize->add_setting( 'hq_contact_recipient_email', array(
		'default'           => get_option( 'admin_email' ),
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'hq_contact_recipient_email', array(
		'label'       => esc_html__( 'Form Submission Recipient Email', 'hqstudios' ),
		'description' => esc_html__( 'Email address where contact form submissions will be sent.', 'hqstudios' ),
		'section'     => 'hq_contact_section',
		'type'        => 'email',
	) );

	// Contact Email Display
	$wp_customize->add_setting( 'hq_contact_email_display', array(
		'default'           => 'hello@hqstudios.io',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'hq_contact_email_display', array(
		'label'   => esc_html__( 'Email (Display)', 'hqstudios' ),
		'section' => 'hq_contact_section',
		'type'    => 'text',
	) );

	// Contact Phone Display
	$wp_customize->add_setting( 'hq_contact_phone_display', array(
		'default'           => '+1 (555) 000-0000',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'hq_contact_phone_display', array(
		'label'   => esc_html__( 'Phone Number (Display)', 'hqstudios' ),
		'section' => 'hq_contact_section',
		'type'    => 'text',
	) );

	// Locations Display (Separated by comma or slash)
	$wp_customize->add_setting( 'hq_contact_locations_display', array(
		'default'           => 'New York · London · Dubai',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'hq_contact_locations_display', array(
		'label'       => esc_html__( 'Locations text', 'hqstudios' ),
		'description' => esc_html__( 'Locations text displayed next to the pin icon in the contact section.', 'hqstudios' ),
		'section'     => 'hq_contact_section',
		'type'        => 'text',
	) );

	// ==========================================
	// SECTION: Social Links
	// ==========================================
	$wp_customize->add_section( 'hq_social_section', array(
		'title'    => esc_html__( 'Social Media Links', 'hqstudios' ),
		'panel'    => 'hq_theme_options_panel',
		'priority' => 30,
	) );

	// LinkedIn
	$wp_customize->add_setting( 'hq_social_linkedin', array(
		'default'           => '#',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'hq_social_linkedin', array(
		'label'   => esc_html__( 'LinkedIn URL', 'hqstudios' ),
		'section' => 'hq_social_section',
		'type'    => 'url',
	) );

	// X (Twitter)
	$wp_customize->add_setting( 'hq_social_twitter', array(
		'default'           => '#',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'hq_social_twitter', array(
		'label'   => esc_html__( 'X (Twitter) URL', 'hqstudios' ),
		'section' => 'hq_social_section',
		'type'    => 'url',
	) );

	// Dribbble
	$wp_customize->add_setting( 'hq_social_dribbble', array(
		'default'           => '#',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'hq_social_dribbble', array(
		'label'   => esc_html__( 'Dribbble URL', 'hqstudios' ),
		'section' => 'hq_social_section',
		'type'    => 'url',
	) );

	// GitHub
	$wp_customize->add_setting( 'hq_social_github', array(
		'default'           => '#',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'hq_social_github', array(
		'label'   => esc_html__( 'GitHub URL', 'hqstudios' ),
		'section' => 'hq_social_section',
		'type'    => 'url',
	) );

	// ==========================================
	// SECTION: Footer Settings
	// ==========================================
	$wp_customize->add_section( 'hq_footer_section', array(
		'title'    => esc_html__( 'Footer Options', 'hqstudios' ),
		'panel'    => 'hq_theme_options_panel',
		'priority' => 40,
	) );

	// Copyright Text
	$wp_customize->add_setting( 'hq_footer_copyright', array(
		'default'           => '© 2024 HQ Studios. All rights reserved.',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'hq_footer_copyright', array(
		'label'       => esc_html__( 'Copyright text', 'hqstudios' ),
		'description' => esc_html__( 'Use %year% placeholder to output current year dynamically.', 'hqstudios' ),
		'section'     => 'hq_footer_section',
		'type'        => 'text',
	) );

	// Enable selective refresh for fast previews in customizer
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'hq_hero_title_part_1', array(
			'selector'            => '.hero-h1',
			'container_inclusive' => false,
			'render_callback'     => 'hq_customize_partial_hero_title',
		) );
		$wp_customize->selective_refresh->add_partial( 'hq_hero_subtitle', array(
			'selector'            => '.hero-subtitle',
			'container_inclusive' => false,
			'render_callback'     => 'hq_customize_partial_hero_subtitle',
		) );
		$wp_customize->selective_refresh->add_partial( 'hq_footer_copyright', array(
			'selector'            => '.footer-copyright',
			'container_inclusive' => false,
			'render_callback'     => 'hq_customize_partial_footer_copyright',
		) );
	}
}
add_action( 'customize_register', 'hq_customize_register' );

/**
 * Render functions for customizer partials
 */
function hq_customize_partial_hero_title() {
	return get_theme_mod( 'hq_hero_title_part_1' );
}

function hq_customize_partial_hero_subtitle() {
	return get_theme_mod( 'hq_hero_subtitle' );
}

function hq_customize_partial_footer_copyright() {
	$copyright = get_theme_mod( 'hq_footer_copyright', '© 2024 HQ Studios. All rights reserved.' );
	return str_replace( '%year%', date( 'Y' ), $copyright );
}
