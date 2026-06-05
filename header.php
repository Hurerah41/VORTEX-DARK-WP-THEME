<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ========== NAVBAR ========== -->
<nav class="navbar" id="navbar">
	<div class="container navbar-inner">
		<?php echo hq_get_site_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => 'div',
				'container_class'=> 'navbar-links',
				'items_wrap'     => '%3$s',
				'depth'          => 1,
				'fallback_cb'    => false,
			) );
		} else {
			?>
			<div class="navbar-links">
				<a href="#services"><?php esc_html_e( 'Services', 'hqstudios' ); ?></a>
				<a href="#cases"><?php esc_html_e( 'Works', 'hqstudios' ); ?></a>
				<a href="#about"><?php esc_html_e( 'About', 'hqstudios' ); ?></a>
				<a href="#blog"><?php esc_html_e( 'Insights', 'hqstudios' ); ?></a>
				<a href="#contact"><?php esc_html_e( 'Contact', 'hqstudios' ); ?></a>
			</div>
			<?php
		}
		?>

		<a href="#contact" class="btn-cta is-desktop">
			<span class="btn-cta-text"><?php esc_html_e( 'Book a Call', 'hqstudios' ); ?></span>
			<span class="btn-cta-arrow">
				<svg width="18" height="18" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg>
			</span>
		</a>
		<div class="hamburger" id="hamburger" aria-label="<?php esc_attr_e( 'Menu', 'hqstudios' ); ?>" role="button">
			<span></span><span></span>
		</div>
	</div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'items_wrap'     => '%3$s',
			'depth'          => 1,
			'fallback_cb'    => false,
		) );
	} else {
		?>
		<a href="#services" onclick="closeMobile()"><?php esc_html_e( 'Services', 'hqstudios' ); ?></a>
		<a href="#cases" onclick="closeMobile()"><?php esc_html_e( 'Works', 'hqstudios' ); ?></a>
		<a href="#about" onclick="closeMobile()"><?php esc_html_e( 'About', 'hqstudios' ); ?></a>
		<a href="#blog" onclick="closeMobile()"><?php esc_html_e( 'Insights', 'hqstudios' ); ?></a>
		<a href="#contact" onclick="closeMobile()"><?php esc_html_e( 'Contact', 'hqstudios' ); ?></a>
		<?php
	}
	?>
</div>
