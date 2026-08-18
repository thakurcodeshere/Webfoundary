<?php
/**
 * Template Part: About Us Section
 *
 * Details: Story, Mission & Architectural Differentiators
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about_title = get_theme_mod( 'foundry_about_title', 'Engineered for Performance. Designed for Commercial Scale.' );
$about_story = get_theme_mod( 'foundry_about_story', 'We build digital solutions that reject the compromises of generic site-builders. By uniting rigorous software engineering principles with conversion-focused design, we provide businesses with a bespoke, secure, and extensible foundation ready to scale from day one.' );
?>

<section id="about" class="section about-section" aria-labelledby="about-heading">
	<div class="container">
		
		<!-- Section Header -->
		<div class="section-header text-center">
			<div class="section-badge">
				<span class="badge-icon">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
				</span>
				<span><?php esc_html_e( 'Our Philosophy', 'foundry-onepage' ); ?></span>
			</div>
			<h2 id="about-heading" class="section-title">
				<?php echo esc_html( $about_title ); ?>
			</h2>
			<p class="section-subtitle">
				<?php echo esc_html( $about_story ); ?>
			</p>
		</div>

		<!-- 3 Core Pillars -->
		<div class="pillars-grid">
			
			<div class="pillar-card">
				<div class="pillar-icon-box">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<polyline points="16 18 22 12 16 6"></polyline>
						<polyline points="8 6 2 12 8 18"></polyline>
					</svg>
				</div>
				<h3 class="pillar-title"><?php esc_html_e( 'Clean Engineering Discipline', 'foundry-onepage' ); ?></h3>
				<p class="pillar-text">
					<?php esc_html_e( 'We build with zero unnecessary dependencies, modular PHP template architecture, and custom CSS design systems rather than bloated page-builder templates.', 'foundry-onepage' ); ?>
				</p>
				<ul class="pillar-list">
					<li><?php esc_html_e( 'Semantic HTML5 & Accessible ARIA', 'foundry-onepage' ); ?></li>
					<li><?php esc_html_e( 'Sub-second server response targets', 'foundry-onepage' ); ?></li>
					<li><?php esc_html_e( 'Modular component maintenance', 'foundry-onepage' ); ?></li>
				</ul>
			</div>

			<div class="pillar-card pillar-card-featured">
				<div class="pillar-icon-box">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
					</svg>
				</div>
				<h3 class="pillar-title"><?php esc_html_e( 'Multi-Layer Security', 'foundry-onepage' ); ?></h3>
				<p class="pillar-text">
					<?php esc_html_e( 'Security is engineered into the data lifecycle from the start. All submissions are sanitized, validated server-side, protected with cryptographic nonces, and guarded with honeypots.', 'foundry-onepage' ); ?>
				</p>
				<ul class="pillar-list">
					<li><?php esc_html_e( 'CSRF Nonce & Honeypot traps', 'foundry-onepage' ); ?></li>
					<li><?php esc_html_e( 'Transient-based rate limiting', 'foundry-onepage' ); ?></li>
					<li><?php esc_html_e( 'Strict input sanitization & output escaping', 'foundry-onepage' ); ?></li>
				</ul>
			</div>

			<div class="pillar-card">
				<div class="pillar-icon-box">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<line x1="18" y1="20" x2="18" y2="10"></line>
						<line x1="12" y1="20" x2="12" y2="4"></line>
						<line x1="6" y1="20" x2="6" y2="14"></line>
					</svg>
				</div>
				<h3 class="pillar-title"><?php esc_html_e( 'Conversion & Growth Engine', 'foundry-onepage' ); ?></h3>
				<p class="pillar-text">
					<?php esc_html_e( 'Every layout, CTA, and micro-interaction is positioned to convert visitors into qualified leads while remaining structured for seamless future multi-page growth.', 'foundry-onepage' ); ?>
				</p>
				<ul class="pillar-list">
					<li><?php esc_html_e( 'Dual conversion pipelines (Inquiry & Callback)', 'foundry-onepage' ); ?></li>
					<li><?php esc_html_e( 'Dashboard triage with 7 pipeline stages', 'foundry-onepage' ); ?></li>
					<li><?php esc_html_e( 'One-click CSV lead exporting', 'foundry-onepage' ); ?></li>
				</ul>
			</div>

		</div>

		<!-- Interactive Stats Strip -->
		<div class="about-stats-grid">
			<div class="stat-card">
				<div class="stat-number" data-target="99.9">99.9%</div>
				<div class="stat-label"><?php esc_html_e( 'Uptime Reliability', 'foundry-onepage' ); ?></div>
			</div>
			<div class="stat-card">
				<div class="stat-number" data-target="0">0</div>
				<div class="stat-label"><?php esc_html_e( 'Bloated Page Builders', 'foundry-onepage' ); ?></div>
			</div>
			<div class="stat-card">
				<div class="stat-number" data-target="100">100%</div>
				<div class="stat-label"><?php esc_html_e( 'Data Ownership & Privacy', 'foundry-onepage' ); ?></div>
			</div>
			<div class="stat-card">
				<div class="stat-number" data-target="100">&lt; 0.8s</div>
				<div class="stat-label"><?php esc_html_e( 'Target Page Speed Index', 'foundry-onepage' ); ?></div>
			</div>
		</div>

	</div>
</section>
