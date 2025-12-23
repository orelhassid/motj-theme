<?php
/**
 * Events Block Template
 *
 * Expects ACF fields as defined in 'group_blocks_events.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/events/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title = sanitize_text_field(get_field('section_title'));

$image = get_field('image') ?? '';
$link =  get_field('link') ?? [];
$title =  get_field('title') ?? '';
$description =  get_field('description') ?? '';


?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Events Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
                <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>


    <?php
    $today = date('Y-m-d H:i:s');

    $args = [
        'post_type' => 'event',
        'posts_per_page' => 1,
        'meta_query' => [
            [
                'key' => 'date',
                'value' => $today,
                'compare' => '<',
                'type' => 'DATETIME'
            ]
        ],
        'orderby' => 'meta_value',
        'meta_key' => 'date',
    ];

    $events_query = new WP_Query($args);
    if($events_query->have_posts()){
        $events_query->the_post();
        $first_post_id = get_the_ID();
        wp_reset_postdata();
    }


    ?>
    <div class="container relative">
        <div class="past-events-content">
            <div class="content">
                <h3 class="content-title"><?php echo get_the_title($first_post_id); ?></h3>
                <p class="content-description"><?php echo get_field('short_description', $first_post_id ); ?></p>
                <?php if (!empty($link) && is_array($link) && !empty($link['url'])) : ?>
                    <a href="<?php echo esc_url($link['url']); ?>" class="btn" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
                        <?php echo esc_html($link['title']); ?>
                    </a>
                <?php endif; ?>
            </div>
            <div class="image">
                <?php echo get_the_post_thumbnail($first_post_id, 'large'); ?>
                <?php //echo wp_get_attachment_image($image, 'large'); ?>
            </div>
        </div>
    </div>
</section>
