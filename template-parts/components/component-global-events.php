<?php
/**
 * You Might Also Like (Global Boxes) Component
 *
 * Expects ACF fields as defined in 'group_globals_boxes.json' (Options Page)
 */

$section_title = sanitize_text_field(get_field('global_boxes_section_title', 'option'));
$items = get_field('global_boxes_items', 'option') ?? [];
$type = get_field('page_type');
if (empty($items) || !is_array($items) || $type === 'blank') {
    return;
}
?>

<section class="suggestion-section">
    <?php if (!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="container events-list">
        <div class="events-items">
            <?php foreach ($items as $item) :
                $image_id = $item['image'] ?? '';
                $title = $item['title'] ?? '';
                $date = !empty($item['date']) ? sanitize_text_field($item['date']) : '';
                $time = !empty($item['time']) ? sanitize_text_field($item['time']) : '';
                $description = $item['description'] ?? '';
                $link = $item['link'] ?? [];
            ?>
            <div class="event-item">
                <div class="event-image">
                    <?php if ($image_id) echo wp_get_attachment_image($image_id, 'medium'); ?>
                </div>
                <div class="event-content">
                    <h4 class="event-title"><?php echo $title; ?></h4>
                    <?php if ($date || $time) : ?>
                        <p class="event-date">
                            <?php if ($date) : ?><span class="date"><?php echo esc_html($date); ?></span><?php endif; ?>
                            <?php if ($date && $time) : ?> | <?php endif; ?>
                            <?php if ($time) : ?><span class="time"><?php echo esc_html($time); ?></span><?php endif; ?>
                        </p>
                    <?php endif; ?>
                    <p class="event-description"><?php echo wp_kses_post($description); ?></p>
                    <?php if (!empty($link) && is_array($link) && !empty($link['url'])) : ?>
                        <a href="<?php echo esc_url($link['url']); ?>" class="btn-link btn" target="<?php echo esc_attr($link['target'] ?? '_self'); ?>">
                            <?php echo esc_html($link['title'] ?: __('View Details', 'motj')); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

