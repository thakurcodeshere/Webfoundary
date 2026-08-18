<?php
/**
 * The front-page template file for Foundry OnePage
 *
 * Orchestrates the modular single-page narrative:
 * Hero -> About -> Services -> Trust/Pillars -> Callback CTA -> Contact
 *
 * @package Foundry_OnePage
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="site-main" role="main">

	<?php
	// 1. Hero Section: First-Impression Engine & Eyebrow CTA
	get_template_part( 'template-parts/hero' );

	// 2. About Us: Narrative, Mission & Core Differentiators
	get_template_part( 'template-parts/about' );

	// 3. Services: Dynamic Capabilities Grid & Action Hooks
	get_template_part( 'template-parts/services' );

	// 4. Trust & Value: Metrics, Proof & Engineering Architecture
	get_template_part( 'template-parts/trust' );

	// 5. High-Conversion Callback CTA Strip
	get_template_part( 'template-parts/cta-callback' );

	// 6. Contact Us: Contact Information & Direct Lead Form
	get_template_part( 'template-parts/contact' );
	?>

</main>

<?php
get_footer();
