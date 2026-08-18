<?php
/**
 * The header for Foundry OnePage
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	
	<!-- SEO & Open Graph Fallback -->
	<meta name="description" content="<?php echo esc_attr( get_theme_mod( 'foundry_meta_description', get_bloginfo( 'description' ) ) ); ?>">
	<meta property="og:title" content="<?php wp_title( '|', true, 'right' ); bloginfo( 'name' ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( get_theme_mod( 'foundry_meta_description', get_bloginfo( 'description' ) ) ); ?>">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
	
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Accessibility: Skip to Main Content -->
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'foundry-onepage' ); ?></a>

<!-- Site Header -->
<header id="site-header" class="site-header" role="banner">
	<div class="header-container">
		
		<!-- Brand / Logo -->
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo-link" rel="home">
					<div class="brand-logo-mark">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
				</a>
				<?php
			}
			?>
		</div>

		<!-- Desktop Navigation -->
		<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'foundry-onepage' ); ?>">
			<ul class="nav-menu">
				<li class="nav-item"><a href="#about" class="nav-link" data-nav="about"><?php esc_html_e( 'About', 'foundry-onepage' ); ?></a></li>
				<li class="nav-item"><a href="#services" class="nav-link" data-nav="services"><?php esc_html_e( 'Services', 'foundry-onepage' ); ?></a></li>
				<li class="nav-item"><a href="#trust" class="nav-link" data-nav="trust"><?php esc_html_e( 'Why Us', 'foundry-onepage' ); ?></a></li>
				<li class="nav-item"><a href="#contact" class="nav-link" data-nav="contact"><?php esc_html_e( 'Contact', 'foundry-onepage' ); ?></a></li>
			</ul>
		</nav>

		<!-- Header Actions -->
		<div class="header-actions">
			<button type="button" class="btn btn-secondary btn-sm header-callback-btn" data-modal-target="#callback-modal" data-track-event="hero_cta_click" data-track-label="header_callback">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
				</svg>
				<span><?php esc_html_e( 'Request Callback', 'foundry-onepage' ); ?></span>
			</button>

			<a href="#contact" class="btn btn-primary btn-sm header-contact-btn">
				<span><?php esc_html_e( 'Get in Touch', 'foundry-onepage' ); ?></span>
			</a>

			<!-- Mobile Hamburger Toggle -->
			<button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-controls="mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'foundry-onepage' ); ?>">
				<span class="hamburger-line"></span>
				<span class="hamburger-line"></span>
				<span class="hamburger-line"></span>
			</button>
		</div>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div id="mobile-nav" class="mobile-drawer" aria-hidden="true">
		<div class="mobile-drawer-inner">
			<ul class="mobile-nav-menu">
				<li><a href="#about" class="mobile-nav-link"><?php esc_html_e( 'About Us', 'foundry-onepage' ); ?></a></li>
				<li><a href="#services" class="mobile-nav-link"><?php esc_html_e( 'Services', 'foundry-onepage' ); ?></a></li>
				<li><a href="#trust" class="mobile-nav-link"><?php esc_html_e( 'Why Us', 'foundry-onepage' ); ?></a></li>
				<li><a href="#contact" class="mobile-nav-link"><?php esc_html_e( 'Contact Us', 'foundry-onepage' ); ?></a></li>
			</ul>
			<div class="mobile-drawer-actions">
				<button type="button" class="btn btn-secondary btn-block" data-modal-target="#callback-modal">
					<?php esc_html_e( 'Request a Callback', 'foundry-onepage' ); ?>
				</button>
				<a href="#contact" class="btn btn-primary btn-block mobile-contact-btn">
					<?php esc_html_e( 'Get Started', 'foundry-onepage' ); ?>
				</a>
			</div>
		</div>
	</div>
</header>
