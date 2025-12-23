<?php
/**
 * Upcoming programs Block Template
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];
if (isset($block['className'])) {
    $classes[] = $block['className'];
}
$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$section_title = get_field('section_title') ?? null;
$items = get_field('items') ?? [];
?>

<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="container program-list">
        <div class="programs-items">
            <?php foreach ($items as $item) :
                $image_id = $item['image'] ?? '';
                $title = $item['title'] ?? '';
                $description = $item['description'] ?? '';
                $link = $item['link'] ?? [];
                ?>
                <div class="program-item">
                    <div class="program-image">
                        <?php if ($image_id) echo wp_get_attachment_image($image_id, 'medium'); ?>
                    </div>
                    <div class="program-content">
                        <h4 class="program-title"><?php echo $title; ?></h4>
                        <p class="program-description"><?php echo wp_kses_post($description); ?></p>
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