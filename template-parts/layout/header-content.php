<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package motj
 */

?>

<style>
    /* Custom Dropdown Styles since we cannot easily adding Tailwind classes to nested WP menus without a custom walker */
    .main-menu > li {
        position: relative;
    }
    /* Hide sub-menus by default */
    .main-menu .sub-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 220px;
        background-color: #ffffff;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        z-index: 50;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
    }
    /* Show on hover or focus */
    .main-menu > li:hover > .sub-menu,
    .main-menu > li:focus-within > .sub-menu {
        display: block;
    }
    /* Sub-menu styling */
    .main-menu .sub-menu li {
        display: block;
        width: 100%;
    }
    .main-menu .sub-menu a {
        display: block;
        padding: 0.5rem 1rem;
        color: #374151; /* text-gray-700 */
        font-size: 0.875rem; /* text-sm */
        font-weight: 500;
        transition: background-color 0.15s ease-in-out;
    }
    .main-menu .sub-menu a:hover {
        background-color: #f3f4f6; /* bg-gray-100 */
        color: #111827; /* text-gray-900 */
    }
    
    /* Ensure header functionality with no-build Tailwind */
    .site-header-inner {
        min-height: 75px;
    }
</style>

<header id="masthead" class="site-header bg-white shadow-sm relative z-40">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between min-h-[75px] py-2 site-header-inner">
            
            <!-- Logo Section -->
            <div class="logo-section flex-shrink-0">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="flex items-center">
                    <?php 
                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    if ($custom_logo_id) {
                        echo wp_get_attachment_image( $custom_logo_id , 'full', false, ['class' => 'w-auto', 'style' => 'height: 30px;']); 
                    } else {
                        bloginfo( 'name' );
                    }
                    ?>
                    <span class="site-title sr-only"><?php bloginfo( 'name' ); ?></span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav id="site-navigation" class="site-navigation hidden lg:block mx-auto" aria-label="<?php esc_attr_e( 'Main Navigation', 'motj' ); ?>">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'menu_class'     => 'main-menu flex items-center gap-6 text-base font-medium text-primary',
                        // Removed Custom_Nav_Walker to fix broken "mega menu" layout. 
                        // Default walker will output standard <ul><li> structure which we style with CSS above.
                    )
                );
                ?>
            </nav>

            <!-- Desktop Actions -->
            <div class="header-actions hidden lg:flex items-center gap-5">
                <!-- Search Button -->
                <button id="search-toggle-desktop" class="search-toggle p-2 hover:opacity-75 transition-opacity" aria-label="<?php esc_attr_e( 'Open Search', 'motj' ); ?>">
                    <?php echo file_get_contents(get_template_directory() . '/dist/images/search.svg'); ?>
                </button>

                <!-- Language Switcher -->
                <div class="relative group">
                    <button id="language-toggle-desktop" class="language-toggle p-2 hover:opacity-75 transition-opacity flex items-center" aria-label="<?php esc_attr_e( 'Change Language', 'motj' ); ?>">
                        <?php echo file_get_contents(get_template_directory() . '/dist/images/wpml.svg'); ?>
                    </button>
                    <!-- Simple dropdown placeholder if original JS doesn't handle it -->
                    <div id="language-switcher-desktop" class="absolute right-0 top-full bg-white shadow-lg p-2 rounded hidden group-hover:block z-50 min-w-[100px]">
                        <?php echo do_action('wpml_add_language_selector'); ?>
                    </div>
                </div>

                <!-- Donate Button -->
                <?php if($donate = get_field('header_donate_link', 'option')) : ?>
                <a href="<?php echo $donate; ?>" class="btn-donate inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-[#BDD6E6] text-primary hover:bg-[#b0d2e8] transition-colors text-base font-medium">
                    <?php _e('Donate', 'motj'); ?>
                </a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Toggle -->
            <button id="menu-toggle" class="mobile-menu-toggle lg:hidden p-2" aria-label="<?php esc_attr_e( 'Open Menu', 'motj' ); ?>" aria-expanded="false">
                <?php echo file_get_contents(get_template_directory() . '/dist/images/menu.svg'); ?>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Drawer (Hidden by default, toggled via JS) -->
    <!-- We repurpose the logic: if existing JS expects .bottom-header-line, we might need a container. 
         But typically we need a clean slate. I'll add a separate container that the JS *should* hopefully target or I'll add inline JS. -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-white z-50 transform translate-x-full transition-transform duration-300 lg:hidden overflow-y-auto">
        <div class="container mx-auto px-4 py-5">
            <div class="flex items-center justify-between mb-8">
                 <!-- Mobile Logo (optional, or just Close button) -->
                 <div class="logo-mobile w-[150px]">
                    <?php 
                        if ($custom_logo_id) {
                            echo wp_get_attachment_image( $custom_logo_id , 'full', false, ['class' => 'w-auto', 'style' => 'height: 30px;']); 
                        }
                    ?>
                 </div>
                 
                 <button id="close-menu" class="p-2" aria-label="<?php esc_attr_e( 'Close Menu', 'motj' ); ?>">
                    <?php echo file_get_contents(get_template_directory() . '/dist/images/close.svg'); ?>
                </button>
            </div>

            <!-- Mobile Nav Links -->
            <nav class="mobile-navigation mb-8">
                 <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'mobile-primary-menu',
                        'container'      => false,
                        'menu_class'     => 'mobile-menu flex flex-col gap-4 text-lg font-medium text-primary',
                        // Default walker for mobile too
                    )
                );
                ?>
            </nav>

            <!-- Mobile Actions -->
            <div class="flex flex-col gap-4">
                 <div class="flex items-center justify-between">
                    <span><?php _e('Language', 'motj'); ?></span>
                    <?php echo do_action('wpml_add_language_selector'); ?>
                 </div>
                 
                 <!-- Search Mobile -->
                 <div class="relative">
                    <?php get_template_part('search-form'); ?>
                 </div>

                 <?php if($donate) : ?>
                    <a href="<?php echo $donate; ?>" class="btn btn-donate w-full text-center py-3 bg-[#BDD6E6] rounded-full text-primary">
                        <?php _e('Donate', 'motj'); ?>
                    </a>
                 <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Search Overlay / Toggle Area (preserving original logic mostly) -->
    <div class="top-search hidden absolute top-full left-0 w-full bg-white shadow-md p-4 z-40">
        <?php get_template_part('search-form'); ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Menu Logic
            const menuToggle = document.getElementById('menu-toggle');
            const closeMenu = document.getElementById('close-menu');
            const mobileOverlay = document.getElementById('mobile-menu-overlay');

            function toggleMenu() {
                const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
                menuToggle.setAttribute('aria-expanded', !isExpanded);
                if (!isExpanded) {
                    mobileOverlay.classList.remove('translate-x-full');
                } else {
                    mobileOverlay.classList.add('translate-x-full');
                }
            }

            if (menuToggle) menuToggle.addEventListener('click', toggleMenu);
            if (closeMenu) closeMenu.addEventListener('click', toggleMenu);

            // Search functionality
            const searchToggles = document.querySelectorAll('.search-toggle');
            const searchForm = document.querySelector('.top-search');
            const searchInput = searchForm ? searchForm.querySelector('.search-field') : null;

            if (searchToggles && searchForm) {
                searchToggles.forEach(item => {
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        searchForm.classList.toggle('hidden');
                        if (!searchForm.classList.contains('hidden')) {
                            searchInput?.focus();
                        }
                    });
                });

                // Close search on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && !searchForm.classList.contains('hidden')) {
                        searchForm.classList.add('hidden');
                    }
                });
            }
        });
    </script>

</header><!-- #masthead -->
