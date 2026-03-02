<?php
/**
 * Flowly Showcase Block – render.php
 *
 * Four images side by side. Default: only 2nd is big.
 * Hover: that item grows and shows big version.
 *
 * @package child-flowly
 */

defined( 'ABSPATH' ) || exit;

wp_enqueue_script(
	'child-flowly-showcase',
	get_stylesheet_directory_uri() . '/assets/js/showcase-block.js',
	array(),
	filemtime( get_stylesheet_directory() . '/assets/js/showcase-block.js' ),
	true
);

$theme_uri = get_stylesheet_directory_uri();
?>

<section <?php echo get_block_wrapper_attributes( array( 'class' => 'flowly-showcase' ) ); ?>>
	<div class="flowly-showcase-inner">
		<h2 class="flowly-showcase-h2">Leading teams run smoother, faster, and<br>smarter with Flowly.</h2>

		<div class="flowly-showcase-row">
			<!-- Group 1: hover 1 or 2 → 1 gets bigger -->
			<div class="flowly-showcase-group flowly-showcase-group-1">
				<div class="flowly-showcase-item flowly-showcase-item-grow">
					<div class="flowly-showcase-image-wrap">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/small1.webp' ); ?>" alt="Project overview and analytics dashboard" class="flowly-showcase-img flowly-showcase-img-small" loading="lazy">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/big1.webp' ); ?>" alt="Project overview and analytics dashboard" class="flowly-showcase-img flowly-showcase-img-big" loading="lazy">
					</div>
				</div>
				<div class="flowly-showcase-item flowly-showcase-item-big">
					<div class="flowly-showcase-image-wrap">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/small2.webp' ); ?>" alt="Team collaborating with holographic displays" class="flowly-showcase-img flowly-showcase-img-small" loading="lazy">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/big2.webp' ); ?>" alt="Team collaborating with holographic displays" class="flowly-showcase-img flowly-showcase-img-big" loading="lazy">
					</div>
				</div>
			</div>
			<!-- Group 2: hover 3 or 4 → 4 gets bigger -->
			<div class="flowly-showcase-group flowly-showcase-group-2">
				<div class="flowly-showcase-item">
					<div class="flowly-showcase-image-wrap">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/small3.webp' ); ?>" alt="Meeting with data visualizations" class="flowly-showcase-img flowly-showcase-img-small" loading="lazy">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/small3.webp' ); ?>" alt="Meeting with data visualizations" class="flowly-showcase-img flowly-showcase-img-big" loading="lazy">
					</div>
				</div>
				<div class="flowly-showcase-item flowly-showcase-item-grow">
					<div class="flowly-showcase-image-wrap">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/small4.webp' ); ?>" alt="Unified velocity and team collaboration" class="flowly-showcase-img flowly-showcase-img-small" loading="lazy">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/big4.webp' ); ?>" alt="Unified velocity and team collaboration" class="flowly-showcase-img flowly-showcase-img-big" loading="lazy">
					</div>
				</div>
			</div>
		</div>

		<div class="flowly-showcase-buttons">
			<a href="#" class="flowly-button flowly-button-primary">GET STARTED FREE</a>
			<a href="#" class="flowly-button flowly-button-outline">SEE PRICING</a>
		</div>
	</div>
</section>
