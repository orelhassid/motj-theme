<?php
add_action('wp_ajax_load_more_events', 'load_more_events_callback');
add_action('wp_ajax_nopriv_load_more_events', 'load_more_events_callback');

function load_more_events_callback() {
    check_ajax_referer('load_more_events', 'nonce');

    $page      = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $per_page  = isset($_POST['per_page']) ? intval($_POST['per_page']) : 6;
    $type      = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : 'future'; // future | past
    $cpt       = isset($_POST['cpt']) ? sanitize_text_field($_POST['cpt']) : 'event';
    $today     = date('Y-m-d H:i:s');

    $compare = '>=';
    $order   = 'ASC';

    if ($type === 'past') {
        $compare = '<';
        $order   = 'DESC';
    }

    $args = [
        'post_type'      => $cpt,
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'meta_query'     => [
            [
                'key'     => 'date',
                'value'   => $today,
                'compare' => $compare,
                'type'    => 'DATETIME'
            ]
        ],
        'orderby'        => 'meta_value',
        'meta_key'       => 'date',
        'order'          => $order
    ];

    $events_query = new WP_Query($args);

    ob_start();
    if ($events_query->have_posts()) {
        while ($events_query->have_posts()) {
            $events_query->the_post();
                get_template_part('template-parts/components/component', 'event-item');
        }
    }
    wp_reset_postdata();

    wp_send_json_success([
        'html' => ob_get_clean(),
        'has_more' => $events_query->max_num_pages > $page,
    ]);
}