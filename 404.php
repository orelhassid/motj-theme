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
           <div class="container error-container">
               <h1 class="error-title">404</h1>

               <div>
                   <h2 class="error-subtitle">
                       <?php echo get_field('globals_404_title', 'options'); ?>
                   </h2>

                   <p  class="error-description">
                       <?php echo get_field('globals_404_description', 'options'); ?>
                   </p>
               </div>

               <a class="btn btn-primary" href="<?php echo home_url();?>">
                   <?php echo file_get_contents(get_template_directory() . '/dist/images/back.svg'); ?>
                   <?php _e('Back to home', 'motj'); ?>
               </a>
           </div>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
