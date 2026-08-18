<?php
/**
 * Custom Post Type: Services
 *
 * Provides editable service capabilities with custom metadata
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register 'foundry_service' Custom Post Type
 */
function foundry_register_service_cpt() {
	$labels = array(
		'name'               => _x( 'Services', 'post type general name', 'foundry-onepage' ),
		'singular_name'      => _x( 'Service', 'post type singular name', 'foundry-onepage' ),
		'menu_name'          => _x( 'Services', 'admin menu', 'foundry-onepage' ),
		'name_admin_bar'     => _x( 'Service', 'add new on admin bar', 'foundry-onepage' ),
		'add_new'            => _x( 'Add New', 'service', 'foundry-onepage' ),
		'add_new_item'       => __( 'Add New Service', 'foundry-onepage' ),
		'new_item'           => __( 'New Service', 'foundry-onepage' ),
		'edit_item'          => __( 'Edit Service', 'foundry-onepage' ),
		'view_item'          => __( 'View Service', 'foundry-onepage' ),
		'all_items'          => __( 'All Services', 'foundry-onepage' ),
		'search_items'       => __( 'Search Services', 'foundry-onepage' ),
		'parent_item_colon'  => __( 'Parent Services:', 'foundry-onepage' ),
		'not_found'          => __( 'No services found.', 'foundry-onepage' ),
		'not_found_in_trash' => __( 'No services found in Trash.', 'foundry-onepage' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'services' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 25,
		'menu_icon'          => 'dashicons-grid-view',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'show_in_rest'       => true,
	);

	register_post_type( 'foundry_service', $args );
}
add_action( 'init', 'foundry_register_service_cpt' );

/**
 * Add Custom Metaboxes for Service Attributes
 */
function foundry_add_service_metaboxes() {
	add_meta_box(
		'foundry_service_meta',
		__( 'Service Configuration & Features', 'foundry-onepage' ),
		'foundry_render_service_metabox',
		'foundry_service',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'foundry_add_service_metaboxes' );

/**
 * Render Service Metabox UI
 */
function foundry_render_service_metabox( $post ) {
	wp_nonce_field( 'foundry_service_meta_save', 'foundry_service_meta_nonce' );

	$badge    = get_post_meta( $post->ID, '_foundry_service_badge', true );
	$features = get_post_meta( $post->ID, '_foundry_service_features', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="foundry_service_badge"><?php esc_html_e( 'Category Badge / Eyebrow', 'foundry-onepage' ); ?></label></th>
			<td>
				<input type="text" id="foundry_service_badge" name="foundry_service_badge" value="<?php echo esc_attr( $badge ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. Core Engineering, Speed, Security', 'foundry-onepage' ); ?>">
				<p class="description"><?php esc_html_e( 'Displayed as a small tag above the service title.', 'foundry-onepage' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="foundry_service_features"><?php esc_html_e( 'Key Feature Points (One per line)', 'foundry-onepage' ); ?></label></th>
			<td>
				<textarea id="foundry_service_features" name="foundry_service_features" rows="4" class="large-text" placeholder="<?php esc_attr_e( "Custom responsive templates\nZero page-builder bloat\nW3C & WCAG AA accessible", 'foundry-onepage' ); ?>"><?php echo esc_textarea( $features ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Enter key bullet points to highlight on the card. Place each point on a new line.', 'foundry-onepage' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save Service Metabox Data
 */
function foundry_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['foundry_service_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['foundry_service_meta_nonce'] ) ), 'foundry_service_meta_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['foundry_service_badge'] ) ) {
		update_post_meta( $post_id, '_foundry_service_badge', sanitize_text_field( wp_unslash( $_POST['foundry_service_badge'] ) ) );
	}

	if ( isset( $_POST['foundry_service_features'] ) ) {
		update_post_meta( $post_id, '_foundry_service_features', sanitize_textarea_field( wp_unslash( $_POST['foundry_service_features'] ) ) );
	}
}
add_action( 'save_post_foundry_service', 'foundry_save_service_meta' );
