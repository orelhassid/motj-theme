<?php
/**
 * The template for Single Venue item
 *
 * This is the template that displays all pages by default. Please note that
 * this is the WordPress construct of pages: specifically, posts with a post
 * type of `page`.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package motj
 */

get_header();
?>
    <section id="primary">
        <main id="main">
            <?php
            /* Start the Loop */
            while ( have_posts() ) :the_post();
                get_template_part( 'template-parts/content', 'education' );
            endwhile; // End of the loop.
            ?>

            <?php get_template_part( 'template-parts/components/component', 'single-testimonials'); ?>

            <?php get_template_part( 'template-parts/components/component', 'global-newsletter'); ?>

            <?php get_template_part( 'template-parts/components/component', 'global-events' ); ?>


        </main><!-- #main -->
    </section><!-- #primary -->

<?php
get_footer();
