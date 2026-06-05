<?php
/**
 * HQ Studios functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package HQ_Studios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * @global int $content_width
 */
if ( ! isset( $content_width ) ) {
	$content_width = 1440; /* pixels */
}

if ( ! function_exists( 'hq_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function hq_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 */
		load_theme_textdomain( 'hqstudios', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and WordPress will
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in two locations.
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'hqstudios' ),
				'footer'  => esc_html__( 'Footer Menu', 'hqstudios' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 60,
				'width'       => 200,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Add support for wide and full alignment blocks
		add_theme_support( 'align-wide' );

		// Add support for responsive embeds
		add_theme_support( 'responsive-embeds' );

		// Add editor styles support
		add_theme_support( 'editor-styles' );

		// Elementor support hook
		add_theme_support( 'elementor' );
	}
endif;
add_action( 'after_setup_theme', 'hq_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function hq_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'hqstudios' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'hqstudios' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	// Register 4 footer columns
	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf( esc_html__( 'Footer Column %d', 'hqstudios' ), $i ),
				'id'            => sprintf( 'footer-%d', $i ),
				'description'   => sprintf( esc_html__( 'Widgets for footer column %d.', 'hqstudios' ), $i ),
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<p class="footer-col-title">',
				'after_title'   => '</p>',
			)
		);
	}
}
add_action( 'widgets_init', 'hq_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function hq_scripts() {
	// Google Fonts
	wp_enqueue_style( 'hq-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null );

	// Main stylesheet (style.css in root, which imports assets/css/style.css)
	wp_enqueue_style( 'hq-style', get_stylesheet_uri(), array(), '1.0.0' );

	// Main interactive Javascript
	wp_enqueue_script( 'hq-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );

	// AJAX Contact Form Javascript
	wp_enqueue_script( 'hq-contact-form-js', get_template_directory_uri() . '/assets/js/contact-form.js', array(), '1.0.0', true );

	// Localize AJAX script parameters
	wp_localize_script( 'hq-contact-form-js', 'hqContact', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'hq_contact_form_nonce' )
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hq_scripts' );

/**
 * Helper: Retrieve site logo or display text fallback
 */
function hq_get_site_logo() {
	if ( has_custom_logo() ) {
		return get_custom_logo();
	}
	
	// Fallback text logo matching the visual style of index.html
	$logo_html = sprintf(
		'<a href="%s" class="navbar-logo">%s<span>.</span>Studios</a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
	return $logo_html;
}

/**
 * Include Customizer, Template tags, and AJAX Handlers
 */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/contact-handler.php';
