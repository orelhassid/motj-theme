<?php
/**
 * Events Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_events.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/events/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title = sanitize_text_field(get_field('section_title'));
$events_items = get_field('items') ?? [];
$cta_button = get_field('cta_button') ?? null;

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Events Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
                <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="container relative">
        <?php if (!empty($events_items) && is_array($events_items)) : ?>
            <div class="swiper eventsSwiper">
                <div class="swiper-wrapper">
                    <?php foreach ($events_items as $index => $item) :
                    // Validate and sanitize fields
                    $date = !empty($item['date']) ? sanitize_text_field($item['date']) : '';
                    $time = !empty($item['time']) ? sanitize_text_field($item['time']) : '';
                    $link = !empty($item['link']) ? $item['link'] : [];
                    ?>

                    <div class="swiper-slide event-item">
                        <div class="event-image">
                            <?php echo wp_get_attachment_image($item['image'], 'large'); ?>
                        </div>

                        <div class="event-content">
                            <h4 class="event-title">
                                <?php echo $item['title']; ?>
                            </h4>
                        <?php if ($date || $time) : ?>
                            <p class="event-date">
                                <?php if ($date) : ?>
                                    <span class="date"><?php echo esc_html($date); ?></span>
                                <?php endif; ?>
                                <?php if ($date && $time) : ?>
                                    |
                                <?php endif; ?>
                                <?php if ($time) : ?>
                                    <span class="time"><?php echo esc_html($time); ?></span>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <p class="description"><?php echo wp_kses_post($item['description']); ?></p>

                        <?php if (!empty($link) && is_array($link) && !empty($link['url'])) : ?>
                        <a href="<?php echo esc_url($link['url']); ?>" class="btn-link btn" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
                            <?php echo esc_html($link['title'] ?: __('Book Now', 'motj')); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- If we need navigation buttons -->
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
        <?php endif; ?>
    </div>

    <?php if (!empty($cta_button) && is_array($cta_button) && !empty($cta_button['url'])) : ?>
        <div class="container section-cta">
            <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn"  target="<?php echo esc_attr($cta_button['target']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
                <?php echo esc_html($cta_button['title'] ?: __('All Events', 'motj')); ?>
            </a>
        </div>
    <?php endif; ?>
</section>

<script>
    addEventListener('DOMContentLoaded', () => {
        const swiper = new Swiper('.eventsSwiper', {


            slidesPerView:  '1.2',
            spaceBetween: 30,
            grabCursor: true,
            loop: true,
            breakpoints: {
                1024: {
                    slidesPerView:'2',
                    spaceBetween: 20,
                }
            },

            // Navigation arrows
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    })
</script>