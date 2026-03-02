<?php
/**
 * Flowly Hero Block – render.php
 *
 * Outputs the hero section with a slot-machine sliding H1.
 * "Work" stays fixed. The two-word pairs slide up:
 *  "Better Together" → "Smarter Together" → "Faster Together"
 *
 * @package child-flowly
 */

defined( 'ABSPATH' ) || exit;

wp_enqueue_script(
	'child-flowly-hero',
	get_stylesheet_directory_uri() . '/assets/js/hero-block.js',
	array(),
	filemtime( get_stylesheet_directory() . '/assets/js/hero-block.js' ),
	true
);
?>

<section <?php echo get_block_wrapper_attributes( array( 'class' => 'flowly-hero' ) ); ?>>
	<div class="flowly-hero-inner">

		<h1 class="flowly-hero-h1">

			<span class="flowly-hero-static">Work</span>

			<span class="flowly-hero-slide-wrap" aria-live="polite">

				<!--
					Sizer: invisible block that gives the wrap its natural width.
					Use the longest phrase so the wrap never jumps in size.
				-->
				<span class="flowly-hero-sizer" aria-hidden="true">
					<span class="flowly-hero-accent">Smarter</span> Together
				</span>

				<!-- Slides: all position:absolute, animated by JS -->
				<span class="flowly-hero-slide" data-index="0" aria-hidden="false">
					<span class="flowly-hero-accent">Better</span> Together
				</span>
				<span class="flowly-hero-slide" data-index="1" aria-hidden="true">
					<span class="flowly-hero-accent">Smarter</span> Together
				</span>
				<span class="flowly-hero-slide" data-index="2" aria-hidden="true">
					<span class="flowly-hero-accent">Faster</span> Together
				</span>

			</span><!-- /.flowly-hero-slide-wrap -->

		</h1>

		<p class="flowly-hero-subtitle">Bring a one simple, powerful workspace.</p>

		<div class="flowly-hero-buttons">
			<a href="#" class="flowly-button flowly-button-primary">GET STARTED FREE</a>
			<a href="#" class="flowly-button flowly-button-outline">SEE PRICING</a>
		</div>

		<div class="flowly-hero-logos">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/notion.webp' ); ?>" alt="Notion" class="flowly-hero-logo">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/figma.webp' ); ?>" alt="Figma" class="flowly-hero-logo">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/Zapier 1.webp' ); ?>" alt="Zapier" class="flowly-hero-logo">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/canva.webp' ); ?>" alt="Canva" class="flowly-hero-logo">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/asana.webp' ); ?>" alt="Asana" class="flowly-hero-logo">
		</div>

		<figure class="flowly-hero-image-wrap">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero.webp' ); ?>" alt="Flowly Workspace Dashboard" class="flowly-hero-main-image">
		</figure>

	</div><!-- /.flowly-hero-inner -->

	<!-- Full-width background wrapper for the curved gradient -->
	<div class="flowly-hero-features-wrapper">
		<div class="flowly-hero-inner">
			<div class="flowly-hero-features-section">
				<h2 class="flowly-hero-h2">Everything your team needs, all in one place.</h2>
				
				<div class="flowly-hero-features">
					<div class="flowly-hero-feature">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/desk-unscreen.gif' ); ?>" alt="Workspaces" class="flowly-hero-feature-gif">
						<span class="flowly-hero-feature-label">WORKSPACES</span>
					</div>
					<div class="flowly-hero-feature">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/project-unscreen.gif' ); ?>" alt="Projects" class="flowly-hero-feature-gif">
						<span class="flowly-hero-feature-label">PROJECTS</span>
					</div>
					<div class="flowly-hero-feature">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/integrations-unscreen.gif' ); ?>" alt="Integrations" class="flowly-hero-feature-gif">
						<span class="flowly-hero-feature-label">INTEGRATIONS</span>
					</div>
					<div class="flowly-hero-feature">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/world-creativity-and-innovatio-unscreen.gif' ); ?>" alt="Intelligence" class="flowly-hero-feature-gif">
						<span class="flowly-hero-feature-label">INTELLIGENCE</span>
					</div>
					<div class="flowly-hero-feature">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/automation.gif' ); ?>" alt="Automations" class="flowly-hero-feature-gif">
						<span class="flowly-hero-feature-label">AUTOMATIONS</span>
					</div>
				</div>
			</div>
		</div>
	</div>

</section>
