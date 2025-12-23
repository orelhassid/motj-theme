<?php
/**
 * Support Block
 *
 * Expects ACF fields as defined in 'group_blocks_support.json'
 */

$block_name = strtr($block['name'], array('ya/' => ''));
$section_name = $block_name . '-section';
$classes = ['section', $section_name];

if (isset($block['className'])) {
    $classes[] = $block['className'];
}

$anchor = (isset($block['anchor'])) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

$preview_image = file_exists(__DIR__ . '/preview.jpg')
    ? get_template_directory_uri() . '/template-parts/blocks/education/preview.jpg'
    : get_template_directory_uri() . '/images/blocks/preview-default.jpg';

// ACF fields with validation
$section_title       = get_field('section_title') ?? null;
$team_members = get_field('team_members') ?? [];

?>

<?php if (!empty($block['data']['_is_preview'])) : ?>
    <div style="text-align:center;">
        <img src="<?php echo esc_url($preview_image); ?>" alt="Preview" style="max-width: 100%; height: auto;" />
    </div>
<?php endif; ?>

<!-- Top block Section -->
<section <?php echo $anchor; ?> class="<?php echo implode(' ', $classes); ?>">
    <?php if(!empty($section_title)) : ?>
        <div class="container section-header">
            <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="slider">
            <div class="team-grid person-container" id="teamSlider">
                <div class="swiper-wrapper">
                    <?php foreach ( $team_members as $member ) : ?>
                        <article class="person-card swiper-slide">
                            <div class="person-front">
                                <div class="person-image">
                                    <?php echo wp_get_attachment_image( $member['photo'], 'large' ); ?>
                                </div>
                                <h3 class="person-name"><?php echo $member['full_name']; ?></h3>
                                <div class="person-role"><?php echo $member['role']; ?></div>
                            </div>
                            <div class="person-back">
                                <h3 class="person-name"><?php echo $member['full_name']; ?></h3>
                                <div class="person-role"><?php echo $member['role']; ?></div>
                                <div class="person-description"><?php echo wp_kses_post( $member['description'] ); ?></div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <?php if(count($team_members) < 6) : ?>
                        <?php foreach($team_members as $item) : ?>
                            <article class="person-card swiper-slide">
                                <div class="person-front">
                                    <div class="person-image">
                                        <?php echo wp_get_attachment_image( $member['photo'], 'large' ); ?>
                                    </div>
                                    <h3 class="person-name"><?php echo $member['full_name']; ?></h3>
                                    <div class="person-role"><?php echo $member['role']; ?></div>
                                </div>
                                <div class="person-back">
                                    <h3 class="person-name"><?php echo $member['full_name']; ?></h3>
                                    <div class="person-role"><?php echo $member['role']; ?></div>
                                    <div class="person-description"><?php echo wp_kses_post( $member['description'] ); ?></div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="swiper-button-prev">
                    <span class="sr-only"><?php esc_html_e('Previous', 'motj'); ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="41" viewBox="0 0 22 41" fill="none">
                        <path d="M20 2.51758L2 20.2951L20 38.0727" stroke="#003057" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="swiper-button-next">
                    <span class="sr-only"><?php esc_html_e('Next', 'motj'); ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="41" viewBox="0 0 22 41" fill="none">
                        <path d="M2 38.0723L20 20.2947L2 2.51713" stroke="#003057" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>
