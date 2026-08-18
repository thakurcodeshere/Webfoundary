<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="site-main site-main-inner" role="main">
	<div class="container section-container-narrow">
		<div class="foundry-card error-404-card text-center">
			<div class="error-badge">404</div>
			<h1 class="error-title"><?php esc_html_e( 'Page Not Found', 'foundry-onepage' ); ?></h1>
			<p class="error-description">
				<?php esc_html_e( 'The page you are looking for might have been moved, renamed, or is temporarily unavailable.', 'foundry-onepage' ); ?>
			</p>
			<div class="error-actions btn-group justify-center">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
					<?php esc_html_e( 'Return to Homepage', 'foundry-onepage' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-secondary">
					<?php esc_html_e( 'Contact Support', 'foundry-onepage' ); ?>
				</a>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
