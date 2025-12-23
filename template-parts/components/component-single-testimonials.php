<?php
$testimonials = get_field('testimonials') ?? [];
$section_title = get_field('testimonials_section_title') ?? null;

$classes = (isset($args['classes'])) ? $args['classes'] : array('section', 'testimonials-section');
$anchor = (isset($args['anchor'])) ?   $args['anchor']  : '';

?>

<?php if(get_field('testimonials')) : ?>
    <section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
        <?php if(!empty($section_title)) : ?>
            <div class="container section-header">
                <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
            </div>
        <?php endif; ?>

        <div class="container">
            <div class="slider">
                <div class="swiper-container testimonials" id="testimonialsSlider">
                    <div class="testimonials-grid swiper-wrapper">
                        <?php foreach($testimonials as $item) : ?>
                            <article class="testimonial-card swiper-slide">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/blockquote.svg'); ?>
                                <div class="testimonial-content"><?php echo $item['content']; ?></div>

                                <div class="testimonial-image">
                                    <?php echo wp_get_attachment_image( $item['image'], 'large' ); ?>
                                </div>
                                <h3 class="testimonial-name"><?php echo $item['name']; ?></h3>
                            </article>
                        <?php endforeach; ?>

                        <?php if(count($testimonials) < 6) : ?>
                            <?php foreach($testimonials as $item) : ?>
                                <article class="testimonial-card swiper-slide">
                                    <?php echo file_get_contents(get_template_directory() . '/dist/images/blockquote.svg'); ?>
                                    <div class="testimonial-content"><?php echo $item['content']; ?></div>

                                    <div class="testimonial-image">
                                        <?php echo wp_get_attachment_image( $item['image'], 'large' ); ?>
                                    </div>
                                    <h3 class="testimonial-name"><?php echo $item['name']; ?></h3>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="swiper-button-prev">
                        <span class="sr-only"><?php esc_html_e('Previous', 'motj'); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="41" viewBox="0 0 22 41" fill="none">
                            <path d="M20 2.51758L2 20.2951L20 38.0727" stroke="#003057" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="swiper-button-next">
                        <span class="sr-only"><?php esc_html_e('Next', 'motj'); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="41" viewBox="0 0 22 41" fill="none">
                            <path d="M2 38.0723L20 20.2947L2 2.51713" stroke="#003057" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
            </div>
    </section>
<?php endif; ?>