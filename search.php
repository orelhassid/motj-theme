<?php
/**
 * The template for displaying search results
 *
 * @package MOTJ_Theme
 */

get_header();

$exhibition_query = new WP_Query([
    's' => get_search_query(),
    'posts_per_page' => 100,
    'post_type' => 'exhibition'
]);

$event_query = new WP_Query([
    's' => get_search_query(),
    'posts_per_page' => 100,
    'post_type' => 'event'
]);

$tour_query = new WP_Query([
    's' => get_search_query(),
    'posts_per_page' => 100,
    'post_type' => 'tour'
]);

$page_query = new WP_Query([
    's' => get_search_query(),
    'posts_per_page' => 100,
    'post_type' => 'page'
]);

$total =  $exhibition_query->found_posts + $event_query->found_posts + $tour_query->found_posts + $page_query->found_posts;
?>

<?php get_template_part('search-form', null, array('type' => 'main-search')); ?>

<section class="search-results-wrapper search-result-section">
    <div class="container">
        <h1 class="page-title">
            <?php printf( esc_html__( '%s Results: %s', 'motj' ), $total, get_search_query() ); ?>
        </h1>

        <div class="search-tabs">
            <div class="tabs-navigation flex">
                <button class="tab-btn active" data-tab="page">
                    <?php _e('Pages', 'motj'); ?> (<?php echo $page_query->found_posts; ?>)
                </button>
                <button class="tab-btn" data-tab="exhibition">
                    <?php _e('Exhibitions', 'motj'); ?> (<?php echo $exhibition_query->found_posts; ?>)
                </button>
                <button class="tab-btn" data-tab="events">
                    <?php _e('Events', 'motj'); ?> (<?php echo $event_query->found_posts; ?>)
                </button>
                <button class="tab-btn" data-tab="tours">
                    <?php _e('Tours', 'motj'); ?> (<?php echo $tour_query->found_posts; ?>)
                </button>
            </div>

            <div class="tab-content">
                <div class="tab-pane active" data-tab-content="page">
                    <?php if ($page_query->have_posts()) : ?>
                        <div class="search-list">
                            <div class="search-items">
                                <?php while ($page_query->have_posts()) : $page_query->the_post(); ?>
                                    <?php get_template_part('template-parts/components/component', 'search-item'); ?>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <p><?php _e('No results found.', 'motj'); ?></p>
                    <?php endif; ?>
                </div>

                <div class="tab-pane" data-tab-content="exhibition">
                    <?php if ($exhibition_query->have_posts()) : ?>
                        <div class="search-list">
                            <div class="search-items">
                            <?php while ($exhibition_query->have_posts()) : $exhibition_query->the_post(); ?>
                                <?php get_template_part('template-parts/components/component', 'search-item'); ?>
                            <?php endwhile; ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <p><?php _e('No results found.', 'motj'); ?></p>
                    <?php endif; ?>
                </div>

                <div class="tab-pane" data-tab-content="events">
                    <?php if ($event_query->have_posts()) : ?>
                        <div class="search-list">
                            <div class="search-items">
                                <?php while ($event_query->have_posts()) : $event_query->the_post(); ?>
                                    <?php get_template_part('template-parts/components/component', 'search-item'); ?>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <p><?php _e('No results found.', 'motj'); ?></p>
                    <?php endif; ?>
                </div>

                <div class="tab-pane" data-tab-content="tours">
                    <?php if ($tour_query->have_posts()) : ?>
                        <div class="search-list">
                            <div class="search-items">
                                <?php while ($tour_query->have_posts()) : $tour_query->the_post(); ?>
                                    <?php get_template_part('template-parts/components/component', 'search-item'); ?>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <p><?php _e('No results found.', 'motj'); ?></p>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</section>

<?php
// Add JavaScript for tab functionality
?>

<?php get_footer(); ?>
