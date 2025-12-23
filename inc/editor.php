<?php
/**
 * Load Editor functions
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'motj_theme_add_editor_styles' ) ) {
	/**
	 * Add custom editor styles.
	 */
	function motj_theme_add_editor_styles() {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/dist/css/editor.css' );
	}
}
add_action( 'after_setup_theme', 'motj_theme_add_editor_styles' );

if ( ! function_exists( 'motj_theme_block_editor_settings' ) ) {
	/**
	 * Customize block editor settings.
	 *
	 * @param array $editor_settings Block editor settings.
	 * @return array
	 */
	function motj_theme_block_editor_settings( $editor_settings ) {
		// Add custom font sizes.
		$editor_settings['fontSizes'] = array(
			array(
				'name' => __( 'Small', 'motj-theme' ),
				'size' => 14,
				'slug' => 'small',
			),
			array(
				'name' => __( 'Normal', 'motj-theme' ),
				'size' => 16,
				'slug' => 'normal',
			),
			array(
				'name' => __( 'Medium', 'motj-theme' ),
				'size' => 20,
				'slug' => 'medium',
			),
			array(
				'name' => __( 'Large', 'motj-theme' ),
				'size' => 24,
				'slug' => 'large',
			),
			array(
				'name' => __( 'Extra Large', 'motj-theme' ),
				'size' => 32,
				'slug' => 'extra-large',
			),
		);

		return $editor_settings;
	}
}
add_filter( 'block_editor_settings_all', 'motj_theme_block_editor_settings' );