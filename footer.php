<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer bg-gray-900 text-white mt-auto">
        <div class="container">
            <div class="footer-logo">
                <a href="<?php echo get_field('footer_logo_url', 'option')?? '#'; ?>">
                    <?php echo wp_get_attachment_image(get_field('footer_logo', 'option'), 'full'); ?>
                </a>
                <div class="footer-logo-text">
                    <?php echo get_field('footer_logo_text', 'option'); ?>
                </div>
            </div>

            <div class="footer-menu">
                <div class="footer-navigation">
                <?php   wp_nav_menu(
                        array(
                            'theme_location'  => 'footer',
                            'menu_class'      => 'footer-menu-list',
                            'container_class' => 'footer-menu-container',
                            'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        )
                    ); ?>
                </div>
                <div class="footer-socials">
                    <a href="<?php get_field('instagram_link', 'option'); ?>" target="_blank" class="social-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/dist/images/footer-icon-instagram.svg" alt="<?php __('Facebook Link', 'motj'); ?>" class="social-icon">
                    <span class="sr-only"><?php __('Facebook Link', 'motj'); ?></span>
                    </a>
                    <a href="<?php get_field('facebook_link', 'option'); ?>"  target="_blank" class="social-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/dist/images/footer-icon-facebook.svg" alt="<?php __('Facebook Link', 'motj'); ?>" class="social-icon">
                        <span class="sr-only"><?php __('Facebook Link', 'motj'); ?></span>
                    </a>
                </div>
                <div class="footer-credits">
                    <?php   wp_nav_menu(
                        array(
                            'theme_location'  => 'footer-credits',
                            'menu_class'      => 'footer-credits-list',
                            'container_class' => 'footer-menu-container',
                            'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>