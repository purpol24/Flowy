<?php
/**
 * Flowly Deep Dive Block – render.php
 *
 * Four-card content grid with heading and legal footnote.
 *
 * @package child-flowly
 */

defined( 'ABSPATH' ) || exit;

$theme_uri = get_stylesheet_directory_uri();

$heading = $attributes['heading'] ?? 'Your Flowly deep dive starts here.';

function child_flowly_deepdive_card_data( $attributes, $index, $theme_uri ) {
	$key      = "card{$index}";
	$image    = $attributes[ $key . 'Image' ] ?? '';
	$image    = $image ? $image : '';
	$imageurl = '';
	if ( $image ) {
		$imageurl = ( strpos( $image, 'http' ) === 0 ) ? $image : $theme_uri . '/' . ltrim( $image, '/' );
	}

	return array(
		'image'   => $imageurl,
		'alt'     => $attributes[ $key . 'ImageAlt' ] ?? '',
		'label'   => $attributes[ $key . 'Label' ] ?? '',
		'title'   => $attributes[ $key . 'Title' ] ?? '',
		'linkUrl' => $attributes[ $key . 'LinkUrl' ] ?? '',
	);
}

$cards = array(
	child_flowly_deepdive_card_data( $attributes, 1, $theme_uri ),
	child_flowly_deepdive_card_data( $attributes, 2, $theme_uri ),
	child_flowly_deepdive_card_data( $attributes, 3, $theme_uri ),
	child_flowly_deepdive_card_data( $attributes, 4, $theme_uri ),
);

$footnote = $attributes['footnoteText'] ?? '';

?>

<section <?php echo get_block_wrapper_attributes( array( 'class' => 'flowly-deepdive' ) ); ?>>
	<div class="flowly-deepdive-inner">
		<?php if ( ! empty( $heading ) ) : ?>
			<h2 class="flowly-deepdive-heading"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>

		<div class="flowly-deepdive-grid">
			<?php foreach ( $cards as $card ) : ?>
				<?php if ( empty( $card['image'] ) ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<article class="flowly-deepdive-card">
					<figure class="flowly-deepdive-card-image">
						<img src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>" loading="lazy" />
					</figure>
					<div class="flowly-deepdive-card-body">
						<?php if ( ! empty( $card['label'] ) ) : ?>
							<p class="flowly-deepdive-card-label"><?php echo esc_html( $card['label'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $card['title'] ) ) : ?>
							<h3 class="flowly-deepdive-card-title"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $card['linkUrl'] ) ) : ?>
							<a class="flowly-deepdive-card-link" href="<?php echo esc_url( $card['linkUrl'] ); ?>">
								<span>READ MORE</span>
								<span class="flowly-deepdive-card-arrow" aria-hidden="true"></span>
							</a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( ! empty( $footnote ) ) : ?>
			<p class="flowly-deepdive-footnote">
				<?php echo wp_kses_post( $footnote ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

