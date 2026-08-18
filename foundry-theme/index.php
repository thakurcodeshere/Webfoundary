<?php
/**
 * The main template file (fallback)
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
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'foundry-card' ); ?>>
					<header class="entry-header">
						<h1 class="entry-title"><?php the_title(); ?></h1>
					</header>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<div class="foundry-card text-center">
				<h2><?php esc_html_e( 'Nothing Found', 'foundry-onepage' ); ?></h2>
				<p><?php esc_html_e( 'It seems we could not find what you were looking for.', 'foundry-onepage' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Return Home', 'foundry-onepage' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
