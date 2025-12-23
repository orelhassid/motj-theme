<?php
/**
 * Exhibitions Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_exhibitions.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
	$classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/exhibitions/preview.jpg'
	: get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title = sanitize_text_field(get_field('section_title'));
$top = get_field('top') ?? [];
$exhibitions_items = get_field('items') ?? [];
$cta_button = get_field('cta_button') ?? null;

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
	<div style="text-align:center;">
		<img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
	</div>
<?php endif; ?>

<!-- Featured Exhibitions Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>


    <?php if (!empty($exhibitions_items) && is_array($exhibitions_items)) : ?>
        <div class="exhibitions-container container">
            <!-- Row 1 (Full Width on All) -->
            <div class="exhibition-item exhibition-item-top" style="background-image: url('<?php echo esc_url($top['desktop_image']); ?>');">
                <div class="exhibition-content mosaics-content">
                    <h3 class="title"><?php echo $top['title'] ?? ''; ?></h3>
                    <p class="description"><?php echo wp_kses_post($top['description'] ?? ''); ?></p>

                    <?php if (!empty($top['link']) && is_array($top['link']) && !empty($top['link']['url'])) : ?>
                        <a class="btn btn-link" href="<?php echo esc_url($top['link']['url']); ?>" target="<?php echo esc_attr($top['link']['target']); ?>">
                            <?php echo esc_html($top['link']['title']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php foreach ($exhibitions_items as $index => $item) :
            // Validate and sanitize fields
            $desktop_image_id = !empty($item['desktop_image']) ? intval($item['desktop_image']) : null;
            $link = !empty($item['link']) && is_array($item['link']) ? $item['link'] : null;
            ?>
            <!-- Row <?php echo $index + 1; ?> (50% on desktop) -->
                <div class="exhibition-item exhibition-item-bottom" style="background-image: url('<?php echo esc_url($item['desktop_image']); ?>');">
                    <div class="exhibition-content mosaics-content">
                        <h4 class="title"><?php echo $item['title'] ?? ''; ?></h4>
                        <p class="description"><?php echo wp_kses_post($item['description'] ?? ''); ?></p>

                        <?php if (!empty($link) && is_array($link) && !empty($link['url'])) : ?>
                            <a class="btn" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target']); ?>">
                                <?php echo esc_html($link['title']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($cta_button) && is_array($cta_button) && !empty($cta_button['url'])) : ?>
        <div class="container section-cta">
            <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn"  target="<?php echo esc_attr($cta_button['target']); ?>">
                <?php echo esc_html($cta_button['title'] ?: __('All Exhibitions', 'motj')); ?>
            </a>
        </div>
    <?php endif; ?>

</section>
