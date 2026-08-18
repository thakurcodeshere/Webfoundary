<?php
/**
 * Template Part: Hero Section
 *
 * Communicates: What you do + Why it matters + What the visitor should do
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow     = get_theme_mod( 'foundry_hero_eyebrow', 'Next-Generation Web Architecture' );
$headline    = get_theme_mod( 'foundry_hero_headline', 'High-Performance Digital Platforms Built for Scale.' );
$subheadline = get_theme_mod( 'foundry_hero_subheadline', 'We engineer bespoke digital systems, high-converting web applications, and resilient technical infrastructure designed for immediate commercial impact.' );
$cta_primary = get_theme_mod( 'foundry_hero_cta_primary', 'Start a Project' );
$cta_sec     = get_theme_mod( 'foundry_hero_cta_secondary', 'Request a Callback' );
?>

<section id="hero" class="section hero-section" aria-labelledby="hero-heading">
	<div class="container hero-container">
		
		<div class="hero-content">
			<!-- Eyebrow Pill -->
			<div class="hero-eyebrow">
				<span class="eyebrow-bullet"></span>
				<span class="eyebrow-text"><?php echo esc_html( $eyebrow ); ?></span>
			</div>

			<!-- Primary Headline -->
			<h1 id="hero-heading" class="hero-title">
				<?php echo esc_html( $headline ); ?>
			</h1>

			<!-- Supporting Statement -->
			<p class="hero-description">
				<?php echo esc_html( $subheadline ); ?>
			</p>

			<!-- Action CTAs -->
			<div class="hero-actions">
				<a href="#contact" class="btn btn-primary btn-lg" data-track-event="hero_cta_click" data-track-label="hero_primary_contact">
					<span><?php echo esc_html( $cta_primary ); ?></span>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<line x1="5" y1="12" x2="19" y2="12"></line>
						<polyline points="12 5 19 12 12 19"></polyline>
					</svg>
				</a>
				<button type="button" class="btn btn-secondary btn-lg" data-modal-target="#callback-modal" data-track-event="hero_cta_click" data-track-label="hero_callback_modal">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
					</svg>
					<span><?php echo esc_html( $cta_sec ); ?></span>
				</button>
			</div>

			<!-- Trust Metrics -->
			<div class="hero-trust-bar">
				<div class="trust-item">
					<span class="trust-value">99.9%</span>
					<span class="trust-label"><?php esc_html_e( 'Uptime Guarantee', 'foundry-onepage' ); ?></span>
				</div>
				<div class="trust-divider" aria-hidden="true"></div>
				<div class="trust-item">
					<span class="trust-value">&lt; 400ms</span>
					<span class="trust-label"><?php esc_html_e( 'Average TTFB', 'foundry-onepage' ); ?></span>
				</div>
				<div class="trust-divider" aria-hidden="true"></div>
				<div class="trust-item">
					<span class="trust-value">100%</span>
					<span class="trust-label"><?php esc_html_e( 'GDPR / CCPA Safe', 'foundry-onepage' ); ?></span>
				</div>
			</div>
		</div>

		<!-- Interactive Hero Visual Graphic / Architecture Card -->
		<div class="hero-visual" aria-hidden="true">
			<div class="hero-card-stack">
				<div class="hero-preview-card main-preview-card">
					<div class="card-header-bar">
						<div class="card-dots">
							<span class="dot dot-red"></span>
							<span class="dot dot-amber"></span>
							<span class="dot dot-green"></span>
						</div>
						<div class="card-url-pill">foundry.engine.sys/v1</div>
						<div class="card-status-badge">
							<span class="live-pulse"></span>
							<span>Production Ready</span>
						</div>
					</div>

					<div class="card-metrics-grid">
						<div class="metric-box">
							<span class="metric-label">Lighthouse Score</span>
							<div class="metric-score-row">
								<span class="metric-score">99/100</span>
								<span class="metric-tag tag-success">Optimal</span>
							</div>
							<div class="progress-bar-bg"><div class="progress-bar-fill" style="width: 99%;"></div></div>
						</div>
						<div class="metric-box">
							<span class="metric-label">Lead Pipeline API</span>
							<div class="metric-score-row">
								<span class="metric-score">Active</span>
								<span class="metric-tag tag-primary">2-Way Sync</span>
							</div>
							<div class="progress-bar-bg"><div class="progress-bar-fill" style="width: 100%;"></div></div>
						</div>
					</div>

					<div class="card-code-block">
						<div class="code-line"><span class="c-keyword">const</span> <span class="c-var">system</span> = <span class="c-func">initializeArchitecture</span>({</div>
						<div class="code-line indent"><span class="c-prop">performance</span>: <span class="c-str">'sub-second'</span>,</div>
						<div class="code-line indent"><span class="c-prop">security</span>: [<span class="c-str">'CSRF'</span>, <span class="c-str">'Honeypot'</span>, <span class="c-str">'Sanitized'</span>],</div>
						<div class="code-line indent"><span class="c-prop">expandability</span>: <span class="c-bool">true</span></div>
						<div class="code-line">});</div>
					</div>

					<div class="card-footer-strip">
						<div class="footer-chip">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
							<span>Zero-Vulnerability Audited</span>
						</div>
						<span class="footer-timestamp">2.4ms latency</span>
					</div>
				</div>

				<div class="floating-badge badge-lead">
					<div class="badge-icon-box">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
					</div>
					<div class="badge-text-box">
						<span class="badge-title">Lead Pipeline Connected</span>
						<span class="badge-sub">Auto-notifying Admin</span>
					</div>
				</div>
			</div>
		</div>

	</div>
</section>
