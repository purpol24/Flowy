<?php
/**
 * Flowly Bottom CTA Block – render.php
 *
 * @package child-flowly
 */

defined( 'ABSPATH' ) || exit;

$script_path = get_stylesheet_directory() . '/assets/js/bottom-cta-block.js';
if ( file_exists( $script_path ) ) {
	wp_enqueue_script(
		'child-flowly-bottom-cta',
		get_stylesheet_directory_uri() . '/assets/js/bottom-cta-block.js',
		array(),
		filemtime( $script_path ),
		true
	);
}

$heading         = $attributes['heading'] ?? 'See everything you can achieve in Flowly.';
$primary_label   = $attributes['primaryLabel'] ?? 'GET STARTED FREE';
$primary_url     = $attributes['primaryUrl'] ?? '#';
$secondary_label = $attributes['secondaryLabel'] ?? 'SEE PRICING';
$secondary_url   = $attributes['secondaryUrl'] ?? '#';
?>

<section <?php echo get_block_wrapper_attributes( array( 'class' => 'flowly-bottom-cta has-enter-anim' ) ); ?>>
    <div class="flowly-bottom-cta-inner">
        <?php if ( ! empty( $heading ) ) : ?>
            <h2 class="flowly-bottom-cta-heading"><?php echo esc_html( $heading ); ?></h2>
        <?php endif; ?>

        <div class="flowly-bottom-cta-buttons">
            <?php if ( ! empty( $primary_label ) ) : ?>
                <a class="flowly-bottom-cta-btn flowly-bottom-cta-btn-primary" href="<?php echo esc_url( $primary_url ); ?>">
                    <?php echo esc_html( $primary_label ); ?>
                </a>
            <?php endif; ?>

            <?php if ( ! empty( $secondary_label ) ) : ?>
                <a class="flowly-bottom-cta-btn flowly-bottom-cta-btn-secondary" href="<?php echo esc_url( $secondary_url ); ?>">
                    <?php echo esc_html( $secondary_label ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
