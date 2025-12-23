<div id="popup-global" class="modal-dialog-overlay modal-global"  role="dialog" aria-modal="true" aria-labelledby="<?php echo __('Global Popup', 'motj'); ?>" tabindex="-1">
    <div class="modal-content">
        <button class="modal-close" aria-label="<?php echo __('Close popup', 'motj'); ?>" title="Close popup">
            <?php echo file_get_contents(get_template_directory() . '/dist/images/close-btn.svg'); ?>
        </button>

        <div class="modal-content-inner">
            <div class="modal-header">
                <?php echo file_get_contents(get_template_directory() . '/dist/images/popup-image.svg'); ?>
                <h2 class="modal-content-title">JOIN OUR COMMUNITY</h2>
                <p class="modal-content-description">
                Be the first to explore upcoming exhibitions, discover events, enjoy inspiring content, and unlock exclusive benefits—just for our community members
            </p>
            </div>
            <div class="modal-form">
                <div class="form-container">
                    <form id="museumForm" action="#" method="POST">
                        <!-- Name and Last Name Row -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName" class="sr-only form-label">Name*</label>
                                <input
                                        type="text"
                                        id="firstName"
                                        name="firstName"
                                        class="form-input"
                                        placeholder="Name*"
                                        required
                                >
                            </div>
                            <div class="form-group">
                                <label for="lastName" class="sr-only form-label">Last Name*</label>
                                <input
                                        type="text"
                                        id="lastName"
                                        name="lastName"
                                        class="form-input"
                                        placeholder="Last Name*"
                                        required
                                >
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email" class="sr-only form-label">Email*</label>
                            <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-input"
                                    placeholder="Email*"
                                    required
                            >
                        </div>

                        <!-- Phone Number -->
                        <div class="form-group">
                            <label for="phone" class="sr-only form-label">Phone Number</label>
                            <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    class="form-input"
                                    placeholder="Phone Number"
                            >
                        </div>

                        <!-- Checkbox for communications agreement -->
                        <div class="checkbox-container">

                            <input
                                    type="checkbox"
                                    id="agreement"
                                    name="agreement"
                                    class="checkbox-input"
                            >
                            <label for="agreement" class="checkbox-label">
                                I agree to receive communications about the activities of the Museum of Tolerance Jerusalem, including updates, information, marketing or other offers, etc., via all communication means I have or shall provide, including email, phone, SMS, etc.
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="submit-button btn">
                            Join now
                        </button>
                    </form>
                </div>
            </div>
    </div>
</div>
</div>



<?php if($marketing_popup_title = get_field('marketing_popup_title', 'option') ) : ?>
<div id="popup-marketing" class="modal-dialog-overlay  modal-global modal-marketing" role="dialog" aria-modal="true" aria-labelledby="<?php echo __('Marketing Popup', 'motj'); ?>" tabindex="-1">
    <div class="modal-content">
        <button class="modal-close" aria-label="<?php echo __('Close popup', 'motj'); ?>" title="Close popup">
            <?php echo file_get_contents(get_template_directory() . '/dist/images/close-btn.svg'); ?>
        </button>
        <div class="modal-content-inner">
            <div class="modal-header">
                <h2 class="modal-content-title"><?php echo $marketing_popup_title; ?></h2>
                <p class="modal-content-description"><?php echo get_field('marketing_popup_description', 'option'); ?></p>
            </div>
            <?php if($marketing_popup_link = get_field('marketing_popup_link', 'option') ) : ?>
            <a href="<?php echo $marketing_popup_link['url']; ?>" target="<?php echo $marketing_popup_link['target']; ?>" class="btn btn-link">
                <?php echo $marketing_popup_link['title']; ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>


