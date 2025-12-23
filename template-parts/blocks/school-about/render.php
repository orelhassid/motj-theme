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
$top = get_field('top') ?? [];
$bottom = get_field('bottom') ?? [];
$images = get_field('images') ?? [];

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

    <div class="container">
        <div class="story-wrapper">
            <?php if(!wp_is_mobile()) : ?>
                <div class="main-image">
                    <?php echo wp_get_attachment_image($images['main_desktop_image'], 'large'); ?>
                </div>
            <?php endif; ?>

            <div class="story-content mosaics-content">
                <div class="content">
                    <?php if (!empty($top)) : ?>
                        <h4><?php echo $top['title']; ?></h4>
                    <?php endif; ?>
                    <?php if (!empty($top['description'])) : ?>
                        <p><?php echo $top['description']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="middle-title">
                <div class="middle-image">
                    <?php echo wp_get_attachment_image($images['mobile_top'], 'large'); ?>
                </div>
                <h3 class="title">
                    <?php $middle_title = explode("<br />", get_field('middle_title')); ?>
                    <span class="light"><?php echo $middle_title[0]; ?></span>
                    <?php if (isset($middle_title[1])) : ?>
                        <?php echo $middle_title[1]; ?>
                    <?php endif; ?>
                </h3>
            </div>

            <div class="bottom-image">
                <?php echo wp_get_attachment_image($images['mobile_bottom_image'], 'large'); ?>
            </div>

            <div class="bottom-content mosaics-content" style="background-image: url('<?php echo $bottom['background_image']; ?>');">
                <?php if (!empty($top)) : ?>
                    <h4><?php echo $bottom['title']; ?></h4>
                <?php endif; ?>
                <?php if (!empty($bottom['description'])) : ?>
                    <p><?php echo $bottom['description']; ?></p>
                <?php endif; ?>
            </div>

            <?php if(!wp_is_mobile()) : ?>
            <div class="desktop-image">
                <?php echo wp_get_attachment_image($images['desktop_bottom_image'], 'large'); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
