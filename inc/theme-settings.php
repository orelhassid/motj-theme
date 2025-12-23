<?php
/**
 * Check and setup theme's default settings
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'motj_theme_setup_theme_default_settings' ) ) {
	/**
	 * Store default theme settings in database.
	 */
	function motj_theme_setup_theme_default_settings() {
		$defaults = motj_theme_get_theme_default_settings();
		$settings = get_theme_mods();
		foreach ( $defaults as $setting_id => $default_value ) {
			if ( ! isset( $settings[ $setting_id ] ) ) {
				set_theme_mod( $setting_id, $default_value );
			}
		}
	}
}

if ( ! function_exists( 'motj_theme_get_theme_default_settings' ) ) {
	/**
	 * Retrieve default theme settings.
	 *
	 * @return array
	 */
	function motj_theme_get_theme_default_settings() {
		$defaults = array(
			'motj_theme_posts_index_style'   => 'default',   // Latest blog posts style.
			'motj_theme_sidebar_position'    => 'right',     // Sidebar position.
			'motj_theme_container_type'      => 'container', // Container type.
		);

		/**
		 * Filters the default theme settings.
		 *
		 * @param array $defaults Array of default theme settings.
		 */
		return apply_filters( 'motj_theme_theme_default_settings', $defaults );
	}
}