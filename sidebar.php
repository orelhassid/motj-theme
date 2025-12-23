<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area sidebar lg:w-1/3 lg:pl-8" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'motj-theme' ); ?>">
	<div class="sidebar-content">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</div><!-- .sidebar-content -->
</aside><!-- #secondary -->