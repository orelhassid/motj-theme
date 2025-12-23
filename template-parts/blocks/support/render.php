<?php
/**
 * Support Block
 *
 * Expects ACF fields as defined in 'group_blocks_support.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/education/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title       = get_field('section_title') ?? null;
$bg_image = get_field('top_background_image') ?? null;
$support_items = get_field('items') ?? [];
?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Top block Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="support-container container">
        <?php if (!empty($support_items) && is_array($support_items)) : ?>
            <?php foreach ($support_items as $index => $item) :?>
                <div class="support-content support-content-<?php echo $index+1; ?> mosaics-content" <?php if($index+1 === 1) : ?>style="background-image: url('<?php echo esc_url($bg_image); ?>');"<?php endif; ?>>
                    <?php if($index+1 === 1) :  ?>
                        <h3 class="title"><?php echo $item['title']; ?></h3>
                    <?php else : ?>
                        <h4 class="title"><?php echo $item['title']; ?></h4>
                    <?php endif; ?>

                    <p class="description"><?php echo $item['description']; ?></p>
                    <?php if (!empty($item['link']) && is_array($item['link']) && !empty($item['link']['url'])) : ?>
                        <a href="<?php echo esc_url($item['link']['url']); ?>" class="btn btn-link">
                            <?php echo esc_html($item['link']['title'] ?: __('Learn More', 'motj')); ?>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="support-image support-image-<?php echo $index+1; ?>">
                    <?php echo wp_get_attachment_image($item['image'], 'large'); ?>
                    <?php if($index > 0) :  ?>
                        <div class="support-content mosaics-content support-content-<?php echo $index+1; ?>">
                            <h4 class="title"><?php echo $item['title']; ?></h4>
                            <p class="description"><?php echo $item['description']; ?></p>
                            <?php if (!empty($item['link']) && is_array($item['link']) && !empty($item['link']['url'])) : ?>
                                <a href="<?php echo esc_url($item['link']['url']); ?>" class="btn btn-link"  target="<?php echo esc_attr($item['link']['target']); ?>">
                                    <?php echo esc_html($item['link']['title'] ?: __('Learn More', 'motj')); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>



                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
