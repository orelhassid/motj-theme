<div id="modal-video" class="modal-dialog-overlay modal-global modal-video"  role="dialog" aria-modal="true" aria-labelledby="<?php echo __('Venues Contacts Popup', 'motj'); ?>" tabindex="-1">
    <div class="modal-content">
        <button class="modal-close" aria-label="<?php echo __('Close popup', 'motj'); ?>" title="Close popup">
            <?php echo file_get_contents(get_template_directory() . '/dist/images/close-btn.svg'); ?>
        </button>

        <div class="modal-content-inner">
            <iframe
                id="video-frame"
                src=""
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</div>