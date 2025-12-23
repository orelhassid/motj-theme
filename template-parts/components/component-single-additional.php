<?php
    $screen = $args['screen'];
    $type = $args['type'] ? $args['type'] : get_post_type();


    $icon = get_field('additional_content_icon') ?? null;
    $text = get_field('additional_content') ?? null;
    $gtk = get_field('good_to_know') ?? null;
    ?>

<section class="entry-footer <?php echo $screen; ?>">

    <?php if ($gtk) : ?>
    <div class="gtk">
        <h3 class="gtk-title">
            <?php echo file_get_contents( get_template_directory() . '/dist/images/icon-light.svg' ); ?>
            <?php _e('Good to Know', 'motj'); ?>
        </h3>
        <div class="gtk-content">
            <?php echo get_field('good_to_know'); ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($text && $type !== 'exhibitions' && $type !== 'venue') : ?>
    <div class="additional-content">
        <div class="additional-content-icon">
            <?php echo file_get_contents( get_template_directory() . '/dist/images/icon-' . $icon . '.svg' ); ?>
        </div>
        <div class="additional-content-text">
            <?php echo $text; ?>
        </div>
    </div>
    <?php endif; ?>


    <?php if ($type === 'venue' || $type === 'education') : ?>
    <button class="btn btn-blue" data-open-modal="popup-venues">
        <span class="text">
            <?php _e('Contact Us', 'motj'); ?>
        </span>
    </button>
    <?php endif; ?>

    <?php if($type === 'tour' || $type === 'exhibitions') : ?>
        <button class="btn btn-blue" href="#booking">
             <span class="text">
                <?php _e('Book Now', 'motj'); ?>
            </span>
        </button>
    <?php endif; ?>

    <?php if($type === 'coming') : ?>
        <span class="soon btn"><?php _e("Coming soon", "motj"); ?></span>
    <?php endif; ?>

    <?php if($type === 'event' && ! empty(get_field('booking_link'))  && strtotime(get_field('date')) >= strtotime('today')) : ?>
        <a class="btn btn-blue" target="_blank" href="<?php echo get_field('booking_link'); ?>">
            <?php _e('Book Now', 'motj'); ?>
        </a>
    <?php endif; ?>

</section>

