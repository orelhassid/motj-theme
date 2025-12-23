<?php
/**
 * Template Name: Homepage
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
            $page_main_image = get_field('main_image') ?? null;
            $video = get_field('main_video') ??null;
            ?>
            <section class="page-headers relative">
                <div class="page-header-content">
                <?php if($video): ?>
                    <div class="video-frame">
                        <iframe
                                src="https://www.youtube.com/embed/<?php echo extract_video_id($video); ?>?autoplay=1&mute=1&loop=1&playlist=<?php echo extract_video_id($video); ?>&controls=0&disablekb=1&fs=0&iv_load_policy=3&modestbranding=1&rel=0&showinfo=0"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                        </iframe>
                    </div>
                <?php elseif($page_main_image): ?>
                    <?php $image_size =  wp_is_mobile() ? 'large' : 'full'; ?>
                    <?php echo wp_get_attachment_image($page_main_image, $image_size); ?>
                <?php endif; ?>
                </div>
            </section>

			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', 'page' );

			endwhile; // End of the loop.
			?>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
