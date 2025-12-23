<?php
    $page_main_image = get_field('headers_main_image') ?? null;
    $type = get_field('type') ??  get_post_type();
?>
<section class="entry-header page-headers relative">
    <h1 class="entry-title page-title"><?php the_title(); ?></h1>
    <?php if($page_main_image): ?>
        <div class="page-header-content relative">
            <?php $image_size =  wp_is_mobile() ? 'large' : 'full'; ?>
            <?php echo wp_get_attachment_image($page_main_image, $image_size); ?>

            <?php if($type === 'venue' || $type === 'education') : ?>
            <button class="btn btn-light"  data-open-modal="popup-venues">
                <?php echo file_get_contents( get_template_directory() . '/dist/images/icon-contacts.svg' ); ?>
                <?php _e('Contact Us', 'motj'); ?>
            </button>
            <?php endif; ?>

            <?php if($type === 'tour'|| $type === 'exhibitions' ) : ?>
                <a class="btn btn-blue" href="#booking">
                    <?php _e('Book Now', 'motj'); ?>
                </a>
            <?php endif; ?>

            <?php if($type === 'coming') : ?>
                <span class="soon btn"><?php _e("Coming soon", "motj"); ?></span>
            <?php endif; ?>

            <?php if($type === 'event' && ! empty(get_field('booking_link'))  && strtotime(get_field('date')) >= strtotime('today')) : ?>
                <a class="btn btn-blue" target="_blank" href="<?php echo get_field('booking_link'); ?>">
                    <?php _e('Book Now', 'motj'); ?>
                </a>
            <?php endif; ?>
            <?php $image_credits = get_post_field( 'post_content', $page_main_image); ?>
        </div>
    <?php endif; ?>
    <?php if(!empty($image_credits)) : ?>
        <div class="credits"><?php echo $image_credits; ?></div>
    <?php endif; ?>
</section>