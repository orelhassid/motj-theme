<?php
/**
 * MOTJ Theme - Scripts and Styles
 *
 * @package   MOTJ
 * @version   1.0.0
 * @author    Alexander Yudaev
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;


/**
 * Enqueue scripts and styles.
 */
function custom_template_resources()
{
    wp_enqueue_style('main-styles', get_template_directory_uri() . '/dist/css/styles.css', array(), filemtime(get_template_directory() . '/dist/css/styles.css'));
    wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.2.10/swiper-bundle.min.css');

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], null, true);
    wp_enqueue_script('main-scripts', get_template_directory_uri() . '/dist/js/main.js', array('swiper'), filemtime(get_template_directory() . '/dist/js/main.js'), true);

}


add_action('wp_enqueue_scripts', 'custom_template_resources');

/**
 * Enqueue editor scripts and styles.
 */
function custom_admin_resources()
{
    wp_enqueue_style('main-editor-styles', get_template_directory_uri() . '/dist/css/editor.css', array(), filemtime(get_template_directory() . '/dist/css/editor.css'));
}

add_action('admin_enqueue_scripts', 'custom_admin_resources');

