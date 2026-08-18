<?php
/**
 * Foundry OnePage functions and definitions
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'FOUNDRY_VERSION', '1.0.0' );
define( 'FOUNDRY_DIR', get_template_directory() );
define( 'FOUNDRY_URI', get_template_directory_uri() );

/**
 * Theme Setup: Register support for WordPress core features.
 */
function foundry_theme_setup() {
	// Let WordPress manage document title
	add_theme_support( 'title-tag' );

	// Enable featured images
	add_theme_support( 'post-thumbnails' );

	// Enable Custom Logo
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'site-title', 'site-description' ),
		)
	);

	// Output valid HTML5 elements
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
			'navigation-widgets',
		)
	);

	// Register Primary Navigation Menu (supports future multi-page)
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'foundry-onepage' ),
			'footer'  => esc_html__( 'Footer Navigation', 'foundry-onepage' ),
		)
	);
}
add_action( 'after_setup_theme', 'foundry_theme_setup' );

/**
 * Enqueue scripts and styles.
 */
function foundry_enqueue_assets() {
	// Google Fonts: Plus Jakarta Sans & Inter
	wp_enqueue_style(
		'foundry-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap',
		array(),
		null
	);

	// Theme Main CSS
	wp_enqueue_style(
		'foundry-theme-style',
		get_stylesheet_uri(),
		array(),
		FOUNDRY_VERSION
	);

	wp_enqueue_style(
		'foundry-main-css',
		FOUNDRY_URI . '/assets/css/main.css',
		array( 'foundry-theme-style' ),
		FOUNDRY_VERSION
	);

	// Theme Main JS (Vanilla ES6+ module)
	wp_enqueue_script(
		'foundry-main-js',
		FOUNDRY_URI . '/assets/js/main.js',
		array(),
		FOUNDRY_VERSION,
		true
	);

	// Localize AJAX endpoint and security nonces
	wp_localize_script(
		'foundry-main-js',
		'foundryData',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'foundry_lead_nonce' ),
			'i18n'      => array(
				'submitting'      => esc_html__( 'Sending...', 'foundry-onepage' ),
				'submitSuccess'   => esc_html__( 'Thanks! Your request has been received. We will get back to you shortly.', 'foundry-onepage' ),
				'submitError'     => esc_html__( 'Something went wrong. Please check your inputs and try again.', 'foundry-onepage' ),
				'rateLimitError'  => esc_html__( 'Please wait a moment before submitting another request.', 'foundry-onepage' ),
				'requiredField'   => esc_html__( 'This field is required.', 'foundry-onepage' ),
				'invalidEmail'    => esc_html__( 'Please provide a valid email address.', 'foundry-onepage' ),
				'invalidPhone'    => esc_html__( 'Please provide a valid phone number.', 'foundry-onepage' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'foundry_enqueue_assets' );

/**
 * Enqueue Admin Assets
 */
function foundry_enqueue_admin_assets( $hook ) {
	if ( strpos( $hook, 'foundry_leads' ) !== false ) {
		wp_enqueue_style(
			'foundry-admin-css',
			FOUNDRY_URI . '/assets/css/admin.css',
			array(),
			FOUNDRY_VERSION
		);

		wp_enqueue_script(
			'foundry-admin-js',
			FOUNDRY_URI . '/assets/js/admin.js',
			array( 'jquery' ),
			FOUNDRY_VERSION,
			true
		);

		wp_localize_script(
			'foundry-admin-js',
			'foundryAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'foundry_admin_nonce' ),
			)
		);
	}
}
add_action( 'admin_enqueue_scripts', 'foundry_enqueue_admin_assets' );

/**
 * Include Subsystems
 */
require_once FOUNDRY_DIR . '/inc/security.php';
require_once FOUNDRY_DIR . '/inc/performance.php';
require_once FOUNDRY_DIR . '/inc/cpt-services.php';
require_once FOUNDRY_DIR . '/inc/leads.php';
require_once FOUNDRY_DIR . '/inc/customizer.php';
require_once FOUNDRY_DIR . '/inc/analytics.php';
