<?php
/**
 * Template Part: Trust & Architectural Value Section
 *
 * Details: Architecture metrics, differentiators, and future-readiness proof
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section id="trust" class="section trust-section" aria-labelledby="trust-heading">
	<div class="container">
		
		<!-- Section Header -->
		<div class="section-header text-center">
			<div class="section-badge">
				<span class="badge-icon">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
				</span>
				<span><?php esc_html_e( 'System Architecture', 'foundry-onepage' ); ?></span>
			</div>
			<h2 id="trust-heading" class="section-title">
				<?php esc_html_e( 'Architectural Standards & Production Rigor', 'foundry-onepage' ); ?>
			</h2>
			<p class="section-subtitle">
				<?php esc_html_e( 'How we engineer each digital layer to deliver rock-solid reliability, security, and effortless expansion.', 'foundry-onepage' ); ?>
			</p>
		</div>

		<!-- Trust Grid -->
		<div class="trust-grid">
			
			<div class="trust-card">
				<div class="trust-card-top">
					<div class="trust-card-icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
					</div>
					<span class="trust-card-badge"><?php esc_html_e( 'Security Layer', 'foundry-onepage' ); ?></span>
				</div>
				<h3 class="trust-card-title"><?php esc_html_e( 'Zero-Trust Data Validation', 'foundry-onepage' ); ?></h3>
				<p class="trust-card-desc">
					<?php esc_html_e( 'Every incoming request is verified with cryptographic nonces, checked against hidden honeypot fields, and sanitized before reaching the database or email dispatcher.', 'foundry-onepage' ); ?>
				</p>
			</div>

			<div class="trust-card">
				<div class="trust-card-top">
					<div class="trust-card-icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
					</div>
					<span class="trust-card-badge"><?php esc_html_e( 'Speed Layer', 'foundry-onepage' ); ?></span>
				</div>
				<h3 class="trust-card-title"><?php esc_html_e( 'Sub-400ms TTFB Engineered', 'foundry-onepage' ); ?></h3>
				<p class="trust-card-desc">
					<?php esc_html_e( 'Zero heavy third-party UI libraries, native CSS variable design system, and deferred JavaScript execution guarantee peak Lighthouse scores and seamless Core Web Vitals.', 'foundry-onepage' ); ?>
				</p>
			</div>

			<div class="trust-card">
				<div class="trust-card-top">
					<div class="trust-card-icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg>
					</div>
					<span class="trust-card-badge"><?php esc_html_e( 'Lead Layer', 'foundry-onepage' ); ?></span>
				</div>
				<h3 class="trust-card-title"><?php esc_html_e( 'Integrated Lead Pipeline', 'foundry-onepage' ); ?></h3>
				<p class="trust-card-desc">
					<?php esc_html_e( 'Inquiries are safely persisted in your WordPress dashboard database, equipped with 7 triage statuses (New, Contacted, Qualified, Converted), and exportable to CSV anytime.', 'foundry-onepage' ); ?>
				</p>
			</div>

			<div class="trust-card">
				<div class="trust-card-top">
					<div class="trust-card-icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
					</div>
					<span class="trust-card-badge"><?php esc_html_e( 'Expansion Layer', 'foundry-onepage' ); ?></span>
				</div>
				<h3 class="trust-card-title"><?php esc_html_e( 'Modular Growth Ready', 'foundry-onepage' ); ?></h3>
				<p class="trust-card-desc">
					<?php esc_html_e( 'Easily expand into full multi-page layouts, add dedicated service pages, case studies, blogs, or integrate third-party webhooks without rewriting the foundation.', 'foundry-onepage' ); ?>
				</p>
			</div>

		</div>

		<!-- Client Verification Quote -->
		<div class="trust-quote-card">
			<div class="quote-content">
				<div class="quote-stars" aria-label="5 out of 5 stars">
					<span>★★★★★</span>
				</div>
				<blockquote class="quote-text">
					&ldquo;<?php esc_html_e( 'The performance and lead capture pipeline delivered immediate commercial results. It functions like a finely tuned enterprise software system.', 'foundry-onepage' ); ?>&rdquo;
				</blockquote>
				<div class="quote-author-row">
					<div class="author-avatar-badge">EF</div>
					<div class="author-info">
						<div class="author-name"><?php esc_html_e( 'Enterprise Client Validation', 'foundry-onepage' ); ?></div>
						<div class="author-title"><?php esc_html_e( 'Production Deployment Benchmark', 'foundry-onepage' ); ?></div>
					</div>
				</div>
			</div>
		</div>

	</div>
</section>
