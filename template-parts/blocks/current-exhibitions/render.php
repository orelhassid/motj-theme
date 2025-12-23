<?php
/**
 * Current Exhibitions Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_current-exhibitions.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/current-exhibitions/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title = sanitize_text_field(get_field('section_title'));
$background_image = get_field('background_image');
$color_theme = get_field('color_theme');
$first_box = get_field('first_box');
$second_title = get_field('second_title');

if(!empty($color_theme)) {
    $classes[] = $color_theme;
}
?>

<?php if (!empty($block['data']['_is_example'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo $section_title; ?></h2>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="current-exhibitions-wrapper relative">
            <div class="current-exhibitions-content mosaics-content">
                <div class="content">
                    <?php if (!empty($first_box['title'])) : ?>
                        <h4><?php echo $first_box['title']; ?></h4>
                    <?php endif; ?>
                    <?php if (!empty($first_box['description'])) : ?>
                        <p><?php echo $first_box['description']; ?></p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($first_box['link']) && is_array($first_box['link']) && !empty($first_box['link']['url'])) : ?>
                    <a class="btn btn-link" href="<?php echo esc_url($first_box['link']['url']); ?>" target="<?php echo esc_attr($first_box['link']['target'] ?: '_self'); ?>">
                        <?php echo esc_html($first_box['link']['title']); ?>
                    </a>
                <?php else : ?>
                    <span class="soon"><?php _e("Coming soon", "motj"); ?></span>
                <?php endif; ?>
            </div>
            
            <div class="current-exhibitions-image">
                <?php echo wp_get_attachment_image($background_image, 'full'); ?>
            </div>
            
            <?php if (!empty($second_title)) : ?>
                <div class="current-exhibitions-title">
                    <h3 class="title mosaics-content">
                        <?php $second_title_lines = explode("<br />", $second_title); ?>
                        <span class="light"><?php echo $second_title_lines[0]; ?></span> 
                        <?php if (isset($second_title_lines[1])) : ?>
                            <?php echo $second_title_lines[1]; ?>
                        <?php endif; ?>
                    </h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>