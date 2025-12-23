<?php
/**
 * Our Vision Block Template
 *
 * Displays our vision with 3 content items, each having a title and description
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/our-vision/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title       = get_field('section_title') ?? null;
$background_image = get_field('background_image') ?? null;
$vision = get_field('vision') ?? [];
$mission = get_field('mission') ?? [];
$title = get_field('title') ?? null;
?>

<?php if (!empty($block['data']['_is_example'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<section <?php echo $anchor; ?> class="<?php echo esc_attr(implode(' ', $classes)); ?>">
    <div class="container">
        <div class="our-vision-wrapper">
            <div class="our-vision-content mosaics-content">
                <div class="content">
                    <?php if (!empty($vision['title'])) : ?>
                        <h4><?php echo $vision['title']; ?></h4>
                    <?php endif; ?>
                    <?php if (!empty($vision['description'])) : ?>
                        <p><?php echo $vision['description']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="our-mission-content mosaics-content">
                <div class="content">
                    <?php if (!empty($mission['title'])) : ?>
                        <h4><?php echo $mission['title']; ?></h4>
                    <?php endif; ?>
                    <?php if (!empty($mission['description'])) : ?>
                        <p><?php echo $mission['description']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="our-vision-title">
                <h3 class="title mosaics-content"  style="background-image: url('<?php echo $title['background_image']; ?>');">
                    <?php $second_title = explode("<br />", $title['title']); ?>
                    <span class="light"><?php echo $second_title[0]; ?></span> <?php echo $second_title[1]; ?>
                </h3>
            </div>

            <?php if ($background_image) : ?>
                <div class="our-vision-image">
                    <?php echo wp_get_attachment_image($background_image, 'full'); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>