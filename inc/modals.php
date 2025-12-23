<?php

function footer_video_frame() {
    global $post;
    $type = get_field('type') ?? 'default';
    $video = !empty(get_field('video_popup_link'));

    ob_start();

    get_template_part('template-parts/components/popups/popup', 'video');
    get_template_part('template-parts/components/popups/popup', 'newsletter');
//    get_template_part('template-parts/components/marketing-popup');

    if($type === 'venue') {
        get_template_part('template-parts/components/popups/popup', $type);
    }



    if($type === 'venue' || $type === 'exhibitions') {
        get_template_part('template-parts/components/popups/popup', 'groups');
    }

    $modal_html = ob_get_clean();

    echo $modal_html;
}
add_action('wp_footer', 'footer_video_frame');


function extract_video_id($link) {
    $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i';
    preg_match($pattern, $link, $match);
    return $match[1] ?? null;
}