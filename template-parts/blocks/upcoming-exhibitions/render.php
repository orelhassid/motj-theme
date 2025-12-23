<?php
/**
 * Upcoming Exhibitions Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_upcoming-exhibitions.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/upcoming-events/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title = sanitize_text_field(get_field('section_title'));
$top = get_field('top') ?? [];
$exhibitions = get_field('exhibitions')  ?? [];

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Upcoming Events Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="upcoming-exhibitions-container container">
        <div class="top-content-box mosaics-content" style="background-image: url('<?php echo $top['background_image']; ?>');">
            <h3 class="title"><?php echo $top['title']; ?></h3>
        </div>
        <?php foreach ($exhibitions as $index => $exhibition) : ?>
            <div class="upcoming-exhibition-item exhibition-item-<?php echo $index + 1; ?>" style="background-image: url('<?php echo $exhibition['background_image']; ?>');">
                <div class="mosaics-content">
                    <h4 class="title"><?php echo $exhibition['title']; ?></h4>
                    <p class="description"><?php echo wp_kses_post($exhibition['description']); ?></p>

                    <?php if (!empty($exhibition['link']) && is_array($exhibition['link']) && !empty($exhibition['link']['url'])) : ?>
                        <a class="btn btn-link" href="<?php echo esc_url($exhibition['link']['url']); ?>"  target="<?php echo esc_attr($exhibition['link']['target']); ?>">
                            <?php echo esc_html($exhibition['link']['title']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>