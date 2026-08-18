<?php
/**
 * Template Part: Callback Call-to-Action Strip
 *
 * High-conversion action block driving callback engagement
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="section cta-strip-section" aria-label="<?php esc_attr_e( 'Request a Callback Action', 'foundry-onepage' ); ?>">
	<div class="container">
		<div class="cta-strip-card">
			<div class="cta-strip-content">
				<div class="cta-badge">
					<span class="pulse-dot"></span>
					<span><?php esc_html_e( 'Direct Access Pipeline', 'foundry-onepage' ); ?></span>
				</div>
				<h2 class="cta-strip-title">
					<?php esc_html_e( 'Need direct technical consultation or a tailored proposal?', 'foundry-onepage' ); ?>
				</h2>
				<p class="cta-strip-desc">
					<?php esc_html_e( 'Request a callback from our team at your preferred time window. Zero pressure, pure technical clarity.', 'foundry-onepage' ); ?>
				</p>
			</div>

			<div class="cta-strip-actions">
				<button type="button" class="btn btn-secondary btn-lg" data-modal-target="#callback-modal" data-track-event="callback_form_start" data-track-label="cta_strip">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
					</svg>
					<span><?php esc_html_e( 'Request a Call Back', 'foundry-onepage' ); ?></span>
				</button>
				<a href="#contact" class="btn btn-ghost btn-lg">
					<span><?php esc_html_e( 'Send Message Instead', 'foundry-onepage' ); ?></span>
				</a>
			</div>
		</div>
	</div>
</section>
