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
$title       = get_field('title') ?? null;
$description = get_field('description') ?? null;
?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Top block Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <div class="container">
        <div class="register-content">
            <?php if ($title): ?>
                <h2 class="register-title">
                    <?php echo esc_html($title); ?>
                </h2>
            <?php endif; ?>

            <?php if ($description): ?>
                <div class="register-description">
                    <?php echo $description; ?>
                </div>
            <?php endif; ?>

            <button class="btn register-button">
                <?php _e("Sign Up", "motj"); ?>
            </button>
        </div>
    </div>
</section>
