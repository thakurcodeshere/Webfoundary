<?php
/**
 * The template for displaying individual posts or single services (Future Expansion)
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
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'foundry-card standalone-post-card' ); ?>>
				<header class="entry-header">
					<div class="post-meta-eyebrow">
						<span><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
					</div>
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-featured-image">
						<?php the_post_thumbnail( 'large', array( 'class' => 'img-responsive' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<footer class="entry-footer post-footer-cta">
					<div class="cta-box-inline">
						<h3><?php esc_html_e( 'Ready to get started with this service?', 'foundry-onepage' ); ?></h3>
						<p><?php esc_html_e( 'Speak with our engineering team or request a direct callback today.', 'foundry-onepage' ); ?></p>
						<div class="btn-group">
							<button type="button" class="btn btn-secondary" data-modal-target="#callback-modal"><?php esc_html_e( 'Request a Callback', 'foundry-onepage' ); ?></button>
							<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Contact Us', 'foundry-onepage' ); ?></a>
						</div>
					</div>
				</footer>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
