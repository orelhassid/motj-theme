document.addEventListener('DOMContentLoaded', function() {
    const languageToggles = document.querySelectorAll('.language-toggle');
    const languageSwitchers = document.querySelectorAll('.language-switcher');

    languageToggles.forEach((toggle, index) => {
        const switcher = languageSwitchers[index];
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isExpanded = this.getAttribute('aria-expanded') === 'true';

            // Close all other switchers
            languageSwitchers.forEach((sw, i) => {
                if (i !== index) {
                    sw.classList.remove('toggled');
                    sw.setAttribute('aria-hidden', 'true');
                    languageToggles[i].setAttribute('aria-expanded', 'false');
                }
            });

            // Toggle current switcher
            switcher.classList.toggle('toggled');
            const expanded = !isExpanded;
            this.setAttribute('aria-expanded', expanded);
            switcher.setAttribute('aria-hidden', (!expanded).toString());

            if (expanded) {
                switcher.querySelector('a, button')?.focus();
            }
        });

        // Keyboard accessibility
        toggle.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                switcher.classList.remove('toggled');
                switcher.setAttribute('aria-hidden', 'true');
                this.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    });

    // Close language switcher when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.language-toggle') && !event.target.closest('.language-switcher')) {
            languageSwitchers.forEach((switcher, index) => {
                switcher.classList.remove('toggled');
                switcher.setAttribute('aria-hidden', 'true');
                languageToggles[index].setAttribute('aria-expanded', 'false');
            });
        }
    });

    // Keyboard navigation for switcher
    languageSwitchers.forEach((switcher, index) => {
        switcher.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                switcher.classList.remove('toggled');
                switcher.setAttribute('aria-hidden', 'true');
                languageToggles[index].setAttribute('aria-expanded', 'false');
                languageToggles[index].focus();
            }
        });
    });
});
document.addEventListener('DOMContentLoaded', function () {
    // Select all <a> links (you can narrow this to menu links if needed)
    const links = document.querySelectorAll('a');

    links.forEach(link => {
        link.addEventListener('focus', () => {
            link.classList.add('focus');
        });

        link.addEventListener('blur', () => {
            link.classList.remove('focus');
        });

        link.addEventListener('click', () => {
            link.classList.add('focus');
            // Optional: remove after short delay to simulate feedback
            setTimeout(() => {
                link.classList.remove('focus');
            }, 200);
        });
    });
});

/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus.
 */
( function() {
    var body, container, button, closeBtn, menu, links, i, len;

    container = document.querySelector( '.bottom-header-line' );
    if ( ! container ) {
        return;
    }
    body = document.getElementsByTagName( 'body' )[0];


    button = document.getElementById( 'menu-toggle' );
    if ( 'undefined' === typeof button ) {
        return;
    }
    closeBtn = document.getElementById( 'close-menu' );
    console.log(closeBtn);

    menu = container.querySelector('#primary-menu');

    // Hide menu toggle button if menu is empty and return early.
    if ( 'undefined' === typeof menu ) {
        button.style.display = 'none';
        return;
    }

    menu.setAttribute( 'aria-expanded', 'false' );
    if ( -1 === menu.className.indexOf( 'nav-menu' ) ) {
        menu.className += ' nav-menu';
    }


    function onHamburgerClick() {
        if ( true !== container.classList.contains('toggled') ) {
            button.setAttribute( 'aria-expanded', 'false' );
            closeBtn.setAttribute( 'aria-expanded', 'true' );
            menu.setAttribute( 'aria-expanded', 'false' );;
        } else {
            button.setAttribute( 'aria-expanded', 'true' );
            closeBtn.setAttribute( 'aria-expanded', 'false' );
            menu.setAttribute( 'aria-expanded', 'true' );
        }

        container.classList.toggle( 'toggled');
        body.classList.toggle( 'overflow-hidden' )
    }

    button.addEventListener( 'click', onHamburgerClick )
    closeBtn.addEventListener( 'click', onHamburgerClick )



    // Get all the link elements within the menu.
    links = menu.querySelectorAll( '.menu-item-has-children > a, .page_item_has_children > a' );

    // Each time a menu link is focused or blurred, toggle focus.
    for ( i = 0, len = links.length; i < len; i++ ) {
        links[i].addEventListener( 'click', toggleFocus, true );
    }

    /**
     * Sets or removes .focus class on an element.
     */
    function toggleFocus() {
        let el = this;

        while (el && !el.classList.contains('nav-menu')) {
            if (el.tagName.toLowerCase() === 'li' && window.innerWidth < 1024) {
                el.classList.toggle('is_active');
            }
            el = el.parentElement;
        }
    }
} )();


document.addEventListener('DOMContentLoaded', () => {
    const modals = document.querySelectorAll('.modal-dialog-overlay');
    const triggers = document.querySelectorAll('[data-open-modal]');
    let lastFocusedElement = null;
    // Loop through all modals and apply close handlers
    modals.forEach(modal => {
        const closeBtn = modal.querySelector('.modal-close');

        // Close via close button
        if (closeBtn) {
            closeBtn.addEventListener('click', () => closeModal(modal));
        }

        // Close via ESC
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                closeModal(modal);
            }
        });

        // Close when clicking outside modal content
        modal.addEventListener('click', (e) => {
            const content = modal.querySelector('.modal-content');
            if (!content.contains(e.target)) {
                closeModal(modal);
            }
        });
    });

    // Open modals via trigger buttons
    triggers.forEach(trigger => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();

            const modalId = trigger.getAttribute('data-open-modal');

            if (modalId.includes('video')){
                const videoId = trigger.getAttribute('data-video-id');
                document.getElementById(modalId).querySelector('iframe').src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
            }


            openModal(modalId);
        });
    });
});


function trapFocus(modal) {
    const focusableElements = modal.querySelectorAll('a[href], button:not([disabled]), textarea, input:not([disabled]), select, [tabindex="0"]');
    const firstEl = focusableElements[0];
    const lastEl = focusableElements[focusableElements.length - 1];

    modal.addEventListener('keydown', function (e) {
        if (e.key === 'Tab') {
            if (e.shiftKey && document.activeElement === firstEl) {
                e.preventDefault();
                lastEl.focus();
            } else if (!e.shiftKey && document.activeElement === lastEl) {
                e.preventDefault();
                firstEl.focus();
            }
        }
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    lastFocusedElement = document.activeElement;

    modal.style.display = 'flex';
    modal.removeAttribute('aria-hidden');
    modal.setAttribute('tabindex', '-1');
    modal.focus();
    document.body.classList.add('overflow-hidden');

    trapFocus(modal);
}

function closeModal(modal) {

    if (modal.id.includes('video')){
        modal.querySelector('iframe').src = ''
    }

    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    modal.removeAttribute('tabindex');
    document.body.classList.remove('overflow-hidden');

    if (lastFocusedElement) lastFocusedElement.focus();
}

document.addEventListener('DOMContentLoaded', function () {
    const loadMoreButtons = document.querySelectorAll('.load-more-button');

    document.querySelectorAll('.load-more-button').forEach(button => {
        button.addEventListener('click', function () {
            const section = button.closest('section');
            const ajaxUrl = section.getAttribute('data-ajax-url');
            const nonce = section.getAttribute('data-nonce');
            let currentPage = parseInt(section.getAttribute('data-current-page'), 10);
            const perPage = parseInt(section.getAttribute('data-items-per-page'), 10);
            const type = section.getAttribute('data-type');
            const cpt = section.getAttribute('data-cpt');

            button.disabled = true;
            button.textContent = button.dataset.loadingText;

            const formData = new FormData();
            formData.append('action', 'load_more_events');
            formData.append('nonce', nonce);
            formData.append('page', currentPage + 1);
            formData.append('per_page', perPage);
            formData.append('type', type);
            formData.append('cpt', cpt);

            fetch(ajaxUrl, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.html) {
                        const eventsContainer = section.querySelector('.events-items');
                        eventsContainer.insertAdjacentHTML('beforeend', data.data.html);
                        section.setAttribute('data-current-page', currentPage + 1);

                        if (!data.data.has_more) {
                            section.querySelector('.section-cta.load-more').remove();
                        } else {
                            button.disabled = false;
                            button.textContent = button.dataset.text;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    button.textContent = 'Error Loading';
                });
        });
    });
});

addEventListener('DOMContentLoaded', () => {
    const testimonialsSlider = new Swiper('#testimonialsSlider', {
            centeredSlides: true,
            slidesPerView:  '1.3',
            spaceBetween: 10,
            grabCursor: true,
            clickable: true,
            loop: true,
            fill : 'row',
            breakpoints: {
                767: {
                    slidesPerView: '2.5',
                    spaceBetween: 24,
                    centeredSlides :false,
                },
                1600: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                }
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            }
        });
    const singleSwiper = new Swiper('body.single .singleSwiper', {


        slidesPerView:  '1.2',
        spaceBetween: 30,
        grabCursor: true,
        clickable: true,
        loop: true,
        fill : 'row',
        breakpoints: {
            1024: {
                slidesPerView:'1',
                spaceBetween: 20,
            }
        },
        pagination: {
            clickable: true,
            el: '.swiper-pagination',

        },
    });

    document.querySelectorAll('.page-header-content a[href^="#"], .entry-footer button').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth',
                block: 'start',
                inline: 'nearest'
            });
        });
    });
})


addEventListener('DOMContentLoaded', () => {
    const boardSlider = new Swiper('#boardSlider', {
        slidesPerView: '1',
        spaceBetween: 40,
        grabCursor: true,
        clickable: true,
        fill: 'row',
        breakpoints: {
            768: {
                slidesPerView: '2',
                spaceBetween: 50,
            },
            1200 : {
                slidesPerView: '2',
                spaceBetween: 100,
            },
            1600: {
                slidesPerView: '2',
                spaceBetween: 200,
            },

        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev"
        }
    });

    const teamSlider = new Swiper('#teamSlider', {
        slidesPerView: '1.3',
        spaceBetween: 20,
        grabCursor: true,
        clickable: true,
        loop: true,
        fill: 'row',
        breakpoints: {
            767: {
                slidesPerView: '2.5',
                centeredSlides: false,
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 30,
            }
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev"
        }
    });

})
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    const tabContent = document.querySelector('.tab-content');

    // Set first tab as active by default
    if (tabButtons.length > 0 && tabPanes.length > 0) {
        tabButtons[0].classList.add('active');
        tabPanes[0].classList.add('active');
    }

    tabButtons?.forEach(button => {
        button.addEventListener('click', () => {
            // Add loading state
            tabContent.classList.add('active');

            setTimeout(() => {
                // Remove active class from all buttons and panes
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanes.forEach(pane => pane.classList.remove('active'));

                // Add active class to clicked button and corresponding pane
                button.classList.add('active');
                const tabContent = document.querySelector(`[data-tab-content="${button.dataset.tab}"]`);
                if (tabContent) {
                    tabContent.classList.add('active');
                }
            }, 150); // Small delay for visual feedback

            setTimeout(() => {
                tabContent.classList.remove('active');
            }, 150);
        });
    });
});
