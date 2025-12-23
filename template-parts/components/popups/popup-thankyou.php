<div id="popup-thankyou" class="modal-dialog-overlay modal-global modal-thankyou"  role="dialog" aria-modal="true" aria-labelledby="<?php echo __('Thank You Popup', 'motj'); ?>" tabindex="-1">
    <div class="modal-content">
        <button class="modal-close" aria-label="<?php echo __('Close popup', 'motj'); ?>" title="Close popup">
            <?php echo file_get_contents(get_template_directory() . '/dist/images/close-btn.svg'); ?>
        </button>

        <div class="modal-content-inner">
            <div class="modal-header">
                <?php echo file_get_contents(get_template_directory() . '/dist/images/popup-image.svg'); ?>
                <h2 class="modal-content-title">Thank you for registering!</h2>
                <div class="modal-content-description">
                    <p>Your details have been successfully received by the Museum of Tolerance Jerusalem.</p>
                </div>
            </div>
            <div class="modal-form">
                <a href="<?php echo get_option('home'); ?>" class="btn btn-link">
                    <?php _e('Homepage', 'motj'); ?>
                </a>
            </div>
        </div>
    </div>
</div>
