<?php
/**
 * Upcoming Events Block Template
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];
if (isset($block['className'])) {
    $classes[] = $block['className'];
}
$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$type = get_field('type') ?? 'upcoming';
$post_per_page =  6;
$compare = '>=';
$order   = 'ASC';
$cpt = 'event';

if ($type === 'past') {
    $post_per_page = 9;
    $compare = '<';
    $order   = 'DESC';
}

if ($type === 'activity') {
    $post_per_page = 4;
    $cpt = 'activity';
}



$today = date('Y-m-d H:i:s');

$args = [
    'post_type' => $cpt,
    'posts_per_page' => $post_per_page,
    'meta_query' => [
        [
            'key' => 'date',
            'value' => $today,
            'compare' =>$compare,
            'type' => 'DATETIME'
        ]
    ],
    'orderby' => 'meta_value',
    'meta_key' => 'date',
    'order' => $order
];

$events_query = new WP_Query($args);
$total_events = $events_query->found_posts;
$section_title = get_field('section_title') ?? null;

// AJAX Attributes
$data_attributes = sprintf(
    'data-total-events="%d" data-cpt="'.$cpt.'" data-current-page="1" data-type="'.$type.'" data-items-per-page="' . $post_per_page . '" data-ajax-url="%s" data-nonce="%s"',
    $total_events,
    admin_url('admin-ajax.php'),
    wp_create_nonce('load_more_events')
);
?>

<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>" <?php echo $data_attributes; ?>>
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="container">
        <?php if (!empty($total_events)) : ?>
            <div class="events-list">
                    <div class="<?php if($type === 'action') echo 'action-items'; else echo 'events-items'; ?>">
                    <?php while ($events_query->have_posts()) : $events_query->the_post(); ?>
                        <?php get_template_part('template-parts/components/component', 'event-item'); ?>
                    <?php endwhile; wp_reset_query(); ?>
                </div>
            </div>
            <?php if ($total_events > 6) : ?>
                <div class="section-cta load-more">
                    <button type="button" role="button"
                            aria-label="<?php echo esc_html__('Load more', 'motj'); ?>"
                            data-text="<?php echo esc_html__('Load more', 'motj'); ?>"
                            data-loading-text="<?php echo esc_html__('Loading...', 'motj'); ?>"
                            class="btn btn-blue load-more-button"
                    >
                        <?php echo esc_html__('Load more', 'motj'); ?>
                    </button>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <p class="no-events"><?php _e('No upcoming events scheduled.', 'motj'); ?></p>
        <?php endif; ?>
    </div>
</section>