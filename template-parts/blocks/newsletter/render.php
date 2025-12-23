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


$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/education/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$type = get_field('type') ?? null;
$classes[] = $type;

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<?php
    get_template_part('template-parts/components/component', 'global-newsletter', array(
        'classes' => $classes,
        'anchor' => $block['anchor'] ?? null,
    ));
?>