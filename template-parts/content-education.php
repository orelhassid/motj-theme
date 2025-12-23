<?php
/**
 * Template part for displaying Venue CPT items
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$type = get_field('type');
$iframe = get_field('iframe') ?? null;

$programs = get_field('program_days');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-lg:overflow-hidden type-inner' ); ?>>

    <?php get_template_part( 'template-parts/layout/single', 'headers' ); ?>


    <?php if( count($programs) > 1 ) : ?>
        <div class="container">
            <div class="tabs-navigation">
                <?php foreach($programs as $index => $program): ?>
                    <button class="tab-btn" data-tab="tab-<?php echo $index; ?>">
                        <?php echo $program['tab_title']; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <section class="entry-content container">
        <div class="content">
            <div class="tab-content">
                <?php foreach($programs as $index => $program): ?>
                    <div class="tab-pane <?php echo $index== 0 ? 'active': null; ?>" data-tab-content="tab-<?php echo $index; ?>">
                          <h2 class="headline"><?php echo $program['headline']; ?></h2>
                          <?php if($program['subtitle']) : ?>
                              <p class="subheadline">
                                  <?php echo $program['subtitle']; ?>
                              </p>
                          <?php endif; ?>
                          <div class="meta">
                              <?php if ($type === 'coming') : ?>
                                  <h3><?php _e('Coming soon', 'motj'); ?></h3>
                              <?php endif; ?>

                              <?php if( $type !== 'coming' && $meta = $program['meta']) : ?>
                                  <?php foreach($meta as $item) : ?>
                                      <p>
                                          <?php echo file_get_contents( get_template_directory() . '/dist/images/icon-' . $item['icon'] . '.svg' ); ?>
                                          <?php echo $item['text']; ?>
                                      </p>
                                  <?php endforeach; ?>
                              <?php endif; ?>
                          </div>
                        <div class="description">
                            <?php echo $program['description']; ?>
                        </div>
                    </div>
            <?php endforeach; ?>
            </div>
            <div class="description">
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
