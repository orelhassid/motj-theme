<?php
/**
 * MOTJ Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! defined( 'THEME_VERSION' ) ) {
    /*
     * Set the theme’s version number.
     *
     * This is used primarily for cache busting. If you use `npm run bundle`
     * to create your production build, the value below will be replaced in the
     * generated zip file with a timestamp, converted to base 36.
     */
    define( 'THEME_VERSION', wp_get_theme()->get( 'Version' ) );

}

// Array of files to include.
$template_dependencies = array(
    'setup.php',                     // Theme
    'enqueue.php',                    // Enqueue assets.
    'nav-walkers.php',               // Custom Navigation Walkers

    'acf-json.php',                     // Register ACF JSON hook
    'acf-blocks.php',                  // Register ACF Blocks and Category
    'acf-validation.php',              // ACF Field Validation Functions
    'load-more.php',                 // Load More Events

    'modals.php',                      // Modal

//	'/theme-settings.php',                  // Initialize theme default settings.

//	'/widgets.php',                        // Register widget area.

//	'/template-tags.php',                  // Custom template tags for this theme.
//	'/pagination.php',                     // Custom pagination for this theme.
//	'/hooks.php',                          // Custom hooks.
//	'/extras.php',                         // Custom functions that act independently of the theme templates.
//	'/customizer.php',                     // Customizer additions.
//	'/custom-comments.php',                // Custom Comments file.
//	'/class-wp-bootstrap-navwalker.php',   // Load custom WordPress nav walker.
//	'/editor.php',                         // Load Editor functions.
//	'/deprecated.php',                     // Load deprecated functions.
);

// Include files.
foreach ( $template_dependencies as $dependencys ) {
    require_once get_theme_file_path( 'inc/' . $dependencys );
}


add_filter('acf/validate_value/name=description', 'custom_validate_description', 10, 4);
function custom_validate_description($valid, $value, $field, $input) {
    if (strlen($value) < 10) {
        $valid = 'Description must be at dsdsa 10 characters.';
    }
    return $valid;
}


add_filter( 'body_class', 'custom_body_classes' );
function custom_body_classes( $classes ) {
    $extra_class = get_field('page_type') ?? null;
    if($extra_class) {
        $classes[] = 'page-'.$extra_class;
    }

	return $classes;
}



function disable_gutenberg_for_cpt($is_enabled, $post_type) {
    $disabled_post_types = array('exhibition', 'venue', 'event', 'activity', 'tour', 'education', 'items');

    if (in_array($post_type, $disabled_post_types, true)) {
        return false; // Disable Gutenberg for this CPT
    }

    return $is_enabled; // Keep Gutenberg enabled for other post types
}
add_filter('use_block_editor_for_post_type', 'disable_gutenberg_for_cpt', 10, 2);



/**
 * Temporarily set ACF's current language to WPML's default for fetching Options fields.
 */
function set_acf_default_language() {
    return acf_get_setting('default_language');
}

/**
 * Get an ACF Options field value from the WPML default language.
 *
 * @param string $field_name The ACF field name (e.g., 'phone_number').
 * @return mixed The field value.
 */
function get_global_option($field_name) {
    add_filter('acf/settings/current_language', 'set_acf_default_language', 100);
    $value = get_field($field_name, 'option');
    remove_filter('acf/settings/current_language', 'set_acf_default_language', 100);
    return $value;
}


add_filter('wp_body_open', function(){
    /**
     * This function inserts the global pixels into the body of the page.
     * The global pixels are stored in the ACF field 'global_pixel' under the 'options' page.
     *
     * @return void
     */

    echo get_global_option('global_pixels');
});



function ya_cf7_custom_validation_message( $result, $tag ) {
    $items = array('firstName', 'lastName', 'fullName',);

    foreach ($items as $item) {
        if ( $item == $tag->name ) {
            $name = isset( $_POST[$item] ) ? trim( $_POST[$item] ) : '';

            if (preg_match('/\d/', $name)) {
                $result->invalidate( $tag, __('Field include numbers', 'motj' ) );
            }
        }
    }

    return $result;
}

add_filter( 'wpcf7_validate_text', 'ya_cf7_custom_validation_message', 1, 2 );
add_filter( 'wpcf7_validate_text*', 'ya_cf7_custom_validation_message', 1, 2 );