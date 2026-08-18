<?php
/**
 * Template Part: Services Section
 *
 * Displays services dynamically from CPT 'foundry_service' with fallback defaults.
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services_title = get_theme_mod( 'foundry_services_title', 'Engineered Capabilities & Solutions' );
$services_desc  = get_theme_mod( 'foundry_services_desc', 'Every service is executed with production-grade rigor, precision design standards, and clear commercial focus.' );

// Query Custom Post Type 'foundry_service'
$service_query = new WP_Query(
	array(
		'post_type'      => 'foundry_service',
		'posts_per_page' => 6,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);

// Fallback services if none created in WP Admin yet
$fallback_services = array(
	array(
		'icon'     => 'code',
		'badge'    => 'Core Engineering',
		'title'    => 'Bespoke Web Development',
		'desc'     => 'Tailored web applications and production-grade WordPress systems built with modern CSS, modular PHP architecture, and minimal JavaScript overhead.',
		'features' => array( 'Custom responsive templates', 'Zero page-builder bloat', 'W3C & WCAG AA accessible' ),
	),
	array(
		'icon'     => 'layers',
		'badge'    => 'Architecture & UX',
		'title'    => 'Conversion-Driven Foundations',
		'desc'     => 'Single-page web ecosystems designed as Version 1 of your digital platform, engineered to capture leads while structurally ready for multi-page expansion.',
		'features' => array( 'Frictionless lead funnels', 'Smooth-scroll navigation', 'Extensible component library' ),
	),
	array(
		'icon'     => 'zap',
		'badge'    => 'Optimization',
		'title'    => 'Performance Engineering',
		'desc'     => 'Radical asset streamlining, script deferral, modern font loading, and server caching strategies engineered for green Core Web Vitals.',
		'features' => array( 'Sub-400ms TTFB target', 'Asset minification & deferral', 'Optimized layout stability (CLS: 0)' ),
	),
	array(
		'icon'     => 'shield',
		'badge'    => 'Security & Integrity',
		'title'    => 'Secure Lead Management',
		'desc'     => 'End-to-end data pipeline with cryptographic nonces, transient rate limiting, honeypot spam protection, and a full dashboard pipeline triage system.',
		'features' => array( 'Layered anti-spam engine', '7-stage CRM lead pipeline', 'Instant email dispatch & CSV export' ),
	),
);
?>

<section id="services" class="section services-section" aria-labelledby="services-heading">
	<div class="container">
		
		<!-- Section Header -->
		<div class="section-header text-center">
			<div class="section-badge">
				<span class="badge-icon">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
				</span>
				<span><?php esc_html_e( 'Our Capabilities', 'foundry-onepage' ); ?></span>
			</div>
			<h2 id="services-heading" class="section-title">
				<?php echo esc_html( $services_title ); ?>
			</h2>
			<p class="section-subtitle">
				<?php echo esc_html( $services_desc ); ?>
			</p>
		</div>

		<!-- Services Grid -->
		<div class="services-grid">
			<?php
			if ( $service_query->have_posts() ) :
				while ( $service_query->have_posts() ) :
					$service_query->the_post();
					$badge       = get_post_meta( get_the_ID(), '_foundry_service_badge', true ) ?: 'Service';
					$features_str = get_post_meta( get_the_ID(), '_foundry_service_features', true );
					$features    = ! empty( $features_str ) ? explode( "\n", str_replace( "\r", '', $features_str ) ) : array();
					?>
					<article id="service-<?php the_ID(); ?>" <?php post_class( 'service-card' ); ?>>
						<div class="service-card-header">
							<div class="service-icon-box">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
							</div>
							<span class="service-badge"><?php echo esc_html( $badge ); ?></span>
						</div>
						<h3 class="service-title"><?php the_title(); ?></h3>
						<div class="service-desc">
							<?php the_content(); ?>
						</div>
						<?php if ( ! empty( $features ) ) : ?>
							<ul class="service-features-list">
								<?php foreach ( $features as $feat ) : if ( trim( $feat ) ) : ?>
									<li>
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
										<span><?php echo esc_html( trim( $feat ) ); ?></span>
									</li>
								<?php endif; endforeach; ?>
							</ul>
						<?php endif; ?>
						<div class="service-card-footer">
							<button type="button" class="btn-link-service" data-modal-target="#callback-modal" data-service-name="<?php echo esc_attr( get_the_title() ); ?>">
								<span><?php esc_html_e( 'Request Consultation', 'foundry-onepage' ); ?></span>
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
							</button>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				// Render defaults
				foreach ( $fallback_services as $service ) :
					?>
					<article class="service-card">
						<div class="service-card-header">
							<div class="service-icon-box">
								<?php if ( 'code' === $service['icon'] ) : ?>
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
								<?php elseif ( 'layers' === $service['icon'] ) : ?>
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
								<?php elseif ( 'zap' === $service['icon'] ) : ?>
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
								<?php else : ?>
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
								<?php endif; ?>
							</div>
							<span class="service-badge"><?php echo esc_html( $service['badge'] ); ?></span>
						</div>
						<h3 class="service-title"><?php echo esc_html( $service['title'] ); ?></h3>
						<p class="service-desc"><?php echo esc_html( $service['desc'] ); ?></p>
						<ul class="service-features-list">
							<?php foreach ( $service['features'] as $feat ) : ?>
								<li>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
									<span><?php echo esc_html( $feat ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
						<div class="service-card-footer">
							<button type="button" class="btn-link-service" data-modal-target="#callback-modal" data-service-name="<?php echo esc_attr( $service['title'] ); ?>">
								<span><?php esc_html_e( 'Request Consultation', 'foundry-onepage' ); ?></span>
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
							</button>
						</div>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>

		<!-- Bottom Callout Note -->
		<div class="services-callout">
			<div class="callout-inner">
				<div class="callout-text">
					<strong><?php esc_html_e( 'Need a custom architecture or technical specification?', 'foundry-onepage' ); ?></strong>
					<span><?php esc_html_e( 'We architect custom requirements into clean, scalable deliverables.', 'foundry-onepage' ); ?></span>
				</div>
				<a href="#contact" class="btn btn-secondary btn-sm">
					<?php esc_html_e( 'Discuss Custom Scope', 'foundry-onepage' ); ?>
				</a>
			</div>
		</div>

	</div>
</section>
