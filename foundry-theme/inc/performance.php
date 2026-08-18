<?php
/**
 * Subsystem: Performance Engineering Layer
 *
 * Implements:
 * 1. Script Deferral
 * 2. Unnecessary Core Bloat Removal (WP Emoji scripts, unneeded styles)
 * 3. Resource Hints (DNS-prefetch / Preconnect)
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Defer Non-Critical JavaScript (improves FCP & TBT)
 */
function foundry_defer_scripts( $tag, $handle, $src ) {
	// Do not defer jQuery or admin scripts
	if ( is_admin() || 'jquery' === $handle || 'jquery-core' === $handle ) {
		return $tag;
	}

	if ( 'foundry-main-js' === $handle ) {
		return str_replace( ' src', ' defer src', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'foundry_defer_scripts', 10, 3 );

/**
 * 2. Disable WordPress Emoji Script & Styles
 */
function foundry_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'foundry_disable_emojis' );

/**
 * 3. Add Preconnect & DNS-Prefetch Resource Hints
 */
function foundry_resource_hints( $urls, $relation_type ) {
	if ( 'dns-prefetch' === $relation_type || 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = 'https://fonts.gstatic.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'foundry_resource_hints', 10, 2 );
