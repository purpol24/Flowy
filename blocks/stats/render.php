<?php
/**
 * Flowly Stats Block – render.php
 *
 * Stats left column, recognition + GIF icons right column.
 * Main heading uses h1 from theme.json.
 *
 * @package child-flowly
 */

defined( 'ABSPATH' ) || exit;

wp_enqueue_script(
	'child-flowly-stats',
	get_stylesheet_directory_uri() . '/assets/js/stats-block.js',
	array(),
	filemtime( get_stylesheet_directory() . '/assets/js/stats-block.js' ),
	true
);

$theme_uri = get_stylesheet_directory_uri();
$icons = array(
	array( 'file' => 'award.gif', 'group' => 1, 'grow' => true ),
	array( 'file' => 'feedback.gif', 'group' => 1, 'grow' => false ),
	array( 'file' => 'medal.gif', 'group' => 2, 'grow' => false ),
	array( 'file' => 'evolution.gif', 'group' => 2, 'grow' => true ),
	array( 'file' => 'idea.gif', 'group' => 3, 'grow' => false ),
	array( 'file' => 'travel-destination.gif', 'group' => 3, 'grow' => true ),
);
?>

<section <?php echo get_block_wrapper_attributes( array( 'class' => 'flowly-stats' ) ); ?>>
	<div class="flowly-stats-inner">
		<h1 class="flowly-stats-h1">Millions of teams flow better with Flowly.</h1>

		<div class="flowly-stats-content">
			<div class="flowly-stats-left">
				<div class="flowly-stats-item">
					<span class="flowly-stats-number">820M</span>
					<span class="flowly-stats-label">Messages organized every day</span>
				</div>
				<div class="flowly-stats-item">
					<span class="flowly-stats-number">5M</span>
					<span class="flowly-stats-label">Teams collaborating</span>
				</div>
				<div class="flowly-stats-item">
					<span class="flowly-stats-number">3.5M</span>
					<span class="flowly-stats-label">Automated workflows run daily</span>
				</div>
				<div class="flowly-stats-item">
					<span class="flowly-stats-number">2M</span>
					<span class="flowly-stats-label">Apps and integrations in active use each week</span>
				</div>
			</div>

			<div class="flowly-stats-divider"></div>

			<div class="flowly-stats-right">
				<h2 class="flowly-stats-subtitle">Recognized by the best.</h2>
				<p class="flowly-stats-desc">Flowly is a leader in over 300+ G2 market reports.</p>
				<div class="flowly-stats-icons">
					<?php foreach ( $icons as $icon ) : ?>
						<div class="flowly-stats-icon <?php echo $icon['grow'] ? 'flowly-stats-icon-grow' : ''; ?>" data-group="<?php echo (int) $icon['group']; ?>">
							<img src="<?php echo esc_url( $theme_uri . '/assets/images/' . $icon['file'] ); ?>" alt="" loading="lazy">
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
