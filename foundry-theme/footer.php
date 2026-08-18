<?php
/**
 * The template for displaying the footer
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone   = get_theme_mod( 'foundry_phone', '+1 (555) 234-5678' );
$email   = get_theme_mod( 'foundry_email', 'hello@webfoundry.io' );
$address = get_theme_mod( 'foundry_address', '100 Innovation Blvd, Suite 400, San Francisco, CA' );
?>

<footer id="site-footer" class="site-footer" role="contentinfo">
	<div class="footer-top">
		<div class="container footer-grid">
			
			<!-- Brand Column -->
			<div class="footer-col footer-brand-col">
				<div class="footer-logo">
					<div class="brand-logo-mark">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<span class="footer-brand-name"><?php bloginfo( 'name' ); ?></span>
				</div>
				<p class="footer-bio">
					<?php echo esc_html( get_theme_mod( 'foundry_footer_bio', 'Engineering high-performance web systems and digital foundations designed for immediate impact and long-term scale.' ) ); ?>
				</p>
				<div class="footer-status-indicator">
					<span class="status-dot"></span>
					<span class="status-text"><?php esc_html_e( 'Systems Operational & Accepting Projects', 'foundry-onepage' ); ?></span>
				</div>
			</div>

			<!-- Quick Navigation Links -->
			<div class="footer-col">
				<h4 class="footer-heading"><?php esc_html_e( 'Navigation', 'foundry-onepage' ); ?></h4>
				<ul class="footer-links">
					<li><a href="#about"><?php esc_html_e( 'About Company', 'foundry-onepage' ); ?></a></li>
					<li><a href="#services"><?php esc_html_e( 'Core Services', 'foundry-onepage' ); ?></a></li>
					<li><a href="#trust"><?php esc_html_e( 'Engineering Pillars', 'foundry-onepage' ); ?></a></li>
					<li><a href="#contact"><?php esc_html_e( 'Contact Team', 'foundry-onepage' ); ?></a></li>
				</ul>
			</div>

			<!-- Services Quick Links -->
			<div class="footer-col">
				<h4 class="footer-heading"><?php esc_html_e( 'Capabilities', 'foundry-onepage' ); ?></h4>
				<ul class="footer-links">
					<li><a href="#services"><?php esc_html_e( 'Web Architecture', 'foundry-onepage' ); ?></a></li>
					<li><a href="#services"><?php esc_html_e( 'Bespoke Engineering', 'foundry-onepage' ); ?></a></li>
					<li><a href="#services"><?php esc_html_e( 'Performance Systems', 'foundry-onepage' ); ?></a></li>
					<li><a href="#services"><?php esc_html_e( 'Security & Integrations', 'foundry-onepage' ); ?></a></li>
				</ul>
			</div>

			<!-- Contact & Quick Actions -->
			<div class="footer-col footer-contact-col">
				<h4 class="footer-heading"><?php esc_html_e( 'Direct Inquiries', 'foundry-onepage' ); ?></h4>
				<ul class="footer-contact-list">
					<li>
						<a href="mailto:<?php echo esc_attr( $email ); ?>" class="footer-contact-link" data-track-event="email_click">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
							<span><?php echo esc_html( $email ); ?></span>
						</a>
					</li>
					<li>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="footer-contact-link" data-track-event="phone_click">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
							<span><?php echo esc_html( $phone ); ?></span>
						</a>
					</li>
				</ul>
				<div class="footer-quick-cta">
					<button type="button" class="btn btn-secondary btn-sm btn-block" data-modal-target="#callback-modal">
						<?php esc_html_e( 'Request a Callback', 'foundry-onepage' ); ?>
					</button>
				</div>
			</div>

		</div>
	</div>

	<!-- Footer Bottom / Copyright -->
	<div class="footer-bottom">
		<div class="container footer-bottom-inner">
			<p class="copyright-text">
				&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'foundry-onepage' ); ?>
			</p>
			<div class="footer-security-note">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
				<span><?php esc_html_e( 'Encrypted & Secure Data Pipeline', 'foundry-onepage' ); ?></span>
			</div>
		</div>
	</div>
</footer>

<!-- Callback Lead Capture Modal -->
<?php get_template_part( 'template-parts/modal-callback' ); ?>

<!-- Toast Notification Container -->
<div id="foundry-toast" class="foundry-toast" role="alert" aria-live="polite" aria-atomic="true"></div>

<!-- Back to top button -->
<button type="button" id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'foundry-onepage' ); ?>">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
		<line x1="12" y1="19" x2="12" y2="5"></line>
		<polyline points="5 12 12 5 19 12"></polyline>
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
