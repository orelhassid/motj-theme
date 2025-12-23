<?php
/**
 * The template for displaying all pages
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
            <?php get_template_part( 'template-parts/layout/page-headers' ); ?>
			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', 'page' );

			endwhile; // End of the loop.
			?>

            <?php
                $page_type = get_field('page_type');

                if($page_type !== 'educations') {
                    get_template_part( 'template-parts/components/component', 'global-events' );
                }
            ?>


		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
