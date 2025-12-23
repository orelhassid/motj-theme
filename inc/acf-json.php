<?php

/**
 * ACF Json file based on tutorial https://www.advancedcustomfields.com/resources/local-json/
 *
 * @since 1.0.0
 *
 * @package exioma
 *
 */

defined( 'ABSPATH' ) || exit;

function my_acf_json_save_point( $path ) {
	$path = get_stylesheet_directory() . '/inc/acf-json';

	// return
	return $path;
}
add_filter( 'acf/settings/save_json', 'my_acf_json_save_point' );

function my_acf_json_load_point( $paths ) {
	// Remove original path
	unset( $paths[0] );
	$paths[] = get_stylesheet_directory() . '/inc/acf-json';

	return $paths;

}
add_filter( 'acf/settings/load_json', 'my_acf_json_load_point' );


