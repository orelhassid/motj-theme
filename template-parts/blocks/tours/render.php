<?php
/**
 * Tours Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_tours.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/tours/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';


// ACF fields with validation
$section_title = sanitize_text_field(get_field('section_title'));
$top = get_field('top') ?? [];
$bottom = get_field('bottom') ?? [];
$tours_items = $bottom['items'] ?? [];
$cta_button = get_field('cta_button');
?>
<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Tours Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="top-content" style="background-image: url('<?php echo $top['desktop_image']; ?>');">
            <div class="top-content-box mosaics-content" style="background-image: url('<?php echo $top['background_image']; ?>');">
                <h3 class="title"><?php echo $top['title']; ?></h3>
            </div>
        </div>
        <div class="bottom-content" style="background-image: url('<?php echo $bottom['desktop_image']; ?>');">
            <?php if (!empty($tours_items) && is_array($tours_items)) : ?>
            <?php foreach ($tours_items as $item) : ?>
                <div class="tour-content-box mosaics-content">
                    <h4 class="title"><?php echo $item['title']; ?></h4>
                    <p class="description"><?php echo wp_kses_post($item['description']); ?></p>
                    <?php if (!empty($item['link']) && is_array($item['link']) && !empty($item['link']['url'])) : ?>
                        <a class="btn btn-link" href="<?php echo esc_url($item['link']['url']); ?>" target="<?php echo esc_attr($item['link']['target']); ?>">
                            <?php echo esc_html($item['link']['title']); ?>
                        </a>
                    <?php else : ?>
                        <span class="soon"><?php _e("Coming soon", "motj"); ?></span>
                    <?php endif; ?>

                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    <?php if (!empty($cta_button) && is_array($cta_button) && !empty($cta_button['url'])) : ?>
        <div class="container section-cta">
            <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn" target="<?php echo esc_attr($cta_button['target']); ?>">
                <?php echo esc_html($cta_button['title'] ?: __('All Tours', 'motj')); ?>
            </a>
        </div>
    <?php endif; ?>
</section>
