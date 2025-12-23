<!--todo rewrite popus -->
<div id="popup-venues" class="modal-dialog-overlay modal-global"  role="dialog" aria-modal="true" aria-labelledby="<?php echo __('Venues Contacts Popup', 'motj'); ?>" tabindex="-1">
    <div class="modal-content">
        <button class="modal-close" aria-label="<?php echo __('Close popup', 'motj'); ?>" title="Close popup">
            <?php echo file_get_contents(get_template_directory() . '/dist/images/close-btn.svg'); ?>
        </button>

        <div class="modal-content-inner">
            <div class="modal-header">
                <?php echo file_get_contents(get_template_directory() . '/dist/images/popup-image.svg'); ?>
                <h2 class="modal-content-title">
                    <?php echo get_field('venues_popup_title', 'option'); ?>
                </h2>
            </div>
            <div class="modal-form">
                <?php echo do_shortcode(get_field('venues_form_shortcode', 'option')); ?>
            </div>
        </div>
    </div>
</div>
<script>


    document.addEventListener("DOMContentLoaded", () => {
        const venueThankYouContent = `<div class="modal-header">
                <?php echo file_get_contents(get_template_directory() . '/dist/images/popup-image.svg'); ?>
                <h2 class="modal-content-title"><?php echo get_field('venue_thankyou_popup_title', 'option'); ?></h2>
                <div class="modal-content-description">
                    <p><?php echo get_field('venue_thankyou_popup_description', 'option'); ?></p>
                </div>
            </div>
            <div class="modal-bottom">
                <a href="<?php echo get_option('home'); ?>" class="btn btn-link">
                    <?php _e('Homepage', 'motj'); ?>
                </a>
            </div>`;
        const select = document.getElementById("eventType");
        const wrapper = document.getElementById("dropdownWrapper");
        const otherField = document.querySelector(".otherType");

        // Create custom dropdown elements
        const dropdown = document.createElement("div");
        dropdown.className = "custom-dropdown";

        const button = document.createElement("button");
        button.type = "button";
        button.className = "dropdown-toggle";
        button.setAttribute("aria-haspopup", "listbox");
        button.setAttribute("aria-expanded", "false");
        button.innerHTML = `<span>${select.options[0].text}</span>`;

        const ul = document.createElement("ul");
        ul.className = "dropdown-menu";
        ul.setAttribute("role", "listbox");
        ul.style.display = "none";

        // Populate dropdown from <select>
        Array.from(select.options).forEach((opt, index) => {
            if (index === 0) return; // skip placeholder

            const li = document.createElement("li");
            li.setAttribute("role", "option");
            li.dataset.value = opt.value;
            li.textContent = opt.text;

            li.addEventListener("click", () => {
                // Update button text
                button.querySelector("span").textContent = opt.text;

                // Update hidden select value
                select.value = opt.value;
                document.querySelector('#eventType').value = select.value;
                document.querySelector('#eventType').dispatchEvent(new Event('change', { bubbles: true }));


                // Show/hide "other" field if last option selected
                const lastIndex = select.options.length - 1; // index of last <option>
                otherField.style.display = (select.selectedIndex === lastIndex)  ? "block" : "none";

                // Close dropdown
                ul.style.display = "none";
                button.setAttribute("aria-expanded", "false");
            });

            ul.appendChild(li);
        });

        // Toggle dropdown
        button.addEventListener("click", () => {
            const expanded = button.getAttribute("aria-expanded") === "true";
            button.setAttribute("aria-expanded", String(!expanded));
            ul.style.display = expanded ? "none" : "block";
        });

        // Close on click outside
        document.addEventListener("click", e => {
            if (!dropdown.contains(e.target)) {
                ul.style.display = "none";
                button.setAttribute("aria-expanded", "false");
            }
        });


        dropdown.appendChild(button);
        dropdown.appendChild(ul);
        wrapper.appendChild(dropdown);


        document.querySelector('#popup-venues .wpcf7')?.addEventListener( 'wpcf7submit', function( event ) {
            if (event.detail.status === 'mail_sent') {
                document.querySelector('#popup-venues .modal-content-inner').innerHTML = venueThankYouContent;
            }
        }, false );
    });

</script>