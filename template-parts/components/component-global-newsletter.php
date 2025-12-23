<?php
    $anchor = isset($args['anchor']) ? 'id="' . esc_attr($args['anchor']) . '"' : '';
    $classes = $args['classes'] ?? array('section', 'newsletter-section', 'newsletter-default');

    // ACF fields with validation
    $title       = get_field('globals_newsletter_title', 'option') ?? null;
    $description = get_field('globals_newsletter_description', 'option') ?? null;
?>

<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <div class="container">
        <div class="newsletter-content">
            <?php echo file_get_contents(get_template_directory() . '/dist/images/newsletter-icon.svg'); ?>

            <?php if ($title): ?>
                <h2 class="newsletter-title">
                    <?php echo esc_html($title); ?>
                </h2>
            <?php endif; ?>

            <?php if ($description): ?>
                <div class="newsletter-description">
                    <?php echo $description; ?>
                </div>
            <?php endif; ?>

            <button class="btn" aria-label=" <?php _e("Sign Up", "motj"); ?>" data-open-modal="popup-newsletter">
                <?php _e("Sign Up", "motj"); ?>
            </button>
        </div>
    </div>
</section>