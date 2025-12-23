<?php
$date = get_field('date', get_the_ID()) ?? '';
$time = get_field('time', get_the_ID()) ?? '';
$today = time();
$dateStamp = strtotime($date);

$type = get_field('type', get_the_ID()) ?? 'full';


//if($dateStamp < $today) {
//    $time = null;
//    $date = null;
//}
?>
<div class="event-item">
    <div class="event-image">
        <?php echo get_the_post_thumbnail(get_the_ID(), 'large'); ?>
    </div>

    <div class="event-content">
        <h4 class="event-title">
            <?php echo get_the_title(); ?>
        </h4>
        <?php if ($date || $time) : ?>
            <p class="event-date">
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
        <p class="event-description"><?php echo get_field('short_description', get_the_ID() ); ?></p>


        <?php if($type === 'full') : ?>
            <a href="<?php echo get_permalink(); ?>" class="btn-link btn">
                <?php echo $dateStamp > $today ? _e('Book Now', 'motj') : _e('View Details', 'motj'); ?>
            </a>
        <?php endif; ?>

        <?php if($type === 'archive') : ?>

        <?php endif; ?>
    </div>
</div>