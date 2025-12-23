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
$image = get_field('image') ?? null;
$video = get_field('video_url') ?? null;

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
        <div class="school-lobby">
            <?php if(!empty($image)) : ?>
                <div class="school-lobby-image">
                    <?php if( !empty($video)) : ?>
                        <a data-open-modal="modal-video" data-video-id="<?php echo extract_video_id($video); ?>" href="#">
                            <span class="play" aria-hidden="true">
                                <?php echo file_get_contents(get_template_directory() . '/dist/images/icon-play.svg'); ?>
                            </span>
                            <?php echo wp_get_attachment_image($image, 'large'); ?>
                        </a>
                    <?php else : ?>
                        <?php echo wp_get_attachment_image($image, 'large'); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="school-lobby-title mosaics-content">
            <h3 class="title">
                <?php $second_title_lines = explode("<br />", get_field('title')); ?>
                <span class="light"><?php echo $second_title_lines[0]; ?></span>
                <?php if (isset($second_title_lines[1])) : ?>
                    <?php echo $second_title_lines[1]; ?>
                <?php endif; ?>
            </h3>

            <?php if(get_field('pdf_file')) : ?>
                <a class="btn" href="<?php echo get_field('pdf_file'); ?>" class="button" target="_blank">
                    <?php _e('Download PDF', 'motj'); ?>
                    <?php echo file_get_contents(get_template_directory() . '/dist/images/arrow-down.svg'); ?>
                </a>
            <?php endif; ?>
        </div>
        </div>
    </div>
</section>
