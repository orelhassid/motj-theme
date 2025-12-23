<?php
/**
 * Venue Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_venue.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}


$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/venues/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title = sanitize_text_field(get_field('section_title'));
$background_image = get_field('background_image');
$color_theme = get_field('color_theme');
$first_box = get_field('first_box');
$second_box = get_field('second_box');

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
        <div class="two-boxes-wrapper relative">
            <div class="two-boxes-content mosaics-content">
                <div class="content">
                    <?php if (str_contains($color_theme, 'tour') && !empty($first_box['title'])) : ?>
                        <h4><?php echo $first_box['title']; ?></h4>
                    <?php endif; ?>
                    <p><?php echo $first_box['description']; ?></p>
                </div>
                <?php if (str_contains($color_theme, 'venue')) : ?>
                    <div class="venue-info">
                        <?php if (!empty($first_box['venue_size'])) : ?>
                            <span class="venue-size">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/icon-size.svg'); ?>
                                <?php echo $first_box['venue_size']; ?>
                            </span>
                        <?php endif; ?>

                        <?php if (!empty($first_box['venue_capacity'])) : ?>
                            <span class="venue-capacity">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/icon-capacity.svg'); ?>
                                <?php echo $first_box['venue_capacity']; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (str_contains($color_theme, 'tour') && !empty($first_box['date'])) : ?>
                        <div class="tour-info">
                            <?php echo file_get_contents(get_template_directory() . '/dist/images/icon-clock.svg'); ?>
                            <span class="spacer"></span>
                            <?php echo file_get_contents(get_template_directory() . '/dist/images/icon-calendar.svg'); ?>
                            <?php echo $first_box['date']; ?>
                        </div>
                <?php endif; ?>

                <?php if (!empty($first_box['link']) && is_array($first_box['link']) && !empty($first_box['link']['url'])) : ?>
                    <a class="btn btn-link" href="<?php echo esc_url($first_box['link']['url']); ?>"  target="<?php echo esc_attr($first_box['link']['target']); ?>">
                        <?php echo esc_html($first_box['link']['title']); ?>
                    </a>
                <?php else : ?>
                    <span class="soon"><?php _e("Coming soon", "motj"); ?></span>
                <?php endif; ?>

            </div>
            <div class="two-boxes-image">
                <?php echo wp_get_attachment_image($background_image, 'full'); ?>
            </div>
            <div class="two-boxes-title" style="background-image: url('<?php echo $second_box['image']; ?>');">
                <h3 class="title mosaics-content">
                    <?php $second_title = explode("<br />", $second_box['title']); ?>
                    <span class="light"><?php echo $second_title[0]; ?></span> <?php echo $second_title[1]; ?>
                </h3>
            </div>
        </div>
</section>
