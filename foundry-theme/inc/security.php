<?php
/**
 * Subsystem: Security Hardening & Data Sanitization Layer
 *
 * Implements:
 * 1. HTTP Security Headers
 * 2. Footprint Minimization (Removes version generator, cleans headers)
 * 3. XML-RPC / Pingback Protection
 * 4. REST API User Enumeration Shield
 * 5. Input Sanitization & Nonce Helpers
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Send Defensive HTTP Security Headers
 */
function foundry_send_security_headers() {
	if ( ! is_admin() && ! headers_sent() ) {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'X-XSS-Protection: 1; mode=block' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
	}
}
add_action( 'send_headers', 'foundry_send_security_headers' );

/**
 * 2. Reduce Reconnaissance Footprint
 */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/**
 * 3. Disable XML-RPC Pingbacks
 */
add_filter( 'xmlrpc_methods', function( $methods ) {
	unset( $methods['pingback.ping'] );
	return $methods;
} );

/**
 * 4. Block REST API User Enumeration for Unauthenticated Visitors
 */
add_filter( 'rest_endpoints', function( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		if ( isset( $endpoints['/wp/v2/users'] ) ) {
			unset( $endpoints['/wp/v2/users'] );
		}
		if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) {
			unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
	}
	return $endpoints;
} );

/**
 * 5. Clean Error Messages on Login (Prevents user enumeration)
 */
function foundry_generic_login_errors() {
	return esc_html__( 'Invalid credentials. Please verify your login details.', 'foundry-onepage' );
}
add_filter( 'login_errors', 'foundry_generic_login_errors' );
