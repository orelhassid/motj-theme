<?php
/**
 * Template Name: Single Content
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
            $type = get_field('type') ??  get_post_type();
            $iframe = get_field('iframe') ?? null;
            $text = get_field('additional_content') ?? null;
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'overflow-hidden type-inner' ); ?>>

                <?php get_template_part( 'template-parts/layout/single', 'headers' ); ?>

                <section class="entry-content container">

                    <div class="content">
                        <h2 class="headline"><?php echo get_field('headline'); ?></h2>

                        <?php if(get_field('subtitle')) : ?>
                            <p class="subheadline">
                                <?php echo get_field('subtitle'); ?>
                            </p>
                        <?php endif; ?>

                        <div class="meta">
                            <?php if ($type === 'coming') : ?>
                                <h3><?php _e('Coming soon', 'motj'); ?></h3>
                            <?php endif; ?>

                            <?php if( $type !== 'coming' && $meta = get_field('meta')) : ?>
                                <?php foreach($meta as $item) : ?>
                                    <p>
                                        <?php echo file_get_contents( get_template_directory() . '/dist/images/icon-' . $item['icon'] . '.svg' ); ?>
                                        <?php echo $item['text']; ?>
                                    </p>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <?php if ($text && ($type === 'exhibitions' || $type === 'venue' ) ) : ?>
                            <?php $icon = get_field('additional_content_icon') ?? null; ?>
                            <div class="additional-content">
                                <div class="additional-content-icon">
                                    <?php echo file_get_contents( get_template_directory() . '/dist/images/icon-' . $icon . '.svg' ); ?>
                                </div>
                                <div class="additional-content-text">
                                    <?php echo $text; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="description">
                            <?php echo get_field('description'); ?>
                            <?php get_template_part( 'template-parts/components/component', 'single-additional', array('type' => $type, 'screen' => 'desktop') ); ?>
                        </div>

                    </div>
                    <div class="slider">
                        <?php
                        $gallery = get_field('carousel');
                        if ($gallery) : ?>
                            <div class="swiper-container singleSwiper">
                                <div class="swiper-wrapper">
                                    <?php foreach ($gallery as $index => $image) : ?>
                                        <div class="swiper-slide">
                                            <?php if( !empty(get_field('video_popup_link')) && $index == 0) : ?>
                                                <a data-open-modal="modal-video" data-video-id="<?php echo extract_video_id(get_field('video_popup_link')); ?>" href="#">
                                        <span class="play" aria-hidden="true">
                                            <?php echo file_get_contents(get_template_directory() . '/dist/images/icon-play.svg'); ?>
                                        </span>
                                                    <?php echo wp_get_attachment_image($image, 'large'); ?>
                                                    <div class="credits"><?php echo get_post_field( 'post_content', $image); ?></div>
                                                </a>
                                            <?php else : ?>
                                                <?php echo wp_get_attachment_image($image, 'large'); ?>
                                                <div class="credits"><?php echo get_post_field( 'post_content', $image); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        <?php endif; ?>

                    </div>


                    <?php get_template_part( 'template-parts/components/component', 'single-additional', array('type' => $type, 'screen' => 'mobile') ); ?>




                </section><!-- .entry-content -->

                <?php if($iframe) : ?>
                    <section id="booking" class="section booking-section">
                        <div class="container">
                            <?php echo $iframe; ?>
                        </div>
                    </section>
                <?php endif; ?>

            </article><!-- #post-<?php the_ID(); ?> -->

            <?php get_template_part( 'template-parts/components/component', 'global-newsletter'); ?>

            <?php get_template_part( 'template-parts/components/component', 'global-events' ); ?>


        </main><!-- #main -->
    </section><!-- #primary -->

<?php
get_footer();
