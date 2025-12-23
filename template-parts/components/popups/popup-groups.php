<div id="popup-groups" class="modal-dialog-overlay modal-global"  role="dialog" aria-modal="true" aria-labelledby="<?php echo __('Groups Contacts Popup', 'motj'); ?>" tabindex="-1">
    <div class="modal-content">
        <button class="modal-close" aria-label="<?php echo __('Close popup', 'motj'); ?>" title="Close popup">
            <?php echo file_get_contents(get_template_directory() . '/dist/images/close-btn.svg'); ?>
        </button>

        <div class="modal-content-inner">
            <div class="modal-header">
                <?php echo file_get_contents(get_template_directory() . '/dist/images/popup-image.svg'); ?>
                <h2 class="modal-content-title">
                    <?php echo get_field('groups_popup_title', 'option'); ?>
                </h2>
                <div class="modal-content-description">
                    <p><?php echo get_field('groups_popup_description', 'option'); ?></p>
                </div>
            </div>
            <div class="modal-form">
                <?php echo do_shortcode(get_field('groups_form_shortcode', 'option')); ?>
            </div>
        </div>
    </div>
</div>
<script>


    document.addEventListener("DOMContentLoaded", () => {
        document.querySelector('.single-exhibition .additional-content-text a[href="#"')?.addEventListener('click', (event) => {
                event.preventDefault();
                openModal('popup-groups');
        })

        const groupsThankYouContent = `<div class="modal-header">
                <?php echo file_get_contents(get_template_directory() . '/dist/images/popup-image.svg'); ?>
                <h2 class="modal-content-title"><?php echo get_field('groups_thankyou_popup_title', 'option'); ?></h2>
                <div class="modal-content-description">
                    <p><?php echo get_field('groups_thankyou_popup_description', 'option'); ?></p>
                </div>
            </div>
            <div class="modal-bottom">
                <a href="<?php echo get_option('home'); ?>" class="btn btn-link">
                    <?php _e('Homepage', 'motj'); ?>
                </a>
            </div>`;

        document.querySelector('#popup-groups .wpcf7')?.addEventListener( 'wpcf7submit', function( event ) {
            if (event.detail.status === 'mail_sent') {
                document.querySelector('#popup-groups .modal-content-inner').innerHTML = groupsThankYouContent;
            }
        }, false );
    });

</script>