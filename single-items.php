<?php
/**
 * The template for Single Venue item
 *
 * This is the template that displays all pages by default. Please note that
 * this is the WordPress construct of pages: specifically, posts with a post
 * type of `page`.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package motj
 */


?>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
    <style>
        .tabs-active{
            color: #F69839;
        }
    </style>

</head>


<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">

        <section id="primary">
            <main id="main">
                <div class="entry-content max-w-[500px] px-5 py-5 mx-auto">
                    <div class=""> <!-- Image -->
                        <div class="rounded-xl overflow-hidden">
                            <?php echo the_post_thumbnail('large'); ?>
                        </div>

                        <!-- Caption and Language Tabs -->
                        <section class="mt-6 bg-white rounded-xl shadow-md p-6" style="direction: rtl;">
                            <p class="text-sm  text-center mb-4"><?php echo get_field('credit_line_english'); ?></p>
                            <hr class="mb-4 w-1/2 mx-auto" />
                            <!-- Tablist -->
                            <div role="tablist" aria-label="Languages" class="flex mb-4 gap-5" id="language-tabs">
                                <button id="tab-he"
                                        role="tab"
                                        aria-selected="false"
                                        aria-controls="panel-he"
                                        tabindex="0"
                                        class="text-sm font-bold tabs-active hover:underline focus:outline-none">
                                    עברית
                                </button>
                                <button id="tab-en"
                                        role="tab"
                                        aria-selected="false"
                                        aria-controls="panel-en"
                                        tabindex="-1"
                                        class="text-sm font-bold hover:underline focus:outline-none">
                                    English
                                </button>
                                <button id="tab-ar"
                                        role="tab"
                                        aria-selected="true"
                                        aria-controls="panel-ar"
                                        tabindex="-1"
                                        class="text-sm font-bold hover:underline focus:outline-none">
                                    عربي
                                </button>
                            </div>

                            <!-- Tab Panels -->
                            <div id="panel-he" role="tabpanel" aria-labelledby="tab-he">
                                <p class="text-sm"><?php echo get_field('caption_hebrew'); ?></p>
                            </div>
                            <div id="panel-en" style="direction: rtl;" role="tabpanel" aria-labelledby="tab-en" hidden>
                                <p class="text-sm"><?php echo get_field('caption_english'); ?></p>
                            </div>
                            <div id="panel-ar" role="tabpanel" aria-labelledby="panel-ar" hidden>
                                <p class="text-sm"><?php echo get_field('caption_arabic'); ?></p>
                            </div>
                        </section>

                        <!-- Footer Logo -->
                        <div class="mt-6 flex flex-row items-center justify-center text-center gap-5 max-w-[300px] mx-auto">
                            <?php echo wp_get_attachment_image(get_field('items_footer_image', 'options'), 'full'); ?>
                        </div>
                    </div>
                </div>
            </main><!-- #main -->
        </section><!-- #primary -->

        <script>
            const tabs = document.querySelectorAll('[role="tab"]');
            const panels = document.querySelectorAll('[role="tabpanel"]');

            function activateTab(tab) {
                tabs.forEach(t => {
                    t.setAttribute('aria-selected', 'false');
                    t.setAttribute('tabindex', '-1');
                    t.classList.remove('tabs-active');
                });

                panels.forEach(p => p.hidden = true);

                tab.setAttribute('aria-selected', 'true');
                tab.setAttribute('tabindex', '0');
                tab.focus();
                tab.classList.add('tabs-active');
                document.getElementById(tab.getAttribute('aria-controls')).hidden = false;
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', () => activateTab(tab));

                tab.addEventListener('keydown', e => {
                    const index = Array.prototype.indexOf.call(tabs, tab);
                    let newIndex = null;

                    switch (e.key) {
                        case 'ArrowRight':
                            newIndex = (index + 1) % tabs.length;
                            break;
                        case 'ArrowLeft':
                            newIndex = (index - 1 + tabs.length) % tabs.length;
                            break;
                        case 'Home':
                            newIndex = 0;
                            break;
                        case 'End':
                            newIndex = tabs.length - 1;
                            break;
                        case 'Enter':
                        case ' ':
                            activateTab(tab);
                            return;
                    }

                    if (newIndex !== null) {
                        tabs[newIndex].focus();
                    }
                });
            });
        </script>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>