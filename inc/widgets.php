<?php
/**
 * Register widget area
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'motj_theme_widgets_init' ) ) {
	/**
	 * Register widget areas.
	 */
	function motj_theme_widgets_init() {
		register_sidebar(
			array(
				'name'          => esc_html__( 'Sidebar', 'motj-theme' ),
				'id'            => 'sidebar-1',
				'description'   => esc_html__( 'Add widgets here.', 'motj-theme' ),
				'before_widget' => '<section id="%1$s" class="widget mb-8 %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title text-lg font-semibold text-gray-900 mb-4">',
				'after_title'   => '</h2>',
			)
		);

		register_sidebar(
			array(
				'name'          => esc_html__( 'Footer 1', 'motj-theme' ),
				'id'            => 'footer-1',
				'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'motj-theme' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title text-lg font-semibold text-white mb-4">',
				'after_title'   => '</h3>',
			)
		);

		register_sidebar(
			array(
				'name'          => esc_html__( 'Footer 2', 'motj-theme' ),
				'id'            => 'footer-2',
				'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'motj-theme' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title text-lg font-semibold text-white mb-4">',
				'after_title'   => '</h3>',
			)
		);

		register_sidebar(
			array(
				'name'          => esc_html__( 'Footer 3', 'motj-theme' ),
				'id'            => 'footer-3',
				'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'motj-theme' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title text-lg font-semibold text-white mb-4">',
				'after_title'   => '</h3>',
			)
		);

		register_sidebar(
			array(
				'name'          => esc_html__( 'Footer 4', 'motj-theme' ),
				'id'            => 'footer-4',
				'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'motj-theme' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title text-lg font-semibold text-white mb-4">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'motj_theme_widgets_init' );