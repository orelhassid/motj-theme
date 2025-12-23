<?php
/**
 * Education Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_education.json'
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
$section_title = sanitize_text_field(get_field('section_title'));
$top = get_field('top') ?? [];
$first = get_field('first') ?? [];
$second = get_field('second')  ?? [];
$cta_button = get_field('cta_button') ?? null;

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Education Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="education-container container">
        <div class="top-content-box mosaics-content" style="background-image: url('<?php echo $top['background_image']; ?>');">
            <h3 class="title"><?php echo $top['title']; ?></h3>
        </div>

        <div class="education-item-first" style="background-image: url('<?php echo $first['image']; ?>');">
            <div class="mosaics-content">
                <h4 class="title"><?php echo $first['title']; ?></h4>
                <p class="description"><?php echo wp_kses_post($first['description']); ?></p>

                <?php if (!empty($first['link']) && is_array($first['link']) && !empty($first['link']['url'])) : ?>
                    <a class="btn btn-link" href="<?php echo esc_url($first['link']['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
                        <?php echo esc_html($first['link']['title']); ?>
                    </a>
                <?php endif; ?>
            </div>

        </div>

        <div class="education-item-second" style="background-image: url('<?php echo $second['image']; ?>');">
            <div class="mosaics-content">
                <h4 class="title"><?php echo $second['title']; ?></h4>
                <p class="description"><?php echo wp_kses_post($second['description']); ?></p>

                <?php if (!empty($second['link']) && is_array($second['link']) && !empty($second['link']['url'])) : ?>
                    <a class="btn btn-link" href="<?php echo esc_url($second['link']['url']); ?>" target="<?php echo esc_attr($second['link']['target'] ?: '_self'); ?>">
                        <?php echo esc_html($second['link']['title']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!empty($cta_button) && is_array($cta_button) && !empty($cta_button['url'])) : ?>
        <div class="container section-cta">
            <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn" target="<?php echo esc_attr($cta_button['target'] ?: '_self'); ?>">
                <?php echo esc_html($cta_button['title'] ?: __('All Education Programs', 'motj')); ?>
            </a>
        </div>
    <?php endif; ?>
</section>
