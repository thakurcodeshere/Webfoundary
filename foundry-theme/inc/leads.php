<?php
/**
 * Subsystem: Lead Capture, Storage & Admin Pipeline Management
 *
 * Implements:
 * 1. Database table creation (wp_foundry_leads)
 * 2. AJAX Handlers with server-side validation, sanitization, CSRF & Anti-Spam
 * 3. Transient-based Rate Limiting
 * 4. Responsive HTML Email Notification Pipeline
 * 5. Full WordPress Admin Lead Pipeline Management Dashboard
 * 6. One-Click CSV Lead Exporter
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Database Initialization
 * Creates custom table `wp_foundry_leads` on theme activation / load
 */
function foundry_init_leads_database() {
	global $wpdb;
	$table_name      = $wpdb->prefix . 'foundry_leads';
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE IF NOT EXISTS $table_name (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		lead_type varchar(30) NOT NULL DEFAULT 'contact',
		name varchar(150) NOT NULL,
		email varchar(150) DEFAULT '',
		phone varchar(50) DEFAULT '',
		preferred_time varchar(100) DEFAULT '',
		service_interest varchar(150) DEFAULT '',
		message text DEFAULT '',
		status varchar(30) NOT NULL DEFAULT 'new',
		ip_address varchar(45) DEFAULT '',
		notes text DEFAULT '',
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		KEY lead_type (lead_type),
		KEY status (status),
		KEY created_at (created_at)
	) $charset_collate;";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );
}
add_action( 'after_switch_theme', 'foundry_init_leads_database' );

/**
 * Fallback init check in case after_switch_theme wasn't triggered
 */
function foundry_check_db_table() {
	if ( is_admin() && current_user_can( 'manage_options' ) ) {
		$installed_ver = get_option( 'foundry_leads_db_version' );
		if ( '1.0.0' !== $installed_ver ) {
			foundry_init_leads_database();
			update_option( 'foundry_leads_db_version', '1.0.0' );
		}
	}
}
add_action( 'admin_init', 'foundry_check_db_table' );

/**
 * 2. AJAX Endpoint: Contact Us Form Submission
 */
function foundry_handle_contact_submission() {
	// 1. Verify Nonce
	$nonce = isset( $_POST['foundry_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['foundry_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'foundry_lead_nonce' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Security check failed. Please refresh the page and try again.', 'foundry-onepage' ) ), 403 );
	}

	// 2. Anti-Spam Honeypot Trap
	if ( ! empty( $_POST['foundry_hp_url'] ) ) {
		// Bot caught - return success silently to fool bot
		wp_send_json_success( array( 'message' => esc_html__( 'Thank you for your submission.', 'foundry-onepage' ) ) );
	}

	// 3. Transient Rate Limiting (Max 3 submissions per IP per 5 minutes)
	$ip = foundry_get_client_ip();
	$rate_limit_key = 'foundry_rate_' . md5( $ip );
	$submission_count = (int) get_transient( $rate_limit_key );
	if ( $submission_count >= 3 ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Too many requests. Please wait a few minutes before submitting again.', 'foundry-onepage' ) ), 429 );
	}
	set_transient( $rate_limit_key, $submission_count + 1, 300 );

	// 4. Sanitize and Validate Inputs
	$name     = isset( $_POST['lead_name'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_name'] ) ) : '';
	$email    = isset( $_POST['lead_email'] ) ? sanitize_email( wp_unslash( $_POST['lead_email'] ) ) : '';
	$service  = isset( $_POST['lead_service_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_service_interest'] ) ) : 'General Inquiry';
	$message  = isset( $_POST['lead_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['lead_message'] ) ) : '';

	$errors = array();
	if ( empty( $name ) || strlen( $name ) < 2 ) {
		$errors['lead_name'] = esc_html__( 'Please enter your full name (at least 2 characters).', 'foundry-onepage' );
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors['lead_email'] = esc_html__( 'Please provide a valid email address.', 'foundry-onepage' );
	}
	if ( empty( $message ) || strlen( $message ) < 10 ) {
		$errors['lead_message'] = esc_html__( 'Please provide a descriptive message (at least 10 characters).', 'foundry-onepage' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Validation failed. Please correct the highlighted fields.', 'foundry-onepage' ), 'errors' => $errors ), 422 );
	}

	// 5. Store Lead in Database
	global $wpdb;
	$table_name = $wpdb->prefix . 'foundry_leads';

	$inserted = $wpdb->insert(
		$table_name,
		array(
			'lead_type'        => 'contact',
			'name'             => $name,
			'email'            => $email,
			'service_interest' => $service,
			'message'          => $message,
			'status'           => 'new',
			'ip_address'       => $ip,
			'created_at'       => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	if ( false === $inserted ) {
		wp_send_json_error( array( 'message' => esc_html__( 'An error occurred while saving your request. Please try again.', 'foundry-onepage' ) ), 500 );
	}

	$lead_id = $wpdb->insert_id;

	// 6. Trigger Email Notification
	foundry_send_lead_notification_email(
		array(
			'id'               => $lead_id,
			'type'             => 'Contact Inquiry',
			'name'             => $name,
			'email'            => $email,
			'service_interest' => $service,
			'message'          => $message,
			'time'             => current_time( 'F j, Y, g:i a' ),
		)
	);

	// 7. Send Success Response
	wp_send_json_success(
		array(
			'message' => esc_html__( 'Thanks! Your inquiry has been received. Our team will get back to you shortly.', 'foundry-onepage' ),
			'lead_id' => $lead_id,
		)
	);
}
add_action( 'wp_ajax_foundry_submit_contact', 'foundry_handle_contact_submission' );
add_action( 'wp_ajax_nopriv_foundry_submit_contact', 'foundry_handle_contact_submission' );

/**
 * 3. AJAX Endpoint: Request a Call Back Form Submission
 */
function foundry_handle_callback_submission() {
	// 1. Verify Nonce
	$nonce = isset( $_POST['foundry_callback_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['foundry_callback_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'foundry_lead_nonce' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Security check failed. Please refresh the page and try again.', 'foundry-onepage' ) ), 403 );
	}

	// 2. Anti-Spam Honeypot Trap
	if ( ! empty( $_POST['foundry_hp_url'] ) ) {
		wp_send_json_success( array( 'message' => esc_html__( 'Thank you for your callback request.', 'foundry-onepage' ) ) );
	}

	// 3. Transient Rate Limiting
	$ip = foundry_get_client_ip();
	$rate_limit_key = 'foundry_rate_' . md5( $ip );
	$submission_count = (int) get_transient( $rate_limit_key );
	if ( $submission_count >= 3 ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Too many requests. Please wait a few minutes before submitting again.', 'foundry-onepage' ) ), 429 );
	}
	set_transient( $rate_limit_key, $submission_count + 1, 300 );

	// 4. Sanitize and Validate Inputs
	$name            = isset( $_POST['lead_name'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_name'] ) ) : '';
	$phone           = isset( $_POST['lead_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_phone'] ) ) : '';
	$preferred_time  = isset( $_POST['lead_preferred_time'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_preferred_time'] ) ) : '';
	$note            = isset( $_POST['lead_note'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_note'] ) ) : '';

	$errors = array();
	if ( empty( $name ) || strlen( $name ) < 2 ) {
		$errors['lead_name'] = esc_html__( 'Please enter your name.', 'foundry-onepage' );
	}
	if ( empty( $phone ) || strlen( preg_replace( '/[^0-9]/', '', $phone ) ) < 7 ) {
		$errors['lead_phone'] = esc_html__( 'Please enter a valid phone number (at least 7 digits).', 'foundry-onepage' );
	}
	if ( empty( $preferred_time ) ) {
		$errors['lead_preferred_time'] = esc_html__( 'Please select a preferred time window.', 'foundry-onepage' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Validation failed. Please correct the highlighted fields.', 'foundry-onepage' ), 'errors' => $errors ), 422 );
	}

	// 5. Store in DB
	global $wpdb;
	$table_name = $wpdb->prefix . 'foundry_leads';

	$inserted = $wpdb->insert(
		$table_name,
		array(
			'lead_type'        => 'callback',
			'name'             => $name,
			'phone'            => $phone,
			'preferred_time'   => $preferred_time,
			'message'          => $note,
			'status'           => 'new',
			'ip_address'       => $ip,
			'created_at'       => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	if ( false === $inserted ) {
		wp_send_json_error( array( 'message' => esc_html__( 'An error occurred while saving your callback request.', 'foundry-onepage' ) ), 500 );
	}

	$lead_id = $wpdb->insert_id;

	// 6. Trigger Email Notification
	foundry_send_lead_notification_email(
		array(
			'id'             => $lead_id,
			'type'           => 'Call Back Request',
			'name'           => $name,
			'phone'          => $phone,
			'preferred_time' => $preferred_time,
			'message'        => $note,
			'time'           => current_time( 'F j, Y, g:i a' ),
		)
	);

	// 7. Success Response
	wp_send_json_success(
		array(
			'message' => esc_html__( 'Callback scheduled! An engineer will connect with you during your requested time window.', 'foundry-onepage' ),
			'lead_id' => $lead_id,
		)
	);
}
add_action( 'wp_ajax_foundry_submit_callback', 'foundry_handle_callback_submission' );
add_action( 'wp_ajax_nopriv_foundry_submit_callback', 'foundry_handle_callback_submission' );

/**
 * 4. Helper: Client IP Detection
 */
function foundry_get_client_ip() {
	$ip = '127.0.0.1';
	if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
	} elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$ip_list = explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
		$ip = trim( $ip_list[0] );
	} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
	}
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '127.0.0.1';
}

/**
 * 5. Email Notification Pipeline
 */
function foundry_send_lead_notification_email( $data ) {
	$to = get_theme_mod( 'foundry_notification_email', get_option( 'admin_email' ) );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	$subject = sprintf( '[%s] New %s from %s', get_bloginfo( 'name' ), $data['type'], $data['name'] );

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: ' . get_bloginfo( 'name' ) . ' <noreply@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
	);

	ob_start();
	?>
	<!DOCTYPE html>
	<html>
	<head>
		<meta charset="UTF-8">
		<title><?php echo esc_html( $subject ); ?></title>
	</head>
	<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 30px 15px; color: #1e293b;">
		<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
			<div style="background: #0f172a; padding: 24px 30px; text-align: left;">
				<h1 style="color: #ffffff; font-size: 20px; margin: 0; font-weight: 600;"><?php bloginfo( 'name' ); ?> &mdash; Lead Notification</h1>
			</div>
			<div style="padding: 30px;">
				<div style="display: inline-block; background: #eff6ff; color: #2563eb; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 9999px; margin-bottom: 20px;">
					<?php echo esc_html( strtoupper( $data['type'] ) ); ?> #<?php echo esc_html( $data['id'] ); ?>
				</div>

				<h2 style="font-size: 18px; margin: 0 0 16px 0; color: #0f172a;">Lead Information</h2>
				<table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
					<tr>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #64748b; width: 35%;">Name:</td>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #0f172a;"><?php echo esc_html( $data['name'] ); ?></td>
					</tr>
					<?php if ( ! empty( $data['email'] ) ) : ?>
					<tr>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Email:</td>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #2563eb;"><a href="mailto:<?php echo esc_attr( $data['email'] ); ?>"><?php echo esc_html( $data['email'] ); ?></a></td>
					</tr>
					<?php endif; ?>
					<?php if ( ! empty( $data['phone'] ) ) : ?>
					<tr>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Phone:</td>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #0f172a;"><a href="tel:<?php echo esc_attr( $data['phone'] ); ?>"><?php echo esc_html( $data['phone'] ); ?></a></td>
					</tr>
					<?php endif; ?>
					<?php if ( ! empty( $data['preferred_time'] ) ) : ?>
					<tr>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Preferred Time:</td>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #10b981;"><?php echo esc_html( $data['preferred_time'] ); ?></td>
					</tr>
					<?php endif; ?>
					<?php if ( ! empty( $data['service_interest'] ) ) : ?>
					<tr>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Service Interest:</td>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #0f172a;"><?php echo esc_html( $data['service_interest'] ); ?></td>
					</tr>
					<?php endif; ?>
					<tr>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Timestamp:</td>
						<td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;"><?php echo esc_html( $data['time'] ); ?></td>
					</tr>
				</table>

				<?php if ( ! empty( $data['message'] ) ) : ?>
					<h3 style="font-size: 15px; margin: 0 0 8px 0; color: #0f172a;">Message / Topic Note:</h3>
					<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; font-size: 14px; line-height: 1.6; color: #334155; margin-bottom: 24px;">
						<?php echo nl2br( esc_html( $data['message'] ) ); ?>
					</div>
				<?php endif; ?>

				<div style="text-align: center; margin-top: 30px;">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=foundry_leads' ) ); ?>" style="display: inline-block; background: #2563eb; color: #ffffff; text-decoration: none; padding: 12px 24px; font-size: 14px; font-weight: 600; border-radius: 6px;">Manage in Dashboard</a>
				</div>
			</div>
			<div style="background: #f1f5f9; padding: 16px 30px; text-align: center; font-size: 12px; color: #94a3b8;">
				This lead was securely generated by the Foundry OnePage Platform Engine.
			</div>
		</div>
	</body>
	</html>
	<?php
	$body = ob_get_clean();

	wp_mail( $to, $subject, $body, $headers );
}

/**
 * 6. Admin Lead Dashboard Screen
 * Adds "Leads" menu item to WordPress Admin Sidebar
 */
function foundry_register_admin_leads_menu() {
	add_menu_page(
		esc_html__( 'Lead Pipeline', 'foundry-onepage' ),
		esc_html__( 'Leads', 'foundry-onepage' ),
		'manage_options',
		'foundry_leads',
		'foundry_render_admin_leads_page',
		'dashicons-clipboard',
		26
	);
}
add_action( 'admin_menu', 'foundry_register_admin_leads_menu' );

/**
 * 7. Render Admin Lead Pipeline Page
 */
function foundry_render_admin_leads_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized access.', 'foundry-onepage' ) );
	}

	global $wpdb;
	$table_name = $wpdb->prefix . 'foundry_leads';

	// Filters
	$type_filter   = isset( $_GET['lead_type'] ) ? sanitize_text_field( wp_unslash( $_GET['lead_type'] ) ) : '';
	$status_filter = isset( $_GET['lead_status'] ) ? sanitize_text_field( wp_unslash( $_GET['lead_status'] ) ) : '';
	$search_query  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

	// Build WHERE clause
	$where = array( '1=1' );
	$params = array();

	if ( ! empty( $type_filter ) ) {
		$where[] = 'lead_type = %s';
		$params[] = $type_filter;
	}
	if ( ! empty( $status_filter ) ) {
		$where[] = 'status = %s';
		$params[] = $status_filter;
	}
	if ( ! empty( $search_query ) ) {
		$where[] = '(name LIKE %s OR email LIKE %s OR phone LIKE %s OR message LIKE %s)';
		$like = '%' . $wpdb->esc_like( $search_query ) . '%';
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
	}

	$where_sql = implode( ' AND ', $where );

	// Fetch Leads
	if ( ! empty( $params ) ) {
		$query = $wpdb->prepare( "SELECT * FROM $table_name WHERE $where_sql ORDER BY created_at DESC LIMIT 100", $params );
	} else {
		$query = "SELECT * FROM $table_name WHERE $where_sql ORDER BY created_at DESC LIMIT 100";
	}

	$leads = $wpdb->get_results( $query );

	// Count statistics
	$total_leads    = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
	$new_leads      = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE status = 'new'" );
	$callback_leads = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE lead_type = 'callback'" );
	$contact_leads  = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE lead_type = 'contact'" );

	$valid_statuses = array(
		'new'        => 'New Lead',
		'contacted'  => 'Contacted',
		'qualified'  => 'Qualified',
		'scheduled'  => 'Scheduled',
		'completed'  => 'Completed',
		'converted'  => 'Converted',
		'archived'   => 'Archived',
	);
	?>
	<div class="wrap foundry-admin-wrap">
		<div class="foundry-admin-header">
			<div class="header-titles">
				<h1 class="wp-heading-inline"><?php esc_html_e( 'Foundry Lead Pipeline', 'foundry-onepage' ); ?></h1>
				<span class="pipeline-tagline"><?php esc_html_e( 'High-Performance Customer Acquisition Engine', 'foundry-onepage' ); ?></span>
			</div>
			<div class="header-actions">
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=foundry_export_leads_csv&_wpnonce=' . wp_create_nonce( 'foundry_export_nonce' ) ) ); ?>" class="button button-primary">
					<span class="dashicons dashicons-download"></span> <?php esc_html_e( 'Export to CSV', 'foundry-onepage' ); ?>
				</a>
			</div>
		</div>

		<!-- Pipeline Metrics Overview -->
		<div class="foundry-metrics-row">
			<div class="foundry-metric-card">
				<span class="metric-num"><?php echo esc_html( (int) $total_leads ); ?></span>
				<span class="metric-title"><?php esc_html_e( 'Total Inquiries', 'foundry-onepage' ); ?></span>
			</div>
			<div class="foundry-metric-card metric-card-alert">
				<span class="metric-num"><?php echo esc_html( (int) $new_leads ); ?></span>
				<span class="metric-title"><?php esc_html_e( 'Action Needed (New)', 'foundry-onepage' ); ?></span>
			</div>
			<div class="foundry-metric-card">
				<span class="metric-num"><?php echo esc_html( (int) $callback_leads ); ?></span>
				<span class="metric-title"><?php esc_html_e( 'Callbacks Requested', 'foundry-onepage' ); ?></span>
			</div>
			<div class="foundry-metric-card">
				<span class="metric-num"><?php echo esc_html( (int) $contact_leads ); ?></span>
				<span class="metric-title"><?php esc_html_e( 'Contact Form Inquiries', 'foundry-onepage' ); ?></span>
			</div>
		</div>

		<!-- Filters & Search Bar -->
		<div class="tablenav top foundry-tablenav">
			<form method="get" class="foundry-filters-form">
				<input type="hidden" name="page" value="foundry_leads">
				
				<select name="lead_type">
					<option value=""><?php esc_html_e( 'All Lead Types', 'foundry-onepage' ); ?></option>
					<option value="contact" <?php selected( $type_filter, 'contact' ); ?>><?php esc_html_e( 'Contact Form', 'foundry-onepage' ); ?></option>
					<option value="callback" <?php selected( $type_filter, 'callback' ); ?>><?php esc_html_e( 'Call Back Request', 'foundry-onepage' ); ?></option>
				</select>

				<select name="lead_status">
					<option value=""><?php esc_html_e( 'All Pipeline Stages', 'foundry-onepage' ); ?></option>
					<?php foreach ( $valid_statuses as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $status_filter, $val ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>

				<input type="search" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="<?php esc_attr_e( 'Search by name, email, phone...', 'foundry-onepage' ); ?>">
				<button type="submit" class="button"><?php esc_html_e( 'Filter Leads', 'foundry-onepage' ); ?></button>
				
				<?php if ( $type_filter || $status_filter || $search_query ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=foundry_leads' ) ); ?>" class="button button-secondary"><?php esc_html_e( 'Reset Filters', 'foundry-onepage' ); ?></a>
				<?php endif; ?>
			</form>
		</div>

		<!-- Leads Table -->
		<table class="wp-list-table widefat fixed striped foundry-leads-table">
			<thead>
				<tr>
					<th style="width: 60px;"><?php esc_html_e( 'ID', 'foundry-onepage' ); ?></th>
					<th style="width: 110px;"><?php esc_html_e( 'Type', 'foundry-onepage' ); ?></th>
					<th><?php esc_html_e( 'Prospect Name', 'foundry-onepage' ); ?></th>
					<th><?php esc_html_e( 'Contact Information', 'foundry-onepage' ); ?></th>
					<th><?php esc_html_e( 'Inquiry Details / Time Window', 'foundry-onepage' ); ?></th>
					<th style="width: 140px;"><?php esc_html_e( 'Pipeline Status', 'foundry-onepage' ); ?></th>
					<th style="width: 130px;"><?php esc_html_e( 'Date', 'foundry-onepage' ); ?></th>
					<th style="width: 80px; text-align: center;"><?php esc_html_e( 'Actions', 'foundry-onepage' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $leads ) ) : ?>
					<?php foreach ( $leads as $lead ) : ?>
						<tr id="lead-row-<?php echo esc_attr( $lead->id ); ?>" data-lead-id="<?php echo esc_attr( $lead->id ); ?>">
							<td><strong>#<?php echo esc_html( $lead->id ); ?></strong></td>
							<td>
								<?php if ( 'callback' === $lead->lead_type ) : ?>
									<span class="foundry-badge badge-callback"><?php esc_html_e( 'Callback', 'foundry-onepage' ); ?></span>
								<?php else : ?>
									<span class="foundry-badge badge-contact"><?php esc_html_e( 'Inquiry', 'foundry-onepage' ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<strong><?php echo esc_html( $lead->name ); ?></strong>
								<?php if ( ! empty( $lead->service_interest ) ) : ?>
									<div class="lead-subtext"><?php echo esc_html( $lead->service_interest ); ?></div>
								<?php endif; ?>
							</td>
							<td>
								<?php if ( ! empty( $lead->email ) ) : ?>
									<div><a href="mailto:<?php echo esc_attr( $lead->email ); ?>"><?php echo esc_html( $lead->email ); ?></a></div>
								<?php endif; ?>
								<?php if ( ! empty( $lead->phone ) ) : ?>
									<div><a href="tel:<?php echo esc_attr( $lead->phone ); ?>" class="phone-link"><?php echo esc_html( $lead->phone ); ?></a></div>
								<?php endif; ?>
							</td>
							<td>
								<?php if ( ! empty( $lead->preferred_time ) ) : ?>
									<div class="preferred-time-tag"><strong><?php esc_html_e( 'Time:', 'foundry-onepage' ); ?></strong> <?php echo esc_html( $lead->preferred_time ); ?></div>
								<?php endif; ?>
								<?php if ( ! empty( $lead->message ) ) : ?>
									<div class="lead-message-preview"><?php echo esc_html( wp_trim_words( $lead->message, 12 ) ); ?></div>
								<?php endif; ?>
							</td>
							<td>
								<select class="lead-status-select" data-id="<?php echo esc_attr( $lead->id ); ?>">
									<?php foreach ( $valid_statuses as $val => $label ) : ?>
										<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $lead->status, $val ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
							<td>
								<span title="<?php echo esc_attr( $lead->created_at ); ?>"><?php echo esc_html( date( 'M j, Y', strtotime( $lead->created_at ) ) ); ?></span>
								<div class="lead-time-sub"><?php echo esc_html( date( 'g:i a', strtotime( $lead->created_at ) ) ); ?></div>
							</td>
							<td style="text-align: center;">
								<button type="button" class="button button-small view-lead-btn" data-lead='<?php echo esc_attr( wp_json_encode( $lead ) ); ?>' title="<?php esc_attr_e( 'View Details', 'foundry-onepage' ); ?>">
									<span class="dashicons dashicons-visibility"></span>
								</button>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="8" style="text-align: center; padding: 40px 20px;">
							<div class="foundry-empty-leads">
								<p><strong><?php esc_html_e( 'No leads found matching your criteria.', 'foundry-onepage' ); ?></strong></p>
								<p class="description"><?php esc_html_e( 'When visitors submit the Contact Us or Request a Call Back form, their details appear here in real-time.', 'foundry-onepage' ); ?></p>
							</div>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<!-- Admin Lead Detail Modal Template -->
	<div id="foundry-admin-lead-modal" class="foundry-admin-modal" style="display: none;">
		<div class="modal-card">
			<div class="modal-card-head">
				<h3 id="modal-lead-title"><?php esc_html_e( 'Lead Details', 'foundry-onepage' ); ?></h3>
				<button type="button" class="close-admin-modal">&times;</button>
			</div>
			<div class="modal-card-body" id="modal-lead-content"></div>
		</div>
	</div>
	<?php
}

/**
 * 8. AJAX Handler: Update Lead Status from Admin
 */
function foundry_handle_update_lead_status() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'foundry-onepage' ) ), 403 );
	}

	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'foundry_admin_nonce' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Security token expired.', 'foundry-onepage' ) ), 403 );
	}

	$id     = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
	$status = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : '';

	$valid_statuses = array( 'new', 'contacted', 'qualified', 'scheduled', 'completed', 'converted', 'archived' );
	if ( ! in_array( $status, $valid_statuses, true ) || ! $id ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid status or ID.', 'foundry-onepage' ) ), 400 );
	}

	global $wpdb;
	$table_name = $wpdb->prefix . 'foundry_leads';

	$updated = $wpdb->update(
		$table_name,
		array( 'status' => $status ),
		array( 'id' => $id ),
		array( '%s' ),
		array( '%d' )
	);

	if ( false === $updated ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Failed to update lead status.', 'foundry-onepage' ) ), 500 );
	}

	wp_send_json_success( array( 'message' => esc_html__( 'Status updated successfully.', 'foundry-onepage' ) ) );
}
add_action( 'wp_ajax_foundry_update_lead_status', 'foundry_handle_update_lead_status' );

/**
 * 9. CSV Lead Exporter
 */
function foundry_export_leads_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Permission denied.', 'foundry-onepage' ) );
	}

	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'foundry_export_nonce' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'foundry-onepage' ) );
	}

	global $wpdb;
	$table_name = $wpdb->prefix . 'foundry_leads';
	$leads = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY created_at DESC", ARRAY_A );

	$filename = 'foundry-leads-' . gmdate( 'Y-m-d-His' ) . '.csv';

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );

	$output = fopen( 'php://output', 'w' );

	// CSV Header row
	fputcsv( $output, array( 'Lead ID', 'Type', 'Name', 'Email', 'Phone', 'Preferred Time', 'Service Interest', 'Message / Notes', 'Status', 'IP Address', 'Created Date' ) );

	if ( ! empty( $leads ) ) {
		foreach ( $leads as $lead ) {
			fputcsv(
				$output,
				array(
					$lead['id'],
					$lead['lead_type'],
					$lead['name'],
					$lead['email'],
					$lead['phone'],
					$lead['preferred_time'],
					$lead['service_interest'],
					$lead['message'],
					$lead['status'],
					$lead['ip_address'],
					$lead['created_at'],
				)
			);
		}
	}

	fclose( $output );
	exit;
}
add_action( 'wp_ajax_foundry_export_leads_csv', 'foundry_export_leads_csv' );
