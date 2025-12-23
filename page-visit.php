<?php
/**
 * Template Name: Plan Your Visit
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package motj
 */

get_header();
?>
    <section id="primary">
		<main id="main">
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'overflow-hidden type-visit' ); ?>>
                <?php get_template_part( 'template-parts/layout/single', 'headers' ); ?>

                <div class="entry-content">
                    <div class="container">
                        <?php echo get_field('top_content'); ?>
                    </div>


                    <div class="container address-container">
                        <div class="content">
                            <?php echo get_field('adress_content'); ?>
                        </div>
                        <div class="iframe">
                            <?php echo get_field('adress_iframe'); ?>
                        </div>
                    </div>


                    <div class="container">
                        <h2 class="section-title"><?php echo get_field('contacts_title'); ?></h2>
                        <div class="contact-details">
                            <a href="mailto:<?php echo get_field('contacts_email'); ?>" target="_blank">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/envelope.svg'); ?>
                                <span><?php echo get_field('contacts_email'); ?></span>
                            </a>

                            <a href="tel:<?php echo get_field('contacts_phone'); ?>" target="_blank">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/phone.svg'); ?>
                                <span><?php echo get_field('contacts_phone'); ?></span>
                            </a>

                            <a href="<?php echo get_field('contacts_facebook'); ?>" target="_blank">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/header-icon-facebook.svg'); ?>
                                <span><?php _e('Facebook', 'motj'); ?></span>
                            </a>
                            <a href="<?php echo get_field('contacts_instagram'); ?>" target="_blank">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/header-icon-instagram.svg'); ?>
                                <span><?php _e('Instagram', 'motj'); ?></span>
                            </a>
                        </div>
                    </div>

                </div>
            </article>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
