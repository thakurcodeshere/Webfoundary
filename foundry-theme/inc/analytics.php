<?php
/**
 * Subsystem: Analytics & Event Tracking Foundation
 *
 * Provides ready hook-points for GA4 / GTM / Plausible / PostHog custom event dispatching
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output JavaScript Analytics Data Object for client-side event tracking
 */
function foundry_render_analytics_bridge() {
	?>
	<script>
		window.FoundryAnalytics = {
			track: function(eventName, payload) {
				payload = payload || {};
				payload.timestamp = new Date().toISOString();
				
				// 1. Dispatch DOM CustomEvent for tag managers (GTM, Pixel, etc.)
				var event = new CustomEvent('foundry_track_event', {
					detail: { name: eventName, data: payload }
				});
				window.dispatchEvent(event);

				// 2. Google Analytics 4 (gtag.js) compatibility if installed
				if (typeof window.gtag === 'function') {
					window.gtag('event', eventName, payload);
				}

				// 3. Google Tag Manager dataLayer compatibility if installed
				if (Array.isArray(window.dataLayer)) {
					window.dataLayer.push({
						event: eventName,
						eventData: payload
					});
				}

				// Debug log in developer console
				if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
					console.log('[Foundry Analytics Event]', eventName, payload);
				}
			}
		};
	</script>
	<?php
}
add_action( 'wp_head', 'foundry_render_analytics_bridge', 20 );
