<?php
/**
 * Venues Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_venues.json'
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
$top = get_field('top') ?? [];
$backgrounds = get_field('backgrounds') ?? [];
$venues_items = get_field('items')  ?? [];
$cta_button = get_field('cta_button') ?? null;

if(!empty($venues_items)){
    $first_venue = $venues_items[0];
}

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Venues Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>


    <div class="venues-container container">
        <style>
            @media (min-width: 1024px) {
                .top-content-block {
                    background-image: url('<?php echo $backgrounds['desktop_top']; ?>');
                }
                .bottom-content-block {
                    background-image: url('<?php echo $backgrounds['desktop_bottom']; ?>');
                }
            }
        </style>
        <div class="top-content-block">
            <div class="mosaics-header mosaics-content"  style="background-image: url('<?php echo $top['background_image']; ?>');">
                <h3 class="title"><?php echo $top['title']; ?></h3>
            </div>
            <div class="venue-item mosaics-content">
                <h4 class="title"><?php echo $first_venue['name']; ?></h4>
                <p class="description"><?php echo $first_venue['description']; ?></p>
                <?php if (!empty($first_venue['link']) && is_array($first_venue['link']) && !empty($first_venue['link']['url'])) : ?>
                    <a href="<?php echo esc_url($first_venue['link']['url']); ?>" class="btn btn-link" target="<?php echo esc_attr($first_venue['link']['target']); ?>">
                        <?php echo esc_html($first_venue['link']['title'] ?: __('Learn More', 'motj')); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>


        <div class="bottom-content-block">
            <?php if (!empty($venues_items) && is_array($venues_items)) : ?>
                <?php foreach ($venues_items as $index => $item) :?>
                    <div class="venue-item">
                        <div class="venue-image">
                            <?php echo wp_get_attachment_image($item['image'], 'large'); ?>
                        </div>
                        <div class="venue-content mosaics-content">
                            <h4 class="title"><?php echo $item['name']; ?></h4>
                            <p class="description"><?php echo $item['description']; ?></p>
                            <?php if (!empty($item['link']) && is_array($item['link']) && !empty($item['link']['url'])) : ?>
                                <a href="<?php echo esc_url($item['link']['url']); ?>" class="btn btn-link" target="<?php echo esc_attr($item['link']['target']); ?>">
                                    <?php echo esc_html($item['link']['title'] ?: __('Learn More', 'motj')); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

    <?php if (!empty($cta_button) && is_array($cta_button) && !empty($cta_button['url'])) : ?>
        <div class="container section-cta">
            <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn" target="<?php echo esc_attr($cta_button['target']); ?>">
                <?php echo esc_html($cta_button['title'] ?: __('All Venues', 'motj')); ?>
            </a>
        </div>
    <?php endif; ?>
</section>
