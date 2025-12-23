<?php
$date = get_field('date', get_the_ID()) ?? '';
$time = get_field('time', get_the_ID()) ?? '';
$today = time();
$dateStamp = strtotime($date);


if($dateStamp < $today) {
    $time = null;
    $date = null;
}
?>
<div class="search-item">
    <div class="search-image">
        <?php echo get_the_post_thumbnail(get_the_ID(), 'large'); ?>
    </div>

    <div class="search-content">
        <h4 class="search-title">
            <?php echo get_the_title(); ?>
        </h4>
        <?php if ($date || $time) : ?>
            <p class="search-date">
                <?php if ($date) : ?>
                    <span class="date"><?php echo esc_html($date); ?></span>
                <?php endif; ?>
                <?php if ($date && $time) : ?>
                    |
                <?php endif; ?>
                <?php if ($time) : ?>
                    <span class="time"><?php echo esc_html($time); ?></span>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <p class="search-description"><?php echo get_field('short_description' ); ?></p>

        <a href="<?php echo get_permalink(); ?>" class="btn-link btn">
            <?php echo _e('View Details', 'motj'); ?>
        </a>
    </div>
</div>