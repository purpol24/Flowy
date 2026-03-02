<?php
/**
 * Child Flowly theme functions and definitions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue Inter font for theme.json typography.
 */
function child_flowly_enqueue_fonts() {
	wp_enqueue_style(
		'child-flowly-inter',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'child_flowly_enqueue_fonts', 5 );

/**
 * Enqueue header part styles.
 */
function child_flowly_enqueue_header_styles() {
	$css_file = get_stylesheet_directory() . '/assets/css/header-part.css';
	wp_enqueue_style(
		'child-flowly-header',
		get_stylesheet_directory_uri() . '/assets/css/header-part.css',
		array( 'child-flowly-inter' ),
		filemtime( $css_file )
	);
}
add_action( 'wp_enqueue_scripts', 'child_flowly_enqueue_header_styles', 10 );

/**
 * Enqueue footer part styles (loads last to override globals).
 */
function child_flowly_enqueue_footer_styles() {
	$css_file = get_stylesheet_directory() . '/assets/css/footer-part.css';
	wp_enqueue_style(
		'child-flowly-footer',
		get_stylesheet_directory_uri() . '/assets/css/footer-part.css',
		array( 'child-flowly-header' ),
		filemtime( $css_file )
	);
}
add_action( 'wp_enqueue_scripts', 'child_flowly_enqueue_footer_styles', 999 );

/**
 * Register custom blocks.
 * Each block lives in blocks/<name>/block.json.
 */
function child_flowly_register_blocks() {
	register_block_type( get_stylesheet_directory() . '/blocks/hero' );
	register_block_type( get_stylesheet_directory() . '/blocks/showcase' );
	register_block_type( get_stylesheet_directory() . '/blocks/stats' );
	register_block_type( get_stylesheet_directory() . '/blocks/deepdive' );
	register_block_type( get_stylesheet_directory() . '/blocks/bottom-cta' );
}
add_action( 'init', 'child_flowly_register_blocks' );
