<?php
/**
 * Template Part: Request a Call Back Modal Dialog
 *
 * Accessible modal with focus trap, ESC listener, and dedicated callback lead form.
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div id="callback-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="callback-modal-title" aria-hidden="true">
	<div class="modal-backdrop" data-modal-close></div>

	<div class="modal-window">
		<!-- Close Button -->
		<button type="button" class="modal-close-btn" data-modal-close aria-label="<?php esc_attr_e( 'Close callback request modal', 'foundry-onepage' ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>

		<!-- Modal Header -->
		<div class="modal-header">
			<div class="modal-badge">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
				<span><?php esc_html_e( 'Direct Consultation', 'foundry-onepage' ); ?></span>
			</div>
			<h3 id="callback-modal-title" class="modal-title">
				<?php esc_html_e( 'Request a Priority Call Back', 'foundry-onepage' ); ?>
			</h3>
			<p class="modal-description">
				<?php esc_html_e( 'Provide your contact details and preferred time window. A senior engineer will connect with you directly.', 'foundry-onepage' ); ?>
			</p>
		</div>

		<!-- Callback Lead Form -->
		<form id="foundry-callback-form" class="foundry-lead-form modal-form" method="post" novalidate data-form-type="callback">
			
			<!-- Security Nonce -->
			<?php wp_nonce_field( 'foundry_lead_nonce', 'foundry_callback_nonce' ); ?>

			<!-- Anti-Spam Honeypot Field -->
			<div class="form-hp-wrap" aria-hidden="true" style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;">
				<label for="foundry_hp_callback_url">Leave this field blank</label>
				<input type="text" id="foundry_hp_callback_url" name="foundry_hp_url" tabindex="-1" autocomplete="off">
			</div>

			<!-- Full Name -->
			<div class="form-group" id="group-callback-name">
				<label for="callback-name" class="form-label">
					<?php esc_html_e( 'Full Name', 'foundry-onepage' ); ?> <span class="required-star" aria-hidden="true">*</span>
				</label>
				<div class="input-wrapper">
					<input 
						type="text" 
						id="callback-name" 
						name="lead_name" 
						class="form-control" 
						placeholder="e.g. Thomas Sterling" 
						required 
						autocomplete="name"
						aria-required="true"
						aria-invalid="false"
						aria-describedby="error-callback-name"
					>
					<span class="field-feedback-icon" aria-hidden="true"></span>
				</div>
				<span class="field-error-msg" id="error-callback-name"></span>
			</div>

			<!-- Phone Number -->
			<div class="form-group" id="group-callback-phone">
				<label for="callback-phone" class="form-label">
					<?php esc_html_e( 'Direct Phone Number', 'foundry-onepage' ); ?> <span class="required-star" aria-hidden="true">*</span>
				</label>
				<div class="input-wrapper">
					<input 
						type="tel" 
						id="callback-phone" 
						name="lead_phone" 
						class="form-control" 
						placeholder="e.g. +1 (555) 019-2834" 
						required 
						autocomplete="tel"
						aria-required="true"
						aria-invalid="false"
						aria-describedby="error-callback-phone"
					>
					<span class="field-feedback-icon" aria-hidden="true"></span>
				</div>
				<span class="field-error-msg" id="error-callback-phone"></span>
			</div>

			<!-- Preferred Time Window -->
			<div class="form-group" id="group-callback-time">
				<label for="callback-time" class="form-label">
					<?php esc_html_e( 'Preferred Time Window', 'foundry-onepage' ); ?> <span class="required-star" aria-hidden="true">*</span>
				</label>
				<div class="input-wrapper">
					<select id="callback-time" name="lead_preferred_time" class="form-control" required aria-required="true" aria-invalid="false" aria-describedby="error-callback-time">
						<option value=""><?php esc_html_e( 'Choose a time slot', 'foundry-onepage' ); ?></option>
						<option value="Morning (9:00 AM - 12:00 PM EST)"><?php esc_html_e( 'Morning (9:00 AM - 12:00 PM EST)', 'foundry-onepage' ); ?></option>
						<option value="Afternoon (12:00 PM - 4:00 PM EST)"><?php esc_html_e( 'Afternoon (12:00 PM - 4:00 PM EST)', 'foundry-onepage' ); ?></option>
						<option value="Late Afternoon (4:00 PM - 6:30 PM EST)"><?php esc_html_e( 'Late Afternoon (4:00 PM - 6:30 PM EST)', 'foundry-onepage' ); ?></option>
						<option value="ASAP / First Available Slot"><?php esc_html_e( 'ASAP / First Available Engineer', 'foundry-onepage' ); ?></option>
					</select>
					<span class="field-feedback-icon" aria-hidden="true"></span>
				</div>
				<span class="field-error-msg" id="error-callback-time"></span>
			</div>

			<!-- Optional Topic Note -->
			<div class="form-group" id="group-callback-note">
				<label for="callback-note" class="form-label">
					<?php esc_html_e( 'Primary Discussion Topic (Optional)', 'foundry-onepage' ); ?>
				</label>
				<div class="input-wrapper">
					<input 
						type="text" 
						id="callback-note" 
						name="lead_note" 
						class="form-control" 
						placeholder="<?php esc_attr_e( 'e.g. New Web Platform, Speed Audit, Security Architecture', 'foundry-onepage' ); ?>"
					>
				</div>
			</div>

			<!-- Status Alert Box -->
			<div class="form-status-box" id="callback-form-status" role="alert" aria-live="assertive" style="display: none;"></div>

			<!-- Action Buttons -->
			<div class="modal-form-actions">
				<button type="submit" class="btn btn-secondary btn-block btn-submit" id="callback-submit-btn">
					<span class="btn-text"><?php esc_html_e( 'Schedule My Callback', 'foundry-onepage' ); ?></span>
					<span class="btn-spinner" aria-hidden="true">
						<svg class="spinner-svg" viewBox="0 0 50 50">
							<circle class="path" cx="25" cy="25" r="20" fill="none" stroke-width="5"></circle>
						</svg>
					</span>
				</button>
			</div>

			<p class="modal-footer-note">
				<?php esc_html_e( 'We respect your schedule. Expect a prompt, highly focused discussion.', 'foundry-onepage' ); ?>
			</p>

		</form>
	</div>
</div>
