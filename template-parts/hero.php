<?php
/**
 * Template part for displaying the hero section
 *
 * @package HQ_Studios
 */

$title = get_theme_mod( 'hq_hero_title_part_1', 'We <span class="word-link is-purple">design</span> and build <span class="word-link is-green">digital products</span> that drive <span class="word-link is-cyan">AI&#8209;powered</span> growth' );
$subtitle = get_theme_mod( 'hq_hero_subtitle', 'We craft scalable digital products, intelligent automation systems, and premium user experiences for modern brands ready to scale.' );
$btn_primary_text = get_theme_mod( 'hq_hero_btn_primary_text', 'Explore Solutions' );
$btn_primary_link = get_theme_mod( 'hq_hero_btn_primary_link', '#cases' );
$btn_secondary_text = get_theme_mod( 'hq_hero_btn_secondary_text', 'Book Consultation' );
$btn_secondary_link = get_theme_mod( 'hq_hero_btn_secondary_link', '#contact' );
$tags_string = get_theme_mod( 'hq_hero_tags', 'AI Automation, Web Development, UI/UX Design, Business Automation, Branding, Digital Marketing, SEO' );
$tags = array_map( 'trim', explode( ',', $tags_string ) );
?>

<!-- ========== HERO ========== -->
<section class="hero" id="hero">
	<div class="hero-bg">
		<div class="hero-orb hero-orb-1"></div>
		<div class="hero-orb hero-orb-2"></div>
		<div class="hero-orb hero-orb-3"></div>
		<div class="hero-orb hero-orb-4"></div>
	</div>
	<div class="container hero-content">
		<h1 class="hero-h1">
			<?php echo wp_kses( $title, array(
				'span' => array( 'class' => array() ),
				'br' => array(),
				'em' => array()
			) ); ?>
		</h1>
		<p class="hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
		
		<?php if ( ! empty( $tags ) ) : ?>
			<div class="hero-tags">
				<?php foreach ( $tags as $tag ) : ?>
					<span class="hero-tag"><?php echo esc_html( $tag ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="hero-buttons">
			<?php if ( $btn_primary_text ) : ?>
				<a href="<?php echo esc_url( $btn_primary_link ); ?>" class="btn-primary">
					<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
					<span class="btn-text"><?php echo esc_html( $btn_primary_text ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( $btn_secondary_text ) : ?>
				<a href="<?php echo esc_url( $btn_secondary_link ); ?>" class="btn-primary is-outline">
					<span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span>
					<span class="btn-text"><?php echo esc_html( $btn_secondary_text ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<div class="logo-ticker">
			<div class="logo-ticker-track">
				<span class="logo-ticker-item"><?php esc_html_e( 'NovaTech', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'ScaleFlow', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'BrightPath', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'Quantum', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'DataPulse', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'TechCorp', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'Nexus AI', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'CloudSync', 'hqstudios' ); ?></span>
				
				<!-- Repeat for loop ticker effect -->
				<span class="logo-ticker-item"><?php esc_html_e( 'NovaTech', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'ScaleFlow', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'BrightPath', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'Quantum', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'DataPulse', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'TechCorp', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'Nexus AI', 'hqstudios' ); ?></span>
				<span class="logo-ticker-item"><?php esc_html_e( 'CloudSync', 'hqstudios' ); ?></span>
			</div>
		</div>
	</div>
</section>
