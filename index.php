<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="wrapper" id="index-wrapper">
    <div class="container" id="content" tabindex="-1">
        <div class="row">
            <main class="site-main" id="main">
                <?php
                if ( have_posts() ) :
                    // Start the Loop.
                    while ( have_posts() ) :
                        the_post();
                        
                        /*
                         * Include the Post-Type-specific template for the content.
                         * If you want to override this in a child theme, then include a file
                         * called content-___.php (where ___ is the Post Type name) and that
                         * will be used instead.
                         */
                        get_template_part( 'template-parts/content', get_post_type() );
                        
                    endwhile;
                    
                    // Display the pagination component.
//                    motj_theme_pagination();
                    
                else :
                    // If no content, include the "No posts found" template.
                    get_template_part( 'template-parts/content', 'none' );
                    
                endif;
                ?>
            </main><!-- #main -->
            
            <?php
            // Display the sidebar.
            get_sidebar();
            ?>
        </div><!-- .row -->
    </div><!-- #content -->
</div><!-- #index-wrapper -->

<?php
get_footer();