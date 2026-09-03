<?php
/**
 * Template Part: Contact Us Section & Lead Form
 *
 * Implements: Contact Information + Direct Lead Form with layered security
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
$hours   = get_theme_mod( 'foundry_hours', 'Monday - Friday: 9:00 AM - 6:00 PM EST' );
?>

<section id="contact" class="section contact-section" aria-labelledby="contact-heading">
	<div class="container">
		
		<!-- Section Header -->
		<div class="section-header text-center">
			<div class="section-badge">
				<span class="badge-icon">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
				</span>
				<span><?php esc_html_e( 'Get in Touch', 'foundry-onepage' ); ?></span>
			</div>
			<h2 id="contact-heading" class="section-title">
				<?php esc_html_e( 'Let\'s Discuss Your Project Requirements', 'foundry-onepage' ); ?>
			</h2>
			<p class="section-subtitle">
				<?php esc_html_e( 'Reach out directly or send us an inquiry. All submissions are processed through our secure encrypted pipeline.', 'foundry-onepage' ); ?>
			</p>
		</div>

		<!-- Contact Grid: Info + Form -->
		<div class="contact-grid">
			
			<!-- Left Column: Contact Information Cards -->
			<div class="contact-info-col">
				<div class="contact-card info-card-primary">
					<h3 class="info-card-title"><?php esc_html_e( 'Direct Inquiries & Support', 'foundry-onepage' ); ?></h3>
					<p class="info-card-text">
						<?php esc_html_e( 'Our engineering team responds to inquiries within 1 business day. For urgent matters, please request an expedited callback.', 'foundry-onepage' ); ?>
					</p>
					
					<div class="info-items-list">
						<!-- Email -->
						<div class="info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
							</div>
							<div class="info-detail">
								<span class="info-label"><?php esc_html_e( 'Email Directly', 'foundry-onepage' ); ?></span>
								<a href="mailto:<?php echo esc_attr( $email ); ?>" class="info-link" data-track-event="email_click">
									<?php echo esc_html( $email ); ?>
								</a>
							</div>
						</div>

						<!-- Phone -->
						<div class="info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
							</div>
							<div class="info-detail">
								<span class="info-label"><?php esc_html_e( 'Call Direct', 'foundry-onepage' ); ?></span>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="info-link" data-track-event="phone_click">
									<?php echo esc_html( $phone ); ?>
								</a>
							</div>
						</div>

						<!-- Address -->
						<div class="info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
							</div>
							<div class="info-detail">
								<span class="info-label"><?php esc_html_e( 'Headquarters', 'foundry-onepage' ); ?></span>
								<span class="info-text"><?php echo esc_html( $address ); ?></span>
							</div>
						</div>

						<!-- Hours -->
						<div class="info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
							</div>
							<div class="info-detail">
								<span class="info-label"><?php esc_html_e( 'Business Hours', 'foundry-onepage' ); ?></span>
								<span class="info-text"><?php echo esc_html( $hours ); ?></span>
							</div>
						</div>
					</div>

					<!-- Callback CTA in info box -->
					<div class="info-callback-prompt">
						<div class="prompt-text">
							<strong><?php esc_html_e( 'Prefer a quick phone consultation?', 'foundry-onepage' ); ?></strong>
							<span><?php esc_html_e( 'Pick a time that fits your schedule.', 'foundry-onepage' ); ?></span>
						</div>
						<button type="button" class="btn btn-secondary btn-sm" data-modal-target="#callback-modal">
							<?php esc_html_e( 'Request Callback', 'foundry-onepage' ); ?>
						</button>
					</div>
				</div>
			</div>

			<!-- Right Column: Contact Form -->
			<div class="contact-form-col">
				<div class="contact-card form-card">
					<div class="form-header">
						<h3 class="form-title"><?php esc_html_e( 'Send a Direct Inquiry', 'foundry-onepage' ); ?></h3>
						<p class="form-subtitle"><?php esc_html_e( 'Fill in your details and project goals below.', 'foundry-onepage' ); ?></p>
					</div>

					<form id="foundry-contact-form" class="foundry-lead-form" method="post" novalidate data-form-type="contact">
						
						<!-- Security Nonce -->
						<?php wp_nonce_field( 'foundry_lead_nonce', 'foundry_nonce' ); ?>
						
						<!-- Anti-Spam Honeypot Field (Invisible to users, traps bots) -->
						<div class="form-hp-wrap" aria-hidden="true" style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;">
							<label for="foundry_hp_contact_url">Leave this field blank</label>
							<input type="text" id="foundry_hp_contact_url" name="foundry_hp_url" tabindex="-1" autocomplete="off">
						</div>

						<!-- Form Row: Name & Email -->
						<div class="form-row form-row-2col">
							<!-- Full Name -->
							<div class="form-group" id="group-contact-name">
								<label for="contact-name" class="form-label">
									<?php esc_html_e( 'Full Name', 'foundry-onepage' ); ?> <span class="required-star" aria-hidden="true">*</span>
								</label>
								<div class="input-wrapper">
									<input 
										type="text" 
										id="contact-name" 
										name="lead_name" 
										class="form-control" 
										placeholder="e.g. Eleanor Vance" 
										required 
										autocomplete="name"
										aria-required="true"
										aria-invalid="false"
										aria-describedby="error-contact-name"
									>
									<span class="field-feedback-icon" aria-hidden="true"></span>
								</div>
								<span class="field-error-msg" id="error-contact-name"></span>
							</div>

							<!-- Work Email -->
							<div class="form-group" id="group-contact-email">
								<label for="contact-email" class="form-label">
									<?php esc_html_e( 'Email Address', 'foundry-onepage' ); ?> <span class="required-star" aria-hidden="true">*</span>
								</label>
								<div class="input-wrapper">
									<input 
										type="email" 
										id="contact-email" 
										name="lead_email" 
										class="form-control" 
										placeholder="e.g. eleanor@company.com" 
										required 
										autocomplete="email"
										aria-required="true"
										aria-invalid="false"
										aria-describedby="error-contact-email"
									>
									<span class="field-feedback-icon" aria-hidden="true"></span>
								</div>
								<span class="field-error-msg" id="error-contact-email"></span>
							</div>
						</div>

						<!-- Service Interest (Optional) -->
						<div class="form-group" id="group-contact-service">
							<label for="contact-service" class="form-label">
								<?php esc_html_e( 'Area of Interest', 'foundry-onepage' ); ?>
							</label>
							<div class="input-wrapper">
								<select id="contact-service" name="lead_service_interest" class="form-control">
									<option value="General Inquiry"><?php esc_html_e( 'Select a capability (Optional)', 'foundry-onepage' ); ?></option>
									<option value="Bespoke Web Development"><?php esc_html_e( 'Bespoke Web Development', 'foundry-onepage' ); ?></option>
									<option value="Conversion-Driven Foundations"><?php esc_html_e( 'Conversion-Driven Foundations', 'foundry-onepage' ); ?></option>
									<option value="Performance Engineering"><?php esc_html_e( 'Performance Engineering & Speed', 'foundry-onepage' ); ?></option>
									<option value="Security & Lead Architecture"><?php esc_html_e( 'Security & Lead Architecture', 'foundry-onepage' ); ?></option>
									<option value="Custom Technical Architecture"><?php esc_html_e( 'Custom Technical Architecture', 'foundry-onepage' ); ?></option>
								</select>
							</div>
						</div>

						<!-- Project Message -->
						<div class="form-group" id="group-contact-message">
							<label for="contact-message" class="form-label">
								<?php esc_html_e( 'Project Details & Goals', 'foundry-onepage' ); ?> <span class="required-star" aria-hidden="true">*</span>
							</label>
							<div class="input-wrapper">
								<textarea 
									id="contact-message" 
									name="lead_message" 
									class="form-control" 
									rows="4" 
									placeholder="<?php esc_attr_e( 'Briefly describe your objectives, timeline, or current technical challenges...', 'foundry-onepage' ); ?>" 
									required 
									minlength="10"
									aria-required="true"
									aria-invalid="false"
									aria-describedby="error-contact-message"
								></textarea>
								<span class="field-feedback-icon" aria-hidden="true"></span>
							</div>
							<span class="field-error-msg" id="error-contact-message"></span>
						</div>

						<!-- Feedback Alert Container -->
						<div class="form-status-box" id="contact-form-status" role="alert" aria-live="assertive" style="display: none;"></div>

						<!-- Submit Button -->
						<div class="form-actions">
							<button type="submit" class="btn btn-primary btn-block btn-submit" id="contact-submit-btn">
								<span class="btn-text"><?php esc_html_e( 'Send Inquiry', 'foundry-onepage' ); ?></span>
								<span class="btn-spinner" aria-hidden="true">
									<svg class="spinner-svg" viewBox="0 0 50 50">
										<circle class="path" cx="25" cy="25" r="20" fill="none" stroke-width="5"></circle>
									</svg>
								</span>
								<svg class="btn-icon-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<line x1="5" y1="12" x2="19" y2="12"></line>
									<polyline points="12 5 19 12 12 19"></polyline>
								</svg>
							</button>
						</div>

						<!-- Security & Privacy Guarantee -->
						<div class="form-privacy-note">
							<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
							<span><?php esc_html_e( 'Your data is strictly confidential. Zero spam, zero third-party sharing.', 'foundry-onepage' ); ?></span>
						</div>

					</form>
				</div>
			</div>

		</div>

	</div>
</section>
