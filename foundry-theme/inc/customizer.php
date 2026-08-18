<?php
/**
 * Subsystem: Theme Customizer Settings
 *
 * Allows live administrative editing of Hero, About, Services, Contact & Notification routing.
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function foundry_customize_register( $wp_customize ) {
	
	// Master Panel: Foundry OnePage Configuration
	$wp_customize->add_panel(
		'foundry_settings_panel',
		array(
			'title'       => __( 'Foundry OnePage Settings', 'foundry-onepage' ),
			'description' => __( 'Configure content, hero messaging, contact information, and lead notifications.', 'foundry-onepage' ),
			'priority'    => 30,
		)
	);

	// =========================================================================
	// 1. Hero Section Settings
	// =========================================================================
	$wp_customize->add_section(
		'foundry_hero_section',
		array(
			'title'    => __( 'Hero Section', 'foundry-onepage' ),
			'panel'    => 'foundry_settings_panel',
			'priority' => 10,
		)
	);

	$wp_customize->add_setting(
		'foundry_hero_eyebrow',
		array(
			'default'           => 'Next-Generation Web Architecture',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_hero_eyebrow',
		array(
			'label'    => __( 'Hero Eyebrow Tagline', 'foundry-onepage' ),
			'section'  => 'foundry_hero_section',
			'type'     => 'text',
		)
	);

	$wp_customize->add_setting(
		'foundry_hero_headline',
		array(
			'default'           => 'High-Performance Digital Platforms Built for Scale.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_hero_headline',
		array(
			'label'    => __( 'Hero Main Headline', 'foundry-onepage' ),
			'section'  => 'foundry_hero_section',
			'type'     => 'text',
		)
	);

	$wp_customize->add_setting(
		'foundry_hero_subheadline',
		array(
			'default'           => 'We engineer bespoke digital systems, high-converting web applications, and resilient technical infrastructure designed for immediate commercial impact.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'foundry_hero_subheadline',
		array(
			'label'    => __( 'Hero Supporting Statement', 'foundry-onepage' ),
			'section'  => 'foundry_hero_section',
			'type'     => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'foundry_hero_cta_primary',
		array(
			'default'           => 'Start a Project',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_hero_cta_primary',
		array(
			'label'    => __( 'Primary CTA Button Label', 'foundry-onepage' ),
			'section'  => 'foundry_hero_section',
			'type'     => 'text',
		)
	);

	$wp_customize->add_setting(
		'foundry_hero_cta_secondary',
		array(
			'default'           => 'Request a Callback',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_hero_cta_secondary',
		array(
			'label'    => __( 'Secondary CTA Button Label', 'foundry-onepage' ),
			'section'  => 'foundry_hero_section',
			'type'     => 'text',
		)
	);

	// =========================================================================
	// 2. About Section Settings
	// =========================================================================
	$wp_customize->add_section(
		'foundry_about_section',
		array(
			'title'    => __( 'About Section', 'foundry-onepage' ),
			'panel'    => 'foundry_settings_panel',
			'priority' => 20,
		)
	);

	$wp_customize->add_setting(
		'foundry_about_title',
		array(
			'default'           => 'Engineered for Performance. Designed for Commercial Scale.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_about_title',
		array(
			'label'    => __( 'About Section Heading', 'foundry-onepage' ),
			'section'  => 'foundry_about_section',
			'type'     => 'text',
		)
	);

	$wp_customize->add_setting(
		'foundry_about_story',
		array(
			'default'           => 'We build digital solutions that reject the compromises of generic site-builders. By uniting rigorous software engineering principles with conversion-focused design, we provide businesses with a bespoke, secure, and extensible foundation ready to scale from day one.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'foundry_about_story',
		array(
			'label'    => __( 'About Story & Narrative', 'foundry-onepage' ),
			'section'  => 'foundry_about_section',
			'type'     => 'textarea',
		)
	);

	// =========================================================================
	// 3. Contact & Notification Settings
	// =========================================================================
	$wp_customize->add_section(
		'foundry_contact_section',
		array(
			'title'    => __( 'Contact & Lead Routing', 'foundry-onepage' ),
			'panel'    => 'foundry_settings_panel',
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'foundry_notification_email',
		array(
			'default'           => get_option( 'admin_email' ),
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'foundry_notification_email',
		array(
			'label'       => __( 'Lead Notification Destination Email', 'foundry-onepage' ),
			'description' => __( 'Incoming Contact Inquiries and Callback Requests will be securely routed here.', 'foundry-onepage' ),
			'section'     => 'foundry_contact_section',
			'type'        => 'email',
		)
	);

	$wp_customize->add_setting(
		'foundry_phone',
		array(
			'default'           => '+1 (555) 234-5678',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_phone',
		array(
			'label'    => __( 'Display Phone Number', 'foundry-onepage' ),
			'section'  => 'foundry_contact_section',
			'type'     => 'text',
		)
	);

	$wp_customize->add_setting(
		'foundry_email',
		array(
			'default'           => 'hello@webfoundry.io',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'foundry_email',
		array(
			'label'    => __( 'Public Display Email', 'foundry-onepage' ),
			'section'  => 'foundry_contact_section',
			'type'     => 'email',
		)
	);

	$wp_customize->add_setting(
		'foundry_address',
		array(
			'default'           => '100 Innovation Blvd, Suite 400, San Francisco, CA',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_address',
		array(
			'label'    => __( 'Office Address', 'foundry-onepage' ),
			'section'  => 'foundry_contact_section',
			'type'     => 'text',
		)
	);

	$wp_customize->add_setting(
		'foundry_hours',
		array(
			'default'           => 'Monday - Friday: 9:00 AM - 6:00 PM EST',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'foundry_hours',
		array(
			'label'    => __( 'Business Hours', 'foundry-onepage' ),
			'section'  => 'foundry_contact_section',
			'type'     => 'text',
		)
	);
}
add_action( 'customize_register', 'foundry_customize_register' );
