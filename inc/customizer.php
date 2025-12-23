<?php
/**
 * MOTJ Theme Customizer
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'motj_theme_customize_register' ) ) {
	/**
	 * Add postMessage support for site title and description for the Theme Customizer.
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	function motj_theme_customize_register( $wp_customize ) {
		$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
		$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
		$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

		if ( isset( $wp_customize->selective_refresh ) ) {
			$wp_customize->selective_refresh->add_partial(
				'blogname',
				array(
					'selector'        => '.site-title a',
					'render_callback' => 'motj_theme_customize_partial_blogname',
				)
			);
			$wp_customize->selective_refresh->add_partial(
				'blogdescription',
				array(
					'selector'        => '.site-description',
					'render_callback' => 'motj_theme_customize_partial_blogdescription',
				)
			);
		}
	}
}
add_action( 'customize_register', 'motj_theme_customize_register' );

if ( ! function_exists( 'motj_theme_customize_partial_blogname' ) ) {
	/**
	 * Render the site title for the selective refresh partial.
	 *
	 * @return void
	 */
	function motj_theme_customize_partial_blogname() {
		bloginfo( 'name' );
	}
}

if ( ! function_exists( 'motj_theme_customize_partial_blogdescription' ) ) {
	/**
	 * Render the site tagline for the selective refresh partial.
	 *
	 * @return void
	 */
	function motj_theme_customize_partial_blogdescription() {
		bloginfo( 'description' );
	}
}

if ( ! function_exists( 'motj_theme_customize_preview_js' ) ) {
	/**
	 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
	 */
	function motj_theme_customize_preview_js() {
		wp_enqueue_script( 'motj-theme-customizer', get_template_directory_uri() . '/assets/js/customizer.js', array( 'customize-preview' ), QLIK_THEME_VERSION, true );
	}
}
add_action( 'customize_preview_init', 'motj_theme_customize_preview_js' );