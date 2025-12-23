<?php
/**
 * Header Top block
 *
 * Expects ACF fields as defined in 'group_blocks_content.json'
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
$title       = get_field('title') ?? null;
$description = get_field('description') ?? null;
$link = get_field('link') ?? null;
$type = get_field('type') ?? 'h2';

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>


<!-- Top block Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <div class="container">
        <?php if ($title): ?>
            <?php if($type === 'h1'): ?>
                <h1 class="main-title">
                    <?php echo esc_html($title); ?>
                </h1>
            <?php else: ?>
                <h2 class="main-title">
                    <?php echo esc_html($title); ?>
                </h2>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($description): ?>
            <div class="main-description">
                <?php echo $description; ?>
            </div>
        <?php endif; ?>

        <?php if ($link && isset($link['url'])): ?>
            <div class="main-link">
                <a class="read-more" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
                    <?php echo esc_html($link['title']); ?>
                    <span class="icon">
                      <?php echo file_get_contents(get_template_directory() . '/dist/images/read-more.svg'); ?>
                </span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
