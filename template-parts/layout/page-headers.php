<?php
    $page_main_image = get_field('main_image') ?? null;
    $type = get_field('type') ?? 'default';
?>
<section class="entry-header page-headers relative">
    <h1 class="entry-title page-title"><?php the_title(); ?></h1>

    <?php if($page_main_image): ?>
    <div class="page-header-content relative">
            <?php $image_size =  wp_is_mobile() ? 'large' : 'full'; ?>
            <?php echo wp_get_attachment_image($page_main_image, $image_size); ?>


            <?php if($type === 'venue') : ?>
            <button class="btn btn-light"  data-open-modal="popup-venues">
                <?php echo file_get_contents( get_template_directory() . '/dist/images/icon-contacts.svg' ); ?>
                <?php _e('Contact Us', 'motj'); ?>
            </button>
            <?php endif; ?>
    </div>
    <?php endif; ?>
</section>